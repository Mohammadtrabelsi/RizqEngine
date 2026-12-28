<?php

namespace App\Services;

use App\Exceptions\ConversionException;
use App\Models\BonCommande;
use App\Models\Commande;
use App\Models\CommandeDetails;
use App\Models\Customer;
use App\Models\Quotation;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Business operations for the Commande — the confirmed customer order created
 * from a Bon de Commande, and the last document before invoicing (Facture).
 *
 * Like {@see BonCommandeService}, the conversion copies the raw integer-cent
 * columns verbatim and is guarded (row lock + explicit check + unique
 * bon_commande_id index) against duplicate conversion.
 */
class CommandeService
{
    /**
     * Paginate commandes, optionally filtered by reference or customer name.
     */
    /**
     * @param  array{status?: string, date_from?: string, date_to?: string}  $filters
     */
    public function paginate(?string $search = null, array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Commande::query()
            ->with(['bonCommande', 'commandeDetails'])
            ->when($search, function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where('reference', 'like', $term)
                    ->orWhere('customer_name', 'like', $term);
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Load a commande with the relations needed by its detail view and return
     * the attached customer.
     *
     * @return array{0: Commande, 1: Customer}
     */
    public function showData(Commande $commande): array
    {
        $commande->load(['commandeDetails.product', 'bonCommande.quotation', 'quotation', 'sale', 'bonLivraison.sale']);

        return [$commande, Customer::findOrFail($commande->customer_id)];
    }

    public function delete(Commande $commande): void
    {
        $commande->delete();
    }

    /**
     * @var string[]
     */
    private const HEADER_COLUMNS = [
        'tax_percentage',
        'tax_amount',
        'discount_percentage',
        'discount_amount',
        'shipping_amount',
        'total_amount',
        'note',
    ];

    /**
     * @var string[]
     */
    private const LINE_COLUMNS = [
        'product_id',
        'product_name',
        'product_code',
        'quantity',
        'price',
        'unit_price',
        'sub_total',
        'product_discount_amount',
        'product_discount_type',
        'product_tax_amount',
    ];

    /**
     * Transform a confirmed Bon de Commande into a Commande.
     *
     * @throws ConversionException when the BC is cancelled or already converted.
     */
    public function createFromBonCommande(BonCommande $bonCommande): Commande
    {
        return DB::transaction(function () use ($bonCommande) {
            // Serialize concurrent conversions of the same Bon de Commande.
            $bonCommande = BonCommande::lockForUpdate()->findOrFail($bonCommande->id);

            if ($bonCommande->isCancelled()) {
                throw new ConversionException(trans('commande.cannot-convert-cancelled'));
            }

            if ($bonCommande->status !== BonCommande::STATUS_CONFIRMED) {
                throw new ConversionException(trans('commande.only-confirmed-convertible'));
            }

            if ($bonCommande->commande()->exists()) {
                throw new ConversionException(
                    trans('commande.already-converted', ['reference' => $bonCommande->reference])
                );
            }

            $commande = new Commande;
            $commande->date = now()->format('Y-m-d');
            $commande->bon_commande_id = $bonCommande->id;
            $commande->customer_id = $bonCommande->customer_id;
            $commande->customer_name = $bonCommande->customer_name;
            $commande->status = Commande::STATUS_PENDING;

            foreach (self::HEADER_COLUMNS as $column) {
                $commande->{$column} = $bonCommande->getRawOriginal($column);
            }

            $commande->save();

            foreach ($bonCommande->bonCommandeDetails as $detail) {
                $line = ['commande_id' => $commande->id];

                foreach (self::LINE_COLUMNS as $column) {
                    $line[$column] = $detail->getRawOriginal($column);
                }

                CommandeDetails::create($line);
            }

            // Mark the source BC as converted so it cannot be converted again
            // or cancelled after the fact.
            $bonCommande->update(['status' => BonCommande::STATUS_CONVERTED]);

            return $commande->refresh();
        });
    }

    /**
     * Transform a Devis directly into a Commande (the shorter
     * Devis → Commande → Bon de Livraison → Facture path).
     *
     * @throws ConversionException when the Devis has already been converted
     *                             down either path.
     */
    public function createFromQuotation(Quotation $quotation): Commande
    {
        return DB::transaction(function () use ($quotation) {
            // Serialize concurrent conversions of the same Devis.
            $quotation = Quotation::lockForUpdate()->findOrFail($quotation->id);

            if ($quotation->bonCommande()->exists()) {
                throw new ConversionException(
                    trans('commande.devis-already-bon-commande', ['reference' => $quotation->reference])
                );
            }

            if ($quotation->commande()->exists()) {
                throw new ConversionException(
                    trans('commande.devis-already-converted', ['reference' => $quotation->reference])
                );
            }

            $commande = new Commande;
            $commande->date = now()->format('Y-m-d');
            $commande->quotation_id = $quotation->id;
            $commande->customer_id = $quotation->customer_id;
            $commande->customer_name = $quotation->customer_name;
            $commande->status = Commande::STATUS_PENDING;

            foreach (self::HEADER_COLUMNS as $column) {
                $commande->{$column} = $quotation->getRawOriginal($column);
            }

            $commande->save();

            foreach ($quotation->quotationDetails as $detail) {
                $line = ['commande_id' => $commande->id];

                foreach (self::LINE_COLUMNS as $column) {
                    $line[$column] = $detail->getRawOriginal($column);
                }

                CommandeDetails::create($line);
            }

            return $commande->refresh();
        });
    }

    /**
     * Confirm a pending Commande (pending → confirmed).
     *
     * @throws ConversionException
     */
    public function confirm(Commande $commande): Commande
    {
        if ($commande->status !== Commande::STATUS_PENDING) {
            throw new ConversionException(trans('commande.only-pending-confirmable'));
        }

        $commande->update(['status' => Commande::STATUS_CONFIRMED]);

        return $commande;
    }
}

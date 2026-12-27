<?php

namespace App\Models;

use App\Traits\GeneratesDocumentReference;
use App\Traits\RecordsActivity;
use App\Traits\TracksUserActions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One lump sum received from a client and spread over their outstanding sales,
 * oldest first. The split is recorded as ordinary {@see SalePayment} rows.
 *
 * @property int $id
 * @property string $reference
 * @property int|null $customer_id
 * @property string $customer_name
 * @property Carbon $date
 * @property int $amount Stored in cents.
 * @property string $payment_method
 * @property string|null $note
 */
class OldPayment extends Model
{
    use GeneratesDocumentReference, RecordsActivity, TracksUserActions;

    protected $guarded = [];

    /** @var array<string, string> */
    protected $casts = [
        'date' => 'date',
        'amount' => 'integer',
    ];

    public function referencePrefix(): string
    {
        return 'OP';
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * How the amount was split across sales.
     *
     * @return HasMany<SalePayment, $this>
     */
    public function salePayments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }
}

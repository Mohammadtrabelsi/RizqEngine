<?php

namespace App\Services;

use App\Contracts\Completable;
use App\Enums\NotificationType;
use App\Models\BonCommande;
use App\Models\BonLivraison;
use App\Models\Category;
use App\Models\Commande;
use App\Models\Currency;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Quotation;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\Vehicle;
use App\Models\Warehouse;
use App\Models\WithholdingTax;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Business records whose information is still incomplete.
 */
class IncompleteRecordService
{
    /**
     * Every checked business model: the column naming a record, the page that
     * completes it and the permission that page needs.
     *
     * @var array<string, array{model: class-string<Completable&Model>, label: string, route: string, can: string}>
     */
    public const TYPES = [
        'products' => ['model' => Product::class, 'label' => 'product_name', 'route' => 'products.edit', 'can' => 'edit_products'],
        'suppliers' => ['model' => Supplier::class, 'label' => 'supplier_name', 'route' => 'suppliers.edit', 'can' => 'edit_suppliers'],
        'customers' => ['model' => Customer::class, 'label' => 'customer_name', 'route' => 'customers.edit', 'can' => 'edit_customers'],
        'categories' => ['model' => Category::class, 'label' => 'category_name', 'route' => 'product-categories.edit', 'can' => 'access_product_categories'],
        'expense_categories' => ['model' => ExpenseCategory::class, 'label' => 'category_name', 'route' => 'expense-categories.edit', 'can' => 'access_expense_categories'],
        'drivers' => ['model' => Driver::class, 'label' => 'name', 'route' => 'drivers.edit', 'can' => 'edit_drivers'],
        'vehicles' => ['model' => Vehicle::class, 'label' => 'registration', 'route' => 'vehicles.edit', 'can' => 'edit_vehicles'],
        'warehouses' => ['model' => Warehouse::class, 'label' => 'name', 'route' => 'warehouses.edit', 'can' => 'edit_warehouses'],
        'units' => ['model' => Unit::class, 'label' => 'name', 'route' => 'units.edit', 'can' => 'access_units'],
        'taxes' => ['model' => Tax::class, 'label' => 'name', 'route' => 'taxes.edit', 'can' => 'edit_taxes'],
        'withholding_taxes' => ['model' => WithholdingTax::class, 'label' => 'name', 'route' => 'withholding-taxes.edit', 'can' => 'edit_withholding_taxes'],
        'currencies' => ['model' => Currency::class, 'label' => 'currency_name', 'route' => 'currencies.edit', 'can' => 'edit_currencies'],
        'company' => ['model' => Setting::class, 'label' => 'company_name', 'route' => 'settings.general', 'can' => 'access_settings'],
        'expenses' => ['model' => Expense::class, 'label' => 'reference', 'route' => 'expenses.edit', 'can' => 'edit_expenses'],
        'quotations' => ['model' => Quotation::class, 'label' => 'reference', 'route' => 'quotations.edit', 'can' => 'edit_quotations'],
        'bon_commandes' => ['model' => BonCommande::class, 'label' => 'reference', 'route' => 'bon-commandes.edit', 'can' => 'edit_bon_commandes'],
        'commandes' => ['model' => Commande::class, 'label' => 'reference', 'route' => 'commandes.show', 'can' => 'show_commandes'],
        'bon_livraisons' => ['model' => BonLivraison::class, 'label' => 'reference', 'route' => 'bon-livraisons.show', 'can' => 'show_bon_livraisons'],
        'sales' => ['model' => Sale::class, 'label' => 'reference', 'route' => 'sales.edit', 'can' => 'edit_sales'],
        'sale_returns' => ['model' => SaleReturn::class, 'label' => 'reference', 'route' => 'sale-returns.edit', 'can' => 'edit_sale_returns'],
        'purchases' => ['model' => Purchase::class, 'label' => 'reference', 'route' => 'purchases.edit', 'can' => 'edit_purchases'],
        'purchase_returns' => ['model' => PurchaseReturn::class, 'label' => 'reference', 'route' => 'purchase-returns.edit', 'can' => 'edit_purchase_returns'],
    ];

    private const COUNT_CACHE = 'incomplete-records.total';

    /**
     * Records collected instead of announced while a batch is running.
     *
     * @var array<string, array<int|string, true>>|null
     */
    private static ?array $batch = null;

    public function __construct(private readonly AdminNotifier $notifier) {}

    /**
     * @return array<string, int> Number of incomplete records per type.
     */
    public function counts(): array
    {
        return array_map(fn (array $type) => $type['model']::query()->incomplete()->count(), self::TYPES);
    }

    /**
     * Cached total for the header, which is drawn on every page.
     */
    public function total(): int
    {
        return (int) Cache::remember(self::COUNT_CACHE, 600, fn () => array_sum($this->counts()));
    }

    public function paginate(string $type, int $perPage = 20): LengthAwarePaginator
    {
        $model = self::TYPES[$type]['model'];

        return $model::query()->incomplete()->latest('id')->paginate($perPage);
    }

    /**
     * Run a bulk operation and send one summary at the end instead of one
     * warning per record.
     *
     * @return array<string, int> Incomplete records the operation saved, per type.
     */
    public function batch(Closure $operation): array
    {
        self::$batch = [];

        try {
            $operation();
            $counts = array_map('count', self::$batch);
        } finally {
            self::$batch = null;
        }

        $this->sendSummary($counts);

        return $counts;
    }

    /**
     * Check every business model now.
     *
     * @return array<string, int> Types that have incomplete records.
     */
    public function check(bool $notify = true): array
    {
        Cache::forget(self::COUNT_CACHE);

        $counts = array_filter($this->counts());

        if ($notify) {
            $this->sendSummary($counts);
        }

        return $counts;
    }

    /**
     * Replace any unread warning about this record with an up-to-date one.
     */
    public function announce(Completable&Model $record, bool $isNew = false): void
    {
        Cache::forget(self::COUNT_CACHE);

        // A record that was just created cannot have an older warning.
        if (! $isNew) {
            $this->withdraw($record);
        }

        $missing = $record->missingFields();

        if ($missing === []) {
            return;
        }

        $type = $this->typeOf($record);

        if (self::$batch !== null) {
            self::$batch[$type][$record->getKey()] = true;

            return;
        }

        $this->notifier->notify(
            NotificationType::Incomplete,
            'incomplete',
            Str::snake(class_basename($record)),
            (string) ($record->getAttribute(self::TYPES[$type]['label']) ?: '#'.$record->getKey()),
            self::url($type, $record),
            ['record_id' => $record->getKey(), 'missing' => $missing],
        );
    }

    public function withdraw(Model $record): void
    {
        Cache::forget(self::COUNT_CACHE);

        $this->unread()
            ->where('data->subject', Str::snake(class_basename($record)))
            ->where('data->record_id', $record->getKey())
            ->delete();
    }

    /**
     * Where the record can be completed, as a relative URL.
     */
    public static function url(string $type, Model $record): string
    {
        $route = self::TYPES[$type]['route'];

        return route($route, $route === 'settings.general' ? [] : $record->getKey(), absolute: false);
    }

    private function typeOf(Model $record): string
    {
        foreach (self::TYPES as $type => $definition) {
            if ($record instanceof $definition['model']) {
                return $type;
            }
        }

        throw new \InvalidArgumentException('Unchecked model: '.$record::class);
    }

    /**
     * One notification totalling what is incomplete, replacing an unread one.
     * Sent even without a signed-in user, so shell loads are reported too.
     *
     * @param  array<string, int>  $counts
     */
    private function sendSummary(array $counts): void
    {
        if ($counts === []) {
            return;
        }

        $this->unread()->where('data->subject', 'data_check')->delete();

        $this->notifier->broadcast(NotificationType::Incomplete, [
            'event' => 'incomplete',
            'subject' => 'data_check',
            'name' => (string) array_sum($counts),
            'url' => route('incomplete-records.index', ['type' => array_key_first($counts)], absolute: false),
            'counts' => $counts,
        ]);
    }

    private function unread()
    {
        return DatabaseNotification::query()
            ->whereNull('read_at')
            ->where('data->category', NotificationType::Incomplete->value);
    }
}

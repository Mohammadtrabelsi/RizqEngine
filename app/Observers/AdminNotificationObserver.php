<?php

namespace App\Observers;

use App\Enums\NotificationType;
use App\Models\BonCommande;
use App\Models\Category;
use App\Models\Commande;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\PurchasePayment;
use App\Models\PurchaseReturnPayment;
use App\Models\SalePayment;
use App\Models\SaleReturnPayment;
use App\Models\Supplier;
use App\Services\AdminNotifier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Turns model create / update / delete events into admin notifications.
 */
class AdminNotificationObserver
{
    /** @var array<class-string<Model>, NotificationType> */
    public const MODELS = [
        Product::class => NotificationType::Products,
        Commande::class => NotificationType::Orders,
        BonCommande::class => NotificationType::Orders,
        Category::class => NotificationType::Categories,
        ExpenseCategory::class => NotificationType::Categories,
        SalePayment::class => NotificationType::Payments,
        PurchasePayment::class => NotificationType::Payments,
        SaleReturnPayment::class => NotificationType::Payments,
        PurchaseReturnPayment::class => NotificationType::Payments,
        Supplier::class => NotificationType::Suppliers,
    ];

    public function __construct(private readonly AdminNotifier $notifier) {}

    public function created(Model $model): void
    {
        $this->announce($model, 'created');
    }

    public function updated(Model $model): void
    {
        $changed = array_diff(array_keys($model->getChanges()), ['updated_at', 'updated_by']);

        // Sales, purchases and adjustments move stock constantly; only a
        // quantity typed into the product form counts as editing the product.
        $stockOnly = $model instanceof Product
            && $changed === [1 => 'product_quantity']
            && ! request()->routeIs('products.update');

        if ($changed === [] || $stockOnly) {
            return;
        }

        $this->announce($model, 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->announce($model, 'deleted');
    }

    private function announce(Model $model, string $event): void
    {
        $this->notifier->notify(
            self::MODELS[$model::class],
            $event,
            Str::snake(class_basename($model)),
            $this->name($model),
            $event === 'deleted' ? null : $this->url($model),
        );
    }

    private function name(Model $model): string
    {
        return match (true) {
            $model instanceof Product => (string) $model->product_name,
            $model instanceof Category, $model instanceof ExpenseCategory => (string) $model->category_name,
            $model instanceof Supplier => (string) $model->supplier_name,
            $model instanceof SalePayment,
            $model instanceof PurchasePayment,
            $model instanceof SaleReturnPayment,
            $model instanceof PurchaseReturnPayment => $model->reference.' ('.$this->amount($model->amount).')',
            default => (string) ($model->getAttribute('reference') ?: '#'.$model->getKey()),
        };
    }

    /**
     * Never let a missing default currency break the payment being recorded.
     */
    private function amount(float|int $amount): string
    {
        return settings()->currency ? format_currency($amount) : number_format($amount, 2);
    }

    private function url(Model $model): ?string
    {
        [$route, $parameter] = match (true) {
            $model instanceof Product => ['products.show', $model->getKey()],
            $model instanceof Commande => ['commandes.show', $model->getKey()],
            $model instanceof BonCommande => ['bon-commandes.show', $model->getKey()],
            $model instanceof Category => ['product-categories.edit', $model->getKey()],
            $model instanceof ExpenseCategory => ['expense-categories.index', null],
            $model instanceof Supplier => ['suppliers.show', $model->getKey()],
            $model instanceof SalePayment => ['sale-payments.index', $model->sale_id],
            $model instanceof PurchasePayment => ['purchase-payments.index', $model->purchase_id],
            $model instanceof SaleReturnPayment => ['sale-return-payments.index', $model->sale_return_id],
            $model instanceof PurchaseReturnPayment => ['purchase-return-payments.index', $model->purchase_return_id],
            default => [null, null],
        };

        return $route === null ? null : route($route, $parameter ?? [], absolute: false);
    }
}

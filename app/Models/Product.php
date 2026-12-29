<?php

namespace App\Models;

use App\Contracts\Completable;
use App\Enums\StockStatus;
use App\Traits\ChecksCompleteness;
use App\Traits\HasDefaultTranslations;
use App\Traits\RecordsActivity;
use App\Traits\TracksUserActions;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Tags\HasTags;
use Spatie\Translatable\HasTranslations;

/**
 * @property int $id
 * @property int $category_id
 * @property int|null $supplier_id
 * @property string $product_name
 * @property string $product_code
 * @property string $product_barcode_symbology
 * @property int $product_quantity
 * @property float $product_cost
 * @property float $product_price
 * @property string $product_unit
 * @property int $product_stock_alert
 * @property int|null $product_stock_alert_max
 * @property bool $low_stock_alert_enabled
 * @property int $product_order_tax
 * @property int $product_tax_type
 * @property string|null $product_note
 * @property Carbon|null $expiry_date
 * @property int $units_sold Transient attribute populated by reporting queries.
 * @property-read StockStatus $stock_status Derived from quantity and alert threshold.
 * @property-read bool $is_expired Whether the product's expiry date has passed.
 */
class Product extends Model implements Completable, HasMedia
{
    use ChecksCompleteness, HasDefaultTranslations, HasFactory, HasTags, HasTranslations, InteractsWithMedia, RecordsActivity, TracksUserActions;

    /** Tag "type" used to scope product tags (spatie/laravel-tags). */
    public const TAG_TYPE = 'product';

    protected $guarded = [];

    protected $with = ['media'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'low_stock_alert_enabled' => true,
    ];

    /** @var array<string, string> */
    protected $casts = [
        'expiry_date' => 'date',
        'low_stock_alert_enabled' => 'boolean',
    ];

    /** @var array<int, string> */
    public array $translatable = ['product_name', 'product_note'];

    /** Details every record needs before it counts as complete. */
    public static function completenessRules(): array
    {
        return [
            'product_code' => [],
            'product_unit' => [],
            'supplier_id' => [],
            'product_cost' => ['positive' => true],
            'product_price' => ['positive' => true],
        ];
    }

    protected static function newFactory()
    {
        return ProductFactory::new();
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    /**
     * @return HasMany<StockMovement, $this>
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'product_id', 'id');
    }

    /**
     * Warehouses this product is stocked in, with the per-warehouse on-hand
     * quantity carried on the pivot.
     *
     * @return BelongsToMany<Warehouse, $this>
     */
    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class, 'product_warehouse')
            ->withPivot(['quantity', 'location_id'])
            ->withTimestamps();
    }

    /**
     * Taxes (master data) selected for this product when its tax type is
     * "exclusive" (see product_tax_type). Percentage-type taxes here are
     * summed into product_order_tax; fixed-amount taxes are recorded but not
     * yet folded into computed prices.
     *
     * @return BelongsToMany<Tax, $this>
     */
    public function taxes(): BelongsToMany
    {
        return $this->belongsToMany(Tax::class, 'product_taxes')->withTimestamps();
    }

    /**
     * Batches (lots) recorded for this product.
     *
     * @return HasMany<Batch, $this>
     */
    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class, 'product_id', 'id');
    }

    /**
     * Serial numbers recorded for this product.
     *
     * @return HasMany<SerialNumber, $this>
     */
    public function serialNumbers(): HasMany
    {
        return $this->hasMany(SerialNumber::class, 'product_id', 'id');
    }

    /**
     * On-hand quantity held in a specific warehouse (0 when none).
     */
    public function quantityInWarehouse(int $warehouseId): int
    {
        $pivot = $this->warehouses()->where('warehouses.id', $warehouseId)->first();

        return $pivot ? (int) $pivot->pivot->getAttribute('quantity') : 0;
    }

    /**
     * Sale line items referencing this product.
     *
     * @return HasMany<SaleDetails, $this>
     */
    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetails::class, 'product_id', 'id');
    }

    /**
     * Purchase line items referencing this product.
     *
     * @return HasMany<PurchaseDetail, $this>
     */
    public function purchaseDetails(): HasMany
    {
        return $this->hasMany(PurchaseDetail::class, 'product_id', 'id');
    }

    /**
     * Sale-return line items referencing this product.
     *
     * @return HasMany<SaleReturnDetail, $this>
     */
    public function saleReturnDetails(): HasMany
    {
        return $this->hasMany(SaleReturnDetail::class, 'product_id', 'id');
    }

    /**
     * Purchase-return line items referencing this product.
     *
     * @return HasMany<PurchaseReturnDetail, $this>
     */
    public function purchaseReturnDetails(): HasMany
    {
        return $this->hasMany(PurchaseReturnDetail::class, 'product_id', 'id');
    }

    /**
     * Bon de Commande line items referencing this product.
     *
     * @return HasMany<BonCommandeDetails, $this>
     */
    public function bonCommandeDetails(): HasMany
    {
        return $this->hasMany(BonCommandeDetails::class, 'product_id', 'id');
    }

    /**
     * Commande line items referencing this product.
     *
     * @return HasMany<CommandeDetails, $this>
     */
    public function commandeDetails(): HasMany
    {
        return $this->hasMany(CommandeDetails::class, 'product_id', 'id');
    }

    /**
     * Derived stock status for this product.
     */
    public function getStockStatusAttribute(): StockStatus
    {
        return StockStatus::fromQuantity(
            (int) $this->product_quantity,
            (int) $this->product_stock_alert,
            $this->product_stock_alert_max !== null ? (int) $this->product_stock_alert_max : null
        );
    }

    /**
     * Constrain a query to products matching the given stock status.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeStockStatus(Builder $query, StockStatus $status): Builder
    {
        return match ($status) {
            StockStatus::OutOfStock => $query->where('product_quantity', '<=', 0),
            StockStatus::LowStock => $query->where('product_quantity', '>', 0)
                ->whereColumn('product_quantity', '<=', 'product_stock_alert'),
            StockStatus::HighStock => $query->whereNotNull('product_stock_alert_max')
                ->whereColumn('product_quantity', '>', 'product_stock_alert_max'),
            StockStatus::InStock => $query->whereColumn('product_quantity', '>', 'product_stock_alert')
                ->where(function (Builder $query) {
                    $query->whereNull('product_stock_alert_max')
                        ->orWhereColumn('product_quantity', '<=', 'product_stock_alert_max');
                }),
        };
    }

    /**
     * Products at or below their alert level whose low-stock alert is switched on.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeNeedsStockAlert(Builder $query): Builder
    {
        return $query->where('low_stock_alert_enabled', true)
            ->whereColumn('product_quantity', '<=', 'product_stock_alert');
    }

    /**
     * Whether this product has an expiry date that is on or before today.
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date !== null
            && $this->expiry_date->startOfDay()->lte(now()->startOfDay());
    }

    /**
     * Constrain a query to products whose expiry date has passed (or is today).
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', now()->toDateString());
    }

    /**
     * Constrain a query to products expiring within the next $days days
     * (and not yet expired).
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '>', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays($days)->toDateString());
    }

    /**
     * Force this product out of stock by zeroing its on-hand quantity.
     * Returns true when a change was actually persisted.
     */
    public function markOutOfStock(): bool
    {
        if ((int) $this->product_quantity <= 0) {
            return false;
        }

        $this->product_quantity = 0;

        return $this->save();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->useFallbackUrl(default_product_image());
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(50)
            ->height(50);
    }

    public function setProductCostAttribute($value)
    {
        $this->attributes['product_cost'] = ($value * 100);
    }

    public function getProductCostAttribute($value)
    {
        return $value / 100;
    }

    public function setProductPriceAttribute($value)
    {
        $this->attributes['product_price'] = ($value * 100);
    }

    public function getProductPriceAttribute($value)
    {
        return $value / 100;
    }

    /**
     * Translation key describing this product's low-stock notification, based
     * on how far its quantity has fallen relative to the stock alert level.
     */
    public function stockAlertKey(): string
    {
        return match (true) {
            $this->product_quantity <= 0 => 'app.notif-desc-out',
            $this->product_quantity <= $this->product_stock_alert => 'app.notif-desc-critical',
            default => 'app.notif-desc-low',
        };
    }
}

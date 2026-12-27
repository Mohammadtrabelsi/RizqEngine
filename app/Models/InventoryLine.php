<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $inventory_id
 * @property int $product_id
 * @property int $expected_quantity
 * @property int|null $counted_quantity
 */
class InventoryLine extends Model
{
    protected $guarded = [];

    protected $casts = [
        'expected_quantity' => 'integer',
        'counted_quantity' => 'integer',
    ];

    /** Counted minus expected, or null while the line is not counted. */
    public function difference(): ?int
    {
        return $this->counted_quantity === null ? null : $this->counted_quantity - $this->expected_quantity;
    }

    /**
     * @return BelongsTo<Inventory, $this>
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

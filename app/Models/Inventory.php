<?php

namespace App\Models;

use App\Enums\InventoryStatus;
use App\Traits\RecordsActivity;
use App\Traits\TracksUserActions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * A physical stock count, for one warehouse or for the whole stock.
 *
 * @property int $id
 * @property string $reference
 * @property int|null $warehouse_id
 * @property int|null $category_id
 * @property Carbon $date
 * @property InventoryStatus $status
 * @property string|null $note
 * @property Carbon|null $validated_at
 */
class Inventory extends Model
{
    use RecordsActivity, TracksUserActions;

    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
        'status' => InventoryStatus::class,
        'validated_at' => 'datetime',
    ];

    public function isDraft(): bool
    {
        return $this->status === InventoryStatus::Draft;
    }

    /**
     * @return BelongsTo<Warehouse, $this>
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<InventoryLine, $this>
     */
    public function lines(): HasMany
    {
        return $this->hasMany(InventoryLine::class);
    }
}

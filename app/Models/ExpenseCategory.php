<?php

namespace App\Models;

use App\Contracts\Completable;
use App\Traits\ChecksCompleteness;
use App\Traits\HasDefaultTranslations;
use App\Traits\RecordsActivity;
use App\Traits\TracksUserActions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class ExpenseCategory extends Model implements Completable
{
    use ChecksCompleteness;

    /** Details every record needs before it counts as complete. */
    public static function completenessRules(): array
    {
        return [
            'category_name' => [],
        ];
    }

    use HasDefaultTranslations, HasFactory, HasTranslations, RecordsActivity, TracksUserActions;

    protected $guarded = [];

    /** @var array<int, string> */
    public array $translatable = ['category_name', 'category_description'];

    /** @return HasMany<Expense, $this> */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'category_id', 'id');
    }
}

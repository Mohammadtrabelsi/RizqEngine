<?php

namespace App\Models;

use App\Contracts\Completable;
use App\Traits\ChecksCompleteness;
use App\Traits\HasDefaultTranslations;
use App\Traits\TracksUserActions;
use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Unit extends Model implements Completable
{
    use ChecksCompleteness;

    /** Details every record needs before it counts as complete. */
    public static function completenessRules(): array
    {
        return [
            'name' => [],
            'short_name' => [],
        ];
    }

    use HasDefaultTranslations, HasFactory, HasTranslations, TracksUserActions;

    protected $guarded = [];

    /** @var array<int, string> */
    public array $translatable = ['name', 'short_name'];

    protected static function newFactory()
    {
        return UnitFactory::new();
    }
}

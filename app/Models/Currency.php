<?php

namespace App\Models;

use App\Contracts\Completable;
use App\Traits\ChecksCompleteness;
use App\Traits\HasDefaultTranslations;
use App\Traits\RecordsActivity;
use App\Traits\TracksUserActions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Currency extends Model implements Completable
{
    use ChecksCompleteness;

    /** Details every record needs before it counts as complete. */
    public static function completenessRules(): array
    {
        return [
            'code' => [],
            'symbol' => [],
        ];
    }

    use HasDefaultTranslations, HasFactory, HasTranslations, RecordsActivity, TracksUserActions;

    protected $guarded = [];

    /** @var array<int, string> */
    public array $translatable = ['currency_name'];
}

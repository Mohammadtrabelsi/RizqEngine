<?php

namespace App\Models;

use App\Contracts\Completable;
use App\Traits\ChecksCompleteness;
use App\Traits\TracksUserActions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model implements Completable
{
    use ChecksCompleteness;

    /** Details every record needs before it counts as complete. */
    public static function completenessRules(): array
    {
        return [
            'company_email' => [],
            'company_phone' => [],
            'company_address' => [],
            'company_tax_id' => [],
            'notification_email' => [],
        ];
    }

    use HasFactory, TracksUserActions;

    protected $guarded = [];

    protected $with = ['currency'];

    protected $casts = [
        'notification_types' => 'array',
    ];

    /** @return BelongsTo<Currency, $this> */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'default_currency_id', 'id');
    }
}

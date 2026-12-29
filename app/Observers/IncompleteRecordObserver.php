<?php

namespace App\Observers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\IncompleteRecordService;
use Illuminate\Support\Arr;

/**
 * Warns the admins when a product, supplier or customer is saved with missing
 * details, and withdraws the warning once they are filled in.
 */
class IncompleteRecordObserver
{
    public function __construct(private readonly IncompleteRecordService $records) {}

    public function created(Product|Supplier|Customer $record): void
    {
        $this->records->announce($record);
    }

    public function updated(Product|Supplier|Customer $record): void
    {
        $rules = $record::completenessRules();
        $relevant = array_merge(array_keys($rules), array_filter(Arr::pluck($rules, 'when.0')));

        // Stock movements and balance updates must not repeat the warning.
        if ($record->wasChanged($relevant)) {
            $this->records->announce($record);
        }
    }

    public function deleted(Product|Supplier|Customer $record): void
    {
        $this->records->withdraw($record);
    }
}

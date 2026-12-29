<?php

namespace App\Observers;

use App\Contracts\Completable;
use App\Services\IncompleteRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Warns the admins when a business record is saved with missing details, and
 * withdraws the warning once they are filled in.
 */
class IncompleteRecordObserver
{
    public function __construct(private readonly IncompleteRecordService $records) {}

    public function created(Completable&Model $record): void
    {
        $this->records->announce($record, isNew: true);
    }

    public function updated(Completable&Model $record): void
    {
        $rules = $record::completenessRules();
        $relevant = array_merge(array_keys($rules), array_filter(Arr::pluck($rules, 'when.0')));

        // Stock movements, payments and balance updates must not repeat the warning.
        if ($record->wasChanged($relevant)) {
            $this->records->announce($record);
        }
    }

    public function deleted(Completable&Model $record): void
    {
        $this->records->withdraw($record);
    }
}

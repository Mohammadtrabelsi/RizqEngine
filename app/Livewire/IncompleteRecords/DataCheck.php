<?php

namespace App\Livewire\IncompleteRecords;

use App\Services\AdminNotifier;
use App\Services\IncompleteRecordService;
use Livewire\Component;

/**
 * Button that checks every business model on demand.
 */
class DataCheck extends Component
{
    /** @var array<string, int>|null Result of the last run, null before it. */
    public ?array $results = null;

    public function boot(): void
    {
        abort_unless((bool) auth()->user()?->hasAnyRole(AdminNotifier::ROLES), 403);
    }

    public function run(IncompleteRecordService $records): void
    {
        $this->results = $records->check();

        $this->dispatch('data-checked');
    }

    public function render()
    {
        return view('livewire.incomplete-records.data-check');
    }
}

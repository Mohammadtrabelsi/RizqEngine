<?php

namespace App\Livewire\IncompleteRecords;

use App\Services\AdminNotifier;
use App\Services\IncompleteRecordService;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * The admins' to-do list of records with missing information.
 */
class IncompleteRecordIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $type = 'products';

    public function boot(): void
    {
        abort_unless((bool) auth()->user()?->hasAnyRole(AdminNotifier::ROLES), 403);
    }

    public function mount(): void
    {
        $this->normaliseType();
    }

    /** Redraw after the on-demand check. */
    #[On('data-checked')]
    public function refreshList(): void
    {
        $this->resetPage();
    }

    public function show(string $type): void
    {
        $this->type = $type;
        $this->normaliseType();
        $this->resetPage();
    }

    public function render(IncompleteRecordService $records)
    {
        $this->normaliseType();

        return view('livewire.incomplete-records.incomplete-record-index', [
            'counts' => $records->counts(),
            'records' => $records->paginate($this->type),
        ])->layout('components.layouts.admin', ['title' => __('completeness.title')]);
    }

    private function normaliseType(): void
    {
        if (! isset(IncompleteRecordService::TYPES[$this->type])) {
            $this->type = 'products';
        }
    }
}

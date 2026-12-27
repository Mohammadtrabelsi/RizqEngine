<?php

namespace App\Livewire\Inventories;

use App\Models\Inventory;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Counting screen of an inventory: each quantity is saved as soon as it is
 * entered, so a long count can be interrupted and resumed.
 */
class InventoryShow extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public Inventory $inventory;

    #[Url(as: 'q')]
    public string $search = '';

    /** One of: '', uncounted, differences. */
    #[Url]
    public string $filter = '';

    public function mount(Inventory $inventory): void
    {
        abort_if(Gate::denies('access_inventories'), 403);

        $this->inventory = $inventory;
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'filter'], true)) {
            $this->resetPage();
        }
    }

    public function count(int $lineId, string $value, InventoryService $inventories): void
    {
        abort_if(Gate::denies('create_inventories'), 403);

        $line = $this->inventory->lines()->findOrFail($lineId);
        $value = trim($value);
        $this->resetErrorBag("line.$lineId");

        if ($value !== '' && (! ctype_digit($value) || strlen($value) > 9)) {
            $this->addError("line.$lineId", __('inventories.invalid_quantity'));

            return;
        }

        try {
            $inventories->count($line, $value === '' ? null : (int) $value);
        } catch (\DomainException $e) {
            $this->addError('inventory', $e->getMessage());
        }

        $this->inventory->refresh();
    }

    public function validateInventory(InventoryService $inventories): void
    {
        abort_if(Gate::denies('validate_inventories'), 403);

        try {
            $this->inventory = $inventories->validateInventory($this->inventory);
            session()->now('success', __('inventories.validated'));
        } catch (\DomainException $e) {
            $this->addError('inventory', $e->getMessage());
        }
    }

    public function cancel(InventoryService $inventories): void
    {
        abort_if(Gate::denies('validate_inventories'), 403);

        try {
            $this->inventory = $inventories->cancel($this->inventory);
        } catch (\DomainException $e) {
            $this->addError('inventory', $e->getMessage());
        }
    }

    public function render()
    {
        abort_if(Gate::denies('access_inventories'), 403);

        $lines = $this->inventory->lines()
            ->with('product')
            ->when($this->search !== '', fn ($query) => $query->whereHas('product', fn ($query) => $query
                ->where('product_name', 'like', '%'.$this->search.'%')
                ->orWhere('product_code', 'like', '%'.$this->search.'%')))
            ->when($this->filter === 'uncounted', fn ($query) => $query->whereNull('counted_quantity'))
            ->when($this->filter === 'differences', fn ($query) => $query->whereColumn('counted_quantity', '!=', 'expected_quantity'))
            ->orderBy('id')
            ->paginate(25);

        return view('livewire.inventories.inventory-show', [
            'lines' => $lines,
            'total' => $this->inventory->lines()->count(),
            'counted' => $this->inventory->lines()->whereNotNull('counted_quantity')->count(),
            'differences' => $this->inventory->lines()->whereColumn('counted_quantity', '!=', 'expected_quantity')->count(),
        ])->layout('components.layouts.admin', ['title' => $this->inventory->reference]);
    }
}

<?php

namespace App\Livewire\Inventories;

use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $warehouseId = '';

    #[Url]
    public string $dateFrom = '';

    #[Url]
    public string $dateTo = '';

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'warehouseId', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['status', 'warehouseId', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }

    public function render(InventoryService $inventories)
    {
        abort_if(Gate::denies('access_inventories'), 403);

        return view('livewire.inventories.inventory-index', [
            'inventories' => $inventories->paginate($this->search, [
                'status' => $this->status,
                'warehouse_id' => $this->warehouseId,
                'date_from' => $this->dateFrom,
                'date_to' => $this->dateTo,
            ]),
            'warehouses' => Warehouse::query()->orderBy('name')->get(),
        ])->layout('components.layouts.admin', ['title' => __('inventories.inventories')]);
    }
}

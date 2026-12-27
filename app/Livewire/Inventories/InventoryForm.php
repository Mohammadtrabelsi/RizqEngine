<?php

namespace App\Livewire\Inventories;

use App\Models\Category;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class InventoryForm extends Component
{
    public string $warehouse_id = '';

    public string $category_id = '';

    public string $date = '';

    public string $note = '';

    public function mount(): void
    {
        abort_if(Gate::denies('create_inventories'), 403);

        $this->date = now()->toDateString();
    }

    protected function rules(): array
    {
        return [
            'warehouse_id' => 'nullable|integer|exists:warehouses,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'date' => 'required|date',
            'note' => 'nullable|string|max:1000',
        ];
    }

    public function save(InventoryService $inventories)
    {
        abort_if(Gate::denies('create_inventories'), 403);

        $this->validate();

        try {
            $inventory = $inventories->create(
                $this->warehouse_id !== '' ? Warehouse::findOrFail($this->warehouse_id) : null,
                $this->category_id !== '' ? (int) $this->category_id : null,
                $this->date,
                $this->note ?: null,
            );
        } catch (\InvalidArgumentException $e) {
            $this->addError('category_id', $e->getMessage());

            return null;
        }

        session()->flash('success', __('inventories.created'));

        return redirect()->route('inventories.show', $inventory);
    }

    public function render()
    {
        return view('livewire.inventories.inventory-form', [
            'warehouses' => Warehouse::active()->orderBy('name')->get(),
            'categories' => Category::all()->sortBy('category_name'),
        ])->layout('components.layouts.admin', ['title' => __('inventories.new')]);
    }
}

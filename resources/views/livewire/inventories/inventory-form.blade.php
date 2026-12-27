{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <form wire:submit="save">
            <x-form-card :title="__('app.general_information')" icon="bi-clipboard-data">
                <div class="form-row">
                    <div class="col-lg-4 mb-4">
                        <label>{{ __('inventories.warehouse') }}</label>
                        <select class="form-control @error('warehouse_id') !border-red-500 @enderror" wire:model="warehouse_id">
                            <option value="">{{ __('inventories.all_stock') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-lg-4 mb-4">
                        <label>{{ __('inventories.category') }}</label>
                        <select class="form-control @error('category_id') !border-red-500 @enderror" wire:model="category_id">
                            <option value="">{{ __('inventories.all_categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-lg-4 mb-4">
                        <label>{{ __('inventories.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') !border-red-500 @enderror" wire:model="date">
                        @error('date') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mb-0">
                    <label>{{ __('inventories.note') }}</label>
                    <textarea class="form-control" rows="2" wire:model="note"></textarea>
                    @error('note') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <x-slot:footer>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        {{ __('inventories.start') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </div>
</div>

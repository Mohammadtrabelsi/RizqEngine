{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form wire:submit="save">
            <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :title="__('app.general_information')">
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label>{{ __('inventories.warehouse') }}</label>
                        <select class="form-control @error('warehouse_id') !border-red-500 @enderror" wire:model="warehouse_id">
                            <option value="">{{ __('inventories.all_stock') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                            @endforeach
                        </select>
                        @error('warehouse_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('inventories.category') }}</label>
                        <select class="form-control @error('category_id') !border-red-500 @enderror" wire:model="category_id">
                            <option value="">{{ __('inventories.all_categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('inventories.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') !border-red-500 @enderror" wire:model="date">
                        @error('date') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mt-4">
                    <label>{{ __('inventories.note') }}</label>
                    <textarea class="form-control" rows="2" wire:model="note"></textarea>
                    @error('note') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <x-slot:footer>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        <i class="bi bi-check-lg"></i> {{ __('inventories.start') }}
                    </button>
                </x-slot:footer>
            </x-ui.card>
        </form>
    </div>
</div>

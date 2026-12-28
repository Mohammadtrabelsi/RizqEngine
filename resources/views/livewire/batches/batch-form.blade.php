{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form wire:submit="save">
            <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :title="__('app.general_information')">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label>{{ __('batches.product') }} <span class="text-danger">*</span></label>
                            <select class="form-control @error('product_id') !border-red-500 @enderror" wire:model="product_id">
                                <option value="">{{ __('batches.select_product') }}</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }} — {{ $product->product_code }}</option>
                                @endforeach
                            </select>
                            @error('product_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label>{{ __('batches.warehouse') }}</label>
                            <select class="form-control @error('warehouse_id') !border-red-500 @enderror" wire:model="warehouse_id">
                                <option value="">—</option>
                                @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                                @endforeach
                            </select>
                            @error('warehouse_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label>{{ __('batches.batch_number') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('batch_number') !border-red-500 @enderror" wire:model="batch_number">
                            @error('batch_number') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label>{{ __('batches.quantity') }} <span class="text-danger">*</span></label>
                            <input type="number" min="0" class="form-control @error('quantity') !border-red-500 @enderror" wire:model="quantity">
                            @error('quantity') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label>{{ __('batches.manufactured_date') }}</label>
                            <input type="date" class="form-control @error('manufactured_date') !border-red-500 @enderror" wire:model="manufactured_date">
                            @error('manufactured_date') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label>{{ __('batches.expiry_date') }}</label>
                            <input type="date" class="form-control @error('expiry_date') !border-red-500 @enderror" wire:model="expiry_date">
                            @error('expiry_date') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <div>
                                <label>{{ __('batches.note') }}</label>
                                <textarea class="form-control" rows="3" wire:model="note"></textarea>
                            </div>
                        </div>
                    </div>

                    <x-slot:footer>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> {{ $batchId ? __('batches.update_batch') : __('batches.create_batch') }}
                        </button>
                    </x-slot:footer>
            </x-ui.card>
        </form>
    </div>
</div>

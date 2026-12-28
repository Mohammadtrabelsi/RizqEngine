{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form wire:submit="save">
            <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :title="__('app.general_information')">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label>{{ __('warehouses.name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') !border-red-500 @enderror" wire:model="name">
                        @error('name') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('warehouses.code') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('code') !border-red-500 @enderror" wire:model="code">
                        @error('code') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('warehouses.phone') }}</label>
                        <input type="text" class="form-control @error('phone') !border-red-500 @enderror" wire:model="phone">
                        @error('phone') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('warehouses.city') }}</label>
                        <input type="text" class="form-control @error('city') !border-red-500 @enderror" wire:model="city">
                        @error('city') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <div>
                            <label>{{ __('warehouses.address') }}</label>
                            <textarea class="form-control @error('address') !border-red-500 @enderror" rows="2" wire:model="address"></textarea>
                            @error('address') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_default" wire:model="is_default">
                            <label class="form-check-label" for="is_default">{{ __('warehouses.set_as_default') }}</label>
                        </div>
                    </div>
                    <div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" wire:model="is_active">
                            <label class="form-check-label" for="is_active">{{ __('warehouses.active') }}</label>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div>
                            <label>{{ __('warehouses.note') }}</label>
                            <textarea class="form-control @error('note') !border-red-500 @enderror" rows="3" wire:model="note"></textarea>
                            @error('note') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> {{ $warehouseId ? __('warehouses.update_warehouse') : __('warehouses.create_warehouse') }}
                    </button>
                </x-slot:footer>
            </x-ui.card>
        </form>
    </div>
</div>

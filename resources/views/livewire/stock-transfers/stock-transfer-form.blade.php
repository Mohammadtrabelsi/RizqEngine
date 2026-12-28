{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form wire:submit="save">
            <x-ui.card class="mb-4 [&_h2]:!m-0 [&_h2]:!text-base" :title="__('app.general_information')">
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label>{{ __('warehouses.from') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('from_warehouse_id') !border-red-500 @enderror" wire:model="from_warehouse_id">
                            <option value="">{{ __('warehouses.select_warehouse') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                            @endforeach
                        </select>
                        @error('from_warehouse_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('warehouses.to') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('to_warehouse_id') !border-red-500 @enderror" wire:model="to_warehouse_id">
                            <option value="">{{ __('warehouses.select_warehouse') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }} ({{ $warehouse->code }})</option>
                            @endforeach
                        </select>
                        @error('to_warehouse_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('warehouses.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') !border-red-500 @enderror" wire:model="date">
                        @error('date') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card class="mb-4 [&_h2]:!m-0 [&_h2]:!text-base" :title="__('warehouses.products')">
                @error('lines') <div class="mb-4 rounded-control bg-tone-danger-soft px-5 py-3 text-tone-danger">{{ $message }}</div> @enderror
                <div class="mb-3 block w-full overflow-x-auto">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th text-start" style="width:65%" role="columnheader">{{ __('warehouses.product') }}</div>
                                <div class="dl-th text-start" style="width:25%" role="columnheader">{{ __('warehouses.quantity') }}</div>
                                <div class="dl-th" role="columnheader"></div>
                            </div>
                        </div>
                        <div class="dl-body divide-y divide-line" role="rowgroup">
                            @foreach($lines as $index => $line)
                                <div class="dl-row" wire:key="line-{{ $index }}" role="row">
                                    <div class="dl-td" data-label="{{ __('warehouses.product') }}" role="cell">
                                        <select class="form-control @error('lines.'.$index.'.product_id') !border-red-500 @enderror" wire:model="lines.{{ $index }}.product_id">
                                            <option value="">{{ __('warehouses.select_product') }}</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }} — {{ $product->product_code }}</option>
                                            @endforeach
                                        </select>
                                        @error('lines.'.$index.'.product_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="dl-td" data-label="{{ __('warehouses.quantity') }}" role="cell">
                                        <input type="number" min="1" class="form-control @error('lines.'.$index.'.quantity') !border-red-500 @enderror" wire:model="lines.{{ $index }}.quantity">
                                        @error('lines.'.$index.'.quantity') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="dl-td text-end" role="cell">
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="removeLine({{ $index }})"><i class="bi bi-x"></i></button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline btn-sm" wire:click="addLine">
                    {{ __('warehouses.add_line') }} <i class="bi bi-plus"></i>
                </button>
            </x-ui.card>

            <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :title="__('warehouses.note')">
                <div>
                    <textarea class="form-control" rows="2" aria-label="{{ __('warehouses.note') }}" wire:model="note"></textarea>
                </div>

                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> {{ __('warehouses.create_transfer') }}
                    </button>
                </x-slot:footer>
            </x-ui.card>
        </form>
    </div>
</div>

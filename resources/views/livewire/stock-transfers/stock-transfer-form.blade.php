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
                    <table class="w-full border-collapse text-sm text-ink [&_td]:py-2 [&_td]:pe-3 [&_th]:py-2 [&_th]:pe-3 align-top">
                        <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                            <tr>
                                <th class="text-start" style="width:65%">{{ __('warehouses.product') }}</th>
                                <th class="text-start" style="width:25%">{{ __('warehouses.quantity') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach($lines as $index => $line)
                                <tr wire:key="line-{{ $index }}">
                                    <td>
                                        <select class="form-control @error('lines.'.$index.'.product_id') !border-red-500 @enderror" wire:model="lines.{{ $index }}.product_id">
                                            <option value="">{{ __('warehouses.select_product') }}</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->product_name }} — {{ $product->product_code }}</option>
                                            @endforeach
                                        </select>
                                        @error('lines.'.$index.'.product_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                                    </td>
                                    <td>
                                        <input type="number" min="1" class="form-control @error('lines.'.$index.'.quantity') !border-red-500 @enderror" wire:model="lines.{{ $index }}.quantity">
                                        @error('lines.'.$index.'.quantity') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="removeLine({{ $index }})"><i class="bi bi-x"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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

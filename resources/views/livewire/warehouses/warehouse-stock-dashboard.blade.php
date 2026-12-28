{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="mb-4 flex flex-wrap items-center gap-2">
            <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('app.search') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
            <select wire:model.live="warehouseId" class="form-select !w-full sm:!w-64" aria-label="{{ __('warehouses.warehouse') }}">
                <option value="0">{{ __('warehouses.all_warehouses') }}</option>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}{{ $warehouse->is_default ? ' ('.__('warehouses.default').')' : '' }}</option>
                @endforeach
            </select>
            @can('access_stock_exits')
                <a href="{{ route('stock-exits.index') }}" class="btn btn-outline">
                    <i class="bi bi-box-arrow-up"></i> {{ __('stockexit.stock_exits') }}
                </a>
            @endcan
        </div>

        {{-- Per-warehouse on-hand totals --}}
        <div class="mb-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($warehouses as $warehouse)
                <div wire:key="wtotal-{{ $warehouse->id }}">
                    <x-kpi-card :label="$warehouse->name" :value="number_format((int) ($totalsByWarehouse[$warehouse->id] ?? 0))"
                                :chip="$warehouse->is_default ? __('warehouses.default') : null"
                                :footer="__('warehouses.units_on_hand')" />
                </div>
            @endforeach
        </div>

        {{-- Detailed stock table --}}
        <x-ui.card class="mb-4 [&_h2]:!m-0 [&_h2]:!text-base" :padding="false" :title="__('warehouses.stock_state')">
            <div class="block w-full overflow-x-auto">
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('warehouses.warehouse') }}</th>
                            <th class="text-start">{{ __('warehouses.product') }}</th>
                            <th class="text-start">{{ __('warehouses.code') }}</th>
                            <th class="text-end">{{ __('warehouses.quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($rows as $row)
                            <tr class="hover:bg-surface-2" wire:key="row-{{ $row->warehouse_id }}-{{ $row->product_id }}">
                                <td>{{ $row->warehouse_name }}</td>
                                <td class="font-medium">{{ $row->product_name }}</td>
                                <td class="font-mono text-muted whitespace-nowrap">{{ $row->product_code }}</td>
                                <td class="text-end font-mono">
                                    <x-ui.tone-badge :tone="$row->quantity <= $row->product_stock_alert ? 'warning' : 'success'">{{ number_format((int) $row->quantity) }}</x-ui.tone-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="!py-12 text-center text-muted">
                                    <i class="bi bi-box-seam block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('warehouses.no_stock') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{-- Outstanding Bons de Sortie --}}
        <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :padding="false" :title="__('warehouses.outstanding_exits')">
            <div class="block w-full overflow-x-auto">
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('stockexit.reference') }}</th>
                            <th class="text-start">{{ __('stockexit.kind') }}</th>
                            <th class="text-start">{{ __('warehouses.customer') }}</th>
                            <th class="text-end">{{ __('warehouses.outstanding_qty') }}</th>
                            <th class="text-end"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($outstandingExits as $exit)
                            <tr class="hover:bg-surface-2" wire:key="exit-{{ $exit->id }}">
                                <td class="font-mono font-semibold whitespace-nowrap">{{ $exit->reference }}</td>
                                <td>{{ __('stockexit.kind_'.$exit->kind) }}</td>
                                <td class="font-medium">{{ $exit->customer->customer_name ?? '—' }}</td>
                                <td class="text-end font-mono font-semibold">{{ number_format((int) $exit->outstanding_quantity) }}</td>
                                <td class="text-end">
                                    @can('access_stock_exits')
                                        <a href="{{ route('stock-exits.show', $exit) }}" class="btn btn-sm btn-outline"><i class="bi bi-eye"></i></a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="!py-12 text-center text-muted">
                                    <i class="bi bi-truck block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('warehouses.no_outstanding_exits') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>

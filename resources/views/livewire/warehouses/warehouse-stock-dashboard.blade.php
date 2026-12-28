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
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('warehouses.warehouse') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('warehouses.product') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('warehouses.code') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('warehouses.quantity') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($rows as $row)
                            <div class="dl-row hover:bg-surface-2" wire:key="row-{{ $row->warehouse_id }}-{{ $row->product_id }}" role="row">
                                <div class="dl-td" data-label="{{ __('warehouses.warehouse') }}" role="cell">{{ $row->warehouse_name }}</div>
                                <div class="dl-td font-medium" data-label="{{ __('warehouses.product') }}" role="cell">{{ $row->product_name }}</div>
                                <div class="dl-td font-mono text-muted whitespace-nowrap" data-label="{{ __('warehouses.code') }}" role="cell">{{ $row->product_code }}</div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('warehouses.quantity') }}" role="cell">
                                    <x-ui.tone-badge :tone="$row->quantity <= $row->product_stock_alert ? 'warning' : 'success'">{{ number_format((int) $row->quantity) }}</x-ui.tone-badge>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-box-seam block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('warehouses.no_stock') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        {{-- Outstanding Bons de Sortie --}}
        <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :padding="false" :title="__('warehouses.outstanding_exits')">
            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('stockexit.reference') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('stockexit.kind') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('warehouses.customer') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('warehouses.outstanding_qty') }}</div>
                            <div class="dl-th text-end" role="columnheader"></div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($outstandingExits as $exit)
                            <div class="dl-row hover:bg-surface-2" wire:key="exit-{{ $exit->id }}" role="row">
                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('stockexit.reference') }}" role="cell">{{ $exit->reference }}</div>
                                <div class="dl-td" data-label="{{ __('stockexit.kind') }}" role="cell">{{ __('stockexit.kind_'.$exit->kind) }}</div>
                                <div class="dl-td font-medium" data-label="{{ __('warehouses.customer') }}" role="cell">{{ $exit->customer->customer_name ?? '—' }}</div>
                                <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('warehouses.outstanding_qty') }}" role="cell">{{ number_format((int) $exit->outstanding_quantity) }}</div>
                                <div class="dl-td text-end" role="cell">
                                    @can('access_stock_exits')
                                        <a href="{{ route('stock-exits.show', $exit) }}" class="btn btn-sm btn-outline"><i class="bi bi-eye"></i></a>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-truck block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('warehouses.no_outstanding_exits') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>

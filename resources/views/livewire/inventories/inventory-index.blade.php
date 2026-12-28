{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <x-ui.card :padding="false">
            <x-slot:header>
                <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('inventories.reference') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                @can('create_inventories')
                    <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('inventories.new') }}
                    </a>
                @endcan
            </x-slot:header>

            <div class="card-filters grid items-end gap-3 border-b border-line px-5 py-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="form-label" for="filter-status">{{ __('inventories.status') }}</label>
                    <select id="filter-status" wire:model.live="status" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach(\App\Enums\InventoryStatus::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="filter-warehouseId">{{ __('inventories.warehouse') }}</label>
                    <select id="filter-warehouseId" wire:model.live="warehouseId" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="filter-dateFrom">{{ __('reports.start_date') }}</label>
                    <input id="filter-dateFrom" type="date" wire:model.live="dateFrom" class="form-control">
                </div>
                <div>
                    <label class="form-label" for="filter-dateTo">{{ __('reports.end_date') }}</label>
                    <input id="filter-dateTo" type="date" wire:model.live="dateTo" class="form-control">
                </div>
                <button type="button" wire:click="resetFilters" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                </button>
            </div>

            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.reference') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.date') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.warehouse') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.category') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('inventories.counted') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.status') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($inventories as $inventory)
                            <div class="dl-row hover:bg-surface-2" wire:key="inventory-{{ $inventory->id }}" role="row">
                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('inventories.reference') }}" role="cell"><a href="{{ route('inventories.show', $inventory) }}">{{ $inventory->reference }}</a></div>
                                <div class="dl-td whitespace-nowrap text-muted" data-label="{{ __('inventories.date') }}" role="cell">{{ $inventory->date->format('Y-m-d') }}</div>
                                <div class="dl-td font-medium" data-label="{{ __('inventories.warehouse') }}" role="cell">{{ $inventory->warehouse?->name ?? __('inventories.all_stock') }}</div>
                                <div class="dl-td" data-label="{{ __('inventories.category') }}" role="cell">{{ $inventory->category?->category_name ?? __('app.all') }}</div>
                                <div class="dl-td text-end font-mono whitespace-nowrap" data-label="{{ __('inventories.counted') }}" role="cell">{{ $inventory->counted_lines_count }} / {{ $inventory->lines_count }}</div>
                                <div class="dl-td" data-label="{{ __('inventories.status') }}" role="cell"><x-ui.tone-badge :tone="$inventory->status->color()">{{ $inventory->status->label() }}</x-ui.tone-badge></div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-clipboard-data block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('inventories.none_found') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $inventories->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

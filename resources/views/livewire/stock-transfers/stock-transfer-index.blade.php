{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <x-ui.card :padding="false">
            <x-slot:header>
                <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('app.search') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                @can('create_stock_transfers')
                    <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('warehouses.add_transfer') }}
                    </a>
                @endcan
            </x-slot:header>

            <div class="card-filters grid items-end gap-3 border-b border-line px-5 py-4 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="form-label" for="filter-status">{{ __('warehouses.status') }}</label>
                    <select id="filter-status" wire:model.live="status" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach(\App\Enums\TransferStatus::cases() as $case)
                            <option value="{{ $case->value }}">{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="filter-warehouseId">{{ __('warehouses.warehouse') }}</label>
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
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('warehouses.reference') }}</th>
                            <th class="text-start">{{ __('warehouses.date') }}</th>
                            <th class="text-start">{{ __('warehouses.from') }}</th>
                            <th class="text-start">{{ __('warehouses.to') }}</th>
                            <th class="text-end">{{ __('warehouses.lines') }}</th>
                            <th class="text-start">{{ __('warehouses.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($transfers as $transfer)
                            <tr class="hover:bg-surface-2" wire:key="transfer-{{ $transfer->id }}">
                                <td class="font-mono font-semibold whitespace-nowrap">{{ $transfer->reference }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $transfer->date?->format('Y-m-d') }}</td>
                                <td class="font-medium">{{ $transfer->fromWarehouse?->name }}</td>
                                <td class="font-medium">{{ $transfer->toWarehouse?->name }}</td>
                                <td class="text-end font-mono">{{ $transfer->lines->count() }}</td>
                                <td><x-ui.tone-badge :tone="$transfer->status->color()">{{ $transfer->status->label() }}</x-ui.tone-badge></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!py-12 text-center text-muted">
                                    <i class="bi bi-arrow-left-right block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('warehouses.no_transfers_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $transfers->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

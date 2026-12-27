{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
            @can('create_inventories')
                <a href="{{ route('inventories.create') }}" class="btn btn-primary">
                    {{ __('inventories.new') }} <i class="bi bi-plus"></i>
                </a>
            @endcan
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                <h5 class="mb-0"><i class="bi bi-funnel text-primary"></i> {{ __('app.filters') }}</h5>
            </div>
            <div class="flex-auto p-2">
                <div class="row align-items-end">
                    <div class="col-12 mb-3">
                        <label class="form-label small text-muted mb-1">{{ __('app.search') }}</label>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('inventories.reference') }}">
                    </div>
                    <div class="col-12 col-lg-3 mb-3">
                        <label class="form-label small text-muted mb-1">{{ __('inventories.status') }}</label>
                        <select wire:model.live="status" class="form-select">
                            <option value="">{{ __('app.all') }}</option>
                            @foreach(\App\Enums\InventoryStatus::cases() as $case)
                                <option value="{{ $case->value }}">{{ $case->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-3 mb-3">
                        <label class="form-label small text-muted mb-1">{{ __('inventories.warehouse') }}</label>
                        <select wire:model.live="warehouseId" class="form-select">
                            <option value="">{{ __('app.all') }}</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-2 mb-3">
                        <label class="form-label small text-muted mb-1">{{ __('reports.start_date') }}</label>
                        <input type="date" wire:model.live="dateFrom" class="form-control">
                    </div>
                    <div class="col-12 col-lg-2 mb-3">
                        <label class="form-label small text-muted mb-1">{{ __('reports.end_date') }}</label>
                        <input type="date" wire:model.live="dateTo" class="form-control">
                    </div>
                    <div class="col-12 col-lg-2 mb-3">
                        <button type="button" wire:click="resetFilters" class="btn btn-secondary w-100">
                            <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="flex-auto p-2 block w-full overflow-x-auto">
                <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 [&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('inventories.reference') }}</th>
                            <th>{{ __('inventories.date') }}</th>
                            <th>{{ __('inventories.warehouse') }}</th>
                            <th>{{ __('inventories.category') }}</th>
                            <th class="text-end">{{ __('inventories.counted') }}</th>
                            <th>{{ __('inventories.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventories as $inventory)
                            <tr wire:key="inventory-{{ $inventory->id }}">
                                <td><a href="{{ route('inventories.show', $inventory) }}">{{ $inventory->reference }}</a></td>
                                <td>{{ $inventory->date->format('Y-m-d') }}</td>
                                <td>{{ $inventory->warehouse?->name ?? __('inventories.all_stock') }}</td>
                                <td>{{ $inventory->category?->category_name ?? __('app.all') }}</td>
                                <td class="text-end">{{ $inventory->counted_lines_count }} / {{ $inventory->lines_count }}</td>
                                <td><span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none whitespace-nowrap bg-{{ $inventory->status->color() }}">{{ $inventory->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">{{ __('inventories.none_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">{{ $inventories->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

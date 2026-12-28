{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <x-ui.card class="mb-4" :padding="false">
            <x-slot:header>
                <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('app.search') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                @can('create_warehouses')
                    <a href="{{ route('warehouses.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('warehouses.add_warehouse') }}
                    </a>
                @endcan
            </x-slot:header>

            <div class="card-filters grid items-end gap-3 px-5 py-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="form-label" for="filter-status">{{ __('warehouses.status') }}</label>
                    <select id="filter-status" wire:model.live="status" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        <option value="active">{{ __('warehouses.active') }}</option>
                        <option value="inactive">{{ __('warehouses.inactive') }}</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="filter-city">{{ __('warehouses.city') }}</label>
                    <select id="filter-city" wire:model.live="city" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach($cities as $cityOption)
                            <option value="{{ $cityOption }}">{{ $cityOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div><button type="button" wire:click="resetFilters" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                </button></div>
            </div>
        </x-ui.card>

        <x-ui.view-toggle />
        <div class="data-grid grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse($warehouses as $warehouse)
                <x-ui.card class="flex h-full flex-col [&>div]:flex-1 [&_h2]:!m-0 [&_h2]:!text-base" wire:key="warehouse-{{ $warehouse->id }}">
                    <x-slot:header>
                        <h2 class="truncate text-ink">{{ $warehouse->name }}</h2>
                        @if($warehouse->is_default)
                            <x-ui.tone-badge tone="brand">{{ __('warehouses.default') }}</x-ui.tone-badge>
                        @endif
                    </x-slot:header>

                    <dl class="m-0 flex flex-col gap-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="font-normal text-muted">{{ __('warehouses.code') }}</dt>
                            <dd class="m-0 font-mono font-semibold">{{ $warehouse->code }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="font-normal text-muted">{{ __('warehouses.city') }}</dt>
                            <dd class="m-0 font-semibold">{{ $warehouse->city ?: '—' }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="font-normal text-muted">{{ __('warehouses.locations') }}</dt>
                            <dd class="m-0 font-mono font-semibold">{{ $warehouse->locations_count }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="font-normal text-muted">{{ __('warehouses.status') }}</dt>
                            <dd class="m-0"><x-ui.tone-badge :tone="$warehouse->is_active ? 'success' : 'neutral'">{{ $warehouse->is_active ? __('warehouses.active') : __('warehouses.inactive') }}</x-ui.tone-badge></dd>
                        </div>
                    </dl>

                    <x-slot:footer>
                        @can('edit_warehouses')
                            <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-outline btn-sm flex-1" aria-label="{{ __('warehouses.edit_warehouse') }}"><i class="bi bi-pencil"></i></a>
                        @endcan
                        @can('delete_warehouses')
                            <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $warehouse->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                        @endcan
                    </x-slot:footer>
                </x-ui.card>
            @empty
                <x-ui.card class="col-span-full">
                    <div class="py-6 text-center text-muted">
                        <i class="bi bi-building block text-3xl mb-2" aria-hidden="true"></i>
                        {{ __('warehouses.no_warehouses_found') }}
                    </div>
                </x-ui.card>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-3">{{ $warehouses->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

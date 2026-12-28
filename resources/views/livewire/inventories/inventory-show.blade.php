{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        @if (Livewire::isLivewireRequest() && session('success'))
            <div class="mb-4 rounded-control bg-tone-success-soft px-5 py-3 text-tone-success">{{ session('success') }}</div>
        @endif
        @error('inventory') <div class="mb-4 rounded-control bg-tone-danger-soft px-5 py-3 text-tone-danger">{{ $message }}</div> @enderror

        <div class="mb-4 grid gap-4 sm:grid-cols-3">
            <x-kpi-card :label="__('inventories.counted')" :value="$counted.' / '.$total" />
            <x-kpi-card :label="__('inventories.difference')" :value="$differences" />
            <x-kpi-card :label="__('inventories.date')" :value="$inventory->date->format('Y-m-d')" />
        </div>

        <x-ui.card class="mb-4 [&_h2]:!m-0 [&_h2]:!text-base">
            <x-slot:header>
                <div class="flex items-center gap-2">
                    <h2 class="font-mono text-ink">{{ $inventory->reference }}</h2>
                    <x-ui.tone-badge :tone="$inventory->status->color()">{{ $inventory->status->label() }}</x-ui.tone-badge>
                </div>
                @if ($inventory->isDraft())
                    @can('validate_inventories')
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-outline-danger" wire:click="cancel" wire:confirm="{{ __('inventories.confirm_cancel') }}">
                                {{ __('inventories.cancel') }}
                            </button>
                            <button type="button" class="btn btn-primary" wire:click="validateInventory" wire:loading.attr="disabled"
                                    wire:confirm="{{ __('inventories.confirm_validate') }}">
                                <i class="bi bi-check-lg"></i> {{ __('inventories.validate') }}
                            </button>
                        </div>
                    @endcan
                @endif
            </x-slot:header>

            <div class="text-sm font-semibold">
                {{ $inventory->warehouse?->name ?? __('inventories.all_stock') }}
                · {{ $inventory->category?->category_name ?? __('inventories.all_categories') }}
            </div>
            <div class="mt-1 text-sm text-muted">{{ __('inventories.summary', ['counted' => $counted, 'total' => $total, 'differences' => $differences]) }}</div>
            @if ($inventory->note)<div class="mt-1 text-sm text-muted">{{ $inventory->note }}</div>@endif
        </x-ui.card>

        <x-ui.card :padding="false">
            <x-slot:header>
                <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('inventories.search_product') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                <select class="form-select !w-full sm:!w-56" wire:model.live="filter" aria-label="{{ __('inventories.filter_all') }}">
                    <option value="">{{ __('inventories.filter_all') }}</option>
                    <option value="uncounted">{{ __('inventories.filter_uncounted') }}</option>
                    <option value="differences">{{ __('inventories.filter_differences') }}</option>
                </select>
            </x-slot:header>

            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('inventories.product') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('inventories.expected') }}</div>
                            <div class="dl-th text-start w-48" role="columnheader">{{ __('inventories.counted_quantity') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('inventories.difference') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($lines as $line)
                            <div class="dl-row hover:bg-surface-2" wire:key="line-{{ $line->id }}" role="row">
                                <div class="dl-td font-medium" data-label="{{ __('inventories.product') }}" role="cell">{{ $line->product->product_name }} <span class="font-mono text-xs text-muted">{{ $line->product->product_code }}</span></div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('inventories.expected') }}" role="cell">{{ $line->expected_quantity }}</div>
                                <div class="dl-td font-mono" data-label="{{ __('inventories.counted_quantity') }}" role="cell">
                                    @if ($inventory->isDraft() && auth()->user()->can('create_inventories'))
                                        <input type="number" min="0" step="1" inputmode="numeric" class="form-control font-mono" value="{{ $line->counted_quantity }}"
                                               aria-label="{{ __('inventories.counted_quantity') }} — {{ $line->product->product_name }}"
                                               wire:change="count({{ $line->id }}, $event.target.value)">
                                        @error('line.'.$line->id) <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                                    @else
                                        {{ $line->counted_quantity ?? '—' }}
                                    @endif
                                </div>
                                <div class="dl-td" @class(['text-end font-mono font-semibold', 'text-tone-danger' => $line->difference() < 0, 'text-tone-success' => $line->difference() > 0]) data-label="{{ __('inventories.difference') }}" role="cell">
                                    {{ $line->difference() === null ? '—' : ($line->difference() > 0 ? '+' : '').$line->difference() }}
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-clipboard-data block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('inventories.no_lines') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $lines->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

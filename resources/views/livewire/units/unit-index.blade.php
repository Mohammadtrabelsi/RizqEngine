{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$units">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <a href="{{ route('units.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> {{ __('units.add_unit') }}
                </a>
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('units.name') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('units.short_name') }}</div>
                            <div class="dl-th text-center" role="columnheader">{{ __('units.operator') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('units.operation_value') }}</div>
                            <div class="dl-th text-end" role="columnheader"><span class="sr-only">{{ __('app.actions') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($units as $unit)
                            <div class="dl-row" wire:key="unit-{{ $unit->id }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('units.name') }}" role="cell">{{ $unit->name }}</div>
                                <div class="dl-td font-mono text-ink-3" data-label="{{ __('units.short_name') }}" role="cell">{{ $unit->short_name }}</div>
                                <div class="dl-td text-center font-mono" data-label="{{ __('units.operator') }}" role="cell">{{ $unit->operator }}</div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('units.operation_value') }}" role="cell">{{ $unit->operation_value }}</div>
                                <div class="dl-td text-end" role="cell">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('units.edit', $unit) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $unit->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('units.no_units_found') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

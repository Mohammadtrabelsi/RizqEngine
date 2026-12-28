{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$drivers">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                @can('create_drivers')
                    <div class="ms-auto flex flex-wrap items-center gap-2">
                        <a href="{{ route('drivers.import') }}" class="btn btn-outline">
                            <i class="bi bi-upload"></i> {{ __('import.drivers') }}
                        </a>
                        <a href="{{ route('drivers.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> {{ __('drivers.add_driver') }}
                        </a>
                    </div>
                @endcan
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('drivers.name') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('drivers.phone') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('drivers.license_number') }}</div>
                            <div class="dl-th text-end" role="columnheader"><span class="sr-only">{{ __('app.actions') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($drivers as $driver)
                            <div class="dl-row" wire:key="driver-{{ $driver->id }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('drivers.name') }}" role="cell">{{ $driver->name }}</div>
                                <div class="dl-td font-mono" data-label="{{ __('drivers.phone') }}" role="cell">{{ $driver->phone ?: '—' }}</div>
                                <div class="dl-td font-mono text-ink-3" data-label="{{ __('drivers.license_number') }}" role="cell">{{ $driver->license_number ?: '—' }}</div>
                                <div class="dl-td text-end" role="cell">
                                    <div class="inline-flex gap-2">
                                        @can('edit_drivers')
                                            <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_drivers')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $driver->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('drivers.no_drivers_found') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

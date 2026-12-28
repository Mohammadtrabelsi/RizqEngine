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
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('drivers.name') }}</th>
                            <th scope="col">{{ __('drivers.phone') }}</th>
                            <th scope="col">{{ __('drivers.license_number') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                            <tr wire:key="driver-{{ $driver->id }}">
                                <td class="font-semibold" data-label="{{ __('drivers.name') }}">{{ $driver->name }}</td>
                                <td class="font-mono" data-label="{{ __('drivers.phone') }}">{{ $driver->phone ?: '—' }}</td>
                                <td class="font-mono text-ink-3" data-label="{{ __('drivers.license_number') }}">{{ $driver->license_number ?: '—' }}</td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        @can('edit_drivers')
                                            <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_drivers')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $driver->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="report-empty">{{ __('drivers.no_drivers_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

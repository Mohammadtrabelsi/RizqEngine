{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$vehicles">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <div class="basis-48">
                    <select wire:model.live="brand" class="report-input" aria-label="{{ __('vehicles.brand') }}">
                        <option value="">{{ __('vehicles.brand') }}: {{ __('app.all') }}</option>
                        @foreach($brands as $b)
                            <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($brand !== '')
                    <button type="button" wire:click="resetFilters" class="btn btn-outline">
                        <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                    </button>
                @endif
                @can('create_vehicles')
                    <div class="ms-auto flex flex-wrap items-center gap-2">
                        <a href="{{ route('vehicles.import') }}" class="btn btn-outline">
                            <i class="bi bi-upload"></i> {{ __('import.vehicles') }}
                        </a>
                        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> {{ __('vehicles.add_vehicle') }}
                        </a>
                    </div>
                @endcan
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('vehicles.registration') }}</th>
                            <th scope="col">{{ __('vehicles.brand') }}</th>
                            <th scope="col">{{ __('vehicles.model') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $vehicle)
                            <tr wire:key="vehicle-{{ $vehicle->id }}">
                                <td class="font-mono font-semibold" data-label="{{ __('vehicles.registration') }}">{{ $vehicle->registration }}</td>
                                <td data-label="{{ __('vehicles.brand') }}">{{ $vehicle->brand ?: '—' }}</td>
                                <td data-label="{{ __('vehicles.model') }}">{{ $vehicle->model ?: '—' }}</td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        @can('edit_vehicles')
                                            <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_vehicles')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $vehicle->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="report-empty">{{ __('vehicles.no_vehicles_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

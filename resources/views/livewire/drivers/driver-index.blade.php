{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <div class="min-w-0 flex-1 basis-56 max-w-xl">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
                @can('create_drivers')
                    <a href="{{ route('drivers.create') }}" class="btn btn-primary">
                        {{ __('drivers.add_driver') }} <i class="bi bi-plus"></i>
                    </a>
                    <a href="{{ route('drivers.import') }}" class="btn btn-outline">
                        {{ __('import.drivers') }} <i class="bi bi-upload"></i>
                    </a>
                @endcan
            </div>
        </div>

        <div class="d-flex justify-content-center mb-3">{{ $drivers->links('pagination::bootstrap-5') }}</div>
        <div class="row">
            @forelse($drivers as $driver)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4" wire:key="driver-{{ $driver->id }}">
                    <div class="card h-100">
                        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                            <h5 class="mb-0">{{ $driver->name }}</h5>
                        </div>
                        <div class="flex-auto p-2">
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('drivers.phone') }}</span><span>{{ $driver->phone ?: '—' }}</span></li>
                                <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('drivers.license_number') }}</span><span>{{ $driver->license_number ?: '—' }}</span></li>
                            </ul>
                        </div>
                        <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 text-center">
                            <div class="flex w-full gap-2">
                                @can('edit_drivers')
                                    <a href="{{ route('drivers.edit', $driver) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-pencil"></i></a>
                                @endcan
                                @can('delete_drivers')
                                    <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $driver->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('drivers.no_drivers_found') }}</div></div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $drivers->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

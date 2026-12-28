<div>
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <div class="min-w-0 flex-1 basis-56 max-w-xl">
            <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
        </div>
        <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                {{ __('roles.add_role') }} <i class="bi bi-plus"></i>
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-center mb-3">{{ $roles->links('pagination::bootstrap-5') }}</div>
    <x-ui.view-toggle />
    <div class="data-grid row">
        @forelse($roles as $role)
            <div class="col-xl-4 col-lg-6 mb-4" wire:key="role-{{ $role->id }}">
                <div class="card h-100">
                    <div class="border-b border-hairline px-5 py-4 font-display font-bold text-ink rounded-t-card d-flex justify-content-between align-items-center">
                        <span class="fw-bold">{{ $role->name }}</span>
                        <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-surface-2 text-muted">#{{ $role->id }}</span>
                    </div>
                    <div class="flex-auto p-2">
                        <p class="fw-bold mb-2">{{ __('roles.permissions') }}</p>
                        <div class="mb-3">
                            @include('user.roles.partials.permissions', ['data' => $role])
                        </div>
                    </div>
                    <div class="px-4 py-3 bg-canvas border-t border-hairline text-center">
                        <div class="flex w-full gap-2">
                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $role->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('roles.no_roles_found') }}</div></div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $roles->links('pagination::bootstrap-5') }}
    </div>
</div>

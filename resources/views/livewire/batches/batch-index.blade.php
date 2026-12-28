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
                @can('create_batches')
                    <a href="{{ route('batches.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('batches.add_batch') }}
                    </a>
                @endcan
            </x-slot:header>

            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.batch_number') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.product') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('batches.quantity') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.manufactured_date') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.expiry_date') }}</div>
                            <div class="dl-th text-end" role="columnheader"></div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($batches as $batch)
                            <div wire:key="batch-{{ $batch->id }}" class="dl-row {{ $batch->is_expired ? 'bg-tone-danger-soft' : 'hover:bg-surface-2' }}" role="row">
                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('batches.batch_number') }}" role="cell">{{ $batch->batch_number }}</div>
                                <div class="dl-td font-medium" data-label="{{ __('batches.product') }}" role="cell">{{ $batch->product?->product_name }} <span class="font-mono text-xs text-muted">{{ $batch->product?->product_code }}</span></div>
                                <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('batches.quantity') }}" role="cell">{{ $batch->quantity }}</div>
                                <div class="dl-td whitespace-nowrap text-muted" data-label="{{ __('batches.manufactured_date') }}" role="cell">{{ $batch->manufactured_date?->format('Y-m-d') ?: '—' }}</div>
                                <div class="dl-td whitespace-nowrap" data-label="{{ __('batches.expiry_date') }}" role="cell">
                                    {{ $batch->expiry_date?->format('Y-m-d') ?: '—' }}
                                    @if($batch->is_expired)
                                        <x-ui.tone-badge tone="danger" class="!bg-surface">{{ __('batches.expired') }}</x-ui.tone-badge>
                                    @endif
                                </div>
                                <div class="dl-td text-end whitespace-nowrap" role="cell">
                                    <div class="btn-group">
                                        @can('edit_batches')
                                            <a href="{{ route('batches.edit', $batch) }}" class="btn btn-outline btn-sm" aria-label="{{ __('batches.edit_batch') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_batches')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $batch->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-box-seam block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('batches.no_batches_found') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $batches->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

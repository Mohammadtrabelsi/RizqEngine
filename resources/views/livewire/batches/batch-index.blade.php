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
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('batches.batch_number') }}</th>
                            <th class="text-start">{{ __('batches.product') }}</th>
                            <th class="text-end">{{ __('batches.quantity') }}</th>
                            <th class="text-start">{{ __('batches.manufactured_date') }}</th>
                            <th class="text-start">{{ __('batches.expiry_date') }}</th>
                            <th class="text-end"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($batches as $batch)
                            <tr wire:key="batch-{{ $batch->id }}" class="{{ $batch->is_expired ? 'bg-tone-danger-soft' : 'hover:bg-surface-2' }}">
                                <td class="font-mono font-semibold whitespace-nowrap">{{ $batch->batch_number }}</td>
                                <td class="font-medium">{{ $batch->product?->product_name }} <span class="font-mono text-xs text-muted">{{ $batch->product?->product_code }}</span></td>
                                <td class="text-end font-mono font-semibold">{{ $batch->quantity }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $batch->manufactured_date?->format('Y-m-d') ?: '—' }}</td>
                                <td class="whitespace-nowrap">
                                    {{ $batch->expiry_date?->format('Y-m-d') ?: '—' }}
                                    @if($batch->is_expired)
                                        <x-ui.tone-badge tone="danger" class="!bg-surface">{{ __('batches.expired') }}</x-ui.tone-badge>
                                    @endif
                                </td>
                                <td class="text-end whitespace-nowrap">
                                    <div class="btn-group">
                                        @can('edit_batches')
                                            <a href="{{ route('batches.edit', $batch) }}" class="btn btn-outline btn-sm" aria-label="{{ __('batches.edit_batch') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_batches')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $batch->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!py-12 text-center text-muted">
                                    <i class="bi bi-box-seam block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('batches.no_batches_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $batches->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

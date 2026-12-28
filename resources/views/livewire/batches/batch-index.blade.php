{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <div class="min-w-0 flex-1 basis-56 max-w-xl">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
                @can('create_batches')
                    <a href="{{ route('batches.create') }}" class="btn btn-primary">
                        {{ __('batches.add_batch') }} <i class="bi bi-plus"></i>
                    </a>
                @endcan
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="flex-auto p-2 block w-full overflow-x-auto">
                <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('batches.batch_number') }}</th>
                            <th>{{ __('batches.product') }}</th>
                            <th class="text-end">{{ __('batches.quantity') }}</th>
                            <th>{{ __('batches.manufactured_date') }}</th>
                            <th>{{ __('batches.expiry_date') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($batches as $batch)
                            <tr wire:key="batch-{{ $batch->id }}" class="{{ $batch->is_expired ? 'table-danger' : '' }}">
                                <td>{{ $batch->batch_number }}</td>
                                <td>{{ $batch->product?->product_name }} <small class="text-muted">{{ $batch->product?->product_code }}</small></td>
                                <td class="text-end">{{ $batch->quantity }}</td>
                                <td>{{ $batch->manufactured_date?->format('Y-m-d') ?: '—' }}</td>
                                <td>
                                    {{ $batch->expiry_date?->format('Y-m-d') ?: '—' }}
                                    @if($batch->is_expired)
                                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-danger">{{ __('batches.expired') }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        @can('edit_batches')
                                            <a href="{{ route('batches.edit', $batch) }}" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_batches')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $batch->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">{{ __('batches.no_batches_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">{{ $batches->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

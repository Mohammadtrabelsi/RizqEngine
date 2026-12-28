{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <div class="min-w-0 flex-1 basis-56 max-w-xl">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
                <a href="{{ route('taxes.create') }}" class="btn btn-primary">
                    {{ __('taxes.add_tax') }} <i class="bi bi-plus"></i>
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-center mb-3">{{ $taxes->links('pagination::bootstrap-5') }}</div>
        <div class="row">
            @forelse($taxes as $tax)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4" wire:key="tax-{{ $tax->id }}">
                    <div class="card h-100">
                        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                            <h5 class="mb-0">{{ $tax->name }}</h5>
                        </div>
                        <div class="flex-auto p-2">
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span>{{ $tax->type === 'fixed' ? __('taxes.amount') : __('taxes.rate') }}</span>
                                    <span>{{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('taxes.apply_to') }}</span><span>{{ __('taxes.apply_to_'.$tax->apply_to) }}</span></li>
                                <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('taxes.order') }}</span><span>{{ $tax->order }}</span></li>
                            </ul>
                        </div>
                        <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 text-center">
                            <div class="flex w-full gap-2">
                                <a href="{{ route('taxes.edit', $tax) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $tax->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('taxes.no_taxes_found') }}</div></div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $taxes->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

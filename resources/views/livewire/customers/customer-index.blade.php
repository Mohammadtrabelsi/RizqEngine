{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
<div class="container-fluid">
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
            @can('create_customers')
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    {{ __('customer.add_customer') }} <i class="bi bi-plus"></i>
                </a>
                <a href="{{ route('customers.import') }}" class="btn btn-outline">
                    {{ __('nav.import_customers') }} <i class="bi bi-upload"></i>
                </a>
            @endcan
        </div>
    </div>

    {{-- Filters container --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
            <h5 class="mb-0"><i class="bi bi-funnel text-primary"></i> {{ __('app.filters') }}</h5>
        </div>
        <div class="flex-auto p-2">
            <div class="row align-items-end">
                <div class="col-12 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('app.search') }}</label>
                    <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('customer.city') }}</label>
                    <select wire:model.live="city" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach($cities as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('customer.country') }}</label>
                    <select wire:model.live="country" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        @foreach($countries as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <label class="form-label small text-muted mb-1">{{ __('customer.tax_identification_number') }}</label>
                    <select wire:model.live="hasTaxId" class="form-select">
                        <option value="">{{ __('app.all') }}</option>
                        <option value="yes">{{ __('app.yes') }}</option>
                        <option value="no">{{ __('app.no') }}</option>
                    </select>
                </div>
                <div class="col-12 col-lg-6 mb-3">
                    <button type="button" wire:click="resetFilters" class="btn btn-secondary w-100">
                        <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mb-3">{{ $customers->links('pagination::bootstrap-5') }}</div>
    <x-ui.view-toggle />
    <div class="data-grid row">
        @forelse($customers as $customer)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4" wire:key="customer-{{ $customer->id }}">
                <div class="card h-100">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                        <h5 class="mb-0">{{ $customer->customer_name }}</h5>
                    </div>
                    <div class="position-relative overflow-hidden media-thumb">
                        @if ($customer->image_url)
                            <img src="{{ $customer->image_url }}" class="w-100 h-100 thumb-cover" alt="{{ $customer->customer_name }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center w-100 h-100 text-muted">
                                <i class="bi bi-person-circle thumb-placeholder-icon"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-auto p-2">
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item px-0"><i class="bi bi-envelope"></i> {{ $customer->customer_email }}</li>
                            <li class="list-group-item px-0"><i class="bi bi-telephone"></i> {{ $customer->customer_phone }}</li>
                            @if ($customer->tax_identification_number)
                                <li class="list-group-item px-0"><i class="bi bi-receipt"></i> {{ $customer->tax_identification_number }}</li>
                            @endif
                        </ul>
                        @can('show_customers')
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-sm">
                                <span>{{ __('customer.orders') }}: <strong>{{ $customer->sales_count }}</strong> · {{ format_currency($customer->sales_total_cents / 100) }}</span>
                                @if ($customer->sales_due_cents > 0)
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-red-100 text-red-700">{{ __('customer.total_due') }}: {{ format_currency($customer->sales_due_cents / 100) }}</span>
                                @elseif ($customer->sales_count > 0)
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('customer.payment_completed') }}</span>
                                @endif
                            </div>
                        @endcan
                    </div>
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 text-center">
                        <div class="flex w-full gap-2">
                            @can('edit_customers')
                                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-pencil"></i></a>
                            @endcan
                            @can('show_customers')
                                <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-eye"></i></a>
                            @endcan
                            @can('delete_customers')
                                <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $customer->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('customer.no_customers_found') }}</div></div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
</div>
</div>

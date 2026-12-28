{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$customers">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <div class="ms-auto flex flex-wrap items-center gap-2">
                    @can('create_customers')
                        <a href="{{ route('customers.import') }}" class="btn btn-outline">
                            <i class="bi bi-upload"></i> {{ __('nav.import_customers') }}
                        </a>
                    @endcan
                    @can('create_customers')
                        <a href="{{ route('customers.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> {{ __('customer.add_customer') }}
                        </a>
                    @endcan
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-3">
                <div class="basis-48">
                    <select wire:model.live="city" class="report-input" aria-label="{{ __('customer.city') }}">
                        <option value="">{{ __('customer.city') }}: {{ __('app.all') }}</option>
                        @foreach($cities as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="basis-48">
                    <select wire:model.live="country" class="report-input" aria-label="{{ __('customer.country') }}">
                        <option value="">{{ __('customer.country') }}: {{ __('app.all') }}</option>
                        @foreach($countries as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="basis-96 max-w-full">
                    <select wire:model.live="hasTaxId" class="report-input" aria-label="{{ __('customer.tax_identification_number') }}">
                        <option value="">{{ __('customer.tax_identification_number') }}: {{ __('app.all') }}</option>
                        <option value="yes">{{ __('customer.tax_identification_number') }}: {{ __('app.yes') }}</option>
                        <option value="no">{{ __('customer.tax_identification_number') }}: {{ __('app.no') }}</option>
                    </select>
                </div>
                @if ($search !== '' || $city !== '' || $country !== '' || $hasTaxId !== '')
                    <button type="button" wire:click="resetFilters" class="btn btn-outline">
                        <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                    </button>
                @endif
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('customer.customer_name') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('customer.customer_email') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('customer.customer_phone') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('customer.tax_identification_number') }}</div>
                            @can('show_customers')
                                <div class="dl-th !text-end" role="columnheader">{{ __('customer.orders') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('customer.total_due') }}</div>
                            @endcan
                            <div class="dl-th text-end" role="columnheader"><span class="sr-only">{{ __('app.actions') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($customers as $customer)
                            <div class="dl-row" wire:key="customer-{{ $customer->id }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('customer.customer_name') }}" role="cell">
                                    <div class="flex items-center gap-3">
                                        @if ($customer->image_url)
                                            <img src="{{ $customer->image_url }}" class="size-9 shrink-0 rounded-full border border-hairline object-cover" alt="">
                                        @else
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-light text-accent" aria-hidden="true"><i class="bi bi-person"></i></span>
                                        @endif
                                        <span>{{ $customer->customer_name }}</span>
                                    </div>
                                </div>
                                <div class="dl-td break-all" data-label="{{ __('customer.customer_email') }}" role="cell">{{ $customer->customer_email }}</div>
                                <div class="dl-td font-mono" data-label="{{ __('customer.customer_phone') }}" role="cell">{{ $customer->customer_phone }}</div>
                                <div class="dl-td font-mono text-ink-3" data-label="{{ __('customer.tax_identification_number') }}" role="cell">{{ $customer->tax_identification_number ?: '—' }}</div>
                                @can('show_customers')
                                    <div class="dl-td text-end font-mono" data-label="{{ __('customer.orders') }}" role="cell">
                                        {{ $customer->sales_count }} · {{ format_currency($customer->sales_total_cents / 100) }}
                                    </div>
                                    <div class="dl-td" data-label="{{ __('customer.total_due') }}" role="cell">
                                        @if ($customer->sales_due_cents > 0)
                                            <span class="inline-block rounded-md bg-red-100 px-1.5 py-0.5 font-mono text-xs font-semibold text-red-700">{{ format_currency($customer->sales_due_cents / 100) }}</span>
                                        @elseif ($customer->sales_count > 0)
                                            <span class="inline-block rounded-md bg-emerald-100 px-1.5 py-0.5 text-xs font-semibold text-emerald-700">{{ __('customer.payment_completed') }}</span>
                                        @else
                                            <span class="text-ink-3">—</span>
                                        @endif
                                    </div>
                                @endcan
                                <div class="dl-td text-end" role="cell">
                                    <div class="inline-flex gap-2">
                                        @can('show_customers')
                                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-outline btn-sm" aria-label="{{ __('customer.details') }}"><i class="bi bi-eye"></i></a>
                                        @endcan
                                        @can('edit_customers')
                                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_customers')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $customer->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('customer.no_customers_found') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

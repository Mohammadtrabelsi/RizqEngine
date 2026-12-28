{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$suppliers">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <div class="ms-auto flex flex-wrap items-center gap-2">
                    @can('create_suppliers')
                        <a href="{{ route('suppliers.import') }}" class="btn btn-outline">
                            <i class="bi bi-upload"></i> {{ __('nav.import_suppliers') }}
                        </a>
                    @endcan
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('supplier.create_supplier') }}
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-3">
                <div class="basis-48">
                    <select wire:model.live="city" class="report-input" aria-label="{{ __('supplier.city') }}">
                        <option value="">{{ __('supplier.city') }}: {{ __('app.all') }}</option>
                        @foreach($cities as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="basis-48">
                    <select wire:model.live="country" class="report-input" aria-label="{{ __('supplier.country') }}">
                        <option value="">{{ __('supplier.country') }}: {{ __('app.all') }}</option>
                        @foreach($countries as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="basis-96 max-w-full">
                    <select wire:model.live="hasTaxId" class="report-input" aria-label="{{ __('supplier.tax_identification_number') }}">
                        <option value="">{{ __('supplier.tax_identification_number') }}: {{ __('app.all') }}</option>
                        <option value="yes">{{ __('supplier.tax_identification_number') }}: {{ __('app.yes') }}</option>
                        <option value="no">{{ __('supplier.tax_identification_number') }}: {{ __('app.no') }}</option>
                    </select>
                </div>
                @if ($search !== '' || $city !== '' || $country !== '' || $hasTaxId !== '')
                    <button type="button" wire:click="resetFilters" class="btn btn-outline">
                        <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
                    </button>
                @endif
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('supplier.supplier_name') }}</th>
                            <th scope="col">{{ __('supplier.supplier_email') }}</th>
                            <th scope="col">{{ __('supplier.supplier_phone') }}</th>
                            <th scope="col">{{ __('supplier.tax_identification_number') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($suppliers as $supplier)
                            <tr wire:key="supplier-{{ $supplier->id }}">
                                <td class="font-semibold" data-label="{{ __('supplier.supplier_name') }}">
                                    <div class="flex items-center gap-3">
                                        @if ($supplier->image_url)
                                            <img src="{{ $supplier->image_url }}" class="size-9 shrink-0 rounded-full border border-hairline object-cover" alt="">
                                        @else
                                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-light text-accent" aria-hidden="true"><i class="bi bi-truck"></i></span>
                                        @endif
                                        <span>{{ $supplier->supplier_name }}</span>
                                    </div>
                                </td>
                                <td class="break-all" data-label="{{ __('supplier.supplier_email') }}">{{ $supplier->supplier_email }}</td>
                                <td class="font-mono" data-label="{{ __('supplier.supplier_phone') }}">{{ $supplier->supplier_phone }}</td>
                                <td class="font-mono text-ink-3" data-label="{{ __('supplier.tax_identification_number') }}">{{ $supplier->tax_identification_number ?: '—' }}</td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        @can('show_suppliers')
                                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-outline btn-sm" aria-label="{{ __('supplier.details') }}"><i class="bi bi-eye"></i></a>
                                        @endcan
                                        @can('edit_suppliers')
                                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_suppliers')
                                            <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $supplier->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="report-empty">{{ __('supplier.no_suppliers_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

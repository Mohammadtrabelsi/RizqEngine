{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
<div class="px-5 pb-12 pt-5 lg:px-8">
    {{-- Page-level actions --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h5 class="mb-0">{{ __('customer.price_list') }} — {{ $customer->customer_name }}</h5>
        <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('customer.back_to_details') }}
        </a>
    </div>

    @include('utils.alerts')

    <div class="row">
        {{-- Add a negotiated price --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="card-header">{{ __('customer.add_price') }}</div>
                <div class="flex-auto p-3">
                    <form wire:submit="save">
                        <div class="mb-3">
                            <label for="product_id">{{ __('customer.product') }} <span class="text-danger">*</span></label>
                            <select id="product_id" class="form-control" wire:model="product_id">
                                <option value="">{{ __('customer.select_product') }}</option>
                                @foreach ($available as $product)
                                    <option value="{{ $product->id }}">
                                        {{ translatable_string($product->product_name) }} ({{ $product->product_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price">{{ __('customer.price') }} <span class="text-danger">*</span></label>
                            <input id="price" type="number" min="0" step="1" class="form-control" wire:model="price">
                            @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> {{ __('common.create') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Existing negotiated prices --}}
        <div class="col-lg-8 mb-3">
            <div class="card h-100">
                <div class="card-header">{{ __('customer.negotiated_prices') }}</div>
                <div class="flex-auto p-2">
                    <div class="table-responsive">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('customer.product') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.default_price') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.price') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('customer.actions') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($prices as $line)
                                    <div class="dl-row" wire:key="price-{{ $line->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('customer.product') }}" role="cell">
                                            @if ($line->product)
                                                {{ translatable_string($line->product->product_name) }}
                                                <span class="text-muted small">({{ $line->product->product_code }})</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </div>
                                        <div class="dl-td" data-label="{{ __('customer.default_price') }}" role="cell">{{ $line->product?->product_price }}</div>
                                        <div class="dl-td" data-label="{{ __('customer.price') }}" role="cell">
                                            @if ($editing_id === $line->id)
                                                <div class="d-flex gap-2">
                                                    <input type="number" min="0" step="1" class="form-control form-control-sm" wire:model="editing_price" style="max-width:120px">
                                                    <button class="btn btn-success btn-sm" wire:click="updatePrice({{ $line->id }})">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                    <button class="btn btn-outline-secondary btn-sm" wire:click="cancelEdit">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                                @error('editing_price') <span class="text-danger small">{{ $message }}</span> @enderror
                                            @else
                                                <span class="fw-bold">{{ $line->price }}</span>
                                            @endif
                                        </div>
                                        <div class="dl-td text-end" data-label="{{ __('customer.actions') }}" role="cell">
                                            @if ($editing_id !== $line->id)
                                                <button class="btn btn-sm btn-outline-secondary" wire:click="edit({{ $line->id }})" title="{{ __('customer.edit') }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $line->id }})"
                                                    wire:confirm="{{ __('customer.confirm_delete_price') }}" title="{{ __('customer.delete') }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row">
                                        <div class="dl-td dl-full text-center text-muted py-4" role="cell">{{ __('customer.no_negotiated_prices') }}</div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

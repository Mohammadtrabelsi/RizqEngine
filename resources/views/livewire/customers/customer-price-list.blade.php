{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page class="grid-cols-1">
    {{-- Page-level actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="m-0 font-display !text-xl font-bold">{{ __('customer.price_list') }} — {{ $customer->customer_name }}</h2>
        <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-outline">
            <i class="bi bi-arrow-left"></i> {{ __('customer.back_to_details') }}
        </a>
    </div>

    @include('utils.alerts')

    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-3">
        {{-- Add a negotiated price --}}
        <x-report.panel :title="__('customer.add_price')">
                <div class="px-5 py-4">
                    <form wire:submit="save">
                        <div class="mb-3">
                            <label class="mb-1 block text-sm text-body" for="product_id">{{ __('customer.product') }} <span class="text-danger">*</span></label>
                            <select id="product_id" class="report-input" wire:model="product_id">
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
                            <label class="mb-1 block text-sm text-body" for="price">{{ __('customer.price') }} <span class="text-danger">*</span></label>
                            <input id="price" type="number" min="0" step="1" class="report-input" wire:model="price">
                            @error('price') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> {{ __('common.create') }}
                        </button>
                    </form>
                </div>
        </x-report.panel>

        {{-- Existing negotiated prices --}}
        <x-report.panel :title="__('customer.negotiated_prices')" class="xl:col-span-2">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('customer.product') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.default_price') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.price') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('customer.actions') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($prices as $line)
                                    <div class="dl-row" wire:key="price-{{ $line->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('customer.product') }}" role="cell">
                                            @if ($line->product)
                                                {{ translatable_string($line->product->product_name) }}
                                                <span class="text-ink-3 small">({{ $line->product->product_code }})</span>
                                            @else
                                                <span class="text-ink-3">—</span>
                                            @endif
                                        </div>
                                        <div class="dl-td font-mono" data-label="{{ __('customer.default_price') }}" role="cell">{{ $line->product?->product_price }}</div>
                                        <div class="dl-td font-mono" data-label="{{ __('customer.price') }}" role="cell">
                                            @if ($editing_id === $line->id)
                                                <div class="flex gap-2">
                                                    <input type="number" min="0" step="1" class="report-input" wire:model="editing_price" style="max-width:120px">
                                                    <button class="btn btn-primary btn-sm" wire:click="updatePrice({{ $line->id }})">
                                                        <i class="bi bi-check"></i>
                                                    </button>
                                                    <button class="btn btn-outline btn-sm" wire:click="cancelEdit">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                                @error('editing_price') <span class="text-danger small">{{ $message }}</span> @enderror
                                            @else
                                                <span class="font-semibold">{{ $line->price }}</span>
                                            @endif
                                        </div>
                                        <div class="dl-td text-end" data-label="{{ __('customer.actions') }}" role="cell">
                                            @if ($editing_id !== $line->id)
                                                <button class="btn btn-outline btn-sm" wire:click="edit({{ $line->id }})" title="{{ __('customer.edit') }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            @endif
                                            <button class="btn btn-outline-danger btn-sm" wire:click="delete({{ $line->id }})"
                                                    wire:confirm="{{ __('customer.confirm_delete_price') }}" title="{{ __('customer.delete') }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row">
                                        <div class="dl-td dl-full report-empty" role="cell">{{ __('customer.no_negotiated_prices') }}</div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
        </x-report.panel>
    </div>
    </x-report.page>
</div>

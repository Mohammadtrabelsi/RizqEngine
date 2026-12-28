<div class="grid min-w-0 grid-cols-1 gap-4">
    <div>
        @if (session()->has('message'))
            <div class="mb-4 rounded-card border border-warn-border bg-warn-bg px-5 py-3 text-sm text-warn" role="alert">
                {{ session('message') }}
            </div>
        @endif

        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('general.product') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('general.net-unit-price') }}</div>
                            <div class="dl-th !text-center" role="columnheader">{{ __('general.stock') }}</div>
                            <div class="dl-th !text-center" role="columnheader">{{ __('general.quantity') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('general.discount') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('general.tax') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('general.sub-total') }}</div>
                            <div class="dl-th" role="columnheader"><span class="sr-only">{{ __('general.action') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($cart_items as $cart_item)
                            <div class="dl-row" wire:key="cart-{{ $cart_item->rowId }}" role="row">
                                <div class="dl-td" data-label="{{ __('general.product') }}" role="cell">
                                    <div>
                                        <div class="font-semibold">{{ $cart_item->name }}</div>
                                        <span class="font-mono text-[11px] text-body">{{ $cart_item->options->code }}</span>
                                        @include('livewire.includes.product-cart-modal')
                                    </div>
                                </div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('general.net-unit-price') }}" role="cell">
                                    <span>
                                        <span class="js-price-summary cursor-pointer underline decoration-dotted underline-offset-4" data-toggle="price-detail" role="button" tabindex="0">{{ format_currency($cart_item->price) }}</span>
                                        <div class="js-price-detail min-w-[140px]" hidden>
                                            @include('livewire.includes.product-cart-price')
                                        </div>
                                    </span>
                                </div>
                                <div class="dl-td !text-center" data-label="{{ __('general.stock') }}" role="cell">
                                    <x-report.badge tone="accent">{{ $cart_item->options->stock . ' ' . $cart_item->options->unit }}</x-report.badge>
                                </div>
                                <div class="dl-td" data-label="{{ __('general.quantity') }}" role="cell">
                                    <div class="mx-auto w-[130px]">@include('livewire.includes.product-cart-quantity')</div>
                                </div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('general.discount') }}" role="cell">{{ format_currency($cart_item->options->product_discount) }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('general.tax') }}" role="cell">{{ format_currency($cart_item->options->product_tax) }}</div>
                                <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('general.sub-total') }}" role="cell">{{ format_currency($cart_item->options->sub_total) }}</div>
                                <div class="dl-td !text-end" data-label="{{ __('general.action') }}" role="cell">
                                    <button type="button" class="btn btn-ghost btn-sm !text-danger" wire:click="removeItem('{{ $cart_item->rowId }}', {{ $cart_item->id }})" aria-label="{{ __('app.delete') }}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('general.please-search-and-select-products') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </div>

    <div class="overflow-hidden rounded-card border border-hairline bg-white lg:ms-auto lg:w-[440px]">
        <div class="divide-y divide-hairline text-sm [&>div]:flex [&>div]:justify-between [&>div]:gap-3 [&>div]:px-5 [&>div]:py-3 [&>div>span:last-child]:font-mono">
            <div>
                <span class="text-body">{{ __('general.tax') }} ({{ $global_tax }}%)</span><span>(+) {{ format_currency(Cart::instance($cart_instance)->tax()) }}</span>
            </div>
            <div>
                <span class="text-body">{{ __('general.discount') }} ({{ $global_discount }}%)</span><span>(-) {{ format_currency(Cart::instance($cart_instance)->discount()) }}</span>
            </div>
            <div>
                <span class="text-body">{{ __('general.shipping') }}</span>
                <span>
                    <input type="hidden" value="{{ $shipping }}" name="shipping_amount">
                    (+) {{ format_currency($shipping) }}
                </span>
            </div>
            <div class="bg-canvas">
                <span class="font-semibold">{{ __('withholding.total_ttc') }}</span><span class="text-base font-semibold">(=) {{ format_currency($total_with_shipping) }}</span>
            </div>
            @if(in_array($cart_instance, ['purchase', 'sale'], true) && $withholding['total'] > 0)
                @foreach($withholding['lines'] as $line)
                    <div>
                        <span class="text-body">{{ $line['name'] }} ({{ rtrim(rtrim(number_format($line['rate'], 3), '0'), '.') }}%)</span>
                        <span>(-) {{ format_currency($line['amount']) }}</span>
                    </div>
                @endforeach
                <div>
                    <span class="font-semibold">{{ __('withholding.withholding') }}</span><span>(-) {{ format_currency($withholding['total']) }}</span>
                </div>
                <div class="bg-canvas">
                    <span class="font-semibold">{{ __('withholding.net_payable') }}</span><span class="text-base font-semibold">(=) {{ format_currency($withholding['net_payable']) }}</span>
                </div>
            @endif
        </div>
    </div>

    <input type="hidden" name="total_amount" value="{{ $total_with_shipping }}">
    @if(in_array($cart_instance, ['purchase', 'sale'], true))
        @foreach($selected_withholding_taxes as $wht_id)
            <input type="hidden" name="withholding_tax_ids[]" value="{{ $wht_id }}">
        @endforeach
    @endif

    <div class="rounded-card border border-hairline bg-white px-[18px] pt-[18px]">
    <div class="form-row">
        <div class="col-lg-4">
            @if(in_array($cart_instance, ['purchase', 'quotation'], true))
                <div class="mb-4">
                    <label for="tax_mode">{{ __('taxes.tax_mode') }}</label>
                    <select wire:model.live="tax_mode" id="tax_mode" class="form-control">
                        <option value="included">{{ __('taxes.tax_included') }}</option>
                        <option value="excluded">{{ __('taxes.tax_excluded') }}</option>
                    </select>
                    <input type="hidden" name="tax_percentage" value="{{ (float) $global_tax }}">
                </div>

                @if($tax_mode === 'excluded')
                    <div class="mb-4">
                        <label>{{ __('taxes.select_taxes') }}</label>
                        @forelse($available_taxes as $tax)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" wire:model.live="selected_taxes" value="{{ $tax->id }}" id="tax-{{ $tax->id }}">
                                <label class="form-check-label" for="tax-{{ $tax->id }}">
                                    {{ $tax->name }} ({{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }})
                                </label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                {{ __('taxes.no_taxes_defined') }}
                                <a href="{{ route('taxes.create') }}" target="_blank">{{ __('taxes.add_tax') }}</a>
                            </p>
                        @endforelse
                    </div>
                @endif
            @else
                <div class="mb-4">
                    <label for="tax_percentage">{{ __('general.tax') }} (%)</label>
                    <input wire:model.blur="global_tax" type="number" class="form-control" name="tax_percentage" min="0" max="100" value="{{ $global_tax }}" required>
                </div>
            @endif
        </div>
        <div class="col-lg-4">
            <div class="mb-4">
                <label for="discount_percentage">{{ __('general.discount') }} (%)</label>
                <input wire:model.blur="global_discount" type="number" class="form-control" name="discount_percentage" min="0" max="100" value="{{ $global_discount }}" required>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="mb-4">
                <label for="shipping_amount">{{ __('general.shipping') }}</label>
                <input wire:model.blur="shipping" type="number" class="form-control" name="shipping_amount" min="0" value="0" required step="0.01">
            </div>
        </div>
    </div>

    {{-- Fiscalité : retenue à la source (RAS). Deducted after the TTC to give the net payable. --}}
    @if(in_array($cart_instance, ['purchase', 'sale'], true))
    <div class="form-row">
        <div class="col-lg-12">
            <div class="mb-4">
                <label class="fw-bold">{{ __('withholding.withholding_taxes') }}</label>
                @forelse($available_withholding_taxes as $withholding_tax)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" wire:model.live="selected_withholding_taxes" value="{{ $withholding_tax->id }}" id="wht-{{ $withholding_tax->id }}">
                        <label class="form-check-label" for="wht-{{ $withholding_tax->id }}">
                            {{ $withholding_tax->name }}
                            ({{ rtrim(rtrim(number_format($withholding_tax->rate, 3), '0'), '.') }}% · {{ __($withholding_tax->calculation_base->label()) }})
                        </label>
                    </div>
                @empty
                    <p class="text-muted mb-0">
                        {{ __('withholding.no_withholding_defined') }}
                        @can('create_withholding_taxes')
                            <a href="{{ route('withholding-taxes.create') }}" target="_blank">{{ __('withholding.add_withholding') }}</a>
                        @endcan
                    </p>
                @endforelse
            </div>
        </div>
    </div>
    @endif
    </div>
</div>

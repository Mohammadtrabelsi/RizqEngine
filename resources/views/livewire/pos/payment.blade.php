<div>
    <div class="card border-0 shadow-sm">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
            <h5 class="mb-0"><i class="bi bi-credit-card text-primary"></i> {{ __('sale.checkout') }}</h5>
        </div>
        <div class="flex-auto p-2">
            <div>
                @if (session()->has('message'))
                    <div class="relative px-5 py-3 mb-4 rounded-md border border-transparent bg-amber-50 text-amber-700 border-amber-200 pr-12 fade show" role="alert">
                        <div class="alert-body">
                            <span>{{ session('message') }}</span>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="relative px-5 py-3 mb-4 rounded-md border bg-red-50 text-red-700 border-red-200" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="card mb-3">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                        <h5 class="mb-0">{{ __('general.products') }}</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <div class="row">
                            @if($cart_items->isNotEmpty())
                                @foreach($cart_items as $cart_item)
                                    <div class="col-lg-12 mb-3" wire:key="cart-item-{{ $cart_item->rowId }}">
                                        <div class="card h-100">
                                        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl d-flex justify-content-between align-items-start">
                                            <div>
                                                {{ $cart_item->name }} <br>
                                                <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-emerald-100 text-emerald-700">{{ $cart_item->options->code }}</span>
                                                @include('livewire.includes.product-cart-modal')
                                            </div>
                                            <a href="#" wire:click.prevent="removeItem('{{ $cart_item->rowId }}')">
                                                <i class="bi bi-x-circle font-2xl text-danger"></i>
                                            </a>
                                        </div>
                                        <div class="flex-auto p-2">
                                            <ul class="list-group list-group-flush mb-0">
                                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                    <span>{{ __('sale.price') }}</span>
                                                    <span>{{ format_currency($cart_item->price) }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                    <span>{{ __('sale.quantity') }}</span>
                                                    <span>@include('livewire.includes.product-cart-quantity')</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <span class="text-danger">Please search &amp; select products!</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="block w-full overflow-x-auto">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">{{ __('sale.order-tax') }} ({{ $global_tax }}%)</span><span>(+) {{ format_currency(Cart::instance($cart_instance)->tax()) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">{{ __('sale.discount') }} ({{ $global_discount }}%)</span><span>(-) {{ format_currency(Cart::instance($cart_instance)->discount()) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">{{ __('sale.shipping') }}</span>
                                <span>
                                    (+) {{ format_currency($shipping) }}
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between text-primary">
                                <span class="fw-bold">{{ __('sale.grand-total') }}</span><span class="fw-bold">(=) {{ format_currency($total_with_shipping) }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="col-lg-4">
                    <div class="mb-4">
                        <label for="tax_percentage">{{ __('sale.order-tax') }} (%)</label>
                        <input wire:model.blur="global_tax" type="number" class="form-control" min="0" max="100" value="{{ $global_tax }}" required>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-4">
                        <label for="discount_percentage">{{ __('sale.discount') }} (%)</label>
                        <input wire:model.blur="global_discount" type="number" class="form-control" min="0" max="100" value="{{ $global_discount }}" required>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="mb-4">
                        <label for="shipping_amount">{{ __('sale.shipping') }}</label>
                        <input wire:model.blur="shipping" type="number" class="form-control" min="0" value="0" required step="0.01">
                    </div>
                </div>
            </div>

            <form wire:submit="submit">
                <div class="form-row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="payment_method">{{ __('sale.payment-method') }} <span class="text-danger">*</span></label>
                            <select wire:model="payment_method" id="payment_method" class="form-control" required>
                                @foreach(\App\Livewire\Pos\Payment::PAYMENT_METHODS as $value => $label)
                                    <option value="{{ $value }}">{{ __($label) }}</option>
                                @endforeach
                            </select>
                            @error('payment_method') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="paid_amount">{{ __('sale.received-amount') }} <span class="text-danger">*</span></label>
                            <input wire:model.blur="paid_amount" id="paid_amount" type="number" class="form-control" min="0" step="0.01" required>
                            @error('paid_amount') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="note">{{ __('sale.note') }}</label>
                    <textarea wire:model="note" id="note" rows="2" class="form-control"></textarea>
                    @error('note') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                </div>

                @foreach(['customer_id', 'global_tax', 'global_discount', 'shipping'] as $field)
                    @error($field) <small class="text-danger d-block text-center mb-2">{{ $message }}</small> @enderror
                @endforeach

                <div class="d-flex justify-content-center flex-wrap">
                    <button wire:click="resetCart" type="button" class="btn rounded-full btn-danger mr-3"><i class="bi bi-x"></i> Reset</button>
                    <button type="submit" wire:loading.attr="disabled" class="btn rounded-full btn-primary" @disabled($cart_items->isEmpty())><i class="bi bi-check"></i> {{ __('product.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


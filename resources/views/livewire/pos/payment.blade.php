<div>
    <div class="card border-0 shadow-sm pos-checkout">
        <div class="flex items-center justify-between border-b border-hairline px-4 py-3">
            <h5 class="mb-0"><i class="bi bi-credit-card text-primary"></i> {{ __('sale.checkout') }}</h5>
            @if($cart_items->isNotEmpty())
                <button wire:click="resetCart" type="button" class="btn btn-ghost btn-sm"><i class="bi bi-x"></i> {{ __('sale.reset') }}</button>
            @endif
        </div>

        <div class="p-4">
            @foreach(['message' => 'border-warn-border bg-warn-bg text-warn', 'success' => 'border-ok bg-ok-bg text-ok', 'error' => 'border-danger bg-danger-bg text-danger'] as $key => $tone)
                @if (($key === 'message' || Livewire::isLivewireRequest()) && session()->has($key))
                    <div class="mb-3 rounded-ctl border px-3 py-2 text-sm {{ $tone }}" role="alert">{{ session($key) }}</div>
                @endif
            @endforeach

            {{-- Cart lines --}}
            @forelse($cart_items as $cart_item)
                <div class="flex items-center gap-2 border-b border-hairline py-2" wire:key="cart-item-{{ $cart_item->rowId }}">
                    <div class="min-w-0 flex-1">
                        <div class="truncate font-semibold" title="{{ $cart_item->name }}">{{ $cart_item->name }}</div>
                        <div class="flex items-center gap-2 text-xs text-body">
                            <span>{{ $cart_item->options->code }} · {{ format_currency($cart_item->price) }}</span>
                            @if($discountEnabled)
                                @include('livewire.includes.product-cart-modal')
                            @endif
                        </div>
                    </div>
                    <input wire:key="qty-input-{{ $cart_item->rowId }}" wire:model="quantity.{{ $cart_item->id }}"
                           wire:change="updateQuantity('{{ $cart_item->rowId }}', {{ $cart_item->id }})"
                           type="number" min="1" class="form-control pos-qty" aria-label="{{ __('sale.quantity') }}">
                    <span class="w-24 shrink-0 text-end font-semibold">{{ format_currency($cart_item->price * $cart_item->qty) }}</span>
                    <button type="button" wire:click="removeItem('{{ $cart_item->rowId }}', {{ $cart_item->id }})" class="btn btn-ghost btn-sm btn-icon" aria-label="{{ __('sale.remove') }}">
                        <i class="bi bi-trash text-danger"></i>
                    </button>
                </div>
            @empty
                <p class="mb-0 py-4 text-center text-body">{{ __('sale.empty-cart') }}</p>
            @endforelse

            {{-- Order adjustments --}}
            <div class="mt-3 grid grid-cols-3 gap-2">
                <div class="pos-field">
                    <label for="tax_percentage">{{ __('sale.order-tax') }} (%)</label>
                    <input wire:model.blur="global_tax" id="tax_percentage" type="number" class="form-control" min="0" max="100">
                </div>
                @if($discountEnabled)
                    <div class="pos-field">
                        <label for="discount_percentage">{{ __('sale.discount') }} (%)</label>
                        <input wire:model.blur="global_discount" id="discount_percentage" type="number" class="form-control" min="0" max="100">
                    </div>
                @endif
                @if($shippingEnabled)
                    <div class="pos-field">
                        <label for="shipping_amount">{{ __('sale.shipping') }}</label>
                        <input wire:model.blur="shipping" id="shipping_amount" type="number" class="form-control" min="0" step="0.01">
                    </div>
                @endif
            </div>

            {{-- Totals --}}
            <dl class="my-3 space-y-1 text-sm">
                @if(Cart::instance($cart_instance)->tax() > 0)
                    <div class="flex justify-between text-body"><dt>{{ __('sale.order-tax') }} ({{ $global_tax }}%)</dt><dd class="mb-0">{{ format_currency(Cart::instance($cart_instance)->tax()) }}</dd></div>
                @endif
                @if($discountEnabled && Cart::instance($cart_instance)->discount() > 0)
                    <div class="flex justify-between text-body"><dt>{{ __('sale.discount') }} ({{ $global_discount }}%)</dt><dd class="mb-0">-{{ format_currency(Cart::instance($cart_instance)->discount()) }}</dd></div>
                @endif
                @if($shippingEnabled && (float) $shipping > 0)
                    <div class="flex justify-between text-body"><dt>{{ __('sale.shipping') }}</dt><dd class="mb-0">{{ format_currency($shipping) }}</dd></div>
                @endif
                <div class="flex items-baseline justify-between border-t border-hairline pt-2 text-xl font-bold">
                    <dt>{{ __('sale.grand-total') }}</dt><dd class="mb-0 text-accent">{{ format_currency($total_with_shipping) }}</dd>
                </div>
            </dl>

            <form wire:submit="submit">
                <div class="grid grid-cols-2 gap-2">
                    <div class="pos-field">
                        <label for="payment_method">{{ __('sale.payment-method') }}</label>
                        <select wire:model="payment_method" id="payment_method" class="form-control" required>
                            @foreach(\App\Livewire\Pos\Payment::PAYMENT_METHODS as $value => $label)
                                <option value="{{ $value }}">{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="pos-field">
                        <label for="paid_amount">{{ __('sale.received-amount') }}</label>
                        <input wire:model.blur="paid_amount" id="paid_amount" type="number" class="form-control" min="0" step="0.01" required>
                    </div>
                </div>

                @if((float) $paid_amount > $total_with_shipping)
                    <div class="mt-2 flex justify-between text-sm font-semibold"><span>{{ __('sale.change-due') }}</span><span>{{ format_currency((float) $paid_amount - $total_with_shipping) }}</span></div>
                @endif

                <div x-data="{ open: false }" class="mt-2">
                    <button type="button" class="btn btn-ghost btn-sm" x-show="!open" @click="open = true"><i class="bi bi-plus"></i> {{ __('sale.add-note') }}</button>
                    <div class="pos-field" x-show="open" x-cloak>
                        <label for="note">{{ __('sale.note') }}</label>
                        <textarea wire:model="note" id="note" rows="2" class="form-control"></textarea>
                    </div>
                </div>

                @foreach(['customer_id', 'global_tax', 'global_discount', 'shipping', 'payment_method', 'paid_amount', 'note'] as $field)
                    @error($field) <small class="mt-2 block text-danger">{{ $message }}</small> @enderror
                @endforeach

                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary btn-lg mt-3 w-full" @disabled($cart_items->isEmpty())>
                    <i class="bi bi-check"></i> {{ __('product.submit') }}
                </button>
            </form>
        </div>
    </div>
</div>

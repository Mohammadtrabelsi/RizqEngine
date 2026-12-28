<?php

namespace App\Livewire\Pos;

use App\Exceptions\CreditLimitExceededException;
use App\Exceptions\InsufficientStockException;
use App\Services\CartPricingService;
use App\Services\SaleService;
use App\Services\StockService;
use App\Traits\ResolvesCartRow;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class Payment extends Component
{
    use ResolvesCartRow;

    public const PAYMENT_METHODS = [
        'Cash' => 'sale.cash',
        'Credit Card' => 'sale.credit-card',
        'Bank Transfer' => 'sale.bank-transfer',
        'Cheque' => 'sale.cheque',
        'Other' => 'sale.other',
    ];

    public $listeners = ['productSelected', 'discountModalRefresh'];

    public $cart_instance;

    public $global_discount;

    public $global_tax;

    public $shipping;

    public $quantity;

    public $check_quantity;

    public $discount_type;

    public $item_discount;

    public $data;

    public $customer_id;

    public $total_amount;

    public $payment_method = 'Cash';

    public $paid_amount;

    public $paid_amount_edited = false;

    public $note;

    public function mount($cartInstance)
    {
        $this->cart_instance = $cartInstance;
        $this->global_discount = 0;
        $this->global_tax = 0;
        $this->shipping = 0.00;
        $this->check_quantity = [];
        $this->quantity = [];
        $this->discount_type = [];
        $this->item_discount = [];
        $this->total_amount = 0;

    }

    public function hydrate()
    {
        $this->total_amount = $this->calculateTotal();
    }

    public function render()
    {
        $cart_items = Cart::instance($this->cart_instance)->content();

        $discountEnabled = $this->discountEnabled();
        $shippingEnabled = $this->shippingEnabled();
        $this->dropDisabledAmounts();

        $total_with_shipping = $this->calculateTotal();

        // The received amount follows the total until the cashier types one.
        if (! $this->paid_amount_edited) {
            $this->paid_amount = number_format($total_with_shipping, 2, '.', '');
        }

        return view('livewire.pos.payment', compact('cart_items', 'total_with_shipping', 'discountEnabled', 'shippingEnabled'));
    }

    #[On('posCustomerSelected')]
    public function setCustomer($customerId): void
    {
        $this->customer_id = $customerId;
        $this->resetErrorBag('customer_id');
    }

    public function updatedPaidAmount(): void
    {
        $this->paid_amount_edited = $this->paid_amount !== '' && $this->paid_amount !== null;
    }

    public function submit(SaleService $sales)
    {
        Gate::authorize('create_pos_sales');

        $this->dropDisabledAmounts();

        $this->validate([
            'customer_id' => 'required|numeric',
            'global_tax' => 'required|integer|min:0|max:100',
            'global_discount' => 'required|integer|min:0|max:100',
            'shipping' => 'required|numeric|min:0',
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT_METHODS))],
            'paid_amount' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:1000',
        ], ['customer_id.required' => trans('sale.select-customer')]);

        if (Cart::instance($this->cart_instance)->content()->isEmpty()) {
            return;
        }

        try {
            $sales->createPosSale([
                'customer_id' => $this->customer_id,
                'tax_percentage' => (int) $this->global_tax,
                'discount_percentage' => (int) $this->global_discount,
                'shipping_amount' => (float) $this->shipping,
                // Taken from the server-side cart, never from the browser.
                'total_amount' => round((float) $this->calculateTotal(), 2),
                'paid_amount' => (float) $this->paid_amount,
                'payment_method' => $this->payment_method,
                'note' => $this->note,
            ]);
        } catch (InsufficientStockException|CreditLimitExceededException $e) {
            session()->flash('error', $e->getMessage());

            return;
        }

        session()->flash('success', trans('sale.sale-created'));

        return $this->redirectRoute('sales.index');
    }

    public function calculateTotal()
    {
        return (float) Cart::instance($this->cart_instance)->total() + (float) $this->shipping;
    }

    private function discountEnabled(): bool
    {
        return (bool) settings()->pos_discount_enabled;
    }

    private function shippingEnabled(): bool
    {
        return (bool) settings()->pos_shipping_enabled;
    }

    /**
     * Discount and shipping switched off in the settings never reach the sale,
     * whatever the browser sends.
     */
    private function dropDisabledAmounts(): void
    {
        if (! $this->discountEnabled()) {
            $this->global_discount = 0;
            Cart::instance($this->cart_instance)->setGlobalDiscount(0);
        }

        if (! $this->shippingEnabled()) {
            $this->shipping = 0.00;
        }
    }

    public function resetCart()
    {
        Cart::instance($this->cart_instance)->destroy();
        $this->reset('paid_amount_edited', 'note', 'payment_method');
    }

    public function productSelected($product)
    {
        $cart = Cart::instance($this->cart_instance);

        $exists = $cart->search(function ($cartItem, $rowId) use ($product) {
            return $cartItem->id == $product['id'];
        });

        if ($exists->isNotEmpty()) {
            session()->flash('error', trans('product.product-already-added-to-cart'));

            return;
        }

        $cart->add([
            'id' => $product['id'],
            'name' => translatable_string($product['product_name']),
            'qty' => 1,
            'price' => $this->calculate($product)['price'],
            'weight' => 1,
            'options' => [
                'product_discount' => 0.00,
                'product_discount_type' => 'fixed',
                'sub_total' => $this->calculate($product)['sub_total'],
                'code' => $product['product_code'],
                'stock' => $product['product_quantity'],
                'unit' => $product['product_unit'],
                'product_tax' => $this->calculate($product)['product_tax'],
                'unit_price' => $this->calculate($product)['unit_price'],
            ],
        ]);

        $this->check_quantity[$product['id']] = max(0, $product['product_quantity'] - StockService::MINIMUM_STOCK);
        $this->quantity[$product['id']] = 1;
        $this->discount_type[$product['id']] = 'fixed';
        $this->item_discount[$product['id']] = 0;
        $this->total_amount = $this->calculateTotal();
    }

    public function removeItem($row_id, $product_id)
    {
        $row_id = $this->currentRowId($row_id, $product_id);

        if ($row_id === null) {
            return;
        }

        Cart::instance($this->cart_instance)->remove($row_id);
    }

    public function updatedGlobalTax()
    {
        Cart::instance($this->cart_instance)->setGlobalTax((int) $this->global_tax);
    }

    public function updatedGlobalDiscount()
    {
        Cart::instance($this->cart_instance)->setGlobalDiscount((int) $this->global_discount);
    }

    public function updateQuantity($row_id, $product_id)
    {
        $row_id = $this->currentRowId($row_id, $product_id);

        if ($row_id === null) {
            return;
        }

        if ($this->check_quantity[$product_id] < $this->quantity[$product_id]) {
            session()->flash('error', trans('product.requested-quantity-not-available'));
        }

        Cart::instance($this->cart_instance)->update($row_id, $this->quantity[$product_id]);

        // The cart drops a line whose quantity is emptied or set to zero.
        if (! Cart::instance($this->cart_instance)->content()->has($row_id)) {
            return;
        }

        $cart_item = Cart::instance($this->cart_instance)->get($row_id);

        Cart::instance($this->cart_instance)->update($row_id, [
            'options' => [
                'sub_total' => $cart_item->price * $cart_item->qty,
                'code' => $cart_item->options['code'],
                'stock' => $cart_item->options['stock'],
                'unit' => $cart_item->options['unit'],
                'product_tax' => $cart_item->options['product_tax'],
                'unit_price' => $cart_item->options['unit_price'],
                'product_discount' => $cart_item->options['product_discount'],
                'product_discount_type' => $cart_item->options['product_discount_type'],
            ],
        ]);
    }

    public function updatedDiscountType($value, $name)
    {
        $this->item_discount[$name] = 0;
    }

    public function discountModalRefresh($product_id, $row_id)
    {
        $this->updateQuantity($row_id, $product_id);
    }

    public function setProductDiscount($row_id, $product_id)
    {
        abort_unless($this->discountEnabled(), 403);

        $row_id = $this->currentRowId($row_id, $product_id);

        if ($row_id === null) {
            return;
        }

        $cart_item = Cart::instance($this->cart_instance)->get($row_id);

        if ($this->discount_type[$product_id] == 'fixed') {
            Cart::instance($this->cart_instance)
                ->update($row_id, [
                    'price' => ($cart_item->price + $cart_item->options['product_discount']) - $this->item_discount[$product_id],
                ]);

            $discount_amount = $this->item_discount[$product_id];

            $this->updateCartOptions($row_id, $product_id, $cart_item, $discount_amount);
        } elseif ($this->discount_type[$product_id] == 'percentage') {
            $discount_amount = ($cart_item->price + $cart_item->options['product_discount']) * ($this->item_discount[$product_id] / 100);

            Cart::instance($this->cart_instance)
                ->update($row_id, [
                    'price' => ($cart_item->price + $cart_item->options['product_discount']) - $discount_amount,
                ]);

            $this->updateCartOptions($row_id, $product_id, $cart_item, $discount_amount);
        }

        session()->flash('success', trans('product.discount-added-to-product'));
    }

    public function calculate($product)
    {
        return app(CartPricingService::class)->calculate($product);
    }

    public function updateCartOptions($row_id, $product_id, $cart_item, $discount_amount)
    {
        Cart::instance($this->cart_instance)->update($row_id, ['options' => [
            'sub_total' => $cart_item->price * $cart_item->qty,
            'code' => $cart_item->options['code'],
            'stock' => $cart_item->options['stock'],
            'unit' => $cart_item->options['unit'],
            'product_tax' => $cart_item->options['product_tax'],
            'unit_price' => $cart_item->options['unit_price'],
            'product_discount' => $discount_amount,
            'product_discount_type' => $this->discount_type[$product_id],
        ]]);
    }
}

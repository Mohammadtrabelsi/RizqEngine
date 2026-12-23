<?php

namespace App\Livewire\Pos;

use App\Services\CartPricingService;
use App\Services\StockService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Livewire\Component;

class Checkout extends Component
{
    public $listeners = ['productSelected', 'discountModalRefresh'];

    public $cart_instance;

    public $customers;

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

    public function mount($cartInstance, $customers)
    {
        $this->cart_instance = $cartInstance;
        $this->customers = $customers;
        $this->global_discount = 0;
        $this->global_tax = 0;
        $this->shipping = 0.00;
        $this->check_quantity = [];
        $this->quantity = [];
        $this->discount_type = [];
        $this->item_discount = [];
        $this->total_amount = 0;
        $this->restoreCart();
    }

    /**
     * Rebuild the component state when returning from the checkout page.
     */
    private function restoreCart(): void
    {
        $items = Cart::instance($this->cart_instance)->content();

        if ($items->isEmpty()) {
            return;
        }

        $state = session('pos_checkout', []);
        $this->customer_id = $state['customer_id'] ?? null;
        $this->global_tax = $state['tax_percentage'] ?? 0;
        $this->global_discount = $state['discount_percentage'] ?? 0;
        $this->shipping = $state['shipping_amount'] ?? 0.00;

        foreach ($items as $item) {
            $this->check_quantity[$item->id] = max(0, $item->options['stock'] - StockService::MINIMUM_STOCK);
            $this->quantity[$item->id] = $item->qty;
            $this->discount_type[$item->id] = $item->options['product_discount_type'];
            $this->item_discount[$item->id] = $item->options['product_discount_type'] === 'fixed'
                ? $item->options['product_discount']
                : round(100 * $item->options['product_discount'] / ($item->price + $item->options['product_discount']));
        }

        $this->total_amount = $this->calculateTotal();
    }

    public function hydrate()
    {
        $this->total_amount = $this->calculateTotal();
    }

    public function render()
    {
        $cart_items = Cart::instance($this->cart_instance)->content();

        return view('livewire.pos.checkout', [
            'cart_items' => $cart_items,
            'total_with_shipping' => (float) Cart::instance($this->cart_instance)->total() + (float) $this->shipping,
        ]);
    }

    public function proceed()
    {
        if ($this->customer_id == null) {
            session()->flash('error', trans('sale.select-customer'));

            return;
        }

        session()->put('pos_checkout', [
            'customer_id' => $this->customer_id,
            'tax_percentage' => (int) $this->global_tax,
            'discount_percentage' => (int) $this->global_discount,
            'shipping_amount' => (float) $this->shipping,
        ]);

        return $this->redirectRoute('app.pos.checkout');
    }

    public function calculateTotal()
    {
        return Cart::instance($this->cart_instance)->total() + $this->shipping;
    }

    public function resetCart()
    {
        Cart::instance($this->cart_instance)->destroy();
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

    public function removeItem($row_id)
    {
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
        if ($this->check_quantity[$product_id] < $this->quantity[$product_id]) {
            session()->flash('error', trans('product.requested-quantity-not-available'));
        }

        Cart::instance($this->cart_instance)->update($row_id, $this->quantity[$product_id]);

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

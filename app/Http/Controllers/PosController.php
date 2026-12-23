<?php

namespace App\Http\Controllers;

use App\Exceptions\CreditLimitExceededException;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\StorePosSaleRequest;
use App\Models\Customer;
use App\Services\CategoryService;
use App\Services\CustomerService;
use App\Services\SaleService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PosController extends Controller
{
    public function __construct(private readonly SaleService $sales) {}

    public function index(Request $request, CustomerService $customers, CategoryService $categories)
    {
        // "Back to POS" on the checkout page keeps the cart being built.
        if (! $request->boolean('resume')) {
            Cart::instance('sale')->destroy();
            session()->forget('pos_checkout');
        }

        $customers = $customers->all();
        $product_categories = $categories->all();

        return view('sale.pos.index', compact('product_categories', 'customers'));
    }

    public function checkout()
    {
        $cart = Cart::instance('sale');
        $checkout = session('pos_checkout');

        if (! $checkout || $cart->content()->isEmpty()) {
            return redirect()->route('app.pos.index', ['resume' => 1]);
        }

        $customer = Customer::findOrFail($checkout['customer_id']);
        $total_amount = $cart->total() + $checkout['shipping_amount'];

        return view('sale.pos.checkout', compact('cart', 'checkout', 'customer', 'total_amount'));
    }

    public function store(StorePosSaleRequest $request)
    {
        try {
            $this->sales->createPosSale($request->all());
        } catch (InsufficientStockException|CreditLimitExceededException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        session()->forget('pos_checkout');
        session()->flash('success', trans('sale.sale-created'));

        return redirect()->route('sales.index');
    }
}

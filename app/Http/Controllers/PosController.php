<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\CustomerService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Routing\Controller;

class PosController extends Controller
{
    public function index(CustomerService $customers, CategoryService $categories)
    {
        Cart::instance('sale')->destroy();

        $customers = $customers->all();
        $product_categories = $categories->all();

        return view('sale.pos.index', compact('product_categories', 'customers'));
    }
}

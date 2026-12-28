<?php

namespace App\Livewire\Adjustment;

use App\Models\Product;
use Livewire\Component;

class ProductTable extends Component
{
    protected $listeners = ['productSelected'];

    public $products;

    public $hasAdjustments;

    public function mount($adjustedProducts = null)
    {
        $this->products = [];

        if ($adjustedProducts) {
            $this->hasAdjustments = true;
            $this->products = $adjustedProducts;
        } else {
            $this->hasAdjustments = false;
        }

        $this->restoreSubmittedRows();
    }

    /**
     * After a failed validation, rebuild the rows the user had submitted so
     * the chosen products, quantities and types are not lost.
     */
    private function restoreSubmittedRows(): void
    {
        $ids = old('product_ids');

        if (! $ids) {
            return;
        }

        $catalog = Product::findMany($ids)->keyBy('id');
        $this->products = [];

        foreach ($ids as $key => $id) {
            if (! $catalog->has($id)) {
                continue;
            }

            $product = $catalog[$id]->toArray();
            $row = [
                'quantity' => old("quantities.$key"),
                'type' => old("types.$key"),
            ];

            $this->products[] = $this->hasAdjustments
                ? $row + ['product' => $product]
                : $row + $product;
        }
    }

    public function render()
    {
        return view('livewire.adjustment.product-table');
    }

    public function productSelected($product)
    {
        $addedIds = array_map(fn ($row) => $row['product']['id'] ?? $row['id'], $this->products);

        if (in_array($product['id'], $addedIds)) {
            session()->flash('message', trans('product.product-already-added-to-cart'));

            return;
        }

        array_push($this->products, $product);
    }

    public function removeProduct($key)
    {
        unset($this->products[$key]);
    }
}

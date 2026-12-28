<?php

namespace App\Traits;

use Gloudemans\Shoppingcart\Facades\Cart;

trait ResolvesCartRow
{
    /**
     * The current row id of a cart line, or null when the line is gone.
     *
     * A row id is a hash of the line's options, so it changes whenever those
     * do. A request sent before the page re-rendered still carries the old
     * one; the product then identifies the line.
     */
    protected function currentRowId($row_id, $product_id): ?string
    {
        $content = Cart::instance($this->cart_instance)->content();

        if ($content->has($row_id)) {
            return $row_id;
        }

        $matches = $content->where('id', $product_id);

        return $matches->count() === 1 ? $matches->first()->rowId : null;
    }
}

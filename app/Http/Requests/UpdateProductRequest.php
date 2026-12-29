<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ResolvesProductPricing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateProductRequest extends FormRequest
{
    use ResolvesProductPricing;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return $this->pricingRules() + [
            'product_name' => ['required', 'string', 'max:255'],
            'product_code' => ['required', 'numeric', 'max:2147483647', 'unique:products,product_code,'.$this->product->id],
            'product_barcode_symbology' => ['required', 'string', 'max:255'],
            'product_unit' => ['required', 'string', 'max:255'],
            'product_quantity' => ['required', 'integer', 'min:0'],
            'product_cost' => ['required', 'numeric', 'max:2147483647'],
            'product_price' => ['required', 'numeric', 'max:2147483647'],
            'product_stock_alert' => ['required', 'integer', 'min:10'],
            'product_stock_alert_max' => ['nullable', 'integer', 'gt:product_stock_alert'],
            'low_stock_alert_enabled' => ['sometimes', 'boolean'],
            'product_order_tax' => ['nullable', 'integer', 'min:0', 'max:100'],
            'product_tax_type' => ['nullable', 'integer'],
            'product_taxes' => ['nullable', 'array'],
            'product_taxes.*' => ['integer', 'exists:taxes,id'],
            'product_tags' => ['nullable', 'string', 'max:1000'],
            'product_note' => ['nullable', 'string', 'max:1000'],
            'expiry_date' => ['nullable', 'date'],
            'category_id' => ['required', 'integer'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Gate::allows('edit_products');
    }
}

@extends('layouts.app')

@section('title', __('product.edit_product'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form id="product-form" action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('patch')
            <div class="row">
                <div class="col-12">
                    @include('utils.alerts')
                </div>
                <div class="col-12 col-lg-8">
                    <x-form-card :title="__('app.general_information')" icon="bi-box-seam">
                            <div class="form-row">
                                <div class="col-md-7">
                                    <div class="mb-4">
                                        <label for="product_name">{{ __('product.product_name') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="product_name" required value="{{ $product->product_name }}">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-4">
                                        <label for="product_code">{{ __('product.product_code') }} <span class="text-danger">*</span></label>
                                        <input type="number" min="0" step="1" class="form-control" name="product_code" required value="{{ $product->product_code }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="category_id">{{ __('product.category') }} <span class="text-danger">*</span></label>
                                        <select class="form-control" name="category_id" id="category_id" required>
                                            @foreach(\App\Models\Category::all() as $category)
                                                <option value="{{ $category->id }}" @selected((string) old('category_id', $category->id == $product->category->id ? $category->id : null) === (string) $category->id)>{{ $category->category_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="supplier_id">{{ __('product.supplier') }} <span class="text-danger">*</span></label>
                                        <select class="form-control" name="supplier_id" id="supplier_id" required>
                                            <option value="" disabled>{{ __('product.select_supplier') }}</option>
                                            @foreach(\App\Models\Supplier::all() as $supplier)
                                                <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $product->supplier_id == $supplier->id ? $supplier->id : null) === (string) $supplier->id)>{{ $supplier->supplier_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="barcode_symbology">{{ __('product.barcode_symbology') }} <span class="text-danger">*</span></label>
                                        <select class="form-control" name="product_barcode_symbology" id="barcode_symbology" required>
                                            <option value="C128" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'C128' ? 'C128' : null) === 'C128')>Code 128</option>
                                            <option value="C39" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'C39' ? 'C39' : null) === 'C39')>Code 39</option>
                                            <option value="UPCA" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'UPCA' ? 'UPCA' : null) === 'UPCA')>UPC-A</option>
                                            <option value="UPCE" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'UPCE' ? 'UPCE' : null) === 'UPCE')>UPC-E</option>
                                            <option value="EAN13" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'EAN13' ? 'EAN13' : null) === 'EAN13')>EAN-13</option>
                                            <option value="EAN8" @selected((string) old('product_barcode_symbology', $product->product_barcode_symbology == 'EAN8' ? 'EAN8' : null) === 'EAN8')>EAN-8</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                    </x-form-card>
                    <x-form-card :title="__('product.pricing_and_stock')" icon="bi-cash-stack">
                            @php($pricingMode = old('pricing_mode', 'price'))
                            @php($computedMargin = $product->product_cost > 0 ? round((($product->product_price / $product->product_cost) - 1) * 100, 2) : null)
                            <div class="form-row">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label class="d-block">{{ __('product.pricing_mode') }}</label>
                                        <div class="choice-group" role="radiogroup" aria-label="{{ __('product.pricing_mode') }}">
                                            <label><input type="radio" name="pricing_mode" id="pricing_mode_price" value="price" {{ $pricingMode === 'margin' ? '' : 'checked' }}><span>{{ __('product.pricing_mode_price') }}</span></label>
                                            <label><input type="radio" name="pricing_mode" id="pricing_mode_margin" value="margin" {{ $pricingMode === 'margin' ? 'checked' : '' }}><span>{{ __('product.pricing_mode_margin') }}</span></label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_cost">{{ __('product.cost') }} <span class="text-danger">*</span></label>
                                        <input id="product_cost" type="text" class="form-control" min="0" name="product_cost" data-money-mask data-money-prefill required value="{{ $product->product_cost }}">
                                    </div>
                                </div>
                                <div class="col-md-6" id="product_margin_wrapper" style="display:none;">
                                    <div class="mb-4">
                                        <label for="product_margin">{{ __('product.margin') }}</label>
                                        <input id="product_margin" type="number" step="0.01" min="0" class="form-control" name="product_margin" value="{{ old('product_margin', $computedMargin) }}">
                                        <small class="block mt-1 text-xs text-body text-muted">{{ __('product.margin_help') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_price">{{ __('product.price') }} <span class="text-danger">*</span></label>
                                        <input id="product_price" type="text" class="form-control" min="0" name="product_price" data-money-mask data-money-prefill required value="{{ $product->product_price }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_quantity">{{ __('product.quantity') }} <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="product_quantity" required value="{{ $product->product_quantity }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_stock_alert">{{ __('product.stock_alert') }} <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="product_stock_alert" required value="{{ $product->product_stock_alert }}" min="10">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_stock_alert_max">{{ __('product.stock_alert_max') }}</label>
                                        <input type="number" class="form-control" name="product_stock_alert_max" value="{{ $product->product_stock_alert_max }}" min="1">
                                        <small class="block mt-1 text-xs text-body text-muted">{{ __('product.stock_alert_max_help') }}</small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <input type="hidden" name="low_stock_alert_enabled" value="0">
                                <label class="m-0 flex cursor-pointer items-start gap-3 rounded-ctl border border-hairline px-4 py-3">
                                    <input type="checkbox" class="mt-1" name="low_stock_alert_enabled" value="1" @checked(old('low_stock_alert_enabled', $product->low_stock_alert_enabled))>
                                    <span>
                                        <span class="block text-sm font-semibold">{{ __('product.low_stock_alert_enabled') }}</span>
                                        <span class="block text-xs text-muted">{{ __('product.low_stock_alert_help') }}</span>
                                    </span>
                                </label>
                            </div>
                    </x-form-card>
                    <x-form-card :title="__('product.additional_details')" icon="bi-card-text">
                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_tax_type">{{ __('product.tax_type') }}</label>
                                        <select class="form-control" name="product_tax_type" id="product_tax_type">
                                            <option value="" selected>None</option>
                                            <option value="1" @selected((string) old('product_tax_type', $product->product_tax_type == 1 ? '1' : null) === '1')>Exclusive</option>
                                            <option value="2" @selected((string) old('product_tax_type', $product->product_tax_type == 2 ? '2' : null) === '2')>Inclusive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="product_unit">{{ __('product.unit') }} <i class="bi bi-question-circle-fill text-info" data-toggle="tooltip" data-placement="top" title="This short text will be placed after Product Quantity."></i> <span class="text-danger">*</span></label>
                                        <select class="form-control" name="product_unit" id="product_unit" required>
                                            <option value="" selected >Select Unit</option>
                                            @foreach(\App\Models\Unit::all() as $unit)
                                                <option value="{{ $unit->short_name }}" @selected((string) old('product_unit', $product->product_unit == $unit->short_name ? $unit->short_name : null) === (string) $unit->short_name)>{{ $unit->name . ' | ' . $unit->short_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row" id="product_db_taxes_wrapper" style="display:none;">
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label>{{ __('taxes.select_taxes') }} <span id="product-tax-total" class="text-muted"></span></label>
                                        @if($product->product_order_tax && empty($selectedTaxIds))
                                            <p class="text-muted small mb-2">{{ __('product.legacy_tax_rate_hint', ['rate' => $product->product_order_tax]) }}</p>
                                        @endif
                                        @forelse($productTaxes as $tax)
                                            <div class="form-check">
                                                <input class="form-check-input product-tax-checkbox" type="checkbox" name="product_taxes[]" value="{{ $tax->id }}" data-type="{{ $tax->type }}" data-rate="{{ $tax->rate }}" id="product-tax-{{ $tax->id }}" {{ in_array($tax->id, $selectedTaxIds) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="product-tax-{{ $tax->id }}">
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
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="expiry_date">{{ __('product.expiry_date') }}</label>
                                        <input type="date" class="form-control" name="expiry_date" id="expiry_date" value="{{ old('expiry_date', optional($product->expiry_date)->format('Y-m-d')) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <x-tag-input :value="old('product_tags', $productTags)" :suggestions="$tagSuggestions" />
                            </div>

                            <div class="mb-4">
                                <label for="product_note">Note</label>
                                <textarea name="product_note" id="product_note" rows="4 " class="form-control">{{ $product->product_note }}</textarea>
                            </div>
                        <x-slot:footer>
                            <button type="submit" class="btn btn-primary">{{ __('product.update_product') }} <i class="bi bi-check"></i></button>
                        </x-slot:footer>
                    </x-form-card>
                </div>

                <div class="col-12 col-lg-4">
                    <x-form-card :title="__('product.images')" icon="bi-image">
                            <div class="mb-4">
                                <label for="image">{{ __('product.images') }} <i class="bi bi-question-circle-fill text-info" data-toggle="tooltip" data-placement="top" title="Max Files: 3, Max File Size: 1MB, Image Size: 400x400"></i></label>
                                <div class="dropzone d-flex flex-wrap align-items-center justify-content-center" id="document-dropzone">
                                    <div class="dz-message text-center" data-dz-message>
                                        <i class="bi bi-cloud-arrow-up d-block"></i>
                                        <span class="btn btn-primary mt-2">{{ __('product.choose_image') }}</span>
                                        <p class="text-muted mt-2 mb-0">{{ __('product.drop_image_hint') }}</p>
                                    </div>
                                </div>
                            </div>
                    </x-form-card>
                </div>
            </div>
        </form>
    </div>
@endsection


@push('page_scripts')
    @include('includes.product-dropzone-js')
    @include('includes.money-mask-js')
    @include('includes.product-tax-picker-js')
    @include('includes.product-pricing-mode-js')
@endpush


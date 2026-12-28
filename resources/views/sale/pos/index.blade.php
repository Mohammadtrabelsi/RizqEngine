@extends('layouts.app')

@section('title', __('sales.pos'))

@section('third_party_stylesheets')

@endsection

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="row">
            <div class="col-12">
                @include('utils.alerts')
            </div>
            <div class="col-12 col-lg-7 mb-4">
                <livewire:pos.customer-select :customers="$customers"/>
                <x-pos.product-selector :categories="$product_categories"/>
            </div>
            <div class="col-12 col-lg-5 mb-4">
                <div class="pos-checkout-sticky">
                    <livewire:pos.payment :cart-instance="'sale'"/>
                </div>
            </div>
        </div>
    </div>
@endsection

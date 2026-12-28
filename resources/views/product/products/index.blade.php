@extends('layouts.app')

@section('title', __('product.products'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:products.product-index/>
    </div>
@endsection

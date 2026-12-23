@extends('layouts.app')

@section('title', __('product.products'))

@section('content')
    <div class="container-fluid">
        <livewire:products.product-index/>
    </div>
@endsection

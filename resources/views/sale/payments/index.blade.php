@extends('layouts.app')

@section('title', __('sales.payments'))

@section('content')
    <div class="container-fluid">
        <livewire:sales.sale-payment-index :saleId="$sale->id"/>
    </div>
@endsection

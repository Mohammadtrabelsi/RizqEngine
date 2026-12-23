@extends('layouts.app')

@section('title', __('sales.payments'))

@section('content')
    <div class="container-fluid">
        <livewire:sale-returns.sale-return-payment-index :saleReturnId="$sale_return->id"/>
    </div>
@endsection

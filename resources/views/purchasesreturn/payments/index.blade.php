@extends('layouts.app')

@section('title', __('purchase-returns.payments'))

@section('content')
    <div class="container-fluid">
        <livewire:purchase-returns.purchase-return-payment-index :purchaseReturnId="$purchase_return->id"/>
    </div>
@endsection

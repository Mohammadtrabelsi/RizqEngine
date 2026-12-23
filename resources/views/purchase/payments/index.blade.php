@extends('layouts.app')

@section('title', __('purchase.payments'))

@section('content')
    <div class="container-fluid">
        <livewire:purchases.purchase-payment-index :purchaseId="$purchase->id"/>
    </div>
@endsection

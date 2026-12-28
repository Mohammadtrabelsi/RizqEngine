@extends('layouts.app')

@section('title', __('purchase.payments'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:purchases.purchase-payment-index :purchaseId="$purchase->id"/>
    </div>
@endsection

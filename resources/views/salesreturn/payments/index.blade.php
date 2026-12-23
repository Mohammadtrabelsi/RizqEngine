@extends('layouts.app')

@section('title', __('sales.payments'))

@section('content')
    <x-report.page class="grid-cols-1">
        <livewire:sale-returns.sale-return-payment-index :saleReturnId="$sale_return->id"/>
    </x-report.page>
@endsection

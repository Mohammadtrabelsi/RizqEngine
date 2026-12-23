@extends('layouts.app')

@section('title', __('sales.payments'))

@section('content')
    <x-report.page class="grid-cols-1">
        <livewire:sales.sale-payment-index :saleId="$sale->id"/>
    </x-report.page>
@endsection

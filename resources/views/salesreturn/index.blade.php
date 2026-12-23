@extends('layouts.app')

@section('title', __('sales.sale_returns'))

@section('content')
    <x-report.page class="grid-cols-1">
        <livewire:sale-returns.sale-return-index/>
    </x-report.page>
@endsection

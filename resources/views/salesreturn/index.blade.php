@extends('layouts.app')

@section('title', __('sales.sale_returns'))

@section('content')
    <div class="container-fluid">
        <livewire:sale-returns.sale-return-index/>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('purchase-returns.purchase_returns'))

@section('content')
    <div class="container-fluid">
        <livewire:purchase-returns.purchase-return-index/>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('purchase.purchases'))

@section('content')
    <div class="container-fluid">
        <livewire:purchases.purchase-index/>
    </div>
@endsection

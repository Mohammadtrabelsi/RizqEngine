@extends('layouts.app')

@section('title', __('purchase.purchases'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:purchases.purchase-index/>
    </div>
@endsection

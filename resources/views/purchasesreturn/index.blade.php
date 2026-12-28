@extends('layouts.app')

@section('title', __('purchase-returns.purchase_returns'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:purchase-returns.purchase-return-index/>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('stockexit.stock_exits'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        @include('utils.alerts')
        <livewire:stock-exits.stock-exit-index/>
    </div>
@endsection

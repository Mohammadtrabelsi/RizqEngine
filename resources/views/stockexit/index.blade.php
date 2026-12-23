@extends('layouts.app')

@section('title', __('stockexit.stock_exits'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')
        <livewire:stock-exits.stock-exit-index/>
    </div>
@endsection

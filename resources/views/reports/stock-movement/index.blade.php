@extends('layouts.app')

@section('title', __('reports.stock_movement'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.stock-movement-report/>
    </div>
@endsection

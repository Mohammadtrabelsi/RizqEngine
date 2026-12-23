@extends('layouts.app')

@section('title', __('reports.product_movement'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.product-movement-report/>
    </div>
@endsection

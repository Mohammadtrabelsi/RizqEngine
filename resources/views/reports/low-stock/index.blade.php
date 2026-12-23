@extends('layouts.app')

@section('title', __('reports.low_stock'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.low-stock-report/>
    </div>
@endsection

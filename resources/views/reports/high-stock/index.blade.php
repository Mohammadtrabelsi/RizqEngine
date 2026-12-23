@extends('layouts.app')

@section('title', __('reports.high_stock'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.high-stock-report/>
    </div>
@endsection

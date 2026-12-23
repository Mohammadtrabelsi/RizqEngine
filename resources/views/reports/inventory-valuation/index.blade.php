@extends('layouts.app')

@section('title', __('reports.inventory_valuation'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.inventory-valuation-report/>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('reports.sales_return'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.sales-return-report :customers="\App\Models\Customer::all()"/>
    </div>
@endsection

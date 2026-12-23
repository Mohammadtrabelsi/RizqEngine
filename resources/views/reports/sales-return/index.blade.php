@extends('layouts.app')

@section('title', __('reports.sales_return'))

@section('content')
    <livewire:reports.sales-return-report :customers="\App\Models\Customer::all()"/>
@endsection

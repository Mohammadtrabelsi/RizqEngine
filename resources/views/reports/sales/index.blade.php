@extends('layouts.app')

@section('title', __('reports.sales'))

@section('content')
    <livewire:reports.sales-report :customers="\App\Models\Customer::all()"/>
@endsection

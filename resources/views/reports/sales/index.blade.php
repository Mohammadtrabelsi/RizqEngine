@extends('layouts.app')

@section('title', __('reports.sales'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.sales-report :customers="\App\Models\Customer::all()"/>
    </div>
@endsection

@extends('layouts.app')

@section('title', __('reports.expense_by_vehicle'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.expense-by-vehicle-report/>
    </div>
@endsection

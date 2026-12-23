@extends('layouts.app')

@section('title', __('reports.expense_by_driver'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.expense-by-driver-report/>
    </div>
@endsection

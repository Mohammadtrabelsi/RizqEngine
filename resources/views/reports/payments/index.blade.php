@extends('layouts.app')

@section('title', __('reports.payments'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.payments-report/>
    </div>
@endsection

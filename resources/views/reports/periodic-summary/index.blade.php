@extends('layouts.app')

@section('title', __('menu.periodic-summary-report'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.periodic-summary-report/>
    </div>
@endsection

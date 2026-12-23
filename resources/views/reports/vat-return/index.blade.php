@extends('layouts.app')

@section('title', __('reports.vat_return'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.vat-return-report/>
    </div>
@endsection

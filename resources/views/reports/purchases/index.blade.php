@extends('layouts.app')

@section('title', __('reports.purchases'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.purchases-report :suppliers="\App\Models\Supplier::all()"/>
    </div>
@endsection

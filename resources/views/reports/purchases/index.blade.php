@extends('layouts.app')

@section('title', __('reports.purchases'))

@section('content')
    <livewire:reports.purchases-report :suppliers="\App\Models\Supplier::all()"/>
@endsection

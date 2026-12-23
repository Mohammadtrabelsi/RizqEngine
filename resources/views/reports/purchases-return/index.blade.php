@extends('layouts.app')

@section('title', __('reports.purchases_return'))

@section('content')
    <livewire:reports.purchases-return-report :suppliers="\App\Models\Supplier::all()"/>
@endsection

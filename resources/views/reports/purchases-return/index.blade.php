@extends('layouts.app')

@section('title', __('reports.purchases_return'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.purchases-return-report :suppliers="\App\Models\Supplier::all()"/>
    </div>
@endsection

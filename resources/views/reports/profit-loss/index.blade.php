@extends('layouts.app')

@section('title', __('reports.profit_loss'))

@section('content')
    <div class="container-fluid">
        <livewire:reports.profit-loss-report/>
    </div>
@endsection

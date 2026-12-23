@extends('layouts.app')

@section('title', __('sales.title'))

@section('content')
    <div class="container-fluid">
        <livewire:sales.sale-index/>
    </div>
@endsection

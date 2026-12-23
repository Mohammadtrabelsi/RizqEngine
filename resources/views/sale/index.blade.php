@extends('layouts.app')

@section('title', __('sales.title'))

@section('content')
    <x-report.page class="grid-cols-1">
        <livewire:sales.sale-index/>
    </x-report.page>
@endsection

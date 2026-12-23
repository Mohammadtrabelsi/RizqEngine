@extends('layouts.app')

@section('title', __('adjustment.adjustments'))

@section('content')
    <div class="container-fluid">
        <livewire:adjustments.adjustment-index/>
    </div>
@endsection

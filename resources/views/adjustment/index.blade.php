@extends('layouts.app')

@section('title', __('adjustment.adjustments'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:adjustments.adjustment-index/>
    </div>
@endsection

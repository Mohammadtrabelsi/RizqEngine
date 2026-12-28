@extends('layouts.app')

@section('title', __('activitylog.activity_logs'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:activity-logs.activity-log-index/>
    </div>
@endsection

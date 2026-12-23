@extends('layouts.app')

@section('title', __('activitylog.activity_logs'))

@section('content')
    <div class="container-fluid">
        <livewire:activity-logs.activity-log-index/>
    </div>
@endsection

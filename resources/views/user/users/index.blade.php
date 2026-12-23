@extends('layouts.app')

@section('title',   __('users.users'))

@section('content')
    <div class="container-fluid">
        <livewire:users.user-index/>
    </div>
@endsection

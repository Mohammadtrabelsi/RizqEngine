@extends('layouts.app')

@section('title', __('roles.roles_and_permissions'))

@section('content')
    <div class="container-fluid">
        <livewire:roles.role-index/>
    </div>
@endsection

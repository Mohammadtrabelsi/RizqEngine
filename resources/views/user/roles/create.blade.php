@extends('layouts.app')

@section('title', __('roles.create_role'))

@push('page_css')
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <livewire:roles.role-form/>
            </div>
        </div>
    </div>
@endsection

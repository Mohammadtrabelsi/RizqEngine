@extends('layouts.app')

@section('title', __('users.add_user'))

@section('third_party_stylesheets')
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet"/>
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css"
          rel="stylesheet">
@endsection

@section('content')
    <x-report.page class="grid-cols-1">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('utils.alerts')
            <div class="grid items-start gap-x-4 lg:grid-cols-3">
                <div class="min-w-0 lg:col-span-2">
                    <x-form-card :title="__('app.general_information')" icon="bi-person">
                        <div class="form-row">
                            <div class="col-12 col-lg-6">
                                <div class="mb-4">
                                    <label for="name">{{ __('users.name') }} <span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="name" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="mb-4">
                                    <label for="email">{{ __('users.email') }} <span class="text-danger">*</span></label>
                                    <input class="form-control" type="email" name="email" required>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-12 col-lg-6">
                                <div class="mb-4">
                                    <label for="password">{{ __('users.password') }} <span class="text-danger">*</span></label>
                                    <input class="form-control" type="password" name="password" required>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="mb-4">
                                    <label for="password_confirmation">{{ __('users.confirm_password') }} <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control" type="password" name="password_confirmation"
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-12 col-lg-6">
                                <div class="mb-4">
                                    <label for="role">{{ __('users.role') }} <span class="text-danger">*</span></label>
                                    <select class="form-control" name="role" id="role" required>
                                        <option value="" selected disabled>{{ __('users.select_role') }}</option>
                                        @foreach(\Spatie\Permission\Models\Role::where('name', '!=', 'Super Admin')->get() as $role)
                                            <option value="{{ $role->name }}" @selected((string) old('role') === (string) $role->name)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="mb-4 mb-0">
                                    <label for="is_active">{{ __('users.status') }} <span class="text-danger">*</span></label>
                                    <select class="form-control" name="is_active" id="is_active" required>
                                        <option value="" selected disabled>{{ __('users.select_status') }}</option>
                                        <option value="1" @selected(old('is_active') === '1')>{{ __('users.active') }}</option>
                                        <option value="2" @selected(old('is_active') === '2')>{{ __('users.deactivated') }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <x-slot:footer>
                            <button type="submit" class="btn btn-primary">{{ __('users.create_user') }} <i class="bi bi-check"></i></button>
                        </x-slot:footer>
                    </x-form-card>
                </div>
                <div class="min-w-0">
                    <x-form-card :title="__('users.profile_image')" icon="bi-image">
                        <div class="mb-4 mb-0">
                            <label for="image">{{ __('users.profile_image') }} <span class="text-danger">*</span></label>
                            <input id="image" type="file" name="image" data-max-file-size="500KB">
                        </div>
                    </x-form-card>
                </div>
            </div>
        </form>
    </x-report.page>
@endsection


@push('page_scripts')
    @include('includes.filepond-js')
@endpush



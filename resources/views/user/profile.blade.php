@extends('layouts.app')

@section('title', __('profile.profile'))

@section('third_party_stylesheets')
    @include('includes.filepond-css')
@endsection

@section('content')
    @php($user = auth()->user())

    <x-report.page class="grid-cols-1">
        {{-- Who is signed in --}}
        <div class="flex min-w-0 flex-wrap items-center gap-4">
            @if ($user->hasMedia('avatars'))
                <img src="{{ $user->getFirstMediaUrl('avatars') }}" class="size-16 shrink-0 rounded-full border border-hairline object-cover" alt="">
            @else
                <span class="flex size-16 shrink-0 items-center justify-center rounded-full bg-accent font-mono text-lg font-semibold text-white" aria-hidden="true">{{ $user->initials() }}</span>
            @endif
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="m-0 break-words font-display !text-xl font-bold">{{ $user->name }}</h2>
                    @foreach ($user->getRoleNames() as $role)
                        <x-ui.tone-badge tone="brand">{{ $role }}</x-ui.tone-badge>
                    @endforeach
                </div>
                <p class="m-0 break-words text-sm text-body">{{ $user->email }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-3">
            {{-- Account details --}}
            <x-report.panel :title="__('profile.change_info')" class="xl:col-span-2">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 gap-4 px-5 py-[18px] md:grid-cols-2">
                        <x-report.field class="!w-full" :label="__('profile.name')" name="name" :required="true">
                            <input id="name" class="report-input w-full" type="text" name="name" autocomplete="name" required value="{{ old('name', $user->name) }}">
                        </x-report.field>
                        <x-report.field class="!w-full" :label="__('profile.email')" name="email" :required="true">
                            <input id="email" class="report-input w-full" type="email" name="email" autocomplete="email" required value="{{ old('email', $user->email) }}">
                        </x-report.field>
                        <x-report.field class="!w-full md:col-span-2" :label="__('profile.profile_image')" name="image">
                            <input id="image" type="file" name="image" accept="image/*" data-max-file-size="500KB">
                        </x-report.field>
                    </div>

                    <div class="flex justify-end border-t border-hairline px-5 py-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ __('profile.update_profile') }}</button>
                    </div>
                </form>
            </x-report.panel>

            {{-- Password --}}
            <x-report.panel :title="__('profile.update_password')">
                <form action="{{ route('profile.update.password') }}" method="POST">
                    @csrf
                    @method('patch')

                    <div class="grid grid-cols-1 gap-4 px-5 py-[18px]">
                        <x-report.field class="!w-full" :label="__('profile.current_password')" name="current_password" :required="true">
                            <input id="current_password" type="password" class="report-input w-full" name="current_password" autocomplete="current-password" required>
                        </x-report.field>
                        <x-report.field class="!w-full" :label="__('profile.new_password')" name="password" :required="true">
                            <input id="password" type="password" class="report-input w-full" name="password" autocomplete="new-password" required>
                        </x-report.field>
                        <x-report.field class="!w-full" :label="__('profile.confirm_password')" name="password_confirmation" :required="true">
                            <input id="password_confirmation" type="password" class="report-input w-full" name="password_confirmation" autocomplete="new-password" required>
                        </x-report.field>
                    </div>

                    <div class="flex justify-end border-t border-hairline px-5 py-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-shield-lock"></i> {{ __('profile.update_password') }}</button>
                    </div>
                </form>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.filepond-js')
@endpush

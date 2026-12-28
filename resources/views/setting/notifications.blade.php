@extends('layouts.app')

@section('title', __('settings.settings'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="row">
            <div class="col-lg-12">
                @include('utils.alerts')
                @include('setting._tabs')
                <form action="{{ route('settings.notifications.update') }}" method="POST">
                    @csrf
                    @method('patch')
                    <x-form-card :title="__('notifications.settings_title')" icon="bi-bell">
                        <p class="mb-4 text-sm text-body">{{ __('notifications.settings_hint') }}</p>

                        @foreach (\App\Enums\NotificationType::cases() as $type)
                            <label class="mb-3 flex cursor-pointer items-start gap-3 rounded-ctl border border-hairline px-4 py-3">
                                <input type="checkbox" class="mt-1" name="notification_types[]" value="{{ $type->value }}"
                                       @checked($settings->notification_types === null || in_array($type->value, $settings->notification_types, true))>
                                <span>
                                    <span class="block text-sm font-semibold">{{ $type->label() }}</span>
                                    <span class="block text-[12.5px] text-muted">{{ $type->hint() }}</span>
                                </span>
                            </label>
                        @endforeach

                        <x-slot:footer>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check"></i> {{ __('settings.save_changes') }}</button>
                        </x-slot:footer>
                    </x-form-card>
                </form>
            </div>
        </div>
    </div>
@endsection

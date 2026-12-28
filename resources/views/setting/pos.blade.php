@extends('layouts.app')

@section('title', __('settings.pos_settings'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="row">
            <div class="col-lg-12">
                @include('utils.alerts')
                @include('setting._tabs')
                <form action="{{ route('settings.pos.update') }}" method="POST">
                    @csrf
                    @method('patch')
                    <x-form-card :title="__('settings.pos_settings')" icon="bi-cart">
                        @foreach (['pos_discount_enabled' => 'pos_discount', 'pos_shipping_enabled' => 'pos_shipping'] as $field => $key)
                            <label class="mb-3 flex cursor-pointer items-start gap-3">
                                <input type="checkbox" class="mt-1 size-4 accent-accent" name="{{ $field }}" value="1" @checked($settings->{$field})>
                                <span>
                                    <span class="block font-semibold text-ink">{{ __('settings.'.$key) }}</span>
                                    <span class="block text-sm text-body">{{ __('settings.'.$key.'_hint') }}</span>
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

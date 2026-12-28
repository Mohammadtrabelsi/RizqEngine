@extends('layouts.app')

@section('title', __('settings.tax_settings'))

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                @include('utils.alerts')
                @include('setting._tabs')
                <form action="{{ route('settings.tax.update') }}" method="POST">
                    @csrf
                    @method('patch')
                    <x-form-card :title="__('settings.tax_settings')" icon="bi-percent">
                        <p class="mb-4 text-sm text-slate-500 text-muted">{{ __('settings.tax_settings_hint') }}</p>

                        <div class="form-row">
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="purchase_tax_mode">{{ __('settings.purchase_tax_mode') }} <span class="text-danger">*</span></label>
                                    <select name="purchase_tax_mode" id="purchase_tax_mode" class="form-control" required>
                                        <option value="included" @selected((string) old('purchase_tax_mode', $settings->purchase_tax_mode === 'included' ? 'included' : null) === 'included')>{{ __('taxes.tax_included') }}</option>
                                        <option value="excluded" @selected((string) old('purchase_tax_mode', $settings->purchase_tax_mode === 'excluded' ? 'excluded' : null) === 'excluded')>{{ __('taxes.tax_excluded') }}</option>
                                    </select>
                                    <small class="block mt-1 text-xs text-slate-500 text-muted">{{ __('settings.purchase_tax_mode_hint') }}</small>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="sale_tax_mode">{{ __('settings.sale_tax_mode') }} <span class="text-danger">*</span></label>
                                    <select name="sale_tax_mode" id="sale_tax_mode" class="form-control" required>
                                        <option value="included" @selected((string) old('sale_tax_mode', $settings->sale_tax_mode === 'included' ? 'included' : null) === 'included')>{{ __('taxes.tax_included') }}</option>
                                        <option value="excluded" @selected((string) old('sale_tax_mode', $settings->sale_tax_mode === 'excluded' ? 'excluded' : null) === 'excluded')>{{ __('taxes.tax_excluded') }}</option>
                                    </select>
                                    <small class="block mt-1 text-xs text-slate-500 text-muted">{{ __('settings.sale_tax_mode_hint') }}</small>
                                </div>
                            </div>
                        </div>

                        <x-slot:footer>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check"></i> {{ __('settings.save_changes') }}</button>
                        </x-slot:footer>
                    </x-form-card>
                </form>
            </div>
        </div>
    </div>
@endsection

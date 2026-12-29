@extends('layouts.app')

@section('title', __('settings.settings'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="row">
            <div class="col-lg-12">
                @include('utils.alerts')
                @include('setting._tabs')
                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <x-form-card :title="__('settings.general_settings')" icon="bi-building">
                        <div class="form-row">
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="company_name">{{ __('settings.company_name') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="company_name" value="{{ $settings->company_name }}" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="company_email">{{ __('settings.company_email') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="company_email" value="{{ $settings->company_email }}" required>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="company_phone">{{ __('settings.company_phone') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="company_phone" value="{{ $settings->company_phone }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="client_name">Client Name</label>
                                    <input type="text" class="form-control" name="client_name" value="{{ $settings->client_name }}" placeholder="Displayed in the navbars">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="client_logo">Client Logo</label>
                                    <input type="file" class="block w-full" name="client_logo" id="client_logo" accept="image/*">
                                    <small class="block mt-1 text-xs text-body text-muted">Displayed in the navbars. Max 2MB (jpeg, png, gif, svg, webp).</small>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label class="d-block">Preview (client &rarr; app)</label>
                                    <div class="flex items-center gap-4">
                                        @if($settings->client_logo)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($settings->client_logo) }}" alt="Client Logo" class="logo-preview" style="height:40px;width:auto;object-fit:contain;">
                                        @else
                                            <span class="text-muted">No client logo</span>
                                        @endif
                                        <x-logo :size="32" label="RizqEngine" />
                                    </div>
                                    @if($settings->client_logo)
                                        <label class="d-inline-flex align-items-center gap-2 mt-2 text-xs text-body">
                                            <input type="checkbox" name="remove_client_logo" value="1">
                                            <span>Remove client logo</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="client_description">{{ __('settings.client_description') }}</label>
                                    <textarea class="form-control" name="client_description" id="client_description" rows="3" maxlength="500">{{ old('client_description', $settings->client_description) }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="platform_description">{{ __('settings.platform_description') }}</label>
                                    <textarea class="form-control" name="platform_description" id="platform_description" rows="3" maxlength="500">{{ old('platform_description', $settings->platform_description) }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="client_promotion">{{ __('settings.client_promotion') }}</label>
                                    <textarea class="form-control" name="client_promotion" id="client_promotion" rows="3" maxlength="500">{{ old('client_promotion', $settings->client_promotion) }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="platform_promotion">{{ __('settings.platform_promotion') }}</label>
                                    <textarea class="form-control" name="platform_promotion" id="platform_promotion" rows="3" maxlength="500">{{ old('platform_promotion', $settings->platform_promotion) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="default_currency_id">Default Currency <span class="text-danger">*</span></label>
                                    <select name="default_currency_id" id="default_currency_id" class="form-control" required>
                                        @foreach(\App\Models\Currency::all() as $currency)
                                            <option value="{{ $currency->id }}" @selected((string) old('default_currency_id', $settings->default_currency_id == $currency->id ? $currency->id : null) === (string) $currency->id)>{{ $currency->currency_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="default_currency_position">{{ __('settings.default_currency_position') }} <span class="text-danger">*</span></label>
                                    <select name="default_currency_position" id="default_currency_position" class="form-control" required>
                                        <option value="prefix" @selected((string) old('default_currency_position', $settings->default_currency_position == 'prefix' ? 'prefix' : null) === 'prefix')>Prefix</option>
                                        <option value="suffix" @selected((string) old('default_currency_position', $settings->default_currency_position == 'suffix' ? 'suffix' : null) === 'suffix')>Suffix</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="mb-4">
                                    <label for="notification_email">{{ __('settings.notification_email') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="notification_email" value="{{ $settings->notification_email }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="company_address">{{ __('settings.company_address') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="company_address" value="{{ $settings->company_address }}">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="company_tax_id">{{ __('withholding.tax_id') }}</label>
                                    <input type="text" class="form-control" name="company_tax_id" value="{{ $settings->company_tax_id }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="fiscal_stamp_amount">{{ __('settings.fiscal_stamp_amount') }}</label>
                                    <input type="number" step="0.001" min="0" class="form-control" name="fiscal_stamp_amount" value="{{ $settings->fiscal_stamp_amount }}">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="invoice_legal_mention">{{ __('settings.invoice_legal_mention') }}</label>
                                    <textarea class="form-control" name="invoice_legal_mention" rows="3">{{ $settings->invoice_legal_mention }}</textarea>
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

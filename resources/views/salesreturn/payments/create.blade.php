@extends('layouts.app')

@section('title', __('sales.add_payment'))

@section('content')
    <x-report.page class="grid-cols-1">
        <form id="payment-form" action="{{ route('sale-return-payments.store') }}" method="POST">
            @csrf
            @include('utils.alerts')
            <x-form-card :title="__('app.general_information')" icon="bi-cash-coin">
                <div class="form-row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="reference">{{ __('sales.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required readonly value="INV/{{ $sale_return->reference }}">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="date">{{ __('sales.date') }} <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date" required value="{{ now()->format('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="due_amount">{{ __('sales.due_amount') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="due_amount" required value="{{ number_format((float) $sale_return->due_amount, 2, settings()->currency->decimal_separator, settings()->currency->thousand_separator) }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="amount">{{ __('sales.amount') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input id="amount" type="text" class="form-control" name="amount" data-money-mask required value="{{ old('amount') }}">
                                <div class="input-group-append">
                                    <button id="getTotalAmount" class="btn btn-primary" type="button" data-money-fill="#amount" data-money-value="{{ $sale_return->due_amount }}">
                                        <i class="bi bi-check-square"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="payment_method">{{ __('sales.payment_method') }} <span class="text-danger">*</span></label>
                            <select class="form-control" name="payment_method" id="payment_method" required>
                                <option value="Cash" @selected(old('payment_method') === 'Cash')>{{ __('sales.cash') }}</option>
                                <option value="Credit Card" @selected(old('payment_method') === 'Credit Card')>{{ __('sales.credit_card') }}</option>
                                <option value="Bank Transfer" @selected(old('payment_method') === 'Bank Transfer')>{{ __('sales.bank_transfer') }}</option>
                                <option value="Cheque" @selected(old('payment_method') === 'Cheque')>{{ __('sales.cheque') }}</option>
                                <option value="Other" @selected(old('payment_method') === 'Other')>{{ __('sales.other') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('sales.note') }}</label>
                    <textarea class="form-control" rows="4" name="note">{{ old('note') }}</textarea>
                </div>

                <input type="hidden" value="{{ $sale_return->id }}" name="sale_return_id">
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">{{ __('sales.create_payment') }} <i class="bi bi-check"></i></button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush


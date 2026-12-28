@extends('layouts.app')

@section('title', __('sales.edit_payment'))

@section('content')
    <x-report.page class="grid-cols-1">
        <form id="payment-form" action="{{ route('sale-return-payments.update', $saleReturnPayment) }}" method="POST">
            @csrf
            @method('patch')
            @include('utils.alerts')
            <x-form-card :title="__('app.general_information')" icon="bi-cash-coin">
                <div class="form-row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="reference">{{ __('sales.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required readonly value="{{ $saleReturnPayment->reference }}">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="date">{{ __('sales.date') }} <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="date" required value="{{ $saleReturnPayment->getAttributes()['date'] }}">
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
                                <input id="amount" type="text" class="form-control" name="amount" data-money-mask data-money-prefill required value="{{ old('amount') ?? $saleReturnPayment->amount }}">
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
                                <option value="Cash" @selected((string) old('payment_method', $saleReturnPayment->payment_method == 'Cash' ? 'Cash' : null) === 'Cash')>{{ __('sales.cash') }}</option>
                                <option value="Credit Card" @selected((string) old('payment_method', $saleReturnPayment->payment_method == 'Credit Card' ? 'Credit Card' : null) === 'Credit Card')>{{ __('sales.credit_card') }}</option>
                                <option value="Bank Transfer" @selected((string) old('payment_method', $saleReturnPayment->payment_method == 'Bank Transfer' ? 'Bank Transfer' : null) === 'Bank Transfer')>{{ __('sales.bank_transfer') }}</option>
                                <option value="Cheque" @selected((string) old('payment_method', $saleReturnPayment->payment_method == 'Cheque' ? 'Cheque' : null) === 'Cheque')>{{ __('sales.cheque') }}</option>
                                <option value="Other" @selected((string) old('payment_method', $saleReturnPayment->payment_method == 'Other' ? 'Other' : null) === 'Other')>{{ __('sales.other') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('sales.note') }}</label>
                    <textarea class="form-control" rows="4" name="note">{{ old('note') ?? $saleReturnPayment->note }}</textarea>
                </div>

                <input type="hidden" value="{{ $sale_return->id }}" name="sale_return_id">
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">{{ __('sales.update_payment') }} <i class="bi bi-check"></i></button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush


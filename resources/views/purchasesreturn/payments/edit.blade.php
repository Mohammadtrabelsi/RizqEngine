@extends('layouts.app')

@section('title', __('purchase-returns.edit_payment'))

@section('content')
    <div class="container-fluid">
        <form id="payment-form" action="{{ route('purchase-return-payments.update', $purchaseReturnPayment) }}" method="POST">
            @csrf
            @method('patch')
            <div class="row">
                <div class="col-lg-12">
                    @include('utils.alerts')
                    <div class="mb-4">
                        <button class="btn btn-primary">{{ __('purchase-returns.update_payment') }} <i class="bi bi-check"></i></button>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="card">
                        <div class="flex-auto p-2">
                            <div class="form-row">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="reference">{{ __('purchase-returns.reference') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="reference" required readonly value="{{ $purchaseReturnPayment->reference }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="date">{{ __('purchase-returns.date') }} <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date" required value="{{ $purchaseReturnPayment->getAttributes()['date'] }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-lg-4">
                                    <div class="mb-4">
                                        <label for="due_amount">{{ __('purchase-returns.due_amount') }} <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="due_amount" required value="{{ number_format((float) $purchase_return->due_amount, 2, settings()->currency->decimal_separator, settings()->currency->thousand_separator) }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-4">
                                        <label for="amount">{{ __('purchase-returns.amount') }} <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input id="amount" type="text" class="form-control" name="amount" data-money-mask data-money-prefill required value="{{ old('amount') ?? $purchaseReturnPayment->amount }}">
                                            <div class="input-group-append">
                                                <button id="getTotalAmount" class="btn btn-primary" type="button" data-money-fill="#amount" data-money-value="{{ $purchase_return->due_amount }}">
                                                    <i class="bi bi-check-square"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-4">
                                        <label for="payment_method">{{ __('purchase-returns.payment_method') }} <span class="text-danger">*</span></label>
                                        <select class="form-control" name="payment_method" id="payment_method" required>
                                            <option value="Cash" @selected((string) old('payment_method', $purchaseReturnPayment->payment_method == 'Cash' ? 'Cash' : null) === 'Cash')>{{ __('purchase-returns.cash') }}</option>
                                            <option value="Credit Card" @selected((string) old('payment_method', $purchaseReturnPayment->payment_method == 'Credit Card' ? 'Credit Card' : null) === 'Credit Card')>{{ __('purchase-returns.credit_card') }}</option>
                                            <option value="Bank Transfer" @selected((string) old('payment_method', $purchaseReturnPayment->payment_method == 'Bank Transfer' ? 'Bank Transfer' : null) === 'Bank Transfer')>{{ __('purchase-returns.bank_transfer') }}</option>
                                            <option value="Cheque" @selected((string) old('payment_method', $purchaseReturnPayment->payment_method == 'Cheque' ? 'Cheque' : null) === 'Cheque')>{{ __('purchase-returns.cheque') }}</option>
                                            <option value="Other" @selected((string) old('payment_method', $purchaseReturnPayment->payment_method == 'Other' ? 'Other' : null) === 'Other')>{{ __('purchase-returns.other') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="note">{{ __('purchase-returns.note') }}</label>
                                <textarea class="form-control" rows="4" name="note">{{ old('note') ?? $purchaseReturnPayment->note }}</textarea>
                            </div>

                            <input type="hidden" value="{{ $purchase_return->id }}" name="purchase_return_id">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush


@extends('layouts.app')

@section('title', __('sale.checkout'))

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('sales.home') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('app.pos.index', ['resume' => 1]) }}">{{ __('sales.pos') }}</a></li>
        <li class="breadcrumb-item active">{{ __('sale.checkout') }}</li>
    </ol>
@endsection

@section('content')
    {{-- The money mask reads every digit as typed, so amounts need both decimals. --}}
    @php($money = fn ($amount) => number_format((float) $amount, 2, settings()->currency->decimal_separator, settings()->currency->thousand_separator))
    <div class="container-fluid">
        @include('utils.alerts')
        @if (session()->has('error'))
            <div class="relative px-5 py-3 mb-4 rounded-md border bg-red-50 text-red-700 border-red-200" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                <h5 class="mb-0">
                    <i class="bi bi-cart-check text-primary"></i> {{ __('sale.checkout') }} &mdash; {{ $customer->customer_name }}
                </h5>
            </div>
            <form id="checkout-form" action="{{ route('app.pos.store') }}" method="POST">
                @csrf
                <div class="flex-auto p-2">
                    <div class="row">
                        <div class="col-lg-7">
                            <input type="hidden" value="{{ $checkout['customer_id'] }}" name="customer_id">
                            <input type="hidden" value="{{ $checkout['tax_percentage'] }}" name="tax_percentage">
                            <input type="hidden" value="{{ $checkout['discount_percentage'] }}" name="discount_percentage">
                            <input type="hidden" value="{{ $checkout['shipping_amount'] }}" name="shipping_amount">
                            <div class="form-row">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="total_amount">{{ __('sale.total-amount') }} <span class="text-danger">*</span></label>
                                        <input id="total_amount" type="text" class="form-control" name="total_amount" value="{{ $money($total_amount) }}" data-money-mask data-money-allow-zero data-money-prefill readonly required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <label for="paid_amount">{{ __('sale.received-amount') }} <span class="text-danger">*</span></label>
                                        <input id="paid_amount" type="text" class="form-control" name="paid_amount" value="{{ $money(old('paid_amount', $total_amount)) }}" data-money-mask data-money-prefill required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="payment_method">{{ __('sale.payment-method') }} <span class="text-danger">*</span></label>
                                <select class="form-control" name="payment_method" id="payment_method" required>
                                    <option value="Cash" @selected(old('payment_method') === 'Cash')>{{ __('sale.cash') }}</option>
                                    <option value="Credit Card" @selected(old('payment_method') === 'Credit Card')>{{ __('sale.credit-card') }}</option>
                                    <option value="Bank Transfer" @selected(old('payment_method') === 'Bank Transfer')>{{ __('sale.bank-transfer') }}</option>
                                    <option value="Cheque" @selected(old('payment_method') === 'Cheque')>{{ __('sale.cheque') }}</option>
                                    <option value="Other" @selected(old('payment_method') === 'Other')>{{ __('sale.other') }}</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="note">{{ __('sale.note') }}</label>
                                <textarea name="note" id="note" rows="5" class="form-control">{{ old('note') }}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="block w-full overflow-x-auto">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">{{ __('sale.total-products') }}</span>
                                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-emerald-100 text-emerald-700">{{ $cart->count() }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">{{ __('sale.order-tax') }} ({{ $checkout['tax_percentage'] }}%)</span><span>(+) {{ format_currency($cart->tax()) }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">{{ __('sale.discount') }} ({{ $checkout['discount_percentage'] }}%)</span><span>(-) {{ format_currency($cart->discount()) }}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">{{ __('sale.shipping') }}</span>
                                        <span>
                                            (+) {{ format_currency($checkout['shipping_amount']) }}
                                        </span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between text-primary">
                                        <span class="fw-bold">{{ __('sale.grand-total') }}</span><span class="fw-bold">(=) {{ format_currency($total_amount) }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 d-flex justify-content-end">
                    <a href="{{ route('app.pos.index', ['resume' => 1]) }}" class="btn btn-secondary mr-2">{{ __('sale.back-to-pos') }}</a>
                    <button type="submit" class="btn btn-primary">{{ __('product.submit') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush

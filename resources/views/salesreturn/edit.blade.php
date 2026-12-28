@extends('layouts.app')

@section('title', __('sales.edit_sale_return'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        @include('utils.alerts')

        <form id="sale-return-form" action="{{ route('sale-returns.update', $sale_return) }}" method="POST">
            @csrf
            @method('patch')
            <x-form-card :title="__('app.general_information')" icon="bi-pencil-square">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="reference">{{ __('sales.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required value="{{ $sale_return->reference }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="customer_id">{{ __('sales.customer') }} <span class="text-danger">*</span></label>
                                <select class="form-control" name="customer_id" id="customer_id" required>
                                    @foreach(\App\Models\Customer::all() as $customer)
                                        <option value="{{ $customer->id }}" @selected((string) old('customer_id', $sale_return->customer_id == $customer->id ? $customer->id : null) === (string) $customer->id)>{{ $customer->customer_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="date">{{ __('sales.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date" required value="{{ $sale_return->date }}">
                            </div>
                        </div>
                    </div>
                </div>
            </x-form-card>

            <div class="mb-4">
                <livewire:product-cart :cartInstance="'sale_return'" :data="$sale_return"/>
            </div>

            <x-form-card :title="__('sales.payments')" icon="bi-cash-coin">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="status">{{ __('sales.status') }} <span class="text-danger">*</span></label>
                            <select class="form-control" name="status" id="status" required>
                                <option value="Pending" @selected((string) old('status', $sale_return->status == 'Pending' ? 'Pending' : null) === 'Pending')>{{ __('sales.pending') }}</option>
                                <option value="Shipped" @selected((string) old('status', $sale_return->status == 'Shipped' ? 'Shipped' : null) === 'Shipped')>{{ __('sales.shipped') }}</option>
                                <option value="Completed" @selected((string) old('status', $sale_return->status == 'Completed' ? 'Completed' : null) === 'Completed')>{{ __('sales.completed') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="payment_method">{{ __('sales.payment_method') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="payment_method" required value="{{ $sale_return->payment_method }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="paid_amount">{{ __('sales.amount_paid') }} <span class="text-danger">*</span></label>
                            <input id="paid_amount" type="text" class="form-control" name="paid_amount" data-money-mask data-money-allow-zero data-money-prefill required value="{{ $sale_return->paid_amount }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('sales.note') }}</label>
                    <textarea name="note" id="note" rows="5" class="form-control">{{ $sale_return->note }}</textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">{{ __('sales.update_sale_return') }} <i class="bi bi-check"></i></button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush

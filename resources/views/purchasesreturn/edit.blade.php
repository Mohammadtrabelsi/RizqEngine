@extends('layouts.app')

@section('title', __('purchase-returns.edit_return'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        @include('utils.alerts')

        <form id="purchase-return-form" action="{{ route('purchase-returns.update', $purchase_return) }}" method="POST">
            @csrf
            @method('patch')
            <x-form-card :title="__('app.general_information')" icon="bi-receipt">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="reference">{{ __('purchase-returns.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required value="{{ $purchase_return->reference }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="supplier_id">{{ __('purchase-returns.supplier') }} <span class="text-danger">*</span></label>
                                <select class="form-control" name="supplier_id" id="supplier_id" required>
                                    @foreach(\App\Models\Supplier::all() as $supplier)
                                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $purchase_return->supplier_id == $supplier->id ? $supplier->id : null) === (string) $supplier->id)>{{ $supplier->supplier_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="date">{{ __('purchase-returns.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date" required value="{{ $purchase_return->date }}">
                            </div>
                        </div>
                    </div>
                </div>
            </x-form-card>

            <div class="mb-4">
                <livewire:product-cart :cartInstance="'purchase_return'" :data="$purchase_return"/>
            </div>

            <x-form-card :title="__('app.details')" icon="bi-card-text">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="status">{{ __('purchase-returns.status') }} <span class="text-danger">*</span></label>
                            <select class="form-control" name="status" id="status" required>
                                <option value="Pending" @selected((string) old('status', $purchase_return->status == 'Pending' ? 'Pending' : null) === 'Pending')>{{ __('purchase-returns.pending') }}</option>
                                <option value="Shipped" @selected((string) old('status', $purchase_return->status == 'Shipped' ? 'Shipped' : null) === 'Shipped')>{{ __('purchase-returns.shipped') }}</option>
                                <option value="Completed" @selected((string) old('status', $purchase_return->status == 'Completed' ? 'Completed' : null) === 'Completed')>{{ __('purchase-returns.completed') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="payment_method">{{ __('purchase-returns.payment_method') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="payment_method" required value="{{ $purchase_return->payment_method }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="paid_amount">{{ __('purchase-returns.paid_amount') }} <span class="text-danger">*</span></label>
                            <input id="paid_amount" type="text" class="form-control" name="paid_amount" data-money-mask data-money-allow-zero data-money-prefill required value="{{ $purchase_return->paid_amount }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('purchase-returns.note') }}</label>
                    <textarea name="note" id="note" rows="5" class="form-control">{{ $purchase_return->note }}</textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        {{ __('purchase-returns.update_return') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush

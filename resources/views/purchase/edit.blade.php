@extends('layouts.app')

@section('title', __('purchase.edit_purchase'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        @include('utils.alerts')

        <form id="purchase-form" action="{{ route('purchases.update', $purchase) }}" method="POST">
            @csrf
            @method('patch')
            <x-form-card :title="__('app.general_information')" icon="bi-receipt">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="reference">{{ __('purchase.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required value="{{ $purchase->reference }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="supplier_id">{{ __('purchase.supplier') }} <span class="text-danger">*</span></label>
                                <select class="form-control" name="supplier_id" id="supplier_id" required>
                                    @foreach(\App\Models\Supplier::all() as $supplier)
                                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $purchase->supplier_id == $supplier->id ? $supplier->id : null) === (string) $supplier->id)>{{ $supplier->supplier_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="date">{{ __('purchase.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date" required value="{{ $purchase->date }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="warehouse_id">{{ __('warehouses.warehouse') }}</label>
                            <select class="form-control" name="warehouse_id" id="warehouse_id">
                                @foreach(\App\Models\Warehouse::active()->orderByDesc('is_default')->get() as $warehouse)
                                    <option value="{{ $warehouse->id }}" @selected((string) old('warehouse_id', $purchase->warehouse_id == $warehouse->id ? $warehouse->id : null) === (string) $warehouse->id)>{{ $warehouse->name }}{{ $warehouse->is_default ? ' ('.__('warehouses.default').')' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </x-form-card>

            <div class="mb-4">
                <livewire:product-cart :cartInstance="'purchase'" :data="$purchase"/>
            </div>

            <x-form-card :title="__('app.details')" icon="bi-card-text">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="status">{{ __('purchase.status') }} <span class="text-danger">*</span></label>
                            <select class="form-control" name="status" id="status" required>
                                <option value="Pending" @selected((string) old('status', $purchase->status == 'Pending' ? 'Pending' : null) === 'Pending')>{{ __('purchase.pending') }}</option>
                                <option value="Ordered" @selected((string) old('status', $purchase->status == 'Ordered' ? 'Ordered' : null) === 'Ordered')>{{ __('purchase.ordered') }}</option>
                                <option value="Completed" @selected((string) old('status', $purchase->status == 'Completed' ? 'Completed' : null) === 'Completed')>{{ __('purchase.completed') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="payment_method">{{ __('purchase.payment_method') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="payment_method" required value="{{ $purchase->payment_method }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="paid_amount">{{ __('purchase.paid_amount') }} <span class="text-danger">*</span></label>
                            <input id="paid_amount" type="text" class="form-control" name="paid_amount" data-money-mask data-money-allow-zero data-money-prefill required value="{{ $purchase->paid_amount }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('purchase.note') }} ({{ __('purchase.optional') }})</label>
                    <textarea name="note" id="note" rows="5" class="form-control">{{ $purchase->note }}</textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        {{ __('purchase.update_purchase') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')
    @include('includes.money-mask-js')
@endpush

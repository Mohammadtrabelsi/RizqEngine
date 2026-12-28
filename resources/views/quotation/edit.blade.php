@extends('layouts.app')

@section('title', __('quotations.edit_quotation'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        @include('utils.alerts')

        <form id="quotation-form" action="{{ route('quotations.update', $quotation) }}" method="POST">
            @csrf
            @method('patch')
            <x-form-card :title="__('app.general_information')" icon="bi-receipt">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="reference">{{ __('quotations.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required value="{{ $quotation->reference }}" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="customer_id">{{ __('quotations.customer') }} <span class="text-danger">*</span></label>
                                <select class="form-control" name="customer_id" id="customer_id" required>
                                    @foreach(\App\Models\Customer::all() as $customer)
                                        <option value="{{ $customer->id }}" @selected((string) old('customer_id', $quotation->customer_id == $customer->id ? $customer->id : null) === (string) $customer->id)>{{ $customer->customer_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="date">{{ __('quotations.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date" required value="{{ $quotation->getAttributes()['date'] }}">
                            </div>
                        </div>
                    </div>
                </div>
            </x-form-card>

            <div class="mb-4">
                <livewire:product-cart :cartInstance="'quotation'" :data="$quotation"/>
            </div>

            <x-form-card :title="__('app.details')" icon="bi-card-text">
                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="status">{{ __('quotations.status') }} <span class="text-danger">*</span></label>
                            <select class="form-control" name="status" id="status" required>
                                <option value="Pending" @selected((string) old('status', $quotation->status == 'Pending' ? 'Pending' : null) === 'Pending')>{{ __('quotations.pending') }}</option>
                                <option value="Sent" @selected((string) old('status', $quotation->status == 'Sent' ? 'Sent' : null) === 'Sent')>{{ __('quotations.sent') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('quotations.note') }}</label>
                    <textarea name="note" id="note" rows="5" class="form-control">{{ $quotation->note }}</textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        {{ __('quotations.update') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

@push('page_scripts')

@endpush

@extends('layouts.app')

@section('title', __('stockexit.declare_return'))

@section('content')
    <x-report.page class="grid-cols-1">
        @include('utils.alerts')

        <form action="{{ route('stock-entries.store', $stockExit->id) }}" method="POST">
            @csrf
            <x-form-card :title="__('stockexit.bon_dentree')" icon="bi-box-arrow-in-down">
                <p class="text-sm text-body">{{ __('stockexit.origin_reference') }}: <strong class="font-mono">{{ $stockExit->reference }}</strong></p>
                @if($stockExit->isConsignment() && $stockExit->customer)
                    <p class="text-sm text-body">{{ __('stockexit.consignee') }}: <strong>{{ $stockExit->customer->customer_name }}</strong></p>
                @endif
                <div class="mb-4 rounded-field bg-tone-info-soft px-4 py-3 text-sm text-tone-info">
                    <i class="bi bi-info-circle"></i>
                    {{ $stockExit->isConsignment() ? __('stockexit.consignment_return_hint') : __('stockexit.return_control_hint') }}
                </div>

                <div class="form-row">
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label for="date">{{ __('stockexit.reception_date') }} <span class="text-danger">*</span></label>
                            <input type="date" id="date" name="date" class="form-control" required value="{{ old('date', now()->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                <div class="mb-4 overflow-x-auto">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('product.code') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('product.name') }}</div>
                                <div class="dl-th !text-end" role="columnheader">{{ __('stockexit.quantity_out') }}</div>
                                <div class="dl-th !text-end" role="columnheader">{{ __('stockexit.quantity_outstanding') }}</div>
                                <div class="dl-th img-w-180" role="columnheader">{{ __('stockexit.quantity_received') }}</div>
                                <div class="dl-th img-w-180" role="columnheader">{{ __('stockexit.quantity_lost') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($stockExit->details as $detail)
                                @continue($detail->outstanding_quantity <= 0)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('product.code') }}" role="cell">{{ $detail->product->product_code }}</div>
                                    <div class="dl-td" data-label="{{ __('product.name') }}" role="cell">{{ translatable_string($detail->product->product_name) }}</div>
                                    <div class="dl-td !text-end" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $detail->quantity }}</div>
                                    <div class="dl-td !text-end" data-label="{{ __('stockexit.quantity_outstanding') }}" role="cell">{{ $detail->outstanding_quantity }}</div>
                                    <div class="dl-td" data-label="{{ __('stockexit.quantity_received') }}" role="cell">
                                        <input type="hidden" name="detail_ids[]" value="{{ $detail->id }}">
                                        <input type="number" name="returned[]" class="form-control"
                                               min="0" max="{{ $detail->outstanding_quantity }}"
                                               value="{{ $detail->outstanding_quantity }}" required>
                                    </div>
                                    <div class="dl-td" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">
                                        <input type="number" name="lost[]" class="form-control"
                                               min="0" max="{{ $detail->outstanding_quantity }}"
                                               value="0">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="note">{{ __('stockexit.note') }}</label>
                    <textarea name="note" id="note" rows="3" class="form-control">{{ old('note') }}</textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-success">
                    {{ __('stockexit.confirm_return') }} <i class="bi bi-check"></i>
                    </button>
                    <a href="{{ route('stock-exits.show', $stockExit->id) }}" class="btn btn-secondary">{{ __('app.back') }}</a>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

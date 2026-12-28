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
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>{{ __('product.code') }}</th>
                                <th>{{ __('product.name') }}</th>
                                <th class="!text-end">{{ __('stockexit.quantity_out') }}</th>
                                <th class="!text-end">{{ __('stockexit.quantity_outstanding') }}</th>
                                <th class="img-w-180">{{ __('stockexit.quantity_received') }}</th>
                                <th class="img-w-180">{{ __('stockexit.quantity_lost') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockExit->details as $detail)
                                @continue($detail->outstanding_quantity <= 0)
                                <tr>
                                    <td>{{ $detail->product->product_code }}</td>
                                    <td>{{ translatable_string($detail->product->product_name) }}</td>
                                    <td class="!text-end">{{ $detail->quantity }}</td>
                                    <td class="!text-end">{{ $detail->outstanding_quantity }}</td>
                                    <td>
                                        <input type="hidden" name="detail_ids[]" value="{{ $detail->id }}">
                                        <input type="number" name="returned[]" class="form-control"
                                               min="0" max="{{ $detail->outstanding_quantity }}"
                                               value="{{ $detail->outstanding_quantity }}" required>
                                    </td>
                                    <td>
                                        <input type="number" name="lost[]" class="form-control"
                                               min="0" max="{{ $detail->outstanding_quantity }}"
                                               value="0">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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

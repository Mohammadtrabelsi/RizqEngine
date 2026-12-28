@extends('layouts.app')

@section('title', __('adjustment.adjustment_details'))

@push('page_css')
    @livewireStyles
@endpush

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $adjustment->reference }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
            </div>
        </div>
        <x-report.panel :title="__('app.general_information')">
            <dl class="m-0 grid gap-x-10 gap-y-2 px-5 py-4 text-sm md:grid-cols-2">
                    <x-doc.row :label="__('adjustment.date')">{{ $adjustment->date }}</x-doc.row>
                    <x-doc.row :label="__('adjustment.reference')"><span class="font-mono font-semibold">{{ $adjustment->reference }}</span></x-doc.row>
            </dl>
        </x-report.panel>
        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('general.product') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('product.product_code') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('adjustment.quantity') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('adjustment.type') }}</div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @foreach($adjustment->adjustedProducts as $adjustedProduct)
                            <div class="dl-row" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('general.product') }}" role="cell">{{ translatable_string($adjustedProduct->product->product_name) }}</div>
                                <div class="dl-td font-mono" data-label="{{ __('product.product_code') }}" role="cell">{{ $adjustedProduct->product->product_code }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('adjustment.quantity') }}" role="cell">{{ $adjustedProduct->quantity }}</div>
                                <div class="dl-td" data-label="{{ __('adjustment.type') }}" role="cell">
                                    @if($adjustedProduct->type == 'add')
                                        <x-report.badge tone="ok">(+) {{ __('adjustment.addition') }}</x-report.badge>
                                    @else
                                        <x-report.badge tone="danger">(-) {{ __('adjustment.subtraction') }}</x-report.badge>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
@endsection

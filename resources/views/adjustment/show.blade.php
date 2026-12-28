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
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('general.product') }}</th>
                            <th scope="col">{{ __('product.product_code') }}</th>
                            <th scope="col" class="!text-end">{{ __('adjustment.quantity') }}</th>
                            <th scope="col">{{ __('adjustment.type') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($adjustment->adjustedProducts as $adjustedProduct)
                            <tr>
                                <td class="font-semibold" data-label="{{ __('general.product') }}">{{ translatable_string($adjustedProduct->product->product_name) }}</td>
                                <td class="font-mono" data-label="{{ __('product.product_code') }}">{{ $adjustedProduct->product->product_code }}</td>
                                <td class="!text-end font-mono" data-label="{{ __('adjustment.quantity') }}">{{ $adjustedProduct->quantity }}</td>
                                <td data-label="{{ __('adjustment.type') }}">
                                    @if($adjustedProduct->type == 'add')
                                        <x-report.badge tone="ok">(+) {{ __('adjustment.addition') }}</x-report.badge>
                                    @else
                                        <x-report.badge tone="danger">(-) {{ __('adjustment.subtraction') }}</x-report.badge>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
@endsection

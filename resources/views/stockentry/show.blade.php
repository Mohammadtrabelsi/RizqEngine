@extends('layouts.app')

@section('title', __('stockexit.entry_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $stockEntry->reference }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('stock-exits.show', $stockEntry->stock_exit_id) }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('app.back') }}
                </a>
            </div>
        </div>
        <x-report.panel :title="__('app.general_information')">
            <dl class="m-0 grid gap-x-10 gap-y-2 px-5 py-4 text-sm md:grid-cols-2">
                    <x-doc.row :label="__('stockexit.origin_reference')"><span class="font-mono font-semibold">{{ $stockEntry->stockExit->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('stockexit.reception_date')">{{ \Illuminate\Support\Carbon::parse($stockEntry->date)->format('d M, Y') }}</x-doc.row>
            </dl>
        </x-report.panel>
        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto max-md:p-3">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>{{ __('product.code') }}</th>
                                <th>{{ __('product.name') }}</th>
                                <th class="!text-end font-mono">{{ __('stockexit.quantity_out') }}</th>
                                <th class="!text-end font-mono">{{ __('stockexit.quantity_received') }}</th>
                                <th class="!text-end font-mono">{{ __('stockexit.quantity_lost') }}</th>
                                <th>{{ __('stockexit.line_status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockEntry->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->product_code }}</td>
                                    <td>{{ translatable_string($detail->product->product_name) }}</td>
                                    <td class="!text-end font-mono">{{ $detail->quantity_out }}</td>
                                    <td class="!text-end font-mono">{{ $detail->quantity_returned }}</td>
                                    <td class="!text-end font-mono">{{ $detail->quantity_lost }}</td>
                                    <td>
                                        @if($detail->quantity_lost === 0)
                                            <x-report.badge tone="ok">{{ __('stockexit.full_return') }}</x-report.badge>
                                        @elseif($detail->quantity_returned === 0)
                                            <x-report.badge tone="danger">{{ __('stockexit.fully_consumed') }}</x-report.badge>
                                        @else
                                            <x-report.badge tone="warn">{{ __('stockexit.partial_return') }}</x-report.badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
        </x-report.panel>

        @if($stockEntry->note)
            <x-report.panel :title="__('stockexit.note')">
                <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $stockEntry->note }}</p>
            </x-report.panel>
        @endif
    </x-report.page>
@endsection

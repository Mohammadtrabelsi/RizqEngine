@extends('layouts.app')

@section('title', __('product.product_details'))

@php
    $unit = $product->product_unit;
    $price = (float) $product->product_price;
    $cost = (float) $product->product_cost;
    $quantity = $product->product_quantity;
    $margin = $price > 0 ? number_format(($price - $cost) / $price * 100, 2).'%' : '—';

    [$stockTone, $stockLabel] = match (true) {
        $quantity <= 0 => ['danger', __('product.out_of_stock')],
        $quantity <= $product->product_stock_alert => ['warn', __('product.low_stock')],
        default => ['ok', __('product.in_stock')],
    };

    // The service returns Bootstrap colour names; the badge component takes design tones.
    $tones = ['success' => 'ok', 'warning' => 'warn', 'danger' => 'danger', 'primary' => 'accent', 'info' => 'accent'];

    $images = $product->getMedia('images');
@endphp

@section('content')
    <x-report.page class="grid-cols-1">
        {{-- Page-level actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="m-0 font-display !text-xl font-bold break-words">{{ $product->product_name }}</h2>
                    <x-report.badge :tone="$stockTone">{{ $stockLabel }}</x-report.badge>
                </div>
                <p class="m-0 mt-1 text-[13px] text-body">
                    <span class="font-mono">{{ $product->product_code }}</span>
                    · {{ $product->category->category_name }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('products.index') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('product.back_to_list') }}
                </a>
                @can('print_barcodes')
                    <a href="{{ route('barcode.print') }}" class="btn btn-outline">
                        <i class="bi bi-upc"></i> {{ __('product.print_barcode') }}
                    </a>
                @endcan
                @can('edit_products')
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> {{ __('product.edit_product') }}
                    </a>
                @endcan
            </div>
        </div>

        {{-- Key figures --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-kpi-card :label="__('product.selling_price')" :value="format_currency($price)" />
            <x-kpi-card :label="__('product.cost_price')" :value="format_currency($cost)" />
            <x-kpi-card :label="__('product.profit_margin')" :value="$margin" />
            <x-kpi-card :label="__('product.current_quantity')" :value="$quantity.' '.$unit" :tone="$stockTone === 'ok' ? 'default' : 'warn'" />
        </div>

        <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-3">
            {{-- Side column: image, profile and barcode --}}
            <div class="grid min-w-0 grid-cols-1 gap-4">
                <x-report.panel :title="__('product.product_image')">
                    <div class="flex flex-wrap items-center justify-center gap-3 p-5">
                        @forelse($images as $media)
                            <img src="{{ $media->getUrl() }}" alt="{{ $product->product_name }}" class="img-contain-300 max-w-full rounded-field border border-hairline">
                        @empty
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->product_name }}" class="img-contain-300 max-w-full rounded-field border border-hairline">
                        @endforelse
                    </div>
                </x-report.panel>

                <x-report.panel :title="__('app.general_information')">
                    <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.category') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $product->category->category_name }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.supplier') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $product->supplier?->supplier_name ?? '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.unit') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $unit }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.barcode_symbology') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $product->product_barcode_symbology }}</dd></div>
                        @if($product->expiry_date)
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.expiry_date') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ \Illuminate\Support\Carbon::parse($product->expiry_date)->format('d M Y') }}</dd></div>
                        @endif
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('tags.label') }}</dt>
                            <dd class="m-0 flex min-w-0 flex-wrap justify-end gap-1">
                                @forelse($product->tags as $tag)
                                    <x-report.badge>{{ $tag->name }}</x-report.badge>
                                @empty
                                    —
                                @endforelse
                            </dd>
                        </div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.note') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $product->product_note ?: '—' }}</dd></div>
                    </dl>
                </x-report.panel>

                <x-report.panel :title="__('product.barcode')">
                    <div class="flex flex-col items-center gap-2 overflow-x-auto p-5">
                        {{-- Bars stay dark on white so scanners can read them in any theme. --}}
                        <div class="rounded-field bg-[#ffffff] p-3 [&_svg]:max-w-full">
                            {!! \Milon\Barcode\Facades\DNS1DFacade::getBarCodeSVG($product->product_code, $product->product_barcode_symbology, 2, 80) !!}
                        </div>
                        <span class="font-mono text-[13px] text-body">{{ $product->product_code }}</span>
                    </div>
                </x-report.panel>
            </div>

            <div class="grid min-w-0 grid-cols-1 gap-4 xl:col-span-2">
                {{-- Stock and tax --}}
                <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-2">
                    <x-report.panel :title="__('product.stock_information')">
                        <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.alert_threshold') }}</dt><dd class="m-0 text-end font-mono">{{ $product->product_stock_alert }} {{ $unit }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.stock_alert_max') }}</dt><dd class="m-0 text-end font-mono">{{ $product->product_stock_alert_max ? $product->product_stock_alert_max.' '.$unit : '—' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.stock_worth') }} · {{ __('product.by_cost') }}</dt><dd class="m-0 text-end font-mono font-semibold">{{ format_currency($cost * $quantity) }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.stock_worth') }} · {{ __('product.by_price') }}</dt><dd class="m-0 text-end font-mono font-semibold">{{ format_currency($price * $quantity) }}</dd></div>
                        </dl>
                    </x-report.panel>

                    <x-report.panel :title="__('product.tax_information')">
                        <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.tax_rate') }}</dt><dd class="m-0 text-end font-mono">{{ $product->product_order_tax !== null ? $product->product_order_tax.'%' : '—' }}</dd></div>
                            <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('product.tax_type') }}</dt>
                                <dd class="m-0 text-end">{{ match ((int) $product->product_tax_type) { 1 => __('product.exclusive'), 2 => __('product.inclusive'), default => '—' } }}</dd>
                            </div>
                            @if($product->taxes->isNotEmpty())
                                <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('taxes.select_taxes') }}</dt>
                                    <dd class="m-0 flex min-w-0 flex-wrap justify-end gap-1">
                                        @foreach($product->taxes as $tax)
                                            <x-report.badge>{{ $tax->name }} ({{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }})</x-report.badge>
                                        @endforeach
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </x-report.panel>
                </div>

                {{-- Orders --}}
                <x-report.panel :title="__('product.orders').' ('.$orders->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('product.date') }}</th>
                                    <th scope="col">{{ __('product.type') }}</th>
                                    <th scope="col">{{ __('product.reference') }}</th>
                                    <th scope="col">{{ __('product.customer') }}</th>
                                    <th scope="col">{{ __('product.status') }}</th>
                                    <th scope="col" class="!text-end">{{ __('product.quantity') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td data-label="{{ __('product.date') }}">{{ optional($order['date'])->format('d M Y H:i') }}</td>
                                        <td data-label="{{ __('product.type') }}"><x-report.badge :tone="$tones[$order['badge']] ?? 'neutral'">{{ __('product.types.'.$order['type']) }}</x-report.badge></td>
                                        <td class="font-mono font-semibold" data-label="{{ __('product.reference') }}">
                                            @if($order['route'])
                                                <a href="{{ $order['route'] }}">{{ $order['reference'] ?? '—' }}</a>
                                            @else
                                                {{ $order['reference'] ?? '—' }}
                                            @endif
                                        </td>
                                        <td data-label="{{ __('product.customer') }}">{{ $order['party'] ?? '—' }}</td>
                                        <td data-label="{{ __('product.status') }}"><x-report.badge><span class="capitalize">{{ $order['status'] ?? '—' }}</span></x-report.badge></td>
                                        <td class="text-end font-mono" data-label="{{ __('product.quantity') }}">{{ $order['quantity'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="report-empty">{{ __('product.no_orders') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-report.panel>

                {{-- Transaction history --}}
                <x-report.panel :title="__('product.transaction_history').' ('.$transactions->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('product.date') }}</th>
                                    <th scope="col">{{ __('product.type') }}</th>
                                    <th scope="col">{{ __('product.reference') }}</th>
                                    <th scope="col">{{ __('product.party') }}</th>
                                    <th scope="col" class="!text-end">{{ __('product.quantity') }}</th>
                                    <th scope="col" class="!text-end">{{ __('product.unit_price') }}</th>
                                    <th scope="col" class="!text-end">{{ __('product.subtotal') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                    <tr>
                                        <td data-label="{{ __('product.date') }}">{{ optional($transaction['date'])->format('d M Y H:i') }}</td>
                                        <td data-label="{{ __('product.type') }}"><x-report.badge :tone="$tones[$transaction['badge']] ?? 'neutral'">{{ __('product.types.'.$transaction['type']) }}</x-report.badge></td>
                                        <td class="font-mono font-semibold" data-label="{{ __('product.reference') }}">
                                            @if($transaction['route'])
                                                <a href="{{ $transaction['route'] }}">{{ $transaction['reference'] ?? '—' }}</a>
                                            @else
                                                {{ $transaction['reference'] ?? '—' }}
                                            @endif
                                        </td>
                                        <td data-label="{{ __('product.party') }}">{{ $transaction['party'] ?? '—' }}</td>
                                        <td class="text-end font-mono" data-label="{{ __('product.quantity') }}">{{ $transaction['quantity'] }}</td>
                                        <td class="text-end font-mono" data-label="{{ __('product.unit_price') }}">{{ format_currency($transaction['unit_price']) }}</td>
                                        <td class="text-end font-mono font-semibold" data-label="{{ __('product.subtotal') }}">{{ format_currency($transaction['sub_total']) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="report-empty">{{ __('product.no_transactions') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-report.panel>
            </div>
        </div>
    </x-report.page>
@endsection

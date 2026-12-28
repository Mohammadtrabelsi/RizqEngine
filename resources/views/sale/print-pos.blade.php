<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('sales.invoice') }} {{ $sale->reference }}</title>
    {{-- DomPDF has no flexbox/grid support: every column layout is a table. --}}
    <style>
        @page { size: A4 portrait; margin: 12mm 12mm 20mm 12mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; line-height: 1.5; color: #1f2033; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; text-align: left; padding: 0; }
        .right { text-align: right; }
        .center { text-align: center; }
        .muted { color: #6b6b85; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; }
        .section { margin-bottom: 14px; }

        .logos { margin-bottom: 14px; }
        .logo { max-height: 54px; max-width: 160px; margin-right: 14px; vertical-align: middle; }

        .heading { margin-bottom: 14px; }
        .heading .reference { font-size: 18px; font-weight: bold; margin-right: 8px; vertical-align: middle; }
        .badge {
            display: inline-block; padding: 1px 10px 3px; margin-right: 4px; border-radius: 9px; vertical-align: middle;
            background: #e8f5ee; border: 1px solid #b9dfca; color: #157a45; font-size: 9px;
        }
        .badge-warn { background: #fdf3e2; border-color: #ecd3a5; color: #97621b; }

        .card { border: 1px solid #e4e4ee; border-radius: 6px; }
        .card-title { font-size: 12px; font-weight: bold; padding: 8px 11px; border-bottom: 1px solid #e4e4ee; }
        .card-body { padding: 9px 11px; }
        .name { font-weight: bold; }
        /* The cells themselves are the cards, so all three share the tallest height. */
        .cards td.col { width: 32%; border: 1px solid #e4e4ee; }
        .cards td.gap { width: 2%; }

        .items th { padding: 7px 8px; border-bottom: 1px solid #e4e4ee; color: #6b6b85; font-size: 8px; font-weight: normal; text-transform: uppercase; letter-spacing: 0.6px; }
        .items td { padding: 8px; border-bottom: 1px solid #e4e4ee; }
        .items tr { page-break-inside: avoid; }
        .items th.right { text-align: right; }
        .items th.center { text-align: center; }

        .totals td { padding: 8px 11px; border-bottom: 1px solid #e4e4ee; }
        .totals .grand td { background: #f4f4fa; font-weight: bold; font-size: 13px; border-bottom: none; }

        .keep { page-break-inside: avoid; }
        .footer {
            position: fixed; bottom: -12mm; left: 0; right: 0; height: 9mm;
            border-top: 1px solid #e4e4ee; padding-top: 4px; text-align: center; font-size: 8.5px; color: #82829b;
        }
    </style>
</head>
<body>
@php
    $embedImage = function (?string $path) {
        if (! $path || ! is_file($path)) {
            return null;
        }
        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($path));
    };

    $settings = settings();
    $clientLogo = $settings->client_logo ? $embedImage(storage_path('app/public/'.$settings->client_logo)) : null;
    $appLogo = ($settings->site_logo ? $embedImage(storage_path('app/public/'.$settings->site_logo)) : null)
        ?? $embedImage(public_path('images/logo-dark.png'));

    $stampAmount = (float) ($settings->fiscal_stamp_amount ?? 0);
    $withholdingAmount = (float) $sale->withholding_amount;
    $amountDue = $sale->total_amount + $stampAmount;
    $percent = fn ($rate) => rtrim(rtrim(number_format((float) $rate, 3, '.', ''), '0'), '.');
@endphp

<div class="footer">
    {{ $settings->company_name }} &middot; {{ $sale->reference }}
</div>

{{-- Logos --}}
<div class="logos">
    @if($clientLogo)
        <img class="logo" src="{{ $clientLogo }}" alt="">
    @endif
    @if($appLogo)
        <img class="logo" src="{{ $appLogo }}" alt="">
    @endif
</div>

{{-- Reference and state badges, as on the sale details page --}}
<div class="heading">
    <span class="reference mono">{{ $sale->reference }}</span>
    <span class="badge {{ $sale->status === 'Completed' ? '' : 'badge-warn' }}">{{ $sale->status }}</span>
    <span class="badge {{ $sale->payment_status === 'Paid' ? '' : 'badge-warn' }}">{{ $sale->payment_status }}</span>
</div>

<table class="section cards">
    <tr>
        <td class="col">
                <div class="card-title">{{ __('sales.company_info') }}</div>
                <div class="card-body">
                    <div class="name">{{ $settings->company_name }}</div>
                    <div class="muted">{{ $settings->company_address }}</div>
                    <div class="muted">{{ __('common.email') }}: {{ $settings->company_email }}</div>
                    <div class="muted">{{ __('common.phone') }}: {{ $settings->company_phone }}</div>
                    @if($settings->company_tax_id)
                        <div class="muted">{{ __('withholding.tax_id') }}: {{ $settings->company_tax_id }}</div>
                    @endif
                </div>
        </td>
        <td class="gap"></td>
        <td class="col">
                <div class="card-title">{{ __('sales.customer_info') }}</div>
                <div class="card-body">
                    <div class="name">{{ $customer->customer_name ?? $sale->customer_name }}</div>
                    @if($customer)
                        <div class="muted">{{ $customer->address }}</div>
                        <div class="muted">{{ __('common.email') }}: {{ $customer->customer_email }}</div>
                        <div class="muted">{{ __('common.phone') }}: {{ $customer->customer_phone }}</div>
                        @if($customer->tax_identification_number)
                            <div class="muted">{{ __('withholding.tax_id') }}: {{ $customer->tax_identification_number }}</div>
                        @endif
                    @endif
                </div>
        </td>
        <td class="gap"></td>
        <td class="col">
                <div class="card-title">{{ __('sales.invoice_info') }}</div>
                <div class="card-body">
                    <table>
                        <tr><td class="muted">{{ __('sales.invoice') }}</td><td class="right mono name">INV/{{ $sale->reference }}</td></tr>
                        <tr><td class="muted">{{ __('common.date') }}</td><td class="right">{{ \Carbon\Carbon::parse($sale->date)->format('d M, Y') }}</td></tr>
                        <tr><td class="muted">{{ __('sales.status') }}</td><td class="right">{{ $sale->status }}</td></tr>
                        <tr><td class="muted">{{ __('sales.payment_status') }}</td><td class="right">{{ $sale->payment_status }}</td></tr>
                    </table>
                </div>
        </td>
    </tr>
</table>

<div class="section card">
    <div class="card-title">{{ __('general.products') }}</div>
    <table class="items">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th>{{ __('general.product') }}</th>
                <th class="right" style="width:15%;">{{ __('sales.net_unit_price') }}</th>
                <th class="center" style="width:11%;">{{ __('sales.quantity') }}</th>
                <th class="right" style="width:12%;">{{ __('sales.discount') }}</th>
                <th class="right" style="width:11%;">{{ __('sales.tax') }}</th>
                <th class="right" style="width:15%;">{{ __('sales.sub_total') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleDetails as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="name">{{ $item->product_name }}</div>
                        <div class="muted mono">{{ $item->product_code }}</div>
                    </td>
                    <td class="right mono">{{ format_currency($item->unit_price) }}</td>
                    <td class="center mono">{{ $item->quantity }}</td>
                    <td class="right mono">{{ format_currency($item->product_discount_amount) }}</td>
                    <td class="right mono">{{ format_currency($item->product_tax_amount) }}</td>
                    <td class="right mono name">{{ format_currency($item->sub_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<table class="section keep">
    <tr>
        <td style="width:54%;">
            @if($sale->note)
                <div class="card">
                    <div class="card-title">{{ __('sales.note') }}</div>
                    <div class="card-body muted">{!! nl2br(e($sale->note)) !!}</div>
                </div>
            @endif
        </td>
        <td style="width:4%;"></td>
        <td style="width:42%;">
            <div class="card">
                <table class="totals">
                    <tr>
                        <td class="muted">{{ __('sales.discount') }} ({{ $percent($sale->discount_percentage) }}%)</td>
                        <td class="right mono">{{ format_currency($sale->discount_amount) }}</td>
                    </tr>
                    <tr>
                        <td class="muted">{{ __('sales.tax') }} ({{ $percent($sale->tax_percentage) }}%)</td>
                        <td class="right mono">{{ format_currency($sale->tax_amount) }}</td>
                    </tr>
                    <tr>
                        <td class="muted">{{ __('sales.shipping') }}</td>
                        <td class="right mono">{{ format_currency($sale->shipping_amount) }}</td>
                    </tr>
                    @if($stampAmount > 0)
                        <tr>
                            <td class="muted">{{ __('sales.fiscal_stamp') }}</td>
                            <td class="right mono">{{ format_currency($stampAmount) }}</td>
                        </tr>
                    @endif
                    <tr class="grand">
                        <td>{{ __('sales.grand_total') }}</td>
                        <td class="right mono">{{ format_currency($amountDue) }}</td>
                    </tr>
                    @if($withholdingAmount > 0)
                        @foreach($sale->withholdingTaxes as $line)
                            <tr>
                                <td class="muted">{{ $line->name }} ({{ $percent($line->rate) }}%)</td>
                                <td class="right mono">- {{ format_currency($line->amount) }}</td>
                            </tr>
                        @endforeach
                        <tr class="grand">
                            <td>{{ __('withholding.net_payable') }}</td>
                            <td class="right mono">{{ format_currency($amountDue - $withholdingAmount) }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </td>
    </tr>
</table>

@if($settings->invoice_legal_mention)
    <div class="keep muted">{!! nl2br(e($settings->invoice_legal_mention)) !!}</div>
@endif
</body>
</html>

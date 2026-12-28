<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('product.barcode') }}</title>
    <style>
        body { margin: 0; font-family: Helvetica, Arial, sans-serif; color: #000; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        tr { page-break-inside: avoid; }
        td { border: 1px dashed #bbb; padding: 10px 6px; text-align: center; vertical-align: middle; overflow: hidden; }
        td.empty { border: 0; }
        p { margin: 0; }
        svg { max-width: 100%; }
        .name { font-size: 13px; font-weight: bold; margin-bottom: 6px; white-space: nowrap; overflow: hidden; }
        .code { font-size: 12px; margin-top: 4px; }
        .price { font-size: 14px; font-weight: bold; margin-top: 4px; }
    </style>
</head>
<body>
<table>
    @foreach(array_chunk($labels, 4) as $row)
        <tr>
            @foreach($row as $label)
                <td>
                    @if($showName)
                        <p class="name">{{ $label['name'] }}</p>
                    @endif
                    <div>{!! $label['svg'] !!}</div>
                    @if($showCode)
                        <p class="code">{{ $label['code'] }}</p>
                    @endif
                    @if($showPrice)
                        <p class="price">{{ __('product.price') }}: {{ format_currency($label['price']) }}</p>
                    @endif
                </td>
            @endforeach
            @for($i = count($row); $i < 4; $i++)
                <td class="empty"></td>
            @endfor
        </tr>
    @endforeach
</table>
</body>
</html>

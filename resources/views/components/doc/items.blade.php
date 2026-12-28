{{-- Priced line items of a document. --}}
@props(['items'])

<x-report.panel :title="__('general.products')">
    <div class="overflow-x-auto max-md:p-3">
        <table class="report-table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('general.product') }}</th>
                    <th scope="col" class="!text-end">{{ __('sales.net_unit_price') }}</th>
                    <th scope="col" class="!text-center">{{ __('sales.quantity') }}</th>
                    <th scope="col" class="!text-end">{{ __('sales.discount') }}</th>
                    <th scope="col" class="!text-end">{{ __('sales.tax') }}</th>
                    <th scope="col" class="!text-end">{{ __('sales.sub_total') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td data-label="#">{{ $loop->iteration }}</td>
                        <td data-label="{{ __('general.product') }}">
                            <div>
                                <div class="font-semibold">{{ $item->product_name }}</div>
                                <span class="font-mono text-[11px] text-body">{{ $item->product_code }}</span>
                            </div>
                        </td>
                        <td class="!text-end font-mono" data-label="{{ __('sales.net_unit_price') }}">{{ format_currency($item->unit_price) }}</td>
                        <td class="!text-center font-mono" data-label="{{ __('sales.quantity') }}">{{ $item->quantity }}</td>
                        <td class="!text-end font-mono" data-label="{{ __('sales.discount') }}">{{ format_currency($item->product_discount_amount) }}</td>
                        <td class="!text-end font-mono" data-label="{{ __('sales.tax') }}">{{ format_currency($item->product_tax_amount) }}</td>
                        <td class="!text-end font-mono font-semibold" data-label="{{ __('sales.sub_total') }}">{{ format_currency($item->sub_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-report.panel>

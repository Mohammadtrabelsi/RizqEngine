{{-- Priced line items of a document. --}}
@props(['items'])

<x-report.panel :title="__('general.products')">
    <div class="overflow-x-auto max-md:p-3">
        <x-ui.view-toggle />
        <div class="data-list" role="table">
            <div class="dl-head" role="rowgroup">
                <div class="dl-row" role="row">
                    <div class="dl-th" role="columnheader">#</div>
                    <div class="dl-th" role="columnheader">{{ __('general.product') }}</div>
                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.net_unit_price') }}</div>
                    <div class="dl-th !text-center" role="columnheader">{{ __('sales.quantity') }}</div>
                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.discount') }}</div>
                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.tax') }}</div>
                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.sub_total') }}</div>
                </div>
            </div>
            <div class="dl-body" role="rowgroup">
                @foreach($items as $item)
                    <div class="dl-row" role="row">
                        <div class="dl-td" data-label="#" role="cell">{{ $loop->iteration }}</div>
                        <div class="dl-td" data-label="{{ __('general.product') }}" role="cell">
                            <div>
                                <div class="font-semibold">{{ $item->product_name }}</div>
                                <span class="font-mono text-[11px] text-body">{{ $item->product_code }}</span>
                            </div>
                        </div>
                        <div class="dl-td !text-end font-mono" data-label="{{ __('sales.net_unit_price') }}" role="cell">{{ format_currency($item->unit_price) }}</div>
                        <div class="dl-td !text-center font-mono" data-label="{{ __('sales.quantity') }}" role="cell">{{ $item->quantity }}</div>
                        <div class="dl-td !text-end font-mono" data-label="{{ __('sales.discount') }}" role="cell">{{ format_currency($item->product_discount_amount) }}</div>
                        <div class="dl-td !text-end font-mono" data-label="{{ __('sales.tax') }}" role="cell">{{ format_currency($item->product_tax_amount) }}</div>
                        <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('sales.sub_total') }}" role="cell">{{ format_currency($item->sub_total) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-report.panel>

<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.products-above-high-stock-level')" :value="$highStockCount" />
    </div>

    <x-report.panel :paginator="$products">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('report.product') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.category') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.in-stock') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.high-stock-level') }}</div>
                        <div class="dl-th text-center" role="columnheader">{{ __('report.status') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($products as $product)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('report.product') }}" role="cell">{{ $product->product_name }}</div>
                            <div class="dl-td font-mono text-body" data-label="{{ __('report.reference') }}" role="cell">{{ $product->product_code }}</div>
                            <div class="dl-td" data-label="{{ __('report.category') }}" role="cell">{{ optional($product->category)->category_name }}</div>
                            <div class="dl-td text-end font-mono font-semibold text-accent" data-label="{{ __('report.in-stock') }}" role="cell">{{ $product->product_quantity }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.high-stock-level') }}" role="cell">{{ $product->product_stock_alert_max }}</div>
                            <div class="dl-td text-center" data-label="{{ __('report.status') }}" role="cell"><x-report.badge tone="accent">{{ __('report.high-stock') }}</x-report.badge></div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-products-above-high-stock-level') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

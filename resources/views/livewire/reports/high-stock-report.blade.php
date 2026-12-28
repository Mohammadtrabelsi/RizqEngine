<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.products-above-high-stock-level')" :value="$highStockCount" />
    </div>

    <x-report.panel :paginator="$products">
        <div>
            <div class="report-cards">
                @forelse($products as $product)
                    <div class="report-card">
                        <div class="report-field font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</div>
                        <div class="report-field font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</div>
                        <div class="report-field" data-label="{{ __('report.category') }}">{{ optional($product->category)->category_name }}</div>
                        <div class="report-field text-end font-mono font-semibold text-accent" data-label="{{ __('report.in-stock') }}">{{ $product->product_quantity }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.high-stock-level') }}">{{ $product->product_stock_alert_max }}</div>
                        <div class="report-field text-center" data-label="{{ __('report.status') }}"><x-report.badge tone="accent">{{ __('report.high-stock') }}</x-report.badge></div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.no-products-above-high-stock-level') }}</div>
                @endforelse
            </div>
        </div>
    </x-report.panel>
</x-report.page>

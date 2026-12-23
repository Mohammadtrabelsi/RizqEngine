<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.products-above-high-stock-level')" :value="$highStockCount" />
    </div>

    <x-report.panel :paginator="$products">
        <div class="overflow-x-auto max-md:p-3">
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.product') }}</th>
                        <th scope="col">{{ __('report.reference') }}</th>
                        <th scope="col">{{ __('report.category') }}</th>
                        <th scope="col" class="text-end">{{ __('report.in-stock') }}</th>
                        <th scope="col" class="text-end">{{ __('report.high-stock-level') }}</th>
                        <th scope="col" class="text-center">{{ __('report.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</td>
                            <td class="font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</td>
                            <td data-label="{{ __('report.category') }}">{{ optional($product->category)->category_name }}</td>
                            <td class="text-end font-mono font-semibold text-accent" data-label="{{ __('report.in-stock') }}">{{ $product->product_quantity }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.high-stock-level') }}">{{ $product->product_stock_alert_max }}</td>
                            <td class="text-center" data-label="{{ __('report.status') }}"><x-report.badge tone="accent">{{ __('report.high-stock') }}</x-report.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">{{ __('report.no-products-above-high-stock-level') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

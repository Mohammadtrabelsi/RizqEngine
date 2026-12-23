<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-kpi-card :label="__('report.products-at-or-below-alert-level')" :value="$lowStockCount" tone="warn" />
        <x-kpi-card :label="__('report.out-of-stock')" :value="$outOfStockCount" />
    </div>

    <label class="m-0 flex w-fit items-center gap-2 rounded-full bg-canvas-2 px-3.5 py-2 text-xs font-semibold text-ink-3">
        <input wire:model.live="only_out_of_stock" type="checkbox" id="only_out_of_stock">
        {{ __('report.show-only-out-of-stock-products') }}
    </label>

    <x-report.panel :paginator="$products">
        <div class="overflow-x-auto max-md:p-3">
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.product') }}</th>
                        <th scope="col">{{ __('report.reference') }}</th>
                        <th scope="col">{{ __('report.category') }}</th>
                        <th scope="col" class="text-end">{{ __('report.in-stock') }}</th>
                        <th scope="col" class="text-end">{{ __('report.alert-level') }}</th>
                        <th scope="col" class="text-center">{{ __('report.status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</td>
                            <td class="font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</td>
                            <td data-label="{{ __('report.category') }}">{{ optional($product->category)->category_name }}</td>
                            <td class="text-end font-mono {{ $product->product_quantity <= 0 ? 'text-danger font-semibold' : '' }}" data-label="{{ __('report.in-stock') }}">{{ $product->product_quantity }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.alert-level') }}">{{ $product->product_stock_alert }}</td>
                            <td class="text-center" data-label="{{ __('report.status') }}"><x-report.badge :tone="$product->product_quantity <= 0 ? 'danger' : 'warn'">{{ $product->product_quantity <= 0 ? __('report.out-of-stock') : __('report.low-stock') }}</x-report.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">{{ __('report.all-products-above-alert-level') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

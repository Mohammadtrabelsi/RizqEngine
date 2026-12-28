<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2">
        <x-kpi-card :label="__('report.products-at-or-below-alert-level')" :value="$lowStockCount" tone="warn" />
        <x-kpi-card :label="__('report.out-of-stock')" :value="$outOfStockCount" />
    </div>

    <label class="m-0 flex w-fit items-center gap-2 rounded-ctl bg-canvas-2 px-3.5 py-2 text-xs font-semibold text-ink-3">
        <input wire:model.live="only_out_of_stock" type="checkbox" id="only_out_of_stock">
        {{ __('report.show-only-out-of-stock-products') }}
    </label>

    <x-report.panel :paginator="$products">
        <div>
            <div class="report-cards">
                @forelse($products as $product)
                    <div class="report-card">
                        <div class="report-field font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</div>
                        <div class="report-field font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</div>
                        <div class="report-field" data-label="{{ __('report.category') }}">{{ optional($product->category)->category_name }}</div>
                        <div class="report-field text-end font-mono {{ $product->product_quantity <= 0 ? 'text-danger font-semibold' : '' }}" data-label="{{ __('report.in-stock') }}">{{ $product->product_quantity }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.alert-level') }}">{{ $product->product_stock_alert }}</div>
                        <div class="report-field text-center" data-label="{{ __('report.status') }}"><x-report.badge :tone="$product->product_quantity <= 0 ? 'danger' : 'warn'">{{ $product->product_quantity <= 0 ? __('report.out-of-stock') : __('report.low-stock') }}</x-report.badge></div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.all-products-above-alert-level') }}</div>
                @endforelse
            </div>
        </div>
    </x-report.panel>
</x-report.page>

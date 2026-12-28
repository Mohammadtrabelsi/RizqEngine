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
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('report.product') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.category') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.in-stock') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.alert-level') }}</div>
                        <div class="dl-th text-center" role="columnheader">{{ __('report.status') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($products as $product)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('report.product') }}" role="cell">{{ $product->product_name }}</div>
                            <div class="dl-td font-mono text-body" data-label="{{ __('report.reference') }}" role="cell">{{ $product->product_code }}</div>
                            <div class="dl-td" data-label="{{ __('report.category') }}" role="cell">{{ optional($product->category)->category_name }}</div>
                            <div class="dl-td text-end font-mono {{ $product->product_quantity <= 0 ? 'text-danger font-semibold' : '' }}" data-label="{{ __('report.in-stock') }}" role="cell">{{ $product->product_quantity }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.alert-level') }}" role="cell">{{ $product->product_stock_alert }}</div>
                            <div class="dl-td text-center" data-label="{{ __('report.status') }}" role="cell"><x-report.badge :tone="$product->product_quantity <= 0 ? 'danger' : 'warn'">{{ $product->product_quantity <= 0 ? __('report.out-of-stock') : __('report.low-stock') }}</x-report.badge></div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.all-products-above-alert-level') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

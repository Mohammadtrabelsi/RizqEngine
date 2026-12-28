<x-report.page>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.units-in-stock')" :value="$totalQuantity" />
        <x-kpi-card :label="__('report.value-at-cost')" :value="format_currency($totalCostValue)" />
        <x-kpi-card :label="__('report.value-at-retail')" :value="format_currency($totalRetailValue)" />
        <x-kpi-card :label="__('report.potential-profit')" :value="format_currency($potentialProfit)" />
    </div>

    <div class="flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-white p-[18px]">
        <x-report.field :label="__('report.product')" name="search" class="grow">
            <input id="search" wire:model.live="search" type="text" class="report-input" placeholder="{{ __('report.search-by-name-or-code') }}">
        </x-report.field>
        <x-report.field :label="__('report.category')" name="category_id">
            <select id="category_id" name="category_id" wire:model.live="category_id" class="report-input">
                <option value="">{{ __('report.select-category') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                @endforeach
            </select>
        </x-report.field>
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
                        <div class="dl-th text-end" role="columnheader">{{ __('report.quantity') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.unit-cost') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.stock-value-cost') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.stock-value-retail') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($products as $product)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('report.product') }}" role="cell">{{ $product->product_name }}</div>
                            <div class="dl-td font-mono text-body" data-label="{{ __('report.reference') }}" role="cell">{{ $product->product_code }}</div>
                            <div class="dl-td" data-label="{{ __('report.category') }}" role="cell">{{ optional($product->category)->category_name }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.quantity') }}" role="cell">{{ $product->product_quantity }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.unit-cost') }}" role="cell">{{ format_currency($product->product_cost) }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('report.stock-value-cost') }}" role="cell">{{ format_currency($product->product_quantity * $product->product_cost) }}</div>
                            <div class="dl-td text-end font-mono font-semibold text-ok" data-label="{{ __('report.stock-value-retail') }}" role="cell">{{ format_currency($product->product_quantity * $product->product_price) }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-products-found') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

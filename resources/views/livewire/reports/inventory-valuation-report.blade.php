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
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.product') }}</th>
                        <th scope="col">{{ __('report.reference') }}</th>
                        <th scope="col">{{ __('report.category') }}</th>
                        <th scope="col" class="text-end">{{ __('report.quantity') }}</th>
                        <th scope="col" class="text-end">{{ __('report.unit-cost') }}</th>
                        <th scope="col" class="text-end">{{ __('report.stock-value-cost') }}</th>
                        <th scope="col" class="text-end">{{ __('report.stock-value-retail') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</td>
                            <td class="font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</td>
                            <td data-label="{{ __('report.category') }}">{{ optional($product->category)->category_name }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.quantity') }}">{{ $product->product_quantity }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.unit-cost') }}">{{ format_currency($product->product_cost) }}</td>
                            <td class="text-end font-mono font-semibold" data-label="{{ __('report.stock-value-cost') }}">{{ format_currency($product->product_quantity * $product->product_cost) }}</td>
                            <td class="text-end font-mono font-semibold text-ok" data-label="{{ __('report.stock-value-retail') }}">{{ format_currency($product->product_quantity * $product->product_price) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="report-empty">{{ __('report.no-products-found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

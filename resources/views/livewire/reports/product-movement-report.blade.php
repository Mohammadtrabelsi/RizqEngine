<x-report.page>
    <x-report.filters :submit="__('report.generate-report')">
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.ranking')" name="direction">
            <select id="direction" name="direction" wire:model="direction" class="report-input">
                <option value="fast">{{ __('report.fast-moving') }}</option>
                <option value="slow">{{ __('report.slow-moving') }}</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('report.show-top')" name="limit">
            <select id="limit" name="limit" wire:model="limit" class="report-input">
                <option value="10">{{ __('report.top-10') }}</option>
                <option value="25">{{ __('report.top-25') }}</option>
                <option value="50">{{ __('report.top-50') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    <x-report.panel :title="$direction === 'slow' ? __('report.slow-moving-products') : __('report.fast-moving-products')">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th text-center" role="columnheader">{{ __('report.ranking') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.product') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.units-sold') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.current-stock') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($products as $index => $product)
                        <div class="dl-row" role="row">
                            <div class="dl-td text-center font-mono font-semibold" data-label="{{ __('report.ranking') }}" role="cell">{{ $index + 1 }}</div>
                            <div class="dl-td font-semibold" data-label="{{ __('report.product') }}" role="cell">{{ $product->product_name }}</div>
                            <div class="dl-td font-mono text-body" data-label="{{ __('report.reference') }}" role="cell">{{ $product->product_code }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('report.units-sold') }}" role="cell">{{ $product->units_sold }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.current-stock') }}" role="cell">{{ $product->product_quantity }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-sales-data') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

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
        <div>
            <div class="report-cards">
                @forelse($products as $index => $product)
                    <div class="report-card">
                        <div class="report-field text-center font-mono font-semibold" data-label="{{ __('report.ranking') }}">{{ $index + 1 }}</div>
                        <div class="report-field font-semibold" data-label="{{ __('report.product') }}">{{ $product->product_name }}</div>
                        <div class="report-field font-mono text-body" data-label="{{ __('report.reference') }}">{{ $product->product_code }}</div>
                        <div class="report-field text-end font-mono font-semibold" data-label="{{ __('report.units-sold') }}">{{ $product->units_sold }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.current-stock') }}">{{ $product->product_quantity }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.no-sales-data') }}</div>
                @endforelse
            </div>
        </div>
    </x-report.panel>
</x-report.page>

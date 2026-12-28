<x-report.page>
    <x-report.filters :submit="__('report.generate-report')">
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.group-by')" name="grouping">
            <select id="grouping" name="grouping" wire:model="grouping" class="report-input">
                <option value="day">{{ __('report.daily') }}</option>
                <option value="week">{{ __('report.weekly') }}</option>
                <option value="month">{{ __('report.monthly') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.sales')" :value="format_currency($totals['sales'])" />
        <x-kpi-card :label="__('report.purchases')" :value="format_currency($totals['purchases'])" />
        <x-kpi-card :label="__('report.outings')" :value="format_currency($totals['outings'])" />
        <x-kpi-card :label="__('report.expenses')" :value="format_currency($totals['expenses'])" />
    </div>

    <x-report.panel :title="__('report.breakdown-by-period')">
        <div>
            <div class="report-cards">
                @forelse($rows as $row)
                    <div class="report-card">
                        <div class="report-field font-semibold" data-label="{{ __('report.period') }}">{{ $row['label'] }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.sales') }}">{{ format_currency($row['sales']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.purchases') }}">{{ format_currency($row['purchases']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.outings') }}">{{ format_currency($row['outings']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.expenses') }}">{{ format_currency($row['expenses']) }}</div>
                        <div class="report-field text-end font-mono font-semibold {{ $row['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}">{{ format_currency($row['balance']) }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.no-data-available') }}</div>
                @endforelse
                @if (! empty($rows))
                    <div class="report-card report-card--total">
                        <div class="report-field" data-label="{{ __('report.total') }}">{{ __('report.total') }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.sales') }}">{{ format_currency($totals['sales']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.purchases') }}">{{ format_currency($totals['purchases']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.outings') }}">{{ format_currency($totals['outings']) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.expenses') }}">{{ format_currency($totals['expenses']) }}</div>
                        <div class="report-field text-end font-mono {{ $totals['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}">{{ format_currency($totals['balance']) }}</div>
                    </div>
                @endif
            </div>
        </div>
    </x-report.panel>
</x-report.page>

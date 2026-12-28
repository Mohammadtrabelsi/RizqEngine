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
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('report.period') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.sales') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.purchases') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.outings') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.expenses') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.balance') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($rows as $row)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('report.period') }}" role="cell">{{ $row['label'] }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.sales') }}" role="cell">{{ format_currency($row['sales']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.purchases') }}" role="cell">{{ format_currency($row['purchases']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.outings') }}" role="cell">{{ format_currency($row['outings']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.expenses') }}" role="cell">{{ format_currency($row['expenses']) }}</div>
                            <div class="dl-td text-end font-mono font-semibold {{ $row['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}" role="cell">{{ format_currency($row['balance']) }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-data-available') }}</div></div>
                    @endforelse
                </div>
                <div class="dl-foot" role="rowgroup">
                    @if (! empty($rows))
                        <div class="dl-row" role="row">
                            <div class="dl-td" data-label="{{ __('report.total') }}" role="cell">{{ __('report.total') }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.sales') }}" role="cell">{{ format_currency($totals['sales']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.purchases') }}" role="cell">{{ format_currency($totals['purchases']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.outings') }}" role="cell">{{ format_currency($totals['outings']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.expenses') }}" role="cell">{{ format_currency($totals['expenses']) }}</div>
                            <div class="dl-td text-end font-mono {{ $totals['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}" role="cell">{{ format_currency($totals['balance']) }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

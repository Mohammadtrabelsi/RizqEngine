<x-report.page>
    <x-report.filters :submit="__('reports.filter_report')">
        <x-report.field :label="__('reports.start_date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('reports.end_date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
    </x-report.filters>

    @if($rows->isNotEmpty())
        <div class="grid gap-5">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-kpi-card :label="__('expense.expenses')" :value="number_format($summary['count'])" />
            <x-kpi-card :label="__('report.total')" :value="format_currency($summary['total_amount'])" />
        </div>

        <x-report.panel>
            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('expense.driver') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('expense.expenses') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('report.total') }}</div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @foreach($rows as $row)
                            <div class="dl-row" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('expense.driver') }}" role="cell">{{ $row->name }}{{ $row->phone ? ' — '.$row->phone : '' }}</div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('expense.expenses') }}" role="cell">{{ number_format($row->count) }}</div>
                                <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('report.total') }}" role="cell">{{ format_currency($row->total_amount) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="dl-foot" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-td" data-label="{{ __('report.total') }}" role="cell">{{ __('report.total') }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('expense.expenses') }}" role="cell">{{ number_format($summary['count']) }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.total') }}" role="cell">{{ format_currency($summary['total_amount']) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </x-report.panel>
        </div>
    @else
        <x-report.panel>
            <p class="m-0 px-5 py-10 text-center text-[13px] text-body">{{ __('report.no-data-available') }}</p>
        </x-report.panel>
    @endif
</x-report.page>

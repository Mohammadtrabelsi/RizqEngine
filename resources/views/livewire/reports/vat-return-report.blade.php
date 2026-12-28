<x-report.page>
    <x-report.filters>
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
    </x-report.filters>

    <div class="grid items-start gap-4 xl:grid-cols-2">
    <x-report.panel :title="__('reports.vat_collected')">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('reports.vat_rate') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('reports.vat_base') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('reports.vat_amount') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($report['collected'] as $line)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-mono" data-label="{{ __('reports.vat_rate') }}" role="cell">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('reports.vat_base') }}" role="cell">{{ format_currency($line['base']) }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('reports.vat_amount') }}" role="cell">{{ format_currency($line['vat']) }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('reports.vat_no_data') }}</div></div>
                    @endforelse
                </div>
                <div class="dl-foot" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-td dl-full" role="cell">{{ __('reports.vat_total') }}</div>
                        <div class="dl-td text-end font-mono" data-label="{{ __('reports.vat_base') }}" role="cell">{{ format_currency($report['collected_total']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-report.panel>
    <x-report.panel :title="__('reports.vat_deductible')">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('reports.vat_rate') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('reports.vat_base') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('reports.vat_amount') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($report['deductible'] as $line)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-mono" data-label="{{ __('reports.vat_rate') }}" role="cell">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('reports.vat_base') }}" role="cell">{{ format_currency($line['base']) }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('reports.vat_amount') }}" role="cell">{{ format_currency($line['vat']) }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('reports.vat_no_data') }}</div></div>
                    @endforelse
                </div>
                <div class="dl-foot" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-td dl-full" role="cell">{{ __('reports.vat_total') }}</div>
                        <div class="dl-td text-end font-mono" data-label="{{ __('reports.vat_base') }}" role="cell">{{ format_currency($report['deductible_total']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-report.panel>
    </div>

    <section class="flex flex-wrap items-center justify-between gap-3 rounded-card border border-hairline bg-white p-5">
        <span class="font-mono text-[10.5px] font-semibold uppercase tracking-micro text-body">{{ $report['is_credit'] ? __('reports.vat_credit') : __('reports.vat_due') }}</span>
        <span class="font-mono text-[28px] font-semibold tracking-num {{ $report['is_credit'] ? 'text-ok' : 'text-danger' }}">{{ format_currency(abs($report['vat_due'])) }}</span>
    </section>
</x-report.page>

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
        <div>
            <div class="report-cards">
                @forelse($report['collected'] as $line)
                    <div class="report-card">
                        <div class="report-field font-mono" data-label="{{ __('reports.vat_rate') }}">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('reports.vat_base') }}">{{ format_currency($line['base']) }}</div>
                        <div class="report-field text-end font-mono font-semibold" data-label="{{ __('reports.vat_amount') }}">{{ format_currency($line['vat']) }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('reports.vat_no_data') }}</div>
                @endforelse
                <div class="report-card report-card--total">
                    <div class="report-field">{{ __('reports.vat_total') }}</div>
                    <div class="report-field text-end font-mono">{{ format_currency($report['collected_total']) }}</div>
                </div>
            </div>
        </div>
    </x-report.panel>
    <x-report.panel :title="__('reports.vat_deductible')">
        <div>
            <div class="report-cards">
                @forelse($report['deductible'] as $line)
                    <div class="report-card">
                        <div class="report-field font-mono" data-label="{{ __('reports.vat_rate') }}">{{ rtrim(rtrim(number_format($line['rate'], 2), '0'), '.') }}%</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('reports.vat_base') }}">{{ format_currency($line['base']) }}</div>
                        <div class="report-field text-end font-mono font-semibold" data-label="{{ __('reports.vat_amount') }}">{{ format_currency($line['vat']) }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('reports.vat_no_data') }}</div>
                @endforelse
                <div class="report-card report-card--total">
                    <div class="report-field">{{ __('reports.vat_total') }}</div>
                    <div class="report-field text-end font-mono">{{ format_currency($report['deductible_total']) }}</div>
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

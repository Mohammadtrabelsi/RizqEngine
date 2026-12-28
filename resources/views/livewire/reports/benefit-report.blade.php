<x-report.page>
    <x-report.filters :submit="__('report.generate-report')">
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
    </x-report.filters>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-kpi-card :label="__('report.net-revenue')" :value="format_currency($recap['net_revenue'])" />
        <x-kpi-card :label="__('report.periodic-charges')" :value="format_currency($recap['charges'])" />
        <x-kpi-card :label="__('report.benefit')" :value="format_currency($recap['benefit'])" />
        <x-kpi-card :label="__('report.excluded-due')" :value="format_currency($recap['incomplete_due'])" :tone="$recap['incomplete_count'] ? 'warn' : 'default'" />
    </div>

    <x-report.panel :title="__('report.recap')">
        <div>
            <div class="report-cards">
                @foreach ([
                    ['paid-sales', 'sales', ' ('.$recap['sales_count'].')', false],
                    ['sale-returns', 'sale_returns', '', false],
                    ['net-revenue', 'net_revenue', '', true],
                    ['cost-of-goods', 'cost_of_goods', '', false],
                    ['gross-benefit', 'gross_benefit', '', true],
                    ['fixed-payments', 'fixed_payments', '', false],
                    ['expenses', 'expenses', '', false],
                    ['outings', 'outings', '', false],
                    ['periodic-charges', 'charges', '', true],
                    ['benefit', 'benefit', '', true],
                ] as [$label, $key, $suffix, $strong])
                    <div @class(['report-card', 'font-semibold' => $strong])>
                        <div class="report-field">{{ __('report.'.$label) }}{{ $suffix }}</div>
                        <div @class(['report-field', 'text-end font-mono', 'text-danger' => $key === 'benefit' && $recap[$key] < 0, 'text-ok' => $key === 'benefit' && $recap[$key] >= 0])>{{ format_currency($recap[$key]) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </x-report.panel>

    <x-report.panel :title="__('report.excluded-sales').' ('.$recap['incomplete_count'].')'">
        <div>
            <div class="report-cards">
                @forelse($incompleteSales as $sale)
                    <div class="report-card">
                        <div class="report-field" data-label="{{ __('report.date') }}">{{ \Illuminate\Support\Carbon::parse($sale->date)->format('d M, Y') }}</div>
                        <div class="report-field" data-label="{{ __('report.reference') }}">{{ $sale->reference }}</div>
                        <div class="report-field" data-label="{{ __('report.customer') }}">{{ $sale->customer_name }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.total') }}">{{ format_currency($sale->total_amount) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.paid') }}">{{ format_currency($sale->paid_amount) }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.due') }}">{{ format_currency($sale->due_amount) }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.no-data-available') }}</div>
                @endforelse
            </div>
        </div>
    </x-report.panel>
</x-report.page>

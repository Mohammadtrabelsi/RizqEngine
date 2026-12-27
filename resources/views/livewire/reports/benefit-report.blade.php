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
        <div class="overflow-x-auto max-md:p-3">
            <table class="report-table">
                <tbody>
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
                        <tr @class(['font-semibold' => $strong])>
                            <td>{{ __('report.'.$label) }}{{ $suffix }}</td>
                            <td @class(['text-end font-mono', 'text-danger' => $key === 'benefit' && $recap[$key] < 0, 'text-ok' => $key === 'benefit' && $recap[$key] >= 0])>{{ format_currency($recap[$key]) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-report.panel>

    <x-report.panel :title="__('report.excluded-sales').' ('.$recap['incomplete_count'].')'">
        <div class="overflow-x-auto max-md:p-3">
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.date') }}</th>
                        <th scope="col">{{ __('report.reference') }}</th>
                        <th scope="col">{{ __('report.customer') }}</th>
                        <th scope="col" class="text-end">{{ __('report.total') }}</th>
                        <th scope="col" class="text-end">{{ __('report.paid') }}</th>
                        <th scope="col" class="text-end">{{ __('report.due') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incompleteSales as $sale)
                        <tr>
                            <td data-label="{{ __('report.date') }}">{{ \Illuminate\Support\Carbon::parse($sale->date)->format('d M, Y') }}</td>
                            <td data-label="{{ __('report.reference') }}">{{ $sale->reference }}</td>
                            <td data-label="{{ __('report.customer') }}">{{ $sale->customer_name }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.total') }}">{{ format_currency($sale->total_amount) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.paid') }}">{{ format_currency($sale->paid_amount) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.due') }}">{{ format_currency($sale->due_amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">{{ __('report.no-data-available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

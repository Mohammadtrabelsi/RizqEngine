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
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.period') }}</th>
                        <th scope="col" class="text-end">{{ __('report.sales') }}</th>
                        <th scope="col" class="text-end">{{ __('report.purchases') }}</th>
                        <th scope="col" class="text-end">{{ __('report.outings') }}</th>
                        <th scope="col" class="text-end">{{ __('report.expenses') }}</th>
                        <th scope="col" class="text-end">{{ __('report.balance') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td class="font-semibold" data-label="{{ __('report.period') }}">{{ $row['label'] }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.sales') }}">{{ format_currency($row['sales']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.purchases') }}">{{ format_currency($row['purchases']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.outings') }}">{{ format_currency($row['outings']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.expenses') }}">{{ format_currency($row['expenses']) }}</td>
                            <td class="text-end font-mono font-semibold {{ $row['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}">{{ format_currency($row['balance']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="report-empty">{{ __('report.no-data-available') }}</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    @if (! empty($rows))
                        <tr>
                            <td data-label="{{ __('report.total') }}">{{ __('report.total') }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.sales') }}">{{ format_currency($totals['sales']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.purchases') }}">{{ format_currency($totals['purchases']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.outings') }}">{{ format_currency($totals['outings']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.expenses') }}">{{ format_currency($totals['expenses']) }}</td>
                            <td class="text-end font-mono {{ $totals['balance'] >= 0 ? 'text-ok' : 'text-danger' }}" data-label="{{ __('report.balance') }}">{{ format_currency($totals['balance']) }}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

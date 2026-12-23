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
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('expense.driver') }}</th>
                            <th scope="col" class="text-end">{{ __('expense.expenses') }}</th>
                            <th scope="col" class="text-end">{{ __('report.total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <td class="font-semibold" data-label="{{ __('expense.driver') }}">{{ $row->name }}{{ $row->phone ? ' — '.$row->phone : '' }}</td>
                                <td class="text-end font-mono" data-label="{{ __('expense.expenses') }}">{{ number_format($row->count) }}</td>
                                <td class="text-end font-mono font-semibold" data-label="{{ __('report.total') }}">{{ format_currency($row->total_amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td data-label="{{ __('report.total') }}">{{ __('report.total') }}</td>
                            <td class="text-end font-mono" data-label="{{ __('expense.expenses') }}">{{ number_format($summary['count']) }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.total') }}">{{ format_currency($summary['total_amount']) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-report.panel>
        </div>
    @else
        <x-report.panel>
            <p class="m-0 px-5 py-10 text-center text-[13px] text-body">{{ __('report.no-data-available') }}</p>
        </x-report.panel>
    @endif
</x-report.page>

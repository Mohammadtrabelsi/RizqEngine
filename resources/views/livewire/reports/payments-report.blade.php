<x-report.page>
    <x-report.filters :submit="__('reports.filter_report')">
        <x-report.field :label="__('reports.start_date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('reports.end_date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('reports.payments')" name="payments">
            <select id="payments" name="payments" wire:model.live="payments" class="report-input">
                <option value="">{{ __('reports.select_payments') }}</option>
                <option value="sale">Sales</option>
                <option value="sale_return">Sale Returns</option>
                <option value="purchase">Purchase</option>
                <option value="purchase_return">Purchase Returns</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('reports.payment_method')" name="payment_method">
            <select id="payment_method" name="payment_method" wire:model="payment_method" class="report-input">
                <option value="">{{ __('reports.select_payment_method') }}</option>
                <option value="Cash">{{ __('reports.cash') }}</option>
                <option value="Credit Card">{{ __('reports.credit_card') }}</option>
                <option value="Bank Transfer">{{ __('reports.bank_transfer') }}</option>
                <option value="Cheque">{{ __('reports.cheque') }}</option>
                <option value="Other">{{ __('reports.other') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    @if($information->isNotEmpty())
        <div class="grid gap-5">
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-kpi-card :label="__('reports.payments')" :value="number_format($summary['count'])" />
            <x-kpi-card :label="__('report.total')" :value="format_currency($summary['total_amount'])" />
        </div>

        <x-report.panel :paginator="$information">
            <div>
                <div class="report-cards">
                    @forelse($information as $data)
                        <div class="report-card">
                            <div class="report-field font-mono text-ink-3" data-label="{{ __('report.reference') }}">{{ $data->reference }}</div>
                            <div class="report-field" data-label="{{ __('report.date') }}">{{ \Carbon\Carbon::parse($data->date)->format('d M, Y') }}</div>
                            <div class="report-field font-semibold" data-label="{{ ucwords(str_replace('_', ' ', $payments)) }}">@if($payments == 'sale') {{ $data->sale->reference }} @elseif($payments == 'purchase') {{ $data->purchase->reference }} @elseif($payments == 'sale_return') {{ $data->saleReturn->reference }} @elseif($payments == 'purchase_return') {{ $data->purchaseReturn->reference }} @endif</div>
                            <div class="report-field" data-label="{{ __('reports.payment_method') }}">{{ $data->payment_method }}</div>
                            <div class="report-field text-end font-mono font-semibold" data-label="{{ __('report.total') }}">{{ format_currency($data->amount) }}</div>
                        </div>
                    @empty
                        <div class="report-empty">{{ __('report.no-data-available') }}</div>
                    @endforelse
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

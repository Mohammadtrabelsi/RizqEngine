<x-report.page>
    <x-report.filters :submit="__('report.generate-report')">
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
    </x-report.filters>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <x-kpi-card :label="__('report.sales')" :value="format_currency($sales_amount)" :chip="(string) $total_sales" />
        <x-kpi-card :label="__('report.sale-returns')" :value="format_currency($sale_returns_amount)" :chip="(string) $total_sale_returns" />
        <x-kpi-card :label="__('report.profit')" :value="format_currency($profit_amount)" />
        <x-kpi-card :label="__('report.purchases')" :value="format_currency($purchases_amount)" :chip="(string) $total_purchases" />
        <x-kpi-card :label="__('report.purchase-returns')" :value="format_currency($purchase_returns_amount)" :chip="(string) $total_purchase_returns" />
        <x-kpi-card :label="__('report.expenses')" :value="format_currency($expenses_amount)" />
        <x-kpi-card :label="__('report.payments-received')" :value="format_currency($payments_received_amount)" />
        <x-kpi-card :label="__('report.payments-sent')" :value="format_currency($payments_sent_amount)" />
        <x-kpi-card :label="__('report.payments-net')" :value="format_currency($payments_net_amount)" />
    </div>
</x-report.page>

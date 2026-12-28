<x-report.page>
    <x-report.filters :submit="__('sale-return.filter_report')">
        <x-report.field :label="__('sale-return.start_date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('sale-return.end_date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('sale-return.customer')" name="customer_id">
            <select id="customer_id" name="customer_id" wire:model="customer_id" class="report-input">
                <option value="">{{ __('sale-return.select_customer') }}</option>
                @foreach($customers as $option)
                    <option value="{{ $option->id }}">{{ $option->customer_name }}</option>
                @endforeach
            </select>
        </x-report.field>
        <x-report.field :label="__('sale-return.status')" name="sale_return_status">
            <select id="sale_return_status" name="sale_return_status" wire:model="sale_return_status" class="report-input">
                <option value="">{{ __('sale-return.select_status') }}</option>
                <option value="Pending">{{ __('sale-return.pending') }}</option>
                <option value="Shipped">{{ __('sale-return.shipped') }}</option>
                <option value="Completed">{{ __('sale-return.completed') }}</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('sale-return.payment_status')" name="payment_status">
            <select id="payment_status" name="payment_status" wire:model="payment_status" class="report-input">
                <option value="">{{ __('sale-return.select_payment_status') }}</option>
                <option value="Paid">{{ __('sale-return.paid') }}</option>
                <option value="Unpaid">{{ __('sale-return.unpaid') }}</option>
                <option value="Partial">{{ __('sale-return.partial') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    @include('livewire.reports.partials.summary-cards', ['countLabel' => __('report.sale-returns')])

    <x-report.panel :paginator="$sale_returns">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                    <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                    <div class="dl-th" role="columnheader">{{ __('report.customer') }}</div>
                    <div class="dl-th" role="columnheader">{{ __('report.date') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.total') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.paid') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.due') }}</div>
                    <div class="dl-th text-center" role="columnheader">{{ __('report.status') }}</div>
                    <div class="dl-th text-center" role="columnheader">{{ __('report.payment-status') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($sale_returns as $sale_return)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-mono text-ink-3" data-label="{{ __('report.reference') }}" role="cell">{{ $sale_return->reference }}</div>
                            <div class="dl-td font-semibold" data-label="{{ __('report.customer') }}" role="cell">{{ $sale_return->customer_name }}</div>
                            <div class="dl-td" data-label="{{ __('report.date') }}" role="cell">{{ \Carbon\Carbon::parse($sale_return->date)->format('d M, Y') }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('report.total') }}" role="cell">{{ format_currency($sale_return->total_amount) }}</div>
                            <div class="dl-td text-end font-mono text-ok" data-label="{{ __('report.paid') }}" role="cell">{{ format_currency($sale_return->paid_amount) }}</div>
                            <div class="dl-td text-end font-mono {{ $sale_return->due_amount > 0 ? 'text-danger font-semibold' : 'text-body' }}" data-label="{{ __('report.due') }}" role="cell">{{ format_currency($sale_return->due_amount) }}</div>
                            <div class="dl-td text-center" data-label="{{ __('report.status') }}" role="cell"><x-report.badge :tone="match($sale_return->status) { 'Pending' => 'warn', 'Shipped', 'Ordered' => 'accent', default => 'ok' }">{{ $sale_return->status }}</x-report.badge></div>
                            <div class="dl-td text-center" data-label="{{ __('report.payment-status') }}" role="cell"><x-report.badge :tone="match($sale_return->payment_status) { 'Partial' => 'warn', 'Paid' => 'ok', default => 'danger' }">{{ $sale_return->payment_status }}</x-report.badge></div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-sale-returns-data') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

<x-report.page>
    <x-report.filters :submit="__('report.filter-report')">
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.supplier')" name="supplier_id">
            <select id="supplier_id" name="supplier_id" wire:model="supplier_id" class="report-input">
                <option value="">{{ __('report.select-supplier') }}</option>
                @foreach($suppliers as $option)
                    <option value="{{ $option->id }}">{{ $option->supplier_name }}</option>
                @endforeach
            </select>
        </x-report.field>
        <x-report.field :label="__('report.status')" name="purchase_status">
            <select id="purchase_status" name="purchase_status" wire:model="purchase_status" class="report-input">
                <option value="">{{ __('report.select-status') }}</option>
                <option value="Pending">{{ __('report.pending') }}</option>
                <option value="Ordered">{{ __('report.ordered') }}</option>
                <option value="Completed">{{ __('report.completed') }}</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('report.payment-status')" name="payment_status">
            <select id="payment_status" name="payment_status" wire:model="payment_status" class="report-input">
                <option value="">{{ __('report.select-payment-status') }}</option>
                <option value="Paid">{{ __('report.paid') }}</option>
                <option value="Unpaid">{{ __('report.unpaid') }}</option>
                <option value="Partial">{{ __('report.partial') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    @include('livewire.reports.partials.summary-cards', ['countLabel' => __('report.purchases')])

    <x-report.panel :paginator="$purchases">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                    <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                    <div class="dl-th" role="columnheader">{{ __('report.supplier') }}</div>
                    <div class="dl-th" role="columnheader">{{ __('report.date') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.total') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.paid') }}</div>
                    <div class="dl-th text-end" role="columnheader">{{ __('report.due') }}</div>
                    <div class="dl-th text-center" role="columnheader">{{ __('report.status') }}</div>
                    <div class="dl-th text-center" role="columnheader">{{ __('report.payment-status') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($purchases as $purchase)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-mono text-ink-3" data-label="{{ __('report.reference') }}" role="cell">{{ $purchase->reference }}</div>
                            <div class="dl-td font-semibold" data-label="{{ __('report.supplier') }}" role="cell">{{ $purchase->supplier_name }}</div>
                            <div class="dl-td" data-label="{{ __('report.date') }}" role="cell">{{ \Carbon\Carbon::parse($purchase->date)->format('d M, Y') }}</div>
                            <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('report.total') }}" role="cell">{{ format_currency($purchase->total_amount) }}</div>
                            <div class="dl-td text-end font-mono text-ok" data-label="{{ __('report.paid') }}" role="cell">{{ format_currency($purchase->paid_amount) }}</div>
                            <div class="dl-td text-end font-mono {{ $purchase->due_amount > 0 ? 'text-danger font-semibold' : 'text-body' }}" data-label="{{ __('report.due') }}" role="cell">{{ format_currency($purchase->due_amount) }}</div>
                            <div class="dl-td text-center" data-label="{{ __('report.status') }}" role="cell"><x-report.badge :tone="match($purchase->status) { 'Pending' => 'warn', 'Shipped', 'Ordered' => 'accent', default => 'ok' }">{{ $purchase->status }}</x-report.badge></div>
                            <div class="dl-td text-center" data-label="{{ __('report.payment-status') }}" role="cell"><x-report.badge :tone="match($purchase->payment_status) { 'Partial' => 'warn', 'Paid' => 'ok', default => 'danger' }">{{ $purchase->payment_status }}</x-report.badge></div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-purchases-data') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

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
        <x-report.field :label="__('report.status')" name="purchase_return_status">
            <select id="purchase_return_status" name="purchase_return_status" wire:model="purchase_return_status" class="report-input">
                <option value="">{{ __('report.select-status') }}</option>
                <option value="Pending">{{ __('report.pending') }}</option>
                <option value="Shipped">{{ __('report.shipped') }}</option>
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

    @include('livewire.reports.partials.summary-cards', ['countLabel' => __('report.purchase-returns')])

    <x-report.panel :paginator="$purchase_returns">
        <div class="overflow-x-auto max-md:p-3">
            <table class="report-table">
                <thead>
                    <tr>
                    <th scope="col">{{ __('report.reference') }}</th>
                    <th scope="col">{{ __('report.supplier') }}</th>
                    <th scope="col">{{ __('report.date') }}</th>
                    <th scope="col" class="text-end">{{ __('report.total') }}</th>
                    <th scope="col" class="text-end">{{ __('report.paid') }}</th>
                    <th scope="col" class="text-end">{{ __('report.due') }}</th>
                    <th scope="col" class="text-center">{{ __('report.status') }}</th>
                    <th scope="col" class="text-center">{{ __('report.payment-status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchase_returns as $purchase_return)
                        <tr>
                            <td class="font-mono text-ink-3" data-label="{{ __('report.reference') }}">{{ $purchase_return->reference }}</td>
                            <td class="font-semibold" data-label="{{ __('report.supplier') }}">{{ $purchase_return->supplier_name }}</td>
                            <td data-label="{{ __('report.date') }}">{{ \Carbon\Carbon::parse($purchase_return->date)->format('d M, Y') }}</td>
                            <td class="text-end font-mono font-semibold" data-label="{{ __('report.total') }}">{{ format_currency($purchase_return->total_amount) }}</td>
                            <td class="text-end font-mono text-ok" data-label="{{ __('report.paid') }}">{{ format_currency($purchase_return->paid_amount) }}</td>
                            <td class="text-end font-mono {{ $purchase_return->due_amount > 0 ? 'text-danger font-semibold' : 'text-body' }}" data-label="{{ __('report.due') }}">{{ format_currency($purchase_return->due_amount) }}</td>
                            <td class="text-center" data-label="{{ __('report.status') }}"><x-report.badge :tone="match($purchase_return->status) { 'Pending' => 'warn', 'Shipped', 'Ordered' => 'accent', default => 'ok' }">{{ $purchase_return->status }}</x-report.badge></td>
                            <td class="text-center" data-label="{{ __('report.payment-status') }}"><x-report.badge :tone="match($purchase_return->payment_status) { 'Partial' => 'warn', 'Paid' => 'ok', default => 'danger' }">{{ $purchase_return->payment_status }}</x-report.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">{{ __('report.no-purchase-returns-data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

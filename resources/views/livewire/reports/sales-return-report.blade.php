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
            <table class="report-table">
                <thead>
                    <tr>
                    <th scope="col">{{ __('report.reference') }}</th>
                    <th scope="col">{{ __('report.customer') }}</th>
                    <th scope="col">{{ __('report.date') }}</th>
                    <th scope="col" class="text-end">{{ __('report.total') }}</th>
                    <th scope="col" class="text-end">{{ __('report.paid') }}</th>
                    <th scope="col" class="text-end">{{ __('report.due') }}</th>
                    <th scope="col" class="text-center">{{ __('report.status') }}</th>
                    <th scope="col" class="text-center">{{ __('report.payment-status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sale_returns as $sale_return)
                        <tr>
                            <td class="font-mono text-ink-3" data-label="{{ __('report.reference') }}">{{ $sale_return->reference }}</td>
                            <td class="font-semibold" data-label="{{ __('report.customer') }}">{{ $sale_return->customer_name }}</td>
                            <td data-label="{{ __('report.date') }}">{{ \Carbon\Carbon::parse($sale_return->date)->format('d M, Y') }}</td>
                            <td class="text-end font-mono font-semibold" data-label="{{ __('report.total') }}">{{ format_currency($sale_return->total_amount) }}</td>
                            <td class="text-end font-mono text-ok" data-label="{{ __('report.paid') }}">{{ format_currency($sale_return->paid_amount) }}</td>
                            <td class="text-end font-mono {{ $sale_return->due_amount > 0 ? 'text-danger font-semibold' : 'text-body' }}" data-label="{{ __('report.due') }}">{{ format_currency($sale_return->due_amount) }}</td>
                            <td class="text-center" data-label="{{ __('report.status') }}"><x-report.badge :tone="match($sale_return->status) { 'Pending' => 'warn', 'Shipped', 'Ordered' => 'accent', default => 'ok' }">{{ $sale_return->status }}</x-report.badge></td>
                            <td class="text-center" data-label="{{ __('report.payment-status') }}"><x-report.badge :tone="match($sale_return->payment_status) { 'Partial' => 'warn', 'Paid' => 'ok', default => 'danger' }">{{ $sale_return->payment_status }}</x-report.badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">{{ __('report.no-sale-returns-data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

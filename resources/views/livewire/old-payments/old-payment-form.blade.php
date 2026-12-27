{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <form wire:submit="save">
            <x-form-card :title="__('app.general_information')" icon="bi-cash-coin">
                <div class="form-row">
                    <div class="col-lg-6 mb-4">
                        <label>{{ __('old_payments.customer') }} <span class="text-danger">*</span></label>
                        <select class="form-control @error('customer_id') !border-red-500 @enderror" wire:model.live="customer_id">
                            <option value="">{{ __('old_payments.choose_customer') }}</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-lg-6 mb-4">
                        <label>{{ __('old_payments.amount') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') !border-red-500 @enderror" wire:model.live.debounce.400ms="amount">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-secondary" wire:click="payAll" @disabled($customer_id === '')>{{ __('old_payments.pay_all') }}</button>
                            </div>
                        </div>
                        @error('amount') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-lg-6 mb-4">
                        <label>{{ __('old_payments.date') }} <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date') !border-red-500 @enderror" wire:model="date">
                        @error('date') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-lg-6 mb-4">
                        <label>{{ __('old_payments.payment_method') }} <span class="text-danger">*</span></label>
                        <select class="form-control" wire:model="payment_method">
                            <option value="Cash">{{ __('sales.cash') }}</option>
                            <option value="Credit Card">{{ __('sales.credit_card') }}</option>
                            <option value="Bank Transfer">{{ __('sales.bank_transfer') }}</option>
                            <option value="Cheque">{{ __('sales.cheque') }}</option>
                            <option value="Other">{{ __('sales.other') }}</option>
                        </select>
                        @error('payment_method') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="mb-0">
                    <label>{{ __('old_payments.note') }}</label>
                    <textarea class="form-control" rows="2" wire:model="note"></textarea>
                    @error('note') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <x-slot:footer>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                        {{ __('old_payments.pay') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>

        @if($customer_id !== '')
            <div class="card border-0 shadow-sm mt-4">
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                    {{ __('old_payments.outstanding') }} &mdash; {{ __('old_payments.total_due') }}: {{ format_currency($totalDue) }}
                </div>
                <div class="flex-auto p-2 block w-full overflow-x-auto">
                    <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 [&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2 align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('old_payments.sale') }}</th>
                                <th>{{ __('old_payments.date') }}</th>
                                <th class="text-end">{{ __('old_payments.due') }}</th>
                                <th class="text-end">{{ __('old_payments.will_pay') }}</th>
                                <th class="text-end">{{ __('old_payments.remaining') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allocation as $row)
                                <tr wire:key="sale-{{ $row['sale']->id }}">
                                    <td>{{ $row['sale']->reference }}</td>
                                    <td>{{ \Illuminate\Support\Carbon::parse($row['sale']->date)->format('Y-m-d') }}</td>
                                    <td class="text-end">{{ format_currency($row['due'] / 100) }}</td>
                                    <td class="text-end {{ $row['paid'] > 0 ? 'text-emerald-600 font-semibold' : '' }}">{{ format_currency($row['paid'] / 100) }}</td>
                                    <td class="text-end {{ $row['remaining'] > 0 ? 'text-red-600' : '' }}">{{ format_currency($row['remaining'] / 100) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">{{ __('old_payments.nothing_due') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>

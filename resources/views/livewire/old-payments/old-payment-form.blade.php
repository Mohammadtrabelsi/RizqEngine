{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <form wire:submit="save">
            <div class="grid items-start gap-4 lg:grid-cols-3">
                <div class="lg:col-span-2 min-w-0 flex flex-col gap-4">
                    <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :title="__('app.general_information')">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="customer_id">{{ __('old_payments.customer') }} <span class="text-danger">*</span></label>
                                <select id="customer_id" class="form-control @error('customer_id') !border-red-500 @enderror" wire:model.live="customer_id">
                                    <option value="">{{ __('old_payments.choose_customer') }}</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_id') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="amount">{{ __('old_payments.amount') }} <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input id="amount" type="number" step="0.01" min="0.01" inputmode="decimal" class="form-control font-mono !text-xl @error('amount') !border-red-500 @enderror" wire:model.live.debounce.400ms="amount">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline" wire:click="payAll" @disabled($customer_id === '')>{{ __('old_payments.pay_all') }}</button>
                                    </div>
                                </div>
                                @error('amount')
                                    <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span>
                                @else
                                    @if($exceedsDue)
                                        <span class="d-block mt-1 text-xs text-red-500">{{ __('old_payments.amount_exceeds_due', ['total' => format_currency($totalDue)]) }}</span>
                                    @endif
                                @enderror
                            </div>
                            <div>
                                <label for="date">{{ __('old_payments.date') }} <span class="text-danger">*</span></label>
                                <input id="date" type="date" class="form-control @error('date') !border-red-500 @enderror" wire:model="date">
                                @error('date') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="payment_method">{{ __('old_payments.payment_method') }} <span class="text-danger">*</span></label>
                                <select id="payment_method" class="form-control" wire:model="payment_method">
                                    @foreach(\App\Livewire\OldPayments\OldPaymentForm::PAYMENT_METHODS as $value => $labelKey)
                                        <option value="{{ $value }}">{{ __($labelKey) }}</option>
                                    @endforeach
                                </select>
                                @error('payment_method') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="note">{{ __('old_payments.note') }}</label>
                                <textarea id="note" class="form-control" rows="2" wire:model="note"></textarea>
                                @error('note') <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </x-ui.card>

                    @if($customer_id !== '')
                        <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :padding="false" :title="__('old_payments.outstanding')">
                            <div class="block w-full overflow-x-auto">
                                <x-ui.view-toggle />
                                <div class="data-list" role="table">
                                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                                        <div class="dl-row" role="row">
                                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.sale') }}</div>
                                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.date') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.due') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.will_pay') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.remaining') }}</div>
                                        </div>
                                    </div>
                                    <div class="dl-body divide-y divide-line" role="rowgroup">
                                        @forelse($allocation as $row)
                                            <div class="dl-row {{ $row['paid'] > 0 ? 'bg-tone-success-soft' : '' }}" wire:key="sale-{{ $row['sale']->id }}" role="row">
                                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('old_payments.sale') }}" role="cell">{{ $row['sale']->reference }}</div>
                                                <div class="dl-td whitespace-nowrap text-muted" data-label="{{ __('old_payments.date') }}" role="cell">{{ \Illuminate\Support\Carbon::parse($row['sale']->date)->format('Y-m-d') }}</div>
                                                <div class="dl-td text-end font-mono whitespace-nowrap" data-label="{{ __('old_payments.due') }}" role="cell">{{ format_currency($row['due'] / 100) }}</div>
                                                <div class="dl-td text-end font-mono whitespace-nowrap {{ $row['paid'] > 0 ? 'text-tone-success font-semibold' : 'text-muted' }}" data-label="{{ __('old_payments.will_pay') }}" role="cell">{{ format_currency($row['paid'] / 100) }}</div>
                                                <div class="dl-td text-end font-mono whitespace-nowrap" data-label="{{ __('old_payments.remaining') }}" role="cell">
                                                    @if($row['remaining'] > 0)
                                                        <span class="text-tone-danger">{{ format_currency($row['remaining'] / 100) }}</span>
                                                    @else
                                                        <span class="inline-flex rounded-full border border-line bg-surface px-2.5 py-0.5 text-xs font-semibold text-tone-success">{{ __('old_payments.settled') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                            <div class="dl-row" role="row"><div class="dl-td dl-full !py-10 text-center text-muted" role="cell">{{ __('old_payments.nothing_due') }}</div></div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </x-ui.card>
                    @endif
                </div>

                <x-ui.card class="lg:sticky lg:top-4 [&_h2]:!m-0 [&_h2]:!text-base" :title="__('old_payments.summary')">
                    <dl class="m-0 flex flex-col gap-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">{{ __('old_payments.total_due') }}</dt>
                            <dd class="m-0 font-mono font-semibold">{{ format_currency($totalDue) }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">{{ __('old_payments.paying_now') }}</dt>
                            <dd class="m-0 font-mono font-semibold text-tone-success">{{ format_currency($paying) }}</dd>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-surface-2" aria-hidden="true">
                            <div class="h-full rounded-full bg-tone-success" style="width: {{ $totalDue > 0 ? min(100, round($paying / $totalDue * 100)) : 0 }}%"></div>
                        </div>
                        <div class="flex items-baseline justify-between gap-3 border-t border-line pt-3">
                            <dt class="font-semibold">{{ __('old_payments.left_after') }}</dt>
                            <dd class="m-0 font-mono text-xl font-semibold">{{ format_currency($totalDue - $paying) }}</dd>
                        </div>
                    </dl>

                    <x-slot:footer>
                        <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
                            <i class="bi bi-check-lg"></i> {{ __('old_payments.pay') }}
                        </button>
                    </x-slot:footer>
                </x-ui.card>
            </div>
        </form>
    </div>
</div>

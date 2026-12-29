{{-- resources/views/livewire/dashboard.blade.php --}}
{{-- Content only: the sidebar, header and footer come from the shared admin shell. --}}
<div>
    <div class="grid gap-5 px-5 pb-12 pt-7 lg:px-8">
            {{-- 1. Range filter --}}
            <form wire:submit="apply" class="flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-white p-[18px]">
                <div>
                    <label for="from" class="block font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.from') }}</label>
                    <input id="from" type="date" wire:model="from"
                           class="mt-[7px] rounded-ctl border border-hairline bg-canvas px-3 py-2.5 font-mono text-sm text-ink">
                </div>
                <div>
                    <label for="to" class="block font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.to') }}</label>
                    <input id="to" type="date" wire:model="to"
                           class="mt-[7px] rounded-ctl border border-hairline bg-canvas px-3 py-2.5 font-mono text-sm text-ink">
                </div>

                <div class="ml-1 flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('dash.apply') }}</button>
                    <button type="button" wire:click="resetRange" class="btn btn-secondary">{{ __('dash.reset') }}</button>
                </div>

                <div class="ml-auto flex gap-1.5">
                    @foreach (['today' => __('dash.today'), '7d' => __('dash.seven_days'), 'month' => __('dash.month')] as $key => $label)
                        <button type="button" wire:click="setPreset('{{ $key }}')"
                                @class(['btn btn-sm', 'btn-primary' => $preset === $key, 'btn-secondary' => $preset !== $key])>{{ $label }}</button>
                    @endforeach
                </div>
            </form>

            {{-- 2. KPI row --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <x-kpi-card :label="__('dash.kpi.sales_today')" :value="$this->money($this->salesToday)"
                            :chip="$this->salesDeltaLabel" chip-tone="ok" :footer="__('dash.kpi.sales_footer', ['count' => $this->salesCount])" />

                <x-kpi-card :label="__('dash.kpi.transactions')" :value="$this->formatInt($this->txCount)"
                            chip="—" chip-tone="neutral" :footer="__('dash.kpi.tx_footer', ['n' => $this->registerCount])" />

                <x-kpi-card tone="warn" :label="__('dash.kpi.low_stock')" :value="$this->formatInt($this->lowStockCount)"
                            :chip="__('dash.action')" chip-tone="warn" :footer="__('dash.kpi.low_stock_footer')" />

                <x-kpi-card :label="__('dash.kpi.expenses_today')" :value="$this->money($this->expensesToday)"
                            :chip="$this->expensesDeltaLabel" chip-tone="neutral" :footer="__('dash.kpi.expenses_footer', ['count' => $this->expenseCount])" />
            </div>

            {{-- 3. Chart + secondary metrics --}}
            <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
                <section class="rounded-card border border-hairline bg-white p-[22px]">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <span class="font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.revenue_14d') }}</span>
                            <p class="mt-2.5 font-mono text-[30px] font-semibold tracking-num">{{ $this->money($this->revenueTotal) }}</p>
                        </div>
                        <div class="flex gap-[18px] text-[12.5px] text-body">
                            <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-[3px] bg-accent"></span>{{ __('dash.revenue') }}</span>
                            <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-[3px] bg-accent-soft"></span>{{ __('dash.cogs') }}</span>
                        </div>
                    </div>

                    <div class="mt-[26px] grid h-[190px] auto-cols-fr grid-flow-col items-end gap-2.5 border-t border-hairline pt-3.5">
                        @foreach ($this->series as $day)
                            <div class="grid content-end gap-[3px]" title="{{ $day['label'] }}">
                                <div class="rounded-t-[5px] bg-accent" style="height: {{ $day['revenue_px'] }}px"></div>
                                <div class="bg-accent-soft" style="height: {{ $day['cogs_px'] }}px"></div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <div class="grid content-start gap-4">
                    <section class="rounded-card border border-hairline bg-white p-5">
                        <span class="font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.gross_profit') }}</span>
                        <p class="mt-3 font-mono text-[28px] font-semibold tracking-num">{{ $this->money($this->grossProfit) }}</p>
                        <div class="mt-3.5 h-1.5 overflow-hidden rounded-full bg-canvas-2">
                            <div class="h-full bg-accent" style="width: {{ $this->marginPct }}%"></div>
                        </div>
                        <p class="mt-2 text-[12.5px] text-body">{{ __('dash.margin_note', ['pct' => $this->marginPct]) }}</p>
                    </section>

                    <section class="rounded-card border border-hairline bg-white p-5">
                        <span class="font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.receivables') }}</span>
                        <p class="mt-3 font-mono text-[28px] font-semibold tracking-num">{{ $this->money($this->receivables) }}</p>
                        <p class="mt-2.5 text-[12.5px] text-body">{{ __('dash.receivables_note', ['count' => $this->debtorCount]) }}</p>
                    </section>

                    <section class="rounded-card border border-hairline bg-white p-5">
                        <span class="font-mono text-[10.5px] font-semibold tracking-micro text-body">{{ __('dash.supplier_debt') }}</span>
                        <p class="mt-3 font-mono text-[28px] font-semibold tracking-num">{{ $this->money($this->supplierDebt) }}</p>
                        <p class="mt-2.5 text-[12.5px] text-body">{{ __('dash.next_due', ['date' => $this->nextDueDate]) }}</p>
                    </section>
                </div>
            </div>

            {{-- 4. Transactions + restock --}}
            <div class="grid gap-4 xl:grid-cols-[1.6fr_1fr]">
                <section class="overflow-hidden rounded-card border border-hairline bg-white">
                    <div class="flex items-center justify-between border-b border-hairline px-5 py-[18px]">
                        <h2 class="font-display text-base font-bold">{{ __('dash.recent_tx') }}</h2>
                        @if (\Illuminate\Support\Facades\Route::has('sales.index'))
                            <a href="{{ route('sales.index') }}" class="text-[13px] font-semibold text-accent hover:text-accent-hover">{{ __('dash.view_all') }}</a>
                        @endif
                    </div>

                    <x-ui.view-toggle />
                    <div class="data-list">
                    <div class="dl-body" role="list">
                    @forelse ($this->recentTransactions as $tx)
                        <div class="dl-row text-[13.5px]" role="listitem">
                            <span class="dl-td font-mono text-ink-3" data-label="{{ __('dash.col.ref') }}">{{ $tx['reference'] }}</span>
                            <span class="dl-td truncate font-semibold" data-label="{{ __('dash.col.customer') }}">{{ $tx['customer'] }}</span>
                            <span class="dl-td" data-label="{{ __('dash.col.status') }}"><x-status-pill :status="$tx['status']" /></span>
                            <span data-label="{{ __('dash.col.total') }}" @class(['dl-td font-mono font-semibold', 'text-danger' => $tx['total'] < 0])>
                                {{ $this->money($tx['total']) }}
                            </span>
                        </div>
                    @empty
                        <p class="dl-full border-t border-hairline px-5 py-6 text-center text-[13px] text-muted">{{ __('dash.walk_in') }}</p>
                    @endforelse
                    </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-card border border-hairline bg-white">
                    <div class="flex items-center justify-between border-b border-hairline px-5 py-[18px]">
                        <h2 class="font-display text-base font-bold">{{ __('dash.restock_queue') }}</h2>
                        @if (\Illuminate\Support\Facades\Route::has('purchases.create'))
                            <a href="{{ route('purchases.create') }}" class="text-[13px] font-semibold text-accent hover:text-accent-hover">{{ __('dash.order') }}</a>
                        @endif
                    </div>

                    <x-ui.view-toggle />
                    <div class="data-grid">
                    @foreach ($this->restockQueue as $item)
                        <div class="flex items-center justify-between gap-3 border-b border-hairline px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $item['name'] }}</p>
                                <p class="text-[12.5px] text-muted">{{ __('dash.reorder_at', ['n' => $item['reorder_point']]) }}</p>
                            </div>
                            <span @class([
                                'font-mono text-sm font-semibold',
                                'text-danger' => $item['stock'] < $item['reorder_point'] * 0.5,
                                'text-warn' => $item['stock'] >= $item['reorder_point'] * 0.5,
                            ])>{{ $item['stock'] }}</span>
                        </div>
                    @endforeach
                    </div>

                    @if (\Illuminate\Support\Facades\Route::has('purchases.create'))
                        <div class="px-5 py-4">
                            <a href="{{ route('purchases.create') }}" class="btn btn-secondary w-full">
                                {{ __('dash.create_po') }}
                            </a>
                        </div>
                    @endif
                </section>
            </div>

            {{-- 5. Products --}}
            @can('access_products')
                <h2 class="mt-4 font-display text-lg font-bold">{{ __('dash.products.title') }}</h2>

                <div class="grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
                    <x-kpi-card :label="__('dash.products.total')" :value="$this->formatInt($this->productSummary['total'])"
                                :footer="__('dash.products.units', ['count' => $this->formatInt($this->productSummary['units'])])" />
                    <x-kpi-card :label="__('dash.products.cost_value')" :value="$this->money($this->productSummary['cost_value'])"
                                :footer="__('dash.products.cost_value_note')" />
                    <x-kpi-card :label="__('dash.products.retail_value')" :value="$this->money($this->productSummary['retail_value'])"
                                :footer="__('dash.products.potential_margin', ['amount' => $this->money($this->productSummary['retail_value'] - $this->productSummary['cost_value'])])" />
                    <x-kpi-card :label="__('dash.products.expiring')" :value="$this->formatInt($this->productSummary['expiring'])"
                                :footer="__('dash.products.expired', ['count' => $this->productSummary['expired']])" />
                </div>

                <div class="grid gap-4 xl:grid-cols-3">
                    <section class="rounded-card border border-hairline bg-white p-5">
                        <h3 class="font-display text-base font-bold">{{ __('dash.products.stock_health') }}</h3>
                        @foreach (\App\Enums\StockStatus::cases() as $status)
                            @php($count = $this->stockHealth[$status->value])
                            @php($share = $this->productSummary['total'] > 0 ? round($count / $this->productSummary['total'] * 100) : 0)
                            <div class="mt-4">
                                <div class="flex items-baseline justify-between gap-3 text-sm">
                                    <span class="font-semibold">{{ __('dash.products.status.'.$status->value) }}</span>
                                    <span class="font-mono font-semibold">{{ $this->formatInt($count) }} <span class="text-muted">· {{ $share }}%</span></span>
                                </div>
                                <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-canvas-2">
                                    <div @class([
                                        'h-full rounded-full',
                                        'bg-danger' => $status === \App\Enums\StockStatus::OutOfStock,
                                        'bg-warn' => $status === \App\Enums\StockStatus::LowStock,
                                        'bg-ok' => $status === \App\Enums\StockStatus::InStock,
                                        'bg-accent' => $status === \App\Enums\StockStatus::HighStock,
                                    ]) style="width: {{ $share }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <x-dash.ranking :title="__('dash.products.top')" :rows="$this->topProducts" :money="$this->money(...)" note="dash.note.units_sold" />
                    <x-dash.ranking :title="__('dash.products.by_category')" :rows="$this->categoryValue" :money="$this->money(...)" note="dash.note.products" />
                </div>
            @endcan

            {{-- 6. Suppliers --}}
            @can('access_suppliers')
                <h2 class="mt-4 font-display text-lg font-bold">{{ __('dash.suppliers.title') }}</h2>

                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <x-kpi-card :label="__('dash.suppliers.total')" :value="$this->formatInt($this->supplierSummary['total'])"
                                :footer="__('dash.suppliers.active', ['count' => $this->supplierSummary['active']])" />
                    <x-kpi-card :label="__('dash.suppliers.purchases')" :value="$this->money($this->supplierSummary['purchases_total'])"
                                :footer="__('dash.note.purchases', ['count' => $this->supplierSummary['purchases_count']])" />
                    <x-kpi-card :label="__('dash.supplier_debt')" :value="$this->money($this->supplierDebt)"
                                :footer="__('dash.all_time')" />
                </div>

                <div class="grid gap-4 xl:grid-cols-2">
                    <x-dash.ranking :title="__('dash.suppliers.top')" :rows="$this->topSuppliers" :money="$this->money(...)" note="dash.note.purchases" />
                    <x-dash.ranking :title="__('dash.suppliers.balances')" :rows="$this->supplierBalances" :money="$this->money(...)" note="dash.note.unpaid" />
                </div>
            @endcan

            {{-- 7. Customers --}}
            @can('access_customers')
                <h2 class="mt-4 font-display text-lg font-bold">{{ __('dash.customers.title') }}</h2>

                <div class="grid gap-4 sm:grid-cols-3">
                    <x-kpi-card :label="__('dash.customers.total')" :value="$this->formatInt($this->customerSummary['total'])" />
                    <x-kpi-card :label="__('dash.customers.new')" :value="$this->formatInt($this->customerSummary['new'])" />
                    <x-kpi-card :label="__('dash.customers.active')" :value="$this->formatInt($this->customerSummary['active'])" />
                </div>

                <div class="grid gap-4 xl:grid-cols-2">
                    <x-dash.ranking :title="__('dash.customers.top')" :rows="$this->topCustomers" :money="$this->money(...)" note="dash.note.sales" />
                    <x-dash.ranking :title="__('dash.customers.balances')" :rows="$this->customerBalances" :money="$this->money(...)" note="dash.note.unpaid" />
                </div>
            @endcan
        </div>
</div>

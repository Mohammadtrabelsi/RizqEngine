<div class="grid min-w-0 grid-cols-1 gap-5">
    <div class="flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('sale-returns.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> {{ __('sales.add_sale_return') }}
        </a>
    </div>

    <div class="flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-white p-[18px]">
        <x-report.field :label="__('app.search')">
            <input type="search" wire:model.live.debounce.300ms="search" class="report-input" placeholder="{{ __('app.search') }}">
        </x-report.field>
        <x-report.field :label="__('sales.status')">
            <select wire:model.live="status" class="report-input">
                <option value="">{{ __('app.all') }}</option>
                <option value="Pending">{{ __('sales.pending') }}</option>
                <option value="Shipped">{{ __('sales.shipped') }}</option>
                <option value="Completed">{{ __('sales.completed') }}</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('sales.payment_status')">
            <select wire:model.live="paymentStatus" class="report-input">
                <option value="">{{ __('app.all') }}</option>
                <option value="Unpaid">Unpaid</option>
                <option value="Partial">Partial</option>
                <option value="Paid">{{ __('sales.paid') }}</option>
            </select>
        </x-report.field>
        <x-report.field :label="__('reports.start_date')">
            <input type="date" wire:model.live="dateFrom" class="report-input">
        </x-report.field>
        <x-report.field :label="__('reports.end_date')">
            <input type="date" wire:model.live="dateTo" class="report-input">
        </x-report.field>
        <button type="button" wire:click="resetFilters" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> {{ __('app.reset') }}
        </button>
    </div>

    <x-ui.view-toggle />
    <div class="data-grid grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
        @forelse($sale_returns as $sale_return)
            <div class="min-w-0" wire:key="sale-return-{{ $sale_return->id }}">
                <div class="group relative flex h-full flex-col overflow-hidden rounded-card border border-hairline bg-white transition hover:border-accent-soft hover:shadow-md">
                    <div class="flex items-center justify-between gap-2 border-b border-hairline px-4 py-3">
                        <span class="font-mono text-sm font-semibold">{{ $sale_return->reference }}</span>
                        @include('salesreturn.partials.status', ['data' => $sale_return])
                    </div>
                    <div class="flex-auto px-4 py-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-accent-light text-accent flex-shrink-0"><i class="bi bi-person text-sm"></i></span>
                            <span class="fw-semibold text-sm text-truncate">{{ $sale_return->customer_name }}</span>
                        </div>
                        <dl class="mb-0 text-sm">
                            <div class="d-flex justify-content-between py-1.5 border-b border-hairline"><dt class="fw-normal text-body">{{ __('sales.total') }}</dt><dd class="mb-0 font-mono font-semibold">{{ format_currency($sale_return->total_amount) }}</dd></div>
                            <div class="d-flex justify-content-between py-1.5 border-b border-hairline"><dt class="fw-normal text-body">{{ __('sales.paid') }}</dt><dd class="mb-0 font-mono font-semibold text-ok">{{ format_currency($sale_return->paid_amount) }}</dd></div>
                            <div class="d-flex justify-content-between py-1.5 border-b border-hairline"><dt class="fw-normal text-body">{{ __('sales.due') }}</dt><dd class="mb-0 font-mono font-semibold {{ $sale_return->due_amount > 0 ? 'text-danger' : 'text-ink' }}">{{ format_currency($sale_return->due_amount) }}</dd></div>
                            <div class="d-flex justify-content-between align-items-center pt-1.5"><dt class="fw-normal text-body">{{ __('sales.payment_status') }}</dt><dd class="mb-0">@include('salesreturn.partials.payment-status', ['data' => $sale_return])</dd></div>
                        </dl>
                    </div>
                    <div class="border-t border-hairline bg-canvas px-4 py-3 text-center">
                        @include('salesreturn.partials.actions', ['data' => $sale_return])
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-card border border-hairline bg-white px-5 py-10 text-center text-sm text-body">{{ __('sales.no_sale_returns_found') }}</div>
        @endforelse
    </div>


    @if($sale_returns->hasPages())
        <div class="flex justify-center">{{ $sale_returns->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

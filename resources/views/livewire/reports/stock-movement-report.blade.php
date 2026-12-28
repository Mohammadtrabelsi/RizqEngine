<x-report.page>
    <x-report.filters>
        <x-report.field :label="__('report.start-date')" name="start_date" required>
            <input id="start_date" name="start_date" wire:model="start_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.end-date')" name="end_date" required>
            <input id="end_date" name="end_date" wire:model="end_date" type="date" class="report-input">
        </x-report.field>
        <x-report.field :label="__('report.product')" name="product_id">
            <select id="product_id" name="product_id" wire:model="product_id" class="report-input">
                <option value="">{{ __('report.all-products') }}</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                @endforeach
            </select>
        </x-report.field>
        <x-report.field :label="__('report.type')" name="type">
            <select id="type" name="type" wire:model="type" class="report-input">
                <option value="">{{ __('report.all-types') }}</option>
                <option value="in">{{ __('report.stock-in') }}</option>
                <option value="out">{{ __('report.stock-out') }}</option>
                <option value="adjustment">{{ __('report.adjustment') }}</option>
                <option value="opening">{{ __('report.opening') }}</option>
            </select>
        </x-report.field>
    </x-report.filters>

    <x-report.panel :paginator="$movements">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('report.product') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.type') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.date') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.change') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.before') }}</div>
                        <div class="dl-th text-end" role="columnheader">{{ __('report.after') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.reference') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('report.user') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($movements as $movement)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('report.product') }}" role="cell">{{ optional($movement->product)->product_name ?? '—' }}</div>
                            <div class="dl-td" data-label="{{ __('report.type') }}" role="cell"><x-report.badge :tone="match($movement->type) { 'out' => 'danger', 'in' => 'ok', 'opening' => 'neutral', default => 'accent' }">{{ match($movement->type) { 'out' => 'Out', 'in' => 'In', 'opening' => 'Opening', default => 'Adjustment' } }}</x-report.badge></div>
                            <div class="dl-td" data-label="{{ __('report.date') }}" role="cell">{{ $movement->created_at->format('d M Y H:i') }}</div>
                            <div class="dl-td text-end font-mono font-semibold {{ $movement->signed_quantity < 0 ? 'text-danger' : 'text-ok' }}" data-label="{{ __('report.change') }}" role="cell">{{ $movement->signed_quantity > 0 ? '+' : '' }}{{ $movement->signed_quantity }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.before') }}" role="cell">{{ $movement->quantity_before }}</div>
                            <div class="dl-td text-end font-mono" data-label="{{ __('report.after') }}" role="cell">{{ $movement->quantity_after }}</div>
                            <div class="dl-td" data-label="{{ __('report.reference') }}" role="cell"><span>{{ $movement->reference_type }}{{ $movement->reference_id ? ' #' . $movement->reference_id : '' }}@if($movement->note)<span class="block text-xs text-body">{{ $movement->note }}</span>@endif</span></div>
                            <div class="dl-td" data-label="{{ __('report.user') }}" role="cell">{{ optional($movement->user)->name ?? 'System' }}</div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('report.no-movements') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</x-report.page>

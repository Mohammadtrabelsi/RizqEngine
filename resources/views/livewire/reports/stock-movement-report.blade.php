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
        <div>
            <div class="report-cards">
                @forelse($movements as $movement)
                    <div class="report-card">
                        <div class="report-field font-semibold" data-label="{{ __('report.product') }}">{{ optional($movement->product)->product_name ?? '—' }}</div>
                        <div class="report-field" data-label="{{ __('report.type') }}"><x-report.badge :tone="match($movement->type) { 'out' => 'danger', 'in' => 'ok', 'opening' => 'neutral', default => 'accent' }">{{ match($movement->type) { 'out' => 'Out', 'in' => 'In', 'opening' => 'Opening', default => 'Adjustment' } }}</x-report.badge></div>
                        <div class="report-field" data-label="{{ __('report.date') }}">{{ $movement->created_at->format('d M Y H:i') }}</div>
                        <div class="report-field text-end font-mono font-semibold {{ $movement->signed_quantity < 0 ? 'text-danger' : 'text-ok' }}" data-label="{{ __('report.change') }}">{{ $movement->signed_quantity > 0 ? '+' : '' }}{{ $movement->signed_quantity }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.before') }}">{{ $movement->quantity_before }}</div>
                        <div class="report-field text-end font-mono" data-label="{{ __('report.after') }}">{{ $movement->quantity_after }}</div>
                        <div class="report-field" data-label="{{ __('report.reference') }}"><span>{{ $movement->reference_type }}{{ $movement->reference_id ? ' #' . $movement->reference_id : '' }}@if($movement->note)<span class="block text-xs text-body">{{ $movement->note }}</span>@endif</span></div>
                        <div class="report-field" data-label="{{ __('report.user') }}">{{ optional($movement->user)->name ?? 'System' }}</div>
                    </div>
                @empty
                    <div class="report-empty">{{ __('report.no-movements') }}</div>
                @endforelse
            </div>
        </div>
    </x-report.panel>
</x-report.page>

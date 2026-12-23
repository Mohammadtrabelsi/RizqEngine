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
            <table class="report-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('report.product') }}</th>
                        <th scope="col">{{ __('report.type') }}</th>
                        <th scope="col">{{ __('report.date') }}</th>
                        <th scope="col" class="text-end">{{ __('report.change') }}</th>
                        <th scope="col" class="text-end">{{ __('report.before') }}</th>
                        <th scope="col" class="text-end">{{ __('report.after') }}</th>
                        <th scope="col">{{ __('report.reference') }}</th>
                        <th scope="col">{{ __('report.user') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td class="font-semibold" data-label="{{ __('report.product') }}">{{ optional($movement->product)->product_name ?? '—' }}</td>
                            <td data-label="{{ __('report.type') }}"><x-report.badge :tone="match($movement->type) { 'out' => 'danger', 'in' => 'ok', 'opening' => 'neutral', default => 'accent' }">{{ match($movement->type) { 'out' => 'Out', 'in' => 'In', 'opening' => 'Opening', default => 'Adjustment' } }}</x-report.badge></td>
                            <td data-label="{{ __('report.date') }}">{{ $movement->created_at->format('d M Y H:i') }}</td>
                            <td class="text-end font-mono font-semibold {{ $movement->signed_quantity < 0 ? 'text-danger' : 'text-ok' }}" data-label="{{ __('report.change') }}">{{ $movement->signed_quantity > 0 ? '+' : '' }}{{ $movement->signed_quantity }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.before') }}">{{ $movement->quantity_before }}</td>
                            <td class="text-end font-mono" data-label="{{ __('report.after') }}">{{ $movement->quantity_after }}</td>
                            <td data-label="{{ __('report.reference') }}"><span>{{ $movement->reference_type }}{{ $movement->reference_id ? ' #' . $movement->reference_id : '' }}@if($movement->note)<span class="block text-xs text-body">{{ $movement->note }}</span>@endif</span></td>
                            <td data-label="{{ __('report.user') }}">{{ optional($movement->user)->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="report-empty">{{ __('report.no-movements') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</x-report.page>

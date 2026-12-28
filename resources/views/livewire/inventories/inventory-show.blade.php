{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        @if (Livewire::isLivewireRequest() && session('success'))
            <div class="px-5 py-3 mb-4 rounded-md bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @error('inventory') <div class="px-5 py-3 mb-4 rounded-md bg-red-50 text-red-700">{{ $message }}</div> @enderror

        <div class="card border-0 shadow-sm mb-4">
            <div class="flex flex-wrap items-center justify-between gap-3 p-3">
                <div>
                    <div class="font-semibold">
                        {{ $inventory->reference }}
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none bg-{{ $inventory->status->color() }}">{{ $inventory->status->label() }}</span>
                    </div>
                    <div class="small text-muted">
                        {{ $inventory->date->format('Y-m-d') }}
                        · {{ $inventory->warehouse?->name ?? __('inventories.all_stock') }}
                        · {{ $inventory->category?->category_name ?? __('inventories.all_categories') }}
                    </div>
                    <div class="small">{{ __('inventories.summary', ['counted' => $counted, 'total' => $total, 'differences' => $differences]) }}</div>
                    @if ($inventory->note)<div class="small text-muted">{{ $inventory->note }}</div>@endif
                </div>
                @if ($inventory->isDraft())
                    @can('validate_inventories')
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-outline-danger" wire:click="cancel" wire:confirm="{{ __('inventories.confirm_cancel') }}">
                                {{ __('inventories.cancel') }}
                            </button>
                            <button type="button" class="btn btn-primary" wire:click="validateInventory" wire:loading.attr="disabled"
                                    wire:confirm="{{ __('inventories.confirm_validate') }}">
                                {{ __('inventories.validate') }} <i class="bi bi-check"></i>
                            </button>
                        </div>
                    @endcan
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="flex-auto p-2 block w-full overflow-x-auto">
                <div class="row mb-3">
                    <div class="col-12 col-lg-8 mb-2">
                        <input type="search" class="form-control" wire:model.live.debounce.300ms="search" placeholder="{{ __('inventories.search_product') }}">
                    </div>
                    <div class="col-12 col-lg-4 mb-2">
                        <select class="form-select" wire:model.live="filter">
                            <option value="">{{ __('inventories.filter_all') }}</option>
                            <option value="uncounted">{{ __('inventories.filter_uncounted') }}</option>
                            <option value="differences">{{ __('inventories.filter_differences') }}</option>
                        </select>
                    </div>
                </div>
                <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 [&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('inventories.product') }}</th>
                            <th class="text-end">{{ __('inventories.expected') }}</th>
                            <th style="width:12rem">{{ __('inventories.counted_quantity') }}</th>
                            <th class="text-end">{{ __('inventories.difference') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lines as $line)
                            <tr wire:key="line-{{ $line->id }}">
                                <td>{{ $line->product->product_name }} <span class="small text-muted">{{ $line->product->product_code }}</span></td>
                                <td class="text-end">{{ $line->expected_quantity }}</td>
                                <td>
                                    @if ($inventory->isDraft() && auth()->user()->can('create_inventories'))
                                        <input type="number" min="0" step="1" inputmode="numeric" class="form-control" value="{{ $line->counted_quantity }}"
                                               aria-label="{{ __('inventories.counted_quantity') }} — {{ $line->product->product_name }}"
                                               wire:change="count({{ $line->id }}, $event.target.value)">
                                        @error('line.'.$line->id) <span class="d-block mt-1 text-xs text-red-500">{{ $message }}</span> @enderror
                                    @else
                                        {{ $line->counted_quantity ?? '—' }}
                                    @endif
                                </td>
                                <td @class(['text-end', 'text-danger' => $line->difference() < 0, 'text-success' => $line->difference() > 0])>
                                    {{ $line->difference() === null ? '—' : ($line->difference() > 0 ? '+' : '').$line->difference() }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">{{ __('inventories.no_lines') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">{{ $lines->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

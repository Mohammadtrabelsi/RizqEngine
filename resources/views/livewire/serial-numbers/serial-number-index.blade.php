{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <x-ui.card class="mb-4">
            <form wire:submit="register" class="grid items-start gap-3 lg:grid-cols-[1fr_1fr_auto]">
                    <div>
                        <label>{{ __('batches.product') }}</label>
                        <select class="form-control @error('product_id') !border-red-500 @enderror" wire:model="product_id">
                            <option value="">{{ __('batches.select_product') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->product_name }} — {{ $product->product_code }}</option>
                            @endforeach
                        </select>
                        @error('product_id') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label>{{ __('batches.serial') }}</label>
                        <input type="text" class="form-control @error('serial') !border-red-500 @enderror" wire:model="serial" placeholder="{{ __('batches.scan_or_type_serial') }}">
                        @error('serial') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="lg:pt-[25px]">
                        <button type="submit" class="btn btn-primary w-100 min-h-[42px]">{{ __('batches.register_serial') }}</button>
                    </div>
                </form>
        </x-ui.card>

        <x-ui.card :padding="false">
            <x-slot:header>
                <label class="relative !m-0 min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('app.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('app.search') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                <select class="form-select !w-full sm:!w-56" wire:model.live="statusFilter" aria-label="{{ __('batches.status') }}">
                    <option value="">{{ __('batches.all_statuses') }}</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
            </x-slot:header>

            <div class="block w-full overflow-x-auto">
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('batches.serial') }}</th>
                            <th class="text-start">{{ __('batches.product') }}</th>
                            <th class="text-start">{{ __('batches.status') }}</th>
                            <th class="text-end">{{ __('batches.change_status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($serials as $serial)
                            <tr class="hover:bg-surface-2" wire:key="serial-{{ $serial->id }}">
                                <td class="font-mono font-semibold whitespace-nowrap">{{ $serial->serial }}</td>
                                <td class="font-medium">{{ $serial->product?->product_name }} <span class="font-mono text-xs text-muted">{{ $serial->product?->product_code }}</span></td>
                                <td><x-ui.tone-badge :tone="$serial->status->color()">{{ $serial->status->label() }}</x-ui.tone-badge></td>
                                <td class="text-end">
                                    <select class="form-control form-control-sm d-inline-block" style="width:auto"
                                            aria-label="{{ __('batches.change_status') }} — {{ $serial->serial }}"
                                            wire:change="changeStatus({{ $serial->id }}, $event.target.value)">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->value }}" @selected($serial->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="!py-12 text-center text-muted">
                                    <i class="bi bi-upc-scan block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('batches.no_serials_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $serials->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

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
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.serial') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.product') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('batches.status') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('batches.change_status') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($serials as $serial)
                            <div class="dl-row hover:bg-surface-2" wire:key="serial-{{ $serial->id }}" role="row">
                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('batches.serial') }}" role="cell">{{ $serial->serial }}</div>
                                <div class="dl-td font-medium" data-label="{{ __('batches.product') }}" role="cell">{{ $serial->product?->product_name }} <span class="font-mono text-xs text-muted">{{ $serial->product?->product_code }}</span></div>
                                <div class="dl-td" data-label="{{ __('batches.status') }}" role="cell"><x-ui.tone-badge :tone="$serial->status->color()">{{ $serial->status->label() }}</x-ui.tone-badge></div>
                                <div class="dl-td text-end" data-label="{{ __('batches.change_status') }}" role="cell">
                                    <select class="form-control form-control-sm d-inline-block" style="width:auto"
                                            aria-label="{{ __('batches.change_status') }} — {{ $serial->serial }}"
                                            wire:change="changeStatus({{ $serial->id }}, $event.target.value)">
                                        @foreach($statuses as $status)
                                            <option value="{{ $status->value }}" @selected($serial->status === $status)>{{ $status->label() }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-upc-scan block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('batches.no_serials_found') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $serials->links('pagination::bootstrap-5') }}</div>
    </div>
</div>

<div class="grid min-w-0 grid-cols-1 gap-5">
    @if (session()->has('error'))
        <div class="rounded-card border border-danger bg-danger-bg px-5 py-3 text-sm text-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif
    @if (session()->has('message'))
        <div class="rounded-card border border-warn-border bg-warn-bg px-5 py-3 text-sm text-warn" role="alert">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid min-w-0 grid-cols-1 items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
        {{-- Products queued for printing --}}
        <x-report.panel :title="__('product.selected_products')">
            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('product.product_name') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('product.product_code') }}</div>
                            <div class="dl-th !text-center" role="columnheader">{{ __('product.quantity') }}</div>
                            <div class="dl-th" role="columnheader"><span class="sr-only">{{ __('general.action') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($items as $productId => $item)
                            <div class="dl-row" wire:key="barcode-item-{{ $productId }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('product.product_name') }}" role="cell">{{ $item['product']->product_name }}</div>
                                <div class="dl-td font-mono text-body" data-label="{{ __('product.product_code') }}" role="cell">{{ $item['product']->product_code }}</div>
                                <div class="dl-td !text-center" data-label="{{ __('product.quantity') }}" role="cell">
                                    <input wire:model.live="items.{{ $productId }}.quantity"
                                           class="form-control mx-auto !w-[90px] text-center font-mono" type="number" min="1" max="100"
                                           aria-label="{{ __('product.quantity') }}">
                                </div>
                                <div class="dl-td !text-end" data-label="{{ __('general.action') }}" role="cell">
                                    <button wire:click="removeItem('{{ $productId }}')" type="button" class="btn btn-ghost btn-sm !text-danger" aria-label="{{ __('app.delete') }}">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('general.please-search-and-select-products') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>

            @if(!empty($items))
                <div class="flex justify-end border-t border-hairline px-5 py-3">
                    <button wire:click="clearItems" type="button" class="btn btn-ghost btn-sm !text-danger">
                        <i class="bi bi-trash"></i> {{ __('product.clear_all') }}
                    </button>
                </div>
            @endif
        </x-report.panel>

        {{-- Label configuration --}}
        <section class="rounded-card border border-hairline bg-white">
            <div class="border-b border-hairline px-5 py-[18px]">
                <h2 class="m-0 font-display !text-base font-bold">{{ __('product.label_configuration') }}</h2>
            </div>
            <div class="grid gap-3 p-[18px]">
                @foreach(['showName' => 'show_name', 'showPrice' => 'show_price', 'showCode' => 'show_code'] as $property => $key)
                    <label class="m-0 flex cursor-pointer items-center gap-2 rounded-ctl bg-canvas-2 px-3.5 py-2 text-xs font-semibold text-ink-3">
                        <input wire:model.live="{{ $property }}" type="checkbox">
                        {{ __('product.'.$key) }}
                    </label>
                @endforeach

                <button wire:click="generateBarcodes" wire:loading.attr="disabled" type="button" class="btn btn-primary mt-2 w-full justify-center" @disabled(empty($items))>
                    <span wire:loading wire:target="generateBarcodes" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="generateBarcodes" class="bi bi-upc-scan"></i>
                    {{ __('product.generate-barcodes') }}
                </button>

                <button wire:click="generateQrCodes" wire:loading.attr="disabled" type="button" class="btn btn-outline w-full justify-center" @disabled(empty($items))>
                    <span wire:loading wire:target="generateQrCodes" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="generateQrCodes" class="bi bi-qr-code"></i>
                    {{ __('product.generate_qr_code') }}
                </button>

                <p class="m-0 text-xs font-semibold text-warn">{{ __('product.note') }}: {{ __('product.product_code_must_be_number') }}</p>
                <p class="m-0 text-xs leading-relaxed text-body">{{ __('product.barcode_generation_explanation') }}</p>
            </div>
        </section>
    </div>

    {{-- Label preview --}}
    @if(!empty($labels))
        <section class="rounded-card border border-hairline bg-white">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-5 py-3">
                <h2 class="m-0 font-display !text-base font-bold">
                    {{ __('product.barcode') }} <span class="font-mono text-body">({{ count($labels) }})</span>
                </h2>
                <button wire:click="getPdf" wire:loading.attr="disabled" type="button" class="btn btn-primary">
                    <span wire:loading wire:target="getPdf" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="getPdf" class="bi bi-file-earmark-pdf"></i> {{ __('product.download-pdf') }}
                </button>
            </div>
            <div class="grid grid-cols-[repeat(auto-fill,minmax(220px,1fr))] gap-3 p-[18px]">
                @foreach($labels as $label)
                    {{-- Always white with black ink, so the preview matches the printed label. --}}
                    <div class="flex min-w-0 flex-col items-center justify-center gap-1.5 rounded-ctl border border-dashed border-line-2 bg-[#fff] p-3 text-center text-[#000]">
                        @if($showName)
                            <p class="m-0 w-full truncate text-sm font-semibold">{{ $label['name'] }}</p>
                        @endif
                        <div class="max-w-full overflow-hidden [&>svg]:h-auto [&>svg]:max-w-full">{!! $label['svg'] !!}</div>
                        @if($showCode)
                            <p class="m-0 font-mono text-xs">{{ $label['code'] }}</p>
                        @endif
                        @if($showPrice)
                            <p class="m-0 font-mono text-sm font-semibold">{{ __('product.price') }}: {{ format_currency($label['price']) }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$taxes">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <a href="{{ route('taxes.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> {{ __('taxes.add_tax') }}
                </a>
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('taxes.name') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('taxes.rate') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('taxes.apply_to') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('taxes.order') }}</div>
                            <div class="dl-th text-end" role="columnheader"><span class="sr-only">{{ __('app.actions') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($taxes as $tax)
                            <div class="dl-row" wire:key="tax-{{ $tax->id }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('taxes.name') }}" role="cell">{{ $tax->name }}</div>
                                <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('taxes.rate') }}" role="cell">{{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }}</div>
                                <div class="dl-td" data-label="{{ __('taxes.apply_to') }}" role="cell">{{ __('taxes.apply_to_'.$tax->apply_to) }}</div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('taxes.order') }}" role="cell">{{ $tax->order }}</div>
                                <div class="dl-td text-end" role="cell">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('taxes.edit', $tax) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $tax->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('taxes.no_taxes_found') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

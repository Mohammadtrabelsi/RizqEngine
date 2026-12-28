{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$withholdingTaxes">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                @can('create_withholding_taxes')
                <a href="{{ route('withholding-taxes.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> {{ __('withholding.add_withholding') }}
                </a>
                @endcan
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('withholding.name') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('withholding.code') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('withholding.rate') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('withholding.calculation_base') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('withholding.scope') }}</div>
                            <div class="dl-th text-end" role="columnheader"><span class="sr-only">{{ __('app.actions') }}</span></div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @forelse($withholdingTaxes as $withholding)
                            <div class="dl-row" wire:key="wht-{{ $withholding->id }}" role="row">
                                <div class="dl-td font-semibold" data-label="{{ __('withholding.name') }}" role="cell">{{ $withholding->name }}
                                    @unless($withholding->active)
                                        <x-report.badge tone="warn">{{ __('withholding.inactive') }}</x-report.badge>
                                    @endunless
                                </div>
                                <div class="dl-td font-mono text-ink-3" data-label="{{ __('withholding.code') }}" role="cell">{{ $withholding->code }}</div>
                                <div class="dl-td text-end font-mono font-semibold" data-label="{{ __('withholding.rate') }}" role="cell">{{ rtrim(rtrim(number_format($withholding->rate, 3), '0'), '.') }}%</div>
                                <div class="dl-td" data-label="{{ __('withholding.calculation_base') }}" role="cell">{{ __($withholding->calculation_base->label()) }}</div>
                                <div class="dl-td" data-label="{{ __('withholding.scope') }}" role="cell">
                                    @if($withholding->applicable_to_purchases) {{ __('withholding.purchases') }} @endif
                                    @if($withholding->applicable_to_sales) {{ __('withholding.sales') }} @endif
                                </div>
                                <div class="dl-td text-end" role="cell">
                                    <div class="inline-flex gap-2">
                                        @can('edit_withholding_taxes')
                                        <a href="{{ route('withholding-taxes.edit', $withholding) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_withholding_taxes')
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $withholding->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('withholding.no_withholding_found') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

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
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('withholding.name') }}</th>
                            <th scope="col">{{ __('withholding.code') }}</th>
                            <th scope="col" class="text-end">{{ __('withholding.rate') }}</th>
                            <th scope="col">{{ __('withholding.calculation_base') }}</th>
                            <th scope="col">{{ __('withholding.scope') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withholdingTaxes as $withholding)
                            <tr wire:key="wht-{{ $withholding->id }}">
                                <td class="font-semibold" data-label="{{ __('withholding.name') }}">{{ $withholding->name }}
                                    @unless($withholding->active)
                                        <x-report.badge tone="warn">{{ __('withholding.inactive') }}</x-report.badge>
                                    @endunless
                                </td>
                                <td class="font-mono text-ink-3" data-label="{{ __('withholding.code') }}">{{ $withholding->code }}</td>
                                <td class="text-end font-mono font-semibold" data-label="{{ __('withholding.rate') }}">{{ rtrim(rtrim(number_format($withholding->rate, 3), '0'), '.') }}%</td>
                                <td data-label="{{ __('withholding.calculation_base') }}">{{ __($withholding->calculation_base->label()) }}</td>
                                <td data-label="{{ __('withholding.scope') }}">
                                    @if($withholding->applicable_to_purchases) {{ __('withholding.purchases') }} @endif
                                    @if($withholding->applicable_to_sales) {{ __('withholding.sales') }} @endif
                                </td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        @can('edit_withholding_taxes')
                                        <a href="{{ route('withholding-taxes.edit', $withholding) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @can('delete_withholding_taxes')
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $withholding->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="report-empty">{{ __('withholding.no_withholding_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

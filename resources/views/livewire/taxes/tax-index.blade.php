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
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('taxes.name') }}</th>
                            <th scope="col" class="text-end">{{ __('taxes.rate') }}</th>
                            <th scope="col">{{ __('taxes.apply_to') }}</th>
                            <th scope="col" class="text-end">{{ __('taxes.order') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taxes as $tax)
                            <tr wire:key="tax-{{ $tax->id }}">
                                <td class="font-semibold" data-label="{{ __('taxes.name') }}">{{ $tax->name }}</td>
                                <td class="text-end font-mono font-semibold" data-label="{{ __('taxes.rate') }}">{{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }}</td>
                                <td data-label="{{ __('taxes.apply_to') }}">{{ __('taxes.apply_to_'.$tax->apply_to) }}</td>
                                <td class="text-end font-mono" data-label="{{ __('taxes.order') }}">{{ $tax->order }}</td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('taxes.edit', $tax) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $tax->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="report-empty">{{ __('taxes.no_taxes_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

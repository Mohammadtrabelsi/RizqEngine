{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        @if (Livewire::isLivewireRequest() && session()->has('success'))
            <div class="rounded-card border border-hairline bg-ok-bg px-5 py-3 text-[13px] font-semibold text-ok" role="alert">{{ session('success') }}</div>
        @endif
        @if (Livewire::isLivewireRequest() && session()->has('warning'))
            <div class="rounded-card border border-warn-border bg-warn-bg px-5 py-3 text-[13px] font-semibold text-warn" role="alert">{{ session('warning') }}</div>
        @endif
        @error('currency')
            <div class="rounded-card border border-hairline bg-danger-bg px-5 py-3 text-[13px] font-semibold text-danger" role="alert">{{ $message }}</div>
        @enderror

        <x-report.panel :paginator="$currencies">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                @can('create_currencies')
                <a href="{{ route('currencies.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> {{ __('currency.add_currency') }}
                </a>
                @endcan
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('currency.currency_name') }}</th>
                            <th scope="col">{{ __('currency.currency_code') }}</th>
                            <th scope="col" class="text-center">{{ __('currency.symbol') }}</th>
                            <th scope="col" class="text-center">{{ __('currency.thousand_separator') }}</th>
                            <th scope="col" class="text-center">{{ __('currency.decimal_separator') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($currencies as $currency)
                            <tr wire:key="currency-{{ $currency->id }}">
                                <td class="font-semibold" data-label="{{ __('currency.currency_name') }}">
                                    {{ $currency->currency_name }}
                                    @if ($currency->id === $defaultId)
                                        <x-report.badge tone="accent">{{ __('currency.default') }}</x-report.badge>
                                    @endif
                                </td>
                                <td class="font-mono text-ink-3" data-label="{{ __('currency.currency_code') }}">{{ $currency->code }}</td>
                                <td class="text-center font-mono" data-label="{{ __('currency.symbol') }}">{{ $currency->symbol }}</td>
                                <td class="text-center font-mono" data-label="{{ __('currency.thousand_separator') }}">{{ $currency->thousand_separator }}</td>
                                <td class="text-center font-mono" data-label="{{ __('currency.decimal_separator') }}">{{ $currency->decimal_separator }}</td>
                                <td class="text-end">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        @if ($currency->id !== $defaultId)
                                            @can('access_settings')
                                                <button type="button" class="btn btn-outline btn-sm" wire:click="setDefault({{ $currency->id }})">
                                                    <i class="bi bi-check2-circle"></i> {{ __('currency.set_default') }}
                                                </button>
                                            @endcan
                                        @endif
                                        @can('edit_currencies')
                                            <a href="{{ route('currencies.edit', $currency->id) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        @endcan
                                        @if ($currency->id !== $defaultId)
                                            @can('delete_currencies')
                                                <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $currency->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="report-empty">{{ __('currency.no_currencies_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mb-0 border-t border-hairline px-5 py-4 text-[12.5px] text-body"><i class="bi bi-info-circle"></i> {{ __('currency.default_hint') }}</p>
        </x-report.panel>
    </x-report.page>
</div>

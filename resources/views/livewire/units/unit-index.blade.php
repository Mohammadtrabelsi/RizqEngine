{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        <x-report.panel :paginator="$units">
            <div class="flex flex-wrap items-center gap-3 border-b border-hairline px-5 py-[18px]">
                <div class="min-w-0 max-w-xl flex-1 basis-56">
                    <input type="search" wire:model.live.debounce.300ms="search" class="report-input w-full"
                           placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">
                </div>
                <a href="{{ route('units.create') }}" class="btn btn-primary ms-auto">
                    <i class="bi bi-plus-lg"></i> {{ __('units.add_unit') }}
                </a>
            </div>

            <div class="overflow-x-auto max-md:p-3">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('units.name') }}</th>
                            <th scope="col">{{ __('units.short_name') }}</th>
                            <th scope="col" class="text-center">{{ __('units.operator') }}</th>
                            <th scope="col" class="text-end">{{ __('units.operation_value') }}</th>
                            <th scope="col" class="text-end"><span class="sr-only">{{ __('app.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($units as $unit)
                            <tr wire:key="unit-{{ $unit->id }}">
                                <td class="font-semibold" data-label="{{ __('units.name') }}">{{ $unit->name }}</td>
                                <td class="font-mono text-ink-3" data-label="{{ __('units.short_name') }}">{{ $unit->short_name }}</td>
                                <td class="text-center font-mono" data-label="{{ __('units.operator') }}">{{ $unit->operator }}</td>
                                <td class="text-end font-mono" data-label="{{ __('units.operation_value') }}">{{ $unit->operation_value }}</td>
                                <td class="text-end">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('units.edit', $unit) }}" class="btn btn-outline btn-sm" aria-label="{{ __('app.edit') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $unit->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="report-empty">{{ __('units.no_units_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-report.panel>
    </x-report.page>
</div>

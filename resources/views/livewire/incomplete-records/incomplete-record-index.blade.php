@php($definition = \App\Services\IncompleteRecordService::TYPES[$type])

<div class="px-5 pb-12 pt-5 lg:px-8">
    <p class="mb-3 text-sm text-body">{{ __('completeness.hint') }}</p>

    <livewire:incomplete-records.data-check />

    <div class="mb-4 flex flex-wrap items-center gap-1 rounded-ctl border border-hairline bg-white p-1">
        {{-- Only types with something to complete, plus the open tab. --}}
        @foreach (array_filter($counts, fn ($count, $key) => $count > 0 || $key === $type, ARRAY_FILTER_USE_BOTH) as $key => $count)
            <button type="button" wire:click="show('{{ $key }}')" aria-pressed="{{ $type === $key ? 'true' : 'false' }}"
                    @class([
                        'rounded-ctl px-4 py-2 text-sm font-semibold transition-colors',
                        'bg-accent text-white' => $type === $key,
                        'text-ink-3 hover:bg-canvas hover:text-accent' => $type !== $key,
                    ])>
                {{ __('completeness.types.'.$key) }} <span class="font-mono">({{ $count }})</span>
            </button>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-card border border-hairline bg-white">
        @forelse ($records as $record)
            <div wire:key="{{ $type }}-{{ $record->id }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-4 py-3">
                <div class="min-w-0">
                    <p class="truncate text-[13.5px] font-semibold">{{ $record->getAttribute($definition['label']) ?: '#'.$record->id }}</p>
                    <div class="mt-1 flex flex-wrap gap-1">
                        @foreach ($record->missingFields() as $field)
                            <span class="rounded-full bg-warn-bg px-2 py-0.5 text-[11.5px] font-semibold text-warn">{{ __('completeness.fields.'.$field) }}</span>
                        @endforeach
                    </div>
                </div>
                @can($definition['can'])
                    <a href="{{ \App\Services\IncompleteRecordService::url($type, $record) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil"></i> {{ __('completeness.complete') }}
                    </a>
                @endcan
            </div>
        @empty
            <p class="px-4 py-8 text-center text-[13.5px] text-muted">{{ __('completeness.empty') }}</p>
        @endforelse
    </div>

    <div class="mt-3">{{ $records->links('pagination::bootstrap-5') }}</div>
</div>

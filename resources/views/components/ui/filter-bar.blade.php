{{--
    Search + filter controls + removable active-filter chips. Wraps on mobile.
    Props: search (wire:model name, optional), chips: array of ['label' => , 'remove' => wire expression].
--}}
@props(['search' => null, 'placeholder' => null, 'chips' => []])

<div {{ $attributes->class(['flex flex-col gap-3']) }}>
    <div class="flex flex-wrap items-center gap-2">
        @if ($search)
            <label class="relative min-w-0 flex-1 basis-56">
                <span class="sr-only">{{ $placeholder ?? __('Search') }}</span>
                <input type="search" wire:model.live.debounce.300ms="{{ $search }}"
                       placeholder="{{ $placeholder ?? __('Search') }}"
                       class="h-11 w-full rounded-control border border-line-2 bg-surface ps-3 pe-3 text-sm text-ink placeholder:text-muted">
            </label>
        @endif
        {{ $slot }}
    </div>

    @if (count($chips))
        <ul class="flex flex-wrap items-center gap-2" aria-label="{{ __('Active filters') }}">
            @foreach ($chips as $chip)
                <li class="inline-flex items-center gap-1 rounded-full bg-brand-soft ps-3 pe-1 py-1 text-xs font-medium text-brand-text">
                    {{ $chip['label'] }}
                    <button type="button" wire:click="{{ $chip['remove'] }}"
                            aria-label="{{ __('Remove filter') }}: {{ $chip['label'] }}"
                            class="inline-flex size-6 items-center justify-center rounded-full hover:bg-surface-2">&times;</button>
                </li>
            @endforeach
        </ul>
    @endif
</div>

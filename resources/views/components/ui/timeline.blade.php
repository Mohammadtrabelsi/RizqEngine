{{-- items: [['title' =>, 'meta' => , 'tone' => 'success|warning|danger|info|brand|neutral']] --}}
@props(['items' => []])

<ol {{ $attributes->class(['flex flex-col']) }}>
    @foreach ($items as $item)
        @php
            $dot = match ($item['tone'] ?? 'neutral') {
                'success' => 'bg-tone-success', 'warning' => 'bg-tone-warning', 'danger' => 'bg-tone-danger',
                'info' => 'bg-tone-info', 'brand' => 'bg-brand-500', default => 'bg-line-2',
            };
        @endphp
        <li class="relative flex gap-3 pb-5 last:pb-0">
            @unless ($loop->last)
                <span class="absolute start-[5px] top-4 bottom-0 w-px bg-line" aria-hidden="true"></span>
            @endunless
            <span class="mt-1.5 size-[11px] shrink-0 rounded-full {{ $dot }}" aria-hidden="true"></span>
            <div class="min-w-0">
                <p class="text-sm font-medium text-ink">{{ $item['title'] }}</p>
                @if (! empty($item['meta']))
                    <p class="text-xs text-muted">{{ $item['meta'] }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>

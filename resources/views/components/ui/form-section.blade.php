@props(['title', 'description' => null])

<section {{ $attributes->class(['grid gap-4 border-b border-line py-6 last:border-b-0 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:gap-8']) }}>
    <div>
        <h3 class="text-[15px] font-semibold text-ink">{{ $title }}</h3>
        @if ($description)
            <p class="mt-1 text-sm text-muted">{{ $description }}</p>
        @endif
    </div>
    <div class="grid gap-4 sm:grid-cols-2">{{ $slot }}</div>
</section>

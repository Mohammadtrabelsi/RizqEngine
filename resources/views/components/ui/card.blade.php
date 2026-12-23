@props(['title' => null, 'padding' => true])

<section {{ $attributes->class(['rounded-card border border-line bg-surface text-ink shadow-card']) }}>
    @if ($title || isset($header) || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-surface-2 px-5 py-3 rounded-t-card">
            @isset($header)
                {{ $header }}
            @else
                <h2 class="text-[15px] font-semibold text-ink">{{ $title }}</h2>
            @endisset
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-5' => $padding])>{{ $slot }}</div>

    @isset($footer)
        <footer class="flex flex-wrap items-center justify-end gap-2 border-t border-line bg-surface-2 px-5 py-3 rounded-b-card">{{ $footer }}</footer>
    @endisset
</section>

@props(['tone' => 'neutral'])

<span @class([
    'inline-block whitespace-nowrap rounded-full px-[9px] py-[3px] text-xs font-semibold',
    'bg-ok-bg text-ok' => $tone === 'ok',
    'bg-warn-bg text-warn' => $tone === 'warn',
    'bg-danger-bg text-danger' => $tone === 'danger',
    'bg-accent-light text-accent' => $tone === 'accent',
    'bg-canvas-2 text-ink-3' => $tone === 'neutral',
])>{{ $slot }}</span>

@props(['selected' => false])

<div {{ $attributes->class([
    'ui-rl-row grid min-h-[60px] items-center gap-2 px-3 py-3 hover:bg-surface-2',
    'bg-brand-soft' => $selected,
]) }} role="row">{{ $slot }}</div>

{{-- Pill for a ready-made label. `tone` takes a UiStatus tone or an enum color() name. --}}
@props(['tone' => 'neutral'])

<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
    match ($tone) {
        'success' => 'bg-tone-success-soft text-tone-success',
        'warning' => 'bg-tone-warning-soft text-tone-warning',
        'danger' => 'bg-tone-danger-soft text-tone-danger',
        'info' => 'bg-tone-info-soft text-tone-info',
        'brand', 'primary' => 'bg-brand-soft text-brand-text',
        default => 'bg-surface-2 text-muted',
    },
]) }}>{{ $slot }}</span>

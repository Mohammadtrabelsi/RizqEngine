@props(['domain', 'value'])

@php
    $tone = \App\Support\UiStatus::tone($domain, $value);
    $classes = match ($tone) {
        'success' => 'bg-tone-success-soft text-tone-success',
        'warning' => 'bg-tone-warning-soft text-tone-warning',
        'danger' => 'bg-tone-danger-soft text-tone-danger',
        'info' => 'bg-tone-info-soft text-tone-info',
        'brand' => 'bg-brand-soft text-brand-text',
        default => 'bg-surface-2 text-muted',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold', $classes]) }} data-tone="{{ $tone }}">
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ \App\Support\UiStatus::label($domain, $value) }}
</span>

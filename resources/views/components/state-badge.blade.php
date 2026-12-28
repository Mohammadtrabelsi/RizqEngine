{{-- Pill badge for document and payment states: icon + label on a soft tone. --}}
@props(['state', 'label' => null])

@php
    [$tone, $icon] = match ($state) {
        'Pending' => ['bg-tone-info-soft text-tone-info ring-tone-info/25', 'bi-hourglass-split'],
        'Ordered' => ['bg-brand-soft text-brand-text ring-brand-text/25', 'bi-cart-check'],
        'Shipped' => ['bg-brand-soft text-brand-text ring-brand-text/25', 'bi-truck'],
        'Completed', 'Paid' => ['bg-tone-success-soft text-tone-success ring-tone-success/25', 'bi-check-circle-fill'],
        'Partial' => ['bg-tone-warning-soft text-tone-warning ring-tone-warning/25', 'bi-circle-half'],
        'Unpaid' => ['bg-tone-danger-soft text-tone-danger ring-tone-danger/25', 'bi-exclamation-circle-fill'],
        'Selling' => ['bg-tone-success-soft text-tone-success ring-tone-success/25', 'bi-bag-check'],
        'Ordering' => ['bg-brand-soft text-brand-text ring-brand-text/25', 'bi-cart-check'],
        'draft' => ['bg-tone-info-soft text-tone-info ring-tone-info/25', 'bi-pencil-square'],
        'confirmed' => ['bg-brand-soft text-brand-text ring-brand-text/25', 'bi-check2-circle'],
        'converted' => ['bg-tone-success-soft text-tone-success ring-tone-success/25', 'bi-arrow-right-circle'],
        'cancelled' => ['bg-tone-danger-soft text-tone-danger ring-tone-danger/25', 'bi-x-circle'],
        default => ['bg-surface-2 text-muted ring-muted/25', 'bi-question-circle'],
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 self-center items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold leading-none whitespace-nowrap ring-1 ring-inset', $tone]) }}>
    <i class="bi {{ $icon }} leading-none" aria-hidden="true"></i>
    {{ $label ?? $state }}
</span>

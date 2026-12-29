{{-- Ranked list with single-hue magnitude bars. Each row is directly labelled. --}}
@props([
    'title',
    'rows',      // Collection<array{name: string, amount: float, count: int}>
    'money',     // callable(float): string
    'note',      // translation key for the per-row count, receives :count
])

@php($max = max((float) $rows->max('amount'), 0.01))

<section class="rounded-card border border-hairline bg-white p-5">
    <h3 class="font-display text-base font-bold">{{ $title }}</h3>

    @forelse ($rows as $row)
        <div class="mt-4">
            <div class="flex items-baseline justify-between gap-3">
                <span class="min-w-0 truncate text-sm font-semibold">{{ $row['name'] }}</span>
                <span class="whitespace-nowrap font-mono text-sm font-semibold">{{ $money($row['amount']) }}</span>
            </div>
            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-canvas-2">
                <div class="h-full rounded-full bg-accent" style="width: {{ max(0, round($row['amount'] / $max * 100, 1)) }}%"></div>
            </div>
            <p class="mt-1 text-[12px] text-muted">{{ __($note, ['count' => $row['count']]) }}</p>
        </div>
    @empty
        <p class="mt-4 text-[13px] text-muted">{{ __('dash.no_data') }}</p>
    @endforelse
</section>

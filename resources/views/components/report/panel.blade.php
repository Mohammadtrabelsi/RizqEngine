{{-- White content card with an optional title bar, loading overlay and pagination footer. --}}
@props(['title' => null, 'paginator' => null])

<section {{ $attributes->class('relative min-w-0 overflow-hidden rounded-card border border-hairline bg-white') }}>
    <div wire:loading.flex class="wire-loading-overlay absolute items-center justify-center">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">{{ __('report.loading') }}</span>
        </div>
    </div>

    @if ($title)
        <div class="border-b border-hairline px-5 py-[18px]">
            <h2 class="m-0 font-display !text-base font-bold">{{ $title }}</h2>
        </div>
    @endif

    {{ $slot }}

    @if ($paginator?->hasPages())
        <div class="border-t border-hairline px-5 py-4">{{ $paginator->links('pagination::bootstrap-5') }}</div>
    @endif
</section>

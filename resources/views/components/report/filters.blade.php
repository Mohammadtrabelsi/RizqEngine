{{-- Filter bar card. Submits to the component's generateReport(). --}}
@props(['submit' => __('report.filter-report')])

<form wire:submit="generateReport" class="flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-white p-[18px]">
    {{ $slot }}

    <button type="submit" class="inline-flex items-center gap-2 rounded-ctl bg-ink px-[18px] py-[11px] text-[13.5px] font-semibold text-white transition-colors hover:bg-ink-2">
        <span wire:target="generateReport" wire:loading class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        <i wire:target="generateReport" wire:loading.remove class="bi bi-shuffle"></i>
        {{ $submit }}
    </button>
</form>

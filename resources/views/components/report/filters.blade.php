{{-- Filter bar card. Submits to the component's generateReport(). --}}
@props(['submit' => __('report.filter-report')])

<form wire:submit="generateReport" class="flex flex-wrap items-end gap-3 rounded-card border border-hairline bg-white p-[18px]">
    {{ $slot }}

    <button type="submit" class="btn btn-primary">
        <span wire:target="generateReport" wire:loading class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        <i wire:target="generateReport" wire:loading.remove class="bi bi-shuffle"></i>
        {{ $submit }}
    </button>
</form>

<div class="mb-4 rounded-card border border-hairline bg-white px-4 py-3">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="m-0 text-sm text-body">{{ __('completeness.check_hint') }}</p>
        <button type="button" class="btn btn-primary btn-sm" wire:click="run" wire:loading.attr="disabled" wire:target="run">
            <i class="bi bi-search"></i> {{ __('completeness.run') }}
        </button>
    </div>

    @if ($results !== null)
        <p class="mb-0 mt-2 text-sm font-semibold" role="status">
            @if ($results === [])
                {{ __('completeness.empty') }}
            @else
                {{ __('completeness.summary', ['count' => array_sum($results)]) }} —
                {{ collect($results)->map(fn ($count, $type) => __('completeness.types.'.$type).': '.$count)->implode(', ') }}
            @endif
        </p>
    @endif
</div>

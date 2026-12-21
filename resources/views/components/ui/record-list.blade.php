{{--
    CSS-grid list (no <table>). Rows are stacked cards below 640px.
    Props:
      columns: [['key' =>, 'label' =>, 'sortable' => bool]]
      sortBy / sortDir: current sort (aria-sort), sort handler: wire method `sortBy('key')`
      selectable: bulk-select checkbox column (wire:model="selected")
    Slot: <x-ui.record-list.row> items, or any [role=row] markup using data-label cells.
--}}
@props(['columns' => [], 'sortBy' => null, 'sortDir' => 'asc', 'selectable' => false, 'cols' => null])

@php
    $template = $cols ?? ($selectable ? '2.75rem ' : '').collect($columns)->map(fn () => 'minmax(0,1fr)')->implode(' ');
@endphp

<div {{ $attributes->class(['ui-record-list overflow-hidden rounded-card border border-line bg-surface']) }}
     role="table" style="--rl-cols: {{ $template }}">
    <div class="ui-rl-head sticky top-0 z-10 hidden border-b border-line bg-surface-2 text-xs font-semibold text-muted sm:grid" role="row">
        @if ($selectable)
            <div role="columnheader" class="flex items-center justify-center px-3 py-2.5">
                <span class="sr-only">{{ __('Select') }}</span>
            </div>
        @endif
        @foreach ($columns as $col)
            @php $active = $sortBy === ($col['key'] ?? null); @endphp
            <div role="columnheader" class="px-3 py-2.5 text-start"
                 @if (! empty($col['sortable'])) aria-sort="{{ $active ? ($sortDir === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif>
                @if (! empty($col['sortable']))
                    <button type="button" wire:click="sortBy('{{ $col['key'] }}')" class="inline-flex min-h-6 items-center gap-1 hover:text-ink">
                        {{ $col['label'] }}
                        <span aria-hidden="true">{{ $active ? ($sortDir === 'asc' ? '↑' : '↓') : '↕' }}</span>
                    </button>
                @else
                    {{ $col['label'] }}
                @endif
            </div>
        @endforeach
    </div>

    <div role="rowgroup" class="divide-y divide-line">{{ $slot }}</div>

    <div wire:loading.flex class="ui-rl-skeleton hidden flex-col gap-px" aria-hidden="true">
        @foreach (range(1, 3) as $i)
            <div class="h-[60px] animate-pulse bg-surface-2"></div>
        @endforeach
    </div>
</div>

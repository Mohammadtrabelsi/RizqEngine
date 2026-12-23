<x-report.panel :title="__('boncommande.document_chain')" class="print:hidden">
    <ol class="m-0 flex list-none flex-wrap items-center gap-2 px-5 py-4">
        @foreach($steps as $index => $step)
            @php($active = $current === $step['key'])
            @if($index > 0)
                <li aria-hidden="true" class="text-muted"><i class="bi bi-arrow-right rtl:inline-block rtl:-scale-x-100"></i></li>
            @endif
            <li @class([
                'min-w-[130px] rounded-card border px-4 py-2.5',
                'border-accent bg-accent-light' => $active,
                'border-hairline bg-white' => ! $active,
            ]) @if($active) aria-current="step" @endif>
                <div @class(['font-mono text-[10.5px] font-semibold uppercase tracking-micro', 'text-accent' => $active, 'text-body' => ! $active])>{{ $step['label'] }}</div>
                <div class="mt-1 font-mono text-sm font-semibold">
                    @if($step['ref'] && $step['url'])
                        <a class="{{ $active ? 'text-accent' : 'text-ink hover:text-accent' }}" href="{{ $step['url'] }}">{{ $step['ref'] }}</a>
                    @elseif($step['ref'])
                        <span class="text-ink">{{ $step['ref'] }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</x-report.panel>

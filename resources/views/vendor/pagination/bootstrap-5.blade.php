@php
    // The page name this paginator uses (defaults to "page"). Inside a
    // Livewire component the wire:click handlers below drive paging through
    // an AJAX round-trip instead of a full browser navigation; outside
    // Livewire the wire:* attributes are inert and the href fallback is used.
    $pageName = method_exists($paginator, 'getPageName') ? $paginator->getPageName() : 'page';
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-center">
        <ul class="inline-flex flex-wrap items-center gap-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                    <span class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-line bg-surface text-sm font-medium text-muted opacity-50 cursor-not-allowed select-none" ><span class="inline-block rtl:-scale-x-100" aria-hidden="true">&laquo;</span></span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"
                       wire:click.prevent="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"
                       class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-line bg-surface text-sm font-medium text-ink hover:bg-surface-2 hover:text-brand-text hover:border-brand-300 transition-colors"><span class="inline-block rtl:-scale-x-100" aria-hidden="true">&laquo;</span></a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li aria-disabled="true">
                        <span class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 text-sm font-medium text-muted select-none">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page" wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                                <span class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-brand-600 bg-brand-600 text-sm font-semibold text-on-brand shadow-sm select-none">{{ $page }}</span>
                            </li>
                        @else
                            <li wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                                <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                                   wire:click.prevent="gotoPage({{ $page }}, '{{ $pageName }}')" wire:loading.attr="disabled"
                                   class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-line bg-surface text-sm font-medium text-ink hover:bg-surface-2 hover:text-brand-text hover:border-brand-300 transition-colors">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"
                       wire:click.prevent="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"
                       class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-line bg-surface text-sm font-medium text-ink hover:bg-surface-2 hover:text-brand-text hover:border-brand-300 transition-colors"><span class="inline-block rtl:-scale-x-100" aria-hidden="true">&raquo;</span></a>
                </li>
            @else
                <li aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                    <span class="inline-flex items-center justify-center min-w-[2.25rem] h-11 px-3 rounded-control border border-line bg-surface text-sm font-medium text-muted opacity-50 cursor-not-allowed select-none" ><span class="inline-block rtl:-scale-x-100" aria-hidden="true">&raquo;</span></span>
                </li>
            @endif
        </ul>
    </nav>
@endif

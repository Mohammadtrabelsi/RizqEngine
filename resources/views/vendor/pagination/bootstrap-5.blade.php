@php
    // The page name this paginator uses (defaults to "page"). Inside a
    // Livewire component the wire:click handlers below drive paging through
    // an AJAX round-trip instead of a full browser navigation; outside
    // Livewire the wire:* attributes are inert and the href fallback is used.
    $pageName = method_exists($paginator, 'getPageName') ? $paginator->getPageName() : 'page';
    $hasTotal = method_exists($paginator, 'total');
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="pager">
        @if ($hasTotal)
            <p class="pager-summary">
                {{ __('pagination.showing', ['from' => $paginator->firstItem() ?? 0, 'to' => $paginator->lastItem() ?? 0, 'total' => $paginator->total()]) }}
            </p>
        @endif

        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                    <span class="page-link"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"
                       wire:click.prevent="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item page-gap" aria-disabled="true">
                        <span class="page-ellipsis">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page" wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item page-number" wire:key="paginator-{{ $pageName }}-page-{{ $page }}">
                                <a class="page-link" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                                   wire:click.prevent="gotoPage({{ $page }}, '{{ $pageName }}')" wire:loading.attr="disabled">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"
                       wire:click.prevent="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                    <span class="page-link"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif

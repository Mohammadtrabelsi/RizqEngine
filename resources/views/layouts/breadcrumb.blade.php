{{-- Breadcrumb trail shared by both admin layouts, derived from the current route. --}}
@php($trail = \App\Support\Breadcrumbs::forRoute(request()->route()))

@if ($trail)
    <nav class="container-fluid breadcrumb-nav pt-3 print:hidden" aria-label="{{ __('breadcrumbs.label') }}">
        <ol class="breadcrumb m-0">
            @foreach ($trail as $crumb)
                <li @class(['breadcrumb-item', 'active' => $loop->last]) @if ($loop->last) aria-current="page" @endif>
                    @if ($crumb['url'])
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        {{ $crumb['label'] }}
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif

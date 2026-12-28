@extends('layouts.app')

@section('title', $section['title'])

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[240px_minmax(0,1fr)]">

            {{-- Sidebar nav --}}
            <aside class="hidden lg:block">
                <div class="sticky top-4 max-h-[calc(100vh-2rem)] overflow-y-auto rounded-card border border-hairline bg-white p-4">
                    @include('documentation.partials.nav', ['navGroups' => $navGroups, 'current' => $key])
                </div>
            </aside>

            <div class="grid min-w-0 content-start gap-4">

                <a href="{{ route('documentation.index') }}"
                   class="inline-flex items-center gap-1.5 justify-self-start text-[13px] font-semibold text-body no-underline hover:text-accent">
                    <i class="bi bi-arrow-left rtl:hidden"></i>
                    <i class="bi bi-arrow-right ltr:hidden"></i>
                    {{ __('documentation.back_to_overview') }}
                </a>

                {{-- Topic article --}}
                <article class="rounded-card border border-hairline bg-white">
                    <header class="flex items-start gap-4 border-b border-hairline px-5 py-[18px]">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-ctl bg-accent-light text-accent">
                            <i class="bi {{ $section['icon'] }} text-2xl"></i>
                        </span>
                        <div>
                            <h2 class="mb-1 font-display !text-lg font-bold text-ink">{{ $section['title'] }}</h2>
                            <p class="mb-0 text-[13px] text-body">{{ $section['summary'] }}</p>
                        </div>
                    </header>

                    <div class="max-w-3xl space-y-4 px-5 py-[22px] text-sm text-ink">
                        @foreach ($section['body'] as $paragraph)
                            <p class="mb-0 leading-relaxed">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </article>

                {{-- Previous / next --}}
                @if ($previous || $next)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @if ($previous)
                            <a href="{{ route('documentation.show', $previous['key']) }}"
                               class="group flex items-center gap-3 rounded-card border border-hairline bg-white p-4 no-underline transition-colors hover:border-accent">
                                <i class="bi bi-arrow-left text-lg text-accent rtl:hidden"></i>
                                <i class="bi bi-arrow-right text-lg text-accent ltr:hidden"></i>
                                <span class="min-w-0">
                                    <span class="block font-mono text-[10.5px] font-semibold uppercase tracking-micro text-body">{{ __('documentation.previous') }}</span>
                                    <span class="mt-1 block truncate text-sm font-semibold text-ink group-hover:text-accent">{{ $previous['title'] }}</span>
                                </span>
                            </a>
                        @else
                            <span></span>
                        @endif

                        @if ($next)
                            <a href="{{ route('documentation.show', $next['key']) }}"
                               class="group flex items-center justify-end gap-3 rounded-card border border-hairline bg-white p-4 text-end no-underline transition-colors hover:border-accent">
                                <span class="min-w-0">
                                    <span class="block font-mono text-[10.5px] font-semibold uppercase tracking-micro text-body">{{ __('documentation.next') }}</span>
                                    <span class="mt-1 block truncate text-sm font-semibold text-ink group-hover:text-accent">{{ $next['title'] }}</span>
                                </span>
                                <i class="bi bi-arrow-right text-lg text-accent rtl:hidden"></i>
                                <i class="bi bi-arrow-left text-lg text-accent ltr:hidden"></i>
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Help callout --}}
                <div class="rounded-card border border-accent-soft bg-accent-light p-[18px]">
                    <h2 class="mb-1 flex items-center gap-2 font-display !text-base font-bold text-ink">
                        <i class="bi bi-question-circle text-accent"></i>
                        {{ __('documentation.need_help') }}
                    </h2>
                    <p class="mb-0 text-[13px] text-body">{{ __('documentation.need_help_body') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

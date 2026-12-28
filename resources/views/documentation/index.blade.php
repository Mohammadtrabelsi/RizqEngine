@extends('layouts.app')

@section('title', __('documentation.documentation'))

@section('content')
    <div class="grid gap-5 px-5 pb-12 pt-5 lg:px-8">

        {{-- Intro: the shell header already shows the page title --}}
        <section class="flex flex-col gap-4 rounded-card border border-hairline bg-white p-[22px] sm:flex-row sm:items-center">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-ctl bg-accent-light text-accent">
                <i class="bi bi-book text-2xl"></i>
            </span>
            <div>
                <h2 class="mb-1 font-display !text-lg font-bold text-ink">{{ __('documentation.page_title') }}</h2>
                <p class="mb-0 max-w-3xl text-[13px] text-body">{{ __('documentation.intro') }}</p>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-[240px_minmax(0,1fr)]">

            {{-- Sidebar nav (hidden on small screens; cards below act as nav there) --}}
            <aside class="hidden lg:block">
                <div class="sticky top-4 max-h-[calc(100vh-2rem)] overflow-y-auto rounded-card border border-hairline bg-white p-4">
                    @include('documentation.partials.nav', ['navGroups' => $navGroups, 'current' => null])
                </div>
            </aside>

            {{-- Grouped topic cards --}}
            <div class="grid content-start gap-7">
                <div>
                    <h2 class="mb-1 font-display !text-base font-bold text-ink">{{ __('documentation.overview_heading') }}</h2>
                    <p class="mb-0 text-[13px] text-body">{{ __('documentation.overview_subheading') }}</p>
                </div>

                @foreach ($groups as $group)
                    <section aria-label="{{ $group['label'] }}">
                        <h3 class="mb-3 font-mono !text-[10.5px] font-semibold uppercase tracking-micro text-body">{{ $group['label'] }}</h3>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($group['sections'] as $section)
                                <a href="{{ route('documentation.show', $section['key']) }}"
                                   class="group flex h-full flex-col rounded-card border border-hairline bg-white p-[22px] no-underline transition-colors hover:border-accent">
                                    <span class="mb-3.5 flex h-10 w-10 items-center justify-center rounded-ctl bg-accent-light text-accent transition-colors group-hover:bg-accent group-hover:text-white">
                                        <i class="bi {{ $section['icon'] }} text-lg"></i>
                                    </span>
                                    <h4 class="mb-1 font-display !text-[15px] font-bold text-ink">{{ $section['title'] }}</h4>
                                    <p class="mb-3.5 flex-1 text-[13px] text-body">{{ $section['summary'] }}</p>
                                    <span class="inline-flex items-center gap-1 text-[13px] font-semibold text-accent">
                                        {{ __('documentation.read_guide') }}
                                        <i class="bi bi-arrow-right rtl:hidden"></i>
                                        <i class="bi bi-arrow-left ltr:hidden"></i>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach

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

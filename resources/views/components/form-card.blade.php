{{-- resources/views/components/form-card.blade.php --}}
{{--
    Standardised form card: a card with an aligned header and a footer that
    holds the form actions. Keeps every form across the app visually
    consistent, responsive, and with the primary action anchored in the
    card footer.

    Usage:
        <form wire:submit="save">
            <x-form-card :title="__('customer.create')" icon="bi-person">
                // form fields
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
                </x-slot:footer>
            </x-form-card>
        </form>

    Props:
        title  - optional header title text.
        icon   - optional Bootstrap icon class (e.g. "bi-person").
        footerAlign - horizontal alignment of footer actions:
                      "end" (default), "start", "center", "between".
--}}
@props([
    'title' => null,
    'icon' => null,
    'footerAlign' => 'end',
])

@php
    $justify = [
        'end' => 'justify-content-end',
        'start' => 'justify-content-start',
        'center' => 'justify-content-center',
        'between' => 'justify-content-between',
    ][$footerAlign] ?? 'justify-content-end';
@endphp

<div {{ $attributes->class(['relative mb-4 min-w-0 rounded-card border border-hairline bg-white']) }}>
    @if ($title || isset($header))
        <div class="border-b border-hairline px-[18px] py-[18px]">
            @isset($header)
                {{ $header }}
            @else
                <h2 class="m-0 flex items-center gap-2 font-display !text-base font-bold">
                    @if ($icon)<i class="bi {{ $icon }} text-primary"></i>@endif
                    <span>{{ $title }}</span>
                </h2>
            @endisset
        </div>
    @endif

    <div class="p-[18px]">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-hairline px-[18px] py-4 d-flex flex-wrap align-items-center gap-2 {{ $justify }}">
            {{ $footer }}
        </div>
    @endisset
</div>

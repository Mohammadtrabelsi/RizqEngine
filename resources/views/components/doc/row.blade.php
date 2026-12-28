{{-- One label / value line inside a <dl>. --}}
@props(['label'])

<div {{ $attributes->class('flex justify-between gap-3') }}>
    <dt class="font-normal text-body">{{ $label }}</dt>
    <dd class="m-0 min-w-0 break-words text-end">{{ $slot }}</dd>
</div>

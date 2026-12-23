@props(['label' => null, 'name' => null, 'required' => false])

<div {{ $attributes->class('flex w-[170px] flex-col gap-[7px] max-sm:w-full') }}>
    @if ($label)
        <label @if ($name) for="{{ $name }}" @endif class="font-mono text-[10.5px] font-semibold uppercase tracking-micro text-body">
            {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
        </label>
    @endif
    {{ $slot }}
    @if ($name)
        @error($name) <span class="text-xs text-danger">{{ $message }}</span> @enderror
    @endif
</div>

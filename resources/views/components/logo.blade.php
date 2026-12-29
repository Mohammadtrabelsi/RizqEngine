<span class="logo">
    <img src="{{ asset('images/logo-mark.png') }}" width="{{ $size }}" height="{{ $size }}" alt=""
         style="background: #fff; border-radius: 4px;">
    @isset($label)
        <span class="logo-wordmark">{{ $label }}</span>
    @endisset
</span>

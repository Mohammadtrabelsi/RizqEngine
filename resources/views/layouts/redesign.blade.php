{{-- resources/views/layouts/redesign.blade.php --}}
{{-- Standalone shell for the RizqEngine redesign screens (landing / sign-in / dashboard). --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
      class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'RizqEngine' }}</title>
    @isset($structuredData)
        <x-structured-data :data="$structuredData" />
    @endisset
    @include('includes.view-mode')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('includes.theme-vars')
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas font-body text-ink">
    {{ $slot }}
    @livewireScripts
</body>
</html>

@extends('layouts.app')

@section('title', __('app.notifications'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="mb-3 flex justify-end">
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-all"></i> {{ __('notifications.mark_all_read') }}</button>
            </form>
        </div>

        <x-ui.view-toggle />
        <div class="data-grid overflow-hidden rounded-card border border-hairline bg-white">
            @forelse ($notifications as $notification)
                @include('notifications._item')
            @empty
                <p class="px-4 py-8 text-center text-[13.5px] text-muted">{{ __('app.no-notifications') }}</p>
            @endforelse
        </div>

        <div class="mt-3">{{ $notifications->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection

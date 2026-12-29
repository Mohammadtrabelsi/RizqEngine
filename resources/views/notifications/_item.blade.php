<a href="{{ route('notifications.open', $notification->id) }}"
   @class([
       'flex items-start gap-3 border-b border-hairline px-4 py-3 transition-colors hover:bg-canvas',
       'bg-canvas' => $notification->unread(),
   ])>
    <span @class(['mt-1.5 h-2 w-2 shrink-0 rounded-full', 'bg-accent' => $notification->unread()])></span>
    <span class="min-w-0 flex-1">
        <span class="block truncate text-[13.5px] font-semibold">{{ \App\Notifications\AdminEventNotification::title($notification->data) }}</span>
        @if(! empty($notification->data['counts']))
            <span class="block text-[12px] text-warn">{{ collect($notification->data['counts'])->map(fn ($count, $type) => __('completeness.types.'.$type).': '.$count)->implode(', ') }}</span>
        @endif
        @if(! empty($notification->data['missing']))
            <span class="block text-[12px] text-warn">{{ __('completeness.missing') }}: {{ collect($notification->data['missing'])->map(fn ($field) => __('completeness.fields.'.$field))->implode(', ') }}</span>
        @endif
        <span class="block text-[11.5px] text-muted">{{ $notification->data['actor'] }} · {{ $notification->created_at->diffForHumans() }}</span>
    </span>
</a>

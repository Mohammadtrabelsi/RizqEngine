@if ($data->status == 'Pending')
    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-tone-info-soft text-tone-info">
        {{ $data->status }}
    </span>
@else
    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-tone-success-soft text-tone-success">
        {{ $data->status }}
    </span>
@endif

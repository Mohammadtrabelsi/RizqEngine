@if($data->status === \App\Models\StockExit::STATUS_CLOSED)
    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-tone-success-soft text-tone-success">{{ __('stockexit.status_closed') }}</span>
@else
    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold bg-tone-warning-soft text-tone-warning">{{ __('stockexit.status_in_transit') }}</span>
@endif

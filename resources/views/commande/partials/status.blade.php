<span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $data->statusBadgeClass() }}">
    {{ __('commande.status_'.$data->status) }}
</span>
@if($data->shipping_status && $data->shipping_status !== \App\Models\Commande::SHIPPING_NOT_SHIPPED)
    <span class="inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $data->shippingStatusBadgeClass() }}">
        {{ __('commande.shipping_'.$data->shipping_status) }}
    </span>
@endif

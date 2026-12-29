@extends('layouts.app')

@section('title', __('product.print_barcode'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        <livewire:barcode.product-table :product-id="request()->integer('product') ?: null" :qr="request('type') === 'qr'"/>
    </x-report.page>
@endsection

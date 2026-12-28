@extends('layouts.app')

@section('title', __('quotations.add_quotation'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:quotations.quotation-index/>
    </div>
@endsection

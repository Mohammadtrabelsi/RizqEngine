@extends('layouts.app')

@section('title', __('bonlivraison.bon_livraisons'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        @include('utils.alerts')
        <livewire:bon-livraisons.bon-livraison-index/>
    </div>
@endsection

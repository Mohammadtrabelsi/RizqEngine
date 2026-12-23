@extends('layouts.app')

@section('title', __('bonlivraison.bon_livraisons'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')
        <livewire:bon-livraisons.bon-livraison-index/>
    </div>
@endsection

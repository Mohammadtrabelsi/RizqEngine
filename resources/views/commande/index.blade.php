@extends('layouts.app')

@section('title', __('commande.commandes'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        @include('utils.alerts')
        <livewire:commandes.commande-index/>
    </div>
@endsection

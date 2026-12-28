@extends('layouts.app')

@section('title', __('boncommande.bon_commandes'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        @include('utils.alerts')
        <livewire:bon-commandes.bon-commande-index/>
    </div>
@endsection

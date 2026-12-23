@extends('layouts.app')

@section('title', __('boncommande.bon_commandes'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')
        <livewire:bon-commandes.bon-commande-index/>
    </div>
@endsection

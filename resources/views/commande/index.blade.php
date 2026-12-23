@extends('layouts.app')

@section('title', __('commande.commandes'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')
        <livewire:commandes.commande-index/>
    </div>
@endsection

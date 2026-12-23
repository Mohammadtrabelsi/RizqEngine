@extends('layouts.app')

@section('title', __('expense.edit'))

@section('content')
    <div class="container-fluid">
        <livewire:expenses.expense-form :expense="$expense"/>
    </div>
@endsection

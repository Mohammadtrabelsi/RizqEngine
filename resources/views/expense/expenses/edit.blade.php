@extends('layouts.app')

@section('title', __('expense.edit'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:expenses.expense-form :expense="$expense"/>
    </div>
@endsection

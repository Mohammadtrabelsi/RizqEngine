@extends('layouts.app')

@section('title', __('expense.expenses'))

@section('content')
    <div class="container-fluid">
        <livewire:expenses.expense-index/>
    </div>
@endsection

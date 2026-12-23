@extends('layouts.app')

@section('title', __('expense.create'))

@section('content')
    <div class="container-fluid">
        <livewire:expenses.expense-form/>
    </div>
@endsection

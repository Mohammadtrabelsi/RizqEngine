@extends('layouts.app')

@section('title', __('expense.create'))

@section('content')
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <livewire:expenses.expense-form/>
    </div>
@endsection

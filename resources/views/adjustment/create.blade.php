@extends('layouts.app')

@section('title', __('adjustment.create_adjustment'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="relative z-10 rounded-card border border-hairline bg-white p-[18px]">
            <livewire:search-product/>
        </div>

        @include('utils.alerts')

        <form action="{{ route('adjustments.store') }}" method="POST">
            @csrf
            <x-form-card :title="__('app.general_information')" icon="bi-sliders">
                <div class="form-row">
                    <div class="col-12 col-lg-6">
                        <div class="mb-4">
                            <label for="reference">{{ __('adjustment.reference') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="reference" required readonly value="ADJ">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <div class="from-group">
                            <div class="mb-4">
                                <label for="date">{{ __('adjustment.date') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="date" required value="{{ now()->format('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <livewire:adjustment.product-table/>
                <div class="mb-4">
                    <label for="note">{{ __('adjustment.note') }}</label>
                    <textarea name="note" id="note" rows="5" class="form-control"></textarea>
                </div>
                <x-slot:footer>
                    <button type="submit" class="btn btn-primary">
                        {{ __('adjustment.create_adjustment') }} <i class="bi bi-check"></i>
                    </button>
                </x-slot:footer>
            </x-form-card>
        </form>
    </x-report.page>
@endsection

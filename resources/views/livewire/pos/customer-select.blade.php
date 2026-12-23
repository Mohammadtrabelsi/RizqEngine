<div class="card border-0 shadow-sm mb-3">
    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
        <h5 class="mb-0"><i class="bi bi-person text-primary"></i> {{ __('sale.customer') }}</h5>
    </div>
    <div class="flex-auto p-2">
        <label for="customer_id">{{ __('sale.customer') }} <span class="text-danger">*</span></label>
        <div class="input-group">
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="bi bi-person-plus"></i>
            </a>
            <select wire:model.live="customer_id" id="customer_id" class="form-control">
                <option value="">{{ __('sale.select-customer') }}</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

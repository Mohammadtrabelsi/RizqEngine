@props(['categories'])

<div class="card border-0 shadow-sm mb-3">
    <div class="border-b border-hairline px-5 py-4 font-display font-bold text-ink rounded-t-card">
        <h5 class="mb-0"><i class="bi bi-search text-primary"></i> {{ __('general.search-product') }}</h5>
    </div>
    <div class="flex-auto p-2">
        <livewire:search-product/>
        <hr class="my-3">
        <livewire:pos.filter :categories="$categories"/>
    </div>
</div>
<livewire:pos.product-list :categories="$categories"/>

<div>
    <div class="container-fluid">
        @include('utils.alerts')
        <div class="flex flex-wrap items-center gap-2 mb-4">
            <div class="min-w-0 flex-1 basis-56 max-w-xl">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
            </div>
            <div class="flex flex-wrap items-center justify-end gap-2 ms-auto">
                <a href="{{ route('product-categories.create') }}" class="btn btn-primary">
                    Add Category <i class="bi bi-plus"></i>
                </a>
                @can('access_product_categories')
                    <a href="{{ route('product-categories.import') }}" class="btn btn-outline">
                        {{ __('import.categories') }} <i class="bi bi-upload"></i>
                    </a>
                @endcan
            </div>
        </div>

        <div class="d-flex justify-content-center mb-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
        <x-ui.view-toggle />
        <div class="data-grid row">
            @forelse($categories as $category)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4" wire:key="category-{{ $category->id }}">
                    <div class="card h-100">
                        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                            <h5 class="mb-0">
                                @if ($category->color)
                                    <span class="d-inline-block rounded-circle align-middle me-1" style="width: 12px; height: 12px; background-color: {{ $category->color }};"></span>
                                @endif
                                {{ $category->category_name }}
                                <small class="text-muted fw-normal">{{ $category->category_code }}</small>
                            </h5>
                        </div>
                        <div class="flex-auto p-2 p-3 text-center">
                            <img src="{{ $category->image_url }}" alt="{{ $category->category_name }}" class="thumb-cover img-thumbnail mb-2" width="80" height="80">
                            @if ($category->description)
                                <p class="text-muted mb-2"><small>{{ \Illuminate\Support\Str::limit($category->description, 60) }}</small></p>
                            @endif
                            <div class="mb-3">
                                <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-info">{{ $category->products_count }} products</span>
                                @if ($category->is_active)
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-success">{{ __('product.category_active') }}</span>
                                @else
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-secondary">{{ __('product.category_inactive') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 text-center">
                            <div class="flex w-full gap-2">
                                <a href="{{ route('product-categories.edit', $category->id) }}" class="btn btn-outline btn-sm flex-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $category->id }})" wire:confirm="{{ __('app.are_you_sure') }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('product.no_categories_found') }}</div></div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

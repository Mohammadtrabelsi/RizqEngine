{{-- Shared full-page Livewire view for CSV imports (products, customers, suppliers). --}}
<div>
    <div class="container-fluid">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h4 class="mb-0">{{ $this->title() }}</h4>
            </div>
            <div class="col-auto">
                <a href="{{ route($this->redirectRouteName()) }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> {{ __('import.back') }}
                </a>
            </div>
        </div>

        @if (Livewire::isLivewireRequest() && session('success'))
            <div class="relative px-5 py-3 mb-4 rounded-md border border-transparent bg-emerald-50 text-emerald-700 border-emerald-200 pr-12 fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (Livewire::isLivewireRequest() && session('warning'))
            <div class="relative px-5 py-3 mb-4 rounded-md border border-transparent bg-amber-50 text-amber-700 border-amber-200 pr-12 fade show">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-3">
            <div class="flex-auto p-2">
                <p class="text-muted">{{ __('import.intro') }}</p>
                <p class="mb-2"><strong>{{ __('import.expected_columns') }}:</strong></p>
                <code class="d-block mb-3">{{ implode(', ', $this->expectedColumns()) }}</code>

                @if ($this->hasExample())
                    <p class="mb-3">
                        <a href="#" wire:click.prevent="downloadExample" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-download"></i> {{ __('import.download_example') }}
                        </a>
                    </p>
                @endif

                <form wire:submit="parse">
                    <div class="form-row align-items-end">
                        <div class="col-lg-8">
                            <div class="mb-4">
                                <label for="file">{{ __('import.csv_file') }} <span class="text-danger">*</span></label>
                                <input type="file" accept=".csv,text/csv,.xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" class="form-control @error('file') !border-red-500 @enderror" wire:model="file">
                                @error('file') <span class="block w-full mt-1 text-xs text-red-500 d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-4">
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="parse,file">
                                    <span wire:loading.remove wire:target="parse"><i class="bi bi-search"></i> {{ __('import.preview') }}</span>
                                    <span wire:loading wire:target="parse">{{ __('import.loading') }}...</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div wire:loading wire:target="file" class="text-muted small">{{ __('import.loading') }}...</div>
                </form>
            </div>
        </div>

        @if ($parsed)
            <div class="card">
                <div class="flex-auto p-2">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-success">{{ __('import.valid_rows') }}: {{ $this->validCount }}</span>
                            <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-danger">{{ __('import.invalid_rows') }}: {{ $this->invalidCount }}</span>
                        </div>
                        @if ($this->validCount > 0)
                            <button type="button" class="btn btn-success" wire:click="import" wire:loading.attr="disabled" wire:target="import"
                                wire:confirm="{{ __('import.confirm', ['count' => $this->validCount]) }}">
                                <i class="bi bi-cloud-upload"></i> {{ __('import.import_selected', ['count' => $this->validCount]) }}
                            </button>
                        @endif
                    </div>

                    @if (count($rows) === 0)
                        <p class="text-muted mb-0">{{ __('import.no_rows') }}</p>
                    @else
                        <div class="block w-full overflow-x-auto">
                            <x-ui.view-toggle />
                            <div class="data-list" role="table">
                                <div class="dl-head" role="rowgroup">
                                    <div class="dl-row" role="row">
                                        <div class="dl-th" role="columnheader">#</div>
                                        @foreach ($this->previewColumns() as $label)
                                            <div class="dl-th" role="columnheader">{{ $label }}</div>
                                        @endforeach
                                        <div class="dl-th" role="columnheader">{{ __('import.status') }}</div>
                                    </div>
                                </div>
                                <div class="dl-body" role="rowgroup">
                                    @foreach ($rows as $line => $row)
                                        <div class="dl-row {{ count($row['errors']) ? 'table-danger' : '' }}" role="row">
                                            <div class="dl-td" role="cell">{{ $line }}</div>
                                            @foreach ($this->previewColumns() as $key => $label)
                                                <div class="dl-td" data-label="{{ $label }}" role="cell">{{ $row['attributes'][$key] ?? '' }}</div>
                                            @endforeach
                                            <div class="dl-td" data-label="{{ __('import.status') }}" role="cell">
                                                @if (count($row['errors']))
                                                    <ul class="mb-0 ps-3 text-danger small">
                                                        @foreach ($row['errors'] as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <span class="text-success"><i class="bi bi-check-circle"></i> {{ __('import.ok') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

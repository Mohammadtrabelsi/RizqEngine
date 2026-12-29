{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page>
        @if (Livewire::isLivewireRequest() && session()->has('success'))
            <div class="rounded-card border border-hairline bg-ok-bg px-5 py-3 text-[13px] font-semibold text-ok" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (Livewire::isLivewireRequest() && session()->has('error'))
            <div class="rounded-card border border-hairline bg-danger-bg px-5 py-3 text-[13px] font-semibold text-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Health checks --}}
        <x-report.panel>
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-5 py-[18px]">
                <div>
                    <h2 class="m-0 flex items-center gap-2 font-display !text-base font-bold">
                        <i class="bi bi-heart-pulse text-accent"></i> {{ __('system.health') }}
                    </h2>
                    <p class="mb-0 mt-1 text-[12.5px] text-body">
                        {{ $health['checked_at'] ? __('system.checked_at', ['time' => $health['checked_at']]) : __('system.never_checked') }}
                    </p>
                </div>
                <button type="button" wire:click="refreshChecks" wire:loading.attr="disabled" wire:target="refreshChecks" class="btn btn-primary">
                    <span wire:loading.remove wire:target="refreshChecks"><i class="bi bi-arrow-clockwise"></i> {{ __('system.run_checks') }}</span>
                    <span wire:loading wire:target="refreshChecks">{{ __('system.running') }}</span>
                </button>
            </div>

            @if (count($health['checks']) === 0)
                <p class="mb-0 px-5 py-6 text-center text-[13px] text-body">{{ __('system.no_results') }}</p>
            @else
                <div class="overflow-x-auto max-md:p-3">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('system.check') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('system.status') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('system.details') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach ($health['checks'] as $check)
                                <div class="dl-row" wire:key="check-{{ $loop->index }}" role="row">
                                    <div class="dl-td font-semibold" data-label="{{ __('system.check') }}" role="cell">{{ $check['label'] }}</div>
                                    <div class="dl-td" data-label="{{ __('system.status') }}" role="cell"><x-health-status :status="$check['status']" /></div>
                                    <div class="dl-td text-body" data-label="{{ __('system.details') }}" role="cell">{{ $check['message'] ?: $check['summary'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </x-report.panel>

        {{-- Backups --}}
        <x-report.panel>
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-5 py-[18px]">
                <div>
                    <h2 class="m-0 flex items-center gap-2 font-display !text-base font-bold">
                        <i class="bi bi-archive text-accent"></i> {{ __('system.backups') }}
                    </h2>
                    <p class="mb-0 mt-1 text-[12.5px] text-body">
                        {{ $backupSettings['scheduled'] ? __('system.backups_scheduled', ['time' => $backupSettings['run_at']]) : __('system.backups_not_scheduled') }}
                        · {{ $backupSettings['notifications'] ? __('system.notifications_on') : __('system.notifications_off') }}
                        · {{ $backupSettings['encrypted'] ? __('system.encrypted') : __('system.not_encrypted') }}
                    </p>
                </div>
                <button type="button" wire:click="backupDatabase" wire:loading.attr="disabled" wire:target="backupDatabase" class="btn btn-primary">
                    <span wire:loading.remove wire:target="backupDatabase"><i class="bi bi-database-down"></i> {{ __('system.backup_database') }}</span>
                    <span wire:loading wire:target="backupDatabase">{{ __('system.backing_up') }}</span>
                </button>
            </div>

            @if (count($backups) === 0)
                <p class="mb-0 px-5 py-6 text-center text-[13px] text-body">{{ __('system.no_backup_destinations') }}</p>
            @else
                <div class="overflow-x-auto max-md:p-3">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('system.destination') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('system.status') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('system.backup_count') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('system.newest_backup') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('system.used_storage') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach ($backups as $backup)
                                <div class="dl-row" wire:key="backup-{{ $backup['disk'] }}" role="row">
                                    <div class="dl-td font-semibold" data-label="{{ __('system.destination') }}" role="cell">{{ $backup['name'] }} <span class="font-normal text-body">({{ $backup['disk'] }})</span></div>
                                    <div class="dl-td" data-label="{{ __('system.status') }}" role="cell">
                                        <x-health-status :status="! $backup['reachable'] ? 'crashed' : ($backup['healthy'] ? 'ok' : 'failed')" />
                                        @if ($backup['problem'])
                                            <div class="mt-1 text-[12.5px] text-body">{{ $backup['problem'] }}</div>
                                        @endif
                                    </div>
                                    <div class="dl-td text-end font-mono" data-label="{{ __('system.backup_count') }}" role="cell">{{ $backup['count'] }}</div>
                                    <div class="dl-td font-mono" data-label="{{ __('system.newest_backup') }}" role="cell">
                                        {{ $backup['newest'] ?? '—' }}
                                        @if ($backup['newest'])
                                            <a href="{{ route('system-status.backups.download', $backup['disk']) }}" class="btn btn-sm btn-primary ms-2 font-sans">
                                                <i class="bi bi-download"></i> {{ __('system.download') }}
                                            </a>
                                        @endif
                                    </div>
                                    <div class="dl-td text-end font-mono" data-label="{{ __('system.used_storage') }}" role="cell">{{ number_format($backup['used_storage_mb'], 2) }} MB</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <p class="mb-0 border-t border-hairline px-5 py-4 text-[12.5px] text-body"><i class="bi bi-info-circle"></i> {{ __('system.backups_cli_only') }}</p>
        </x-report.panel>
    </x-report.page>
</div>

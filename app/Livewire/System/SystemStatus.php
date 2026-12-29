<?php

namespace App\Livewire\System;

use App\Services\Monitoring\SystemStatusService;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

/**
 * Admin "System status" screen: application health checks and backup status.
 *
 * A database backup can be saved from here, and the newest archive downloaded
 * (BackupDownloadController). Clean-up and restore stay on the command line.
 */
class SystemStatus extends Component
{
    public function mount(): void
    {
        abort_if(Gate::denies('access_system_monitoring'), 403);
    }

    /**
     * Re-run every health check now.
     */
    public function refreshChecks(SystemStatusService $status): void
    {
        abort_if(Gate::denies('access_system_monitoring'), 403);

        $status->refreshHealth();

        session()->flash('success', __('system.checks_refreshed'));
    }

    /**
     * Save a database backup on the server now.
     */
    public function backupDatabase(SystemStatusService $status): void
    {
        abort_if(Gate::denies('access_system_monitoring'), 403);

        match ($status->backupDatabase()) {
            true => session()->flash('success', __('system.backup_saved')),
            false => session()->flash('error', __('system.backup_failed')),
            null => session()->flash('error', __('system.backup_running')),
        };
    }

    public function render(SystemStatusService $status)
    {
        return view('livewire.system.system-status', [
            'health' => $status->health(),
            'backups' => $status->backups(),
            'backupSettings' => $status->backupSettings(),
        ])->layout('components.layouts.admin', ['title' => __('system.title')]);
    }
}

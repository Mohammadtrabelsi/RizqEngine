<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\BackupDestination;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Downloads the newest backup archive of one configured backup disk.
 *
 * The archive holds the whole database, so the request never names a file:
 * only a disk from the backup configuration can be chosen.
 */
class BackupDownloadController extends Controller
{
    public function __invoke(string $disk): StreamedResponse
    {
        abort_if(Gate::denies('access_system_monitoring'), 403);
        abort_unless(in_array($disk, config('backup.backup.destination.disks'), true), 404);

        $backup = BackupDestination::create($disk, config('backup.backup.name'))->newestBackup();

        abort_if($backup === null, 404);

        Log::info('Backup downloaded', ['user_id' => auth()->id(), 'disk' => $disk, 'file' => basename($backup->path())]);

        return Storage::disk($disk)->download($backup->path(), basename($backup->path()), [
            'Cache-Control' => 'no-store, private',
        ]);
    }
}

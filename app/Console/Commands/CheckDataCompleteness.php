<?php

namespace App\Console\Commands;

use App\Services\IncompleteRecordService;
use Illuminate\Console\Command;

/**
 * Checks every business model for missing information. Use it after loading
 * data from the shell (seeders, SQL imports), where no one is signed in.
 */
class CheckDataCompleteness extends Command
{
    /**
     * @var string
     */
    protected $signature = 'data:check {--no-notify : Only print the result, without alerting the admins}';

    /**
     * @var string
     */
    protected $description = 'Find incomplete business records and alert the admins';

    public function handle(IncompleteRecordService $records): int
    {
        $counts = $records->check(notify: ! $this->option('no-notify'));

        if ($counts === []) {
            $this->info('All records are complete.');

            return self::SUCCESS;
        }

        $this->table(
            ['Records', 'Incomplete'],
            collect($counts)->map(fn (int $count, string $type) => [$type, $count])->values()->all()
        );

        return self::SUCCESS;
    }
}

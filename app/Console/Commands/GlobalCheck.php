<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * One-shot, read-only audit of the whole installation: production
 * configuration, infrastructure, and the integrity of stock and sales data.
 *
 *   php artisan rizq:check            # human readable report
 *   php artisan rizq:check --json     # machine readable (CI / monitoring)
 *   php artisan rizq:check --strict   # warnings also fail the run
 *
 * Exit code is 0 when no check failed, 1 otherwise. Nothing is modified.
 */
class GlobalCheck extends Command
{
    private const OK = 'ok';

    private const WARN = 'warn';

    private const FAIL = 'fail';

    /** @var string */
    protected $signature = 'rizq:check
                            {--json : Output the report as JSON}
                            {--strict : Treat warnings as failures}';

    /** @var string */
    protected $description = 'Global audit: production readiness, infrastructure, stock and sales integrity';

    /** @var array<int, array{group: string, name: string, status: string, message: string}> */
    private array $results = [];

    public function handle(): int
    {
        $this->checkConfiguration();
        $database = $this->checkDatabase();
        $this->checkStorage();

        if ($database) {
            $this->checkStockIntegrity();
            $this->checkSalesIntegrity();
        }

        return $this->report();
    }

    // ------------------------------------------------------------------
    // Configuration
    // ------------------------------------------------------------------

    private function checkConfiguration(): void
    {
        $g = 'Configuration';
        $production = app()->isProduction();

        $this->add($g, 'Environment', $production ? self::OK : self::WARN,
            $production ? 'production' : 'APP_ENV is "'.app()->environment().'" (expected production)');

        $this->add($g, 'Debug mode', config('app.debug') ? ($production ? self::FAIL : self::WARN) : self::OK,
            config('app.debug') ? 'APP_DEBUG=true leaks stack traces and secrets' : 'disabled');

        $this->add($g, 'Application key', config('app.key') ? self::OK : self::FAIL,
            config('app.key') ? 'set' : 'APP_KEY is empty: run php artisan key:generate');

        $url = (string) config('app.url');
        $https = Str::startsWith($url, 'https://');
        $this->add($g, 'HTTPS URL', $https ? self::OK : ($production ? self::WARN : self::OK),
            $https ? $url : 'APP_URL is not https ('.$url.')');

        $queue = (string) config('queue.default');
        $this->add($g, 'Queue driver', $queue === 'sync' && $production ? self::WARN : self::OK,
            $queue === 'sync' && $production ? 'sync blocks requests on mail/PDF; use database or redis' : $queue);

        $session = (string) config('session.driver');
        $this->add($g, 'Session driver', $session === 'array' ? self::FAIL : self::OK, $session);

        $secure = (bool) config('session.secure');
        $this->add($g, 'Secure cookies', $secure || ! $production ? self::OK : self::WARN,
            $secure ? 'enabled' : 'set SESSION_SECURE_COOKIE=true behind HTTPS');

        $this->add($g, 'Mail', config('mail.default') === 'log' && $production ? self::WARN : self::OK,
            config('mail.default') === 'log' && $production ? 'mailer is "log": emails are not delivered' : (string) config('mail.default'));

        $cached = app()->configurationIsCached() && app()->routesAreCached();
        $this->add($g, 'Config/route cache', $cached || ! $production ? self::OK : self::WARN,
            $cached ? 'cached' : 'run php artisan optimize for production');

        // Composer's platform check already refuses to boot on an unsupported PHP.
        $this->add($g, 'PHP version', self::OK, PHP_VERSION);

        $missing = array_values(array_filter(
            ['mbstring', 'bcmath', 'gd', 'zip', 'fileinfo', 'pdo'],
            fn (string $ext) => ! extension_loaded($ext),
        ));
        $this->add($g, 'PHP extensions', $missing === [] ? self::OK : self::FAIL,
            $missing === [] ? 'all required extensions loaded' : 'missing: '.implode(', ', $missing));
    }

    // ------------------------------------------------------------------
    // Database
    // ------------------------------------------------------------------

    private function checkDatabase(): bool
    {
        $g = 'Database';

        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            $this->add($g, 'Connection', self::FAIL, Str::limit($e->getMessage(), 120));

            return false;
        }

        $this->add($g, 'Connection', self::OK, DB::connection()->getDriverName());

        try {
            if (! Schema::hasTable('migrations')) {
                $this->add($g, 'Migrations', self::FAIL, 'not migrated: run php artisan migrate');

                return false;
            }

            $files = collect(glob(database_path('migrations/*.php')) ?: [])
                ->map(fn (string $f) => basename($f, '.php'));
            $ran = DB::table('migrations')->pluck('migration');
            $pending = $files->diff($ran)->count();

            $this->add($g, 'Migrations', $pending === 0 ? self::OK : self::FAIL,
                $pending === 0 ? 'up to date' : $pending.' pending: run php artisan migrate --force');

            $roles = Schema::hasTable('roles') ? DB::table('roles')->count() : 0;
            $this->add($g, 'Roles & permissions', $roles > 0 ? self::OK : self::FAIL,
                $roles > 0 ? $roles.' roles' : 'no roles: run the seeders');

            $users = Schema::hasTable('users') ? DB::table('users')->count() : 0;
            $this->add($g, 'Users', $users > 0 ? self::OK : self::WARN, $users.' account(s)');

            if (app()->isProduction() && Schema::hasTable('users')) {
                $demo = DB::table('users')->where('email', 'like', '%@test.com')->count();
                $this->add($g, 'Demo accounts', $demo === 0 ? self::OK : self::FAIL,
                    $demo === 0 ? 'none' : $demo.' seeded @test.com account(s) with a known password: delete them');
            }
        } catch (Throwable $e) {
            $this->add($g, 'Schema', self::FAIL, Str::limit($e->getMessage(), 120));

            return false;
        }

        return true;
    }

    // ------------------------------------------------------------------
    // Storage
    // ------------------------------------------------------------------

    private function checkStorage(): void
    {
        $g = 'Storage';

        foreach (['local', 'public'] as $disk) {
            $path = '.rizq-check-'.Str::random(12).'.tmp';
            try {
                $d = Storage::disk($disk);
                $ok = $d->put($path, 'ok') && $d->get($path) === 'ok';
                $d->delete($path);
            } catch (Throwable) {
                $ok = false;
            }
            $this->add($g, 'Disk "'.$disk.'"', $ok ? self::OK : self::FAIL, $ok ? 'writable' : 'not writable');
        }

        $link = public_path('storage');
        $this->add($g, 'Public link', is_link($link) || is_dir($link) ? self::OK : self::WARN,
            is_link($link) || is_dir($link) ? 'present' : 'missing: run php artisan storage:link');

        $free = @disk_free_space(storage_path());
        $total = @disk_total_space(storage_path());
        if ($free !== false && $total) {
            $usedPct = (int) round((1 - $free / $total) * 100);
            $this->add($g, 'Disk space', $usedPct >= 90 ? self::FAIL : ($usedPct >= 75 ? self::WARN : self::OK), $usedPct.'% used');
        }
    }

    // ------------------------------------------------------------------
    // Stock
    // ------------------------------------------------------------------

    private function checkStockIntegrity(): void
    {
        $g = 'Stock';

        if (! Schema::hasTable('products')) {
            return;
        }

        $this->count($g, 'Negative quantities', DB::table('products')->where('product_quantity', '<', 0)->count(),
            self::FAIL, 'product(s) with negative stock');

        if (Schema::hasTable('product_warehouse')) {
            $sums = DB::table('product_warehouse')->select('product_id', DB::raw('SUM(quantity) as qty'))->groupBy('product_id');
            $mismatch = DB::table('products')
                ->joinSub($sums, 'w', 'w.product_id', '=', 'products.id')
                ->whereColumn('products.product_quantity', '!=', 'w.qty')
                ->count();
            $this->count($g, 'Warehouse totals', $mismatch, self::WARN, 'product(s) whose warehouse split differs from the total');

            $this->count($g, 'Negative warehouse stock', DB::table('product_warehouse')->where('quantity', '<', 0)->count(),
                self::FAIL, 'warehouse line(s) below zero');
        }

        if (Schema::hasTable('stock_movements')) {
            $latest = DB::table('stock_movements')->select('product_id', DB::raw('MAX(id) as last_id'))->groupBy('product_id');
            $drift = DB::table('stock_movements as m')
                ->joinSub($latest, 'l', 'l.last_id', '=', 'm.id')
                ->join('products as p', 'p.id', '=', 'm.product_id')
                ->whereColumn('m.quantity_after', '!=', 'p.product_quantity')
                ->count();
            $this->count($g, 'Ledger vs quantity', $drift, self::WARN, 'product(s) whose latest ledger balance differs from on-hand stock');
        }

        $this->count($g, 'Out of stock', DB::table('products')->where('product_quantity', '<=', 0)->count(),
            self::WARN, 'product(s) out of stock');

        $this->count($g, 'Below alert level', DB::table('products')
            ->where('product_quantity', '>', 0)
            ->whereColumn('product_quantity', '<=', 'product_stock_alert')->count(),
            self::WARN, 'product(s) low on stock');
    }

    // ------------------------------------------------------------------
    // Sales
    // ------------------------------------------------------------------

    private function checkSalesIntegrity(): void
    {
        $g = 'Sales';

        if (! Schema::hasTable('sales')) {
            return;
        }

        $this->count($g, 'Negative amounts', DB::table('sales')
            ->where(fn ($q) => $q->where('total_amount', '<', 0)->orWhere('paid_amount', '<', 0)->orWhere('due_amount', '<', 0))
            ->count(), self::FAIL, 'sale(s) with a negative amount');

        $this->count($g, 'Overpaid', DB::table('sales')->whereColumn('paid_amount', '>', 'total_amount')->count(),
            self::WARN, 'sale(s) paid above their total');

        if (Schema::hasTable('sale_payments')) {
            $sums = DB::table('sale_payments')->select('sale_id', DB::raw('SUM(amount) as paid'))->groupBy('sale_id');
            $drift = DB::table('sales')
                ->leftJoinSub($sums, 'p', 'p.sale_id', '=', 'sales.id')
                ->whereRaw('sales.paid_amount != COALESCE(p.paid, 0)')
                ->count();
            $this->count($g, 'Payments vs paid amount', $drift, self::WARN, 'sale(s) whose payments do not add up to paid_amount');
        }

        $this->count($g, 'Duplicate references', DB::query()->fromSub(DB::table('sales')->select('reference')->groupBy('reference')->havingRaw('COUNT(*) > 1'), 'duplicates')->count(),
            self::FAIL, 'duplicated sale reference(s)');
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function count(string $group, string $name, int $n, string $badStatus, string $label): void
    {
        $this->add($group, $name, $n === 0 ? self::OK : $badStatus, $n === 0 ? 'none' : $n.' '.$label);
    }

    private function add(string $group, string $name, string $status, string $message): void
    {
        $this->results[] = compact('group', 'name', 'status', 'message');
    }

    private function report(): int
    {
        $counts = collect($this->results)->countBy('status');
        $failed = (int) $counts->get(self::FAIL, 0);
        $warned = (int) $counts->get(self::WARN, 0);
        $exit = $failed > 0 || ($this->option('strict') && $warned > 0) ? self::FAILURE : self::SUCCESS;

        if ($this->option('json')) {
            $this->line((string) json_encode([
                'healthy' => $exit === self::SUCCESS,
                'summary' => ['ok' => (int) $counts->get(self::OK, 0), 'warn' => $warned, 'fail' => $failed],
                'checks' => $this->results,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return $exit;
        }

        $this->newLine();
        $this->components->info(config('app.name').' global check');

        foreach (collect($this->results)->groupBy('group') as $group => $rows) {
            $this->line('<options=bold>'.$group.'</>');
            foreach ($rows as $row) {
                [$icon, $color] = match ($row['status']) {
                    self::OK => ['✔', 'green'],
                    self::WARN => ['!', 'yellow'],
                    default => ['✘', 'red'],
                };
                $this->line(sprintf('  <fg=%s>%s</> %-26s %s', $color, $icon, $row['name'], $row['message']));
            }
            $this->newLine();
        }

        $summary = sprintf('%d ok, %d warning(s), %d failure(s)', $counts->get(self::OK, 0), $warned, $failed);
        $exit === self::SUCCESS ? $this->components->info($summary) : $this->components->error($summary);

        return $exit;
    }
}

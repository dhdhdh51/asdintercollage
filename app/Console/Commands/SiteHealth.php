<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/**
 * Self-diagnostic health check for the whole application.
 *
 * Run:  php artisan site:health
 *
 * Catches the small, easy-to-miss problems: model/table name mismatches,
 * routes pointing at controller methods that don't exist, missing front-end
 * assets, a missing storage symlink, unsafe production config, and empty
 * core settings. Exits non-zero if any hard check fails (CI friendly).
 */
class SiteHealth extends Command
{
    protected $signature = 'site:health';
    protected $description = 'Run self-diagnostic checks across models, routes, assets, storage and config.';

    private int $pass = 0;
    private int $warn = 0;
    private int $fail = 0;

    public function handle(): int
    {
        $this->line('================ SITE HEALTH CHECK ================');

        $this->section('Environment & config');
        $this->check('APP_KEY is set', !empty(config('app.key')));
        $this->check('APP_DEBUG is off (production safety)', config('app.debug') === false, 'warn');
        $this->check('APP_ENV = production', config('app.env') === 'production', 'warn');
        $this->check('APP_URL uses https', str_starts_with((string) config('app.url'), 'https://'), 'warn', config('app.url'));

        $this->section('Database');
        try {
            DB::connection()->getPdo();
            $this->check('Database connection', true);
        } catch (\Throwable $e) {
            $this->check('Database connection', false, 'fail', $e->getMessage());
        }

        $this->section('Model -> table mapping');
        foreach ($this->modelClasses() as $cls) {
            $short = class_basename($cls);
            try {
                $table = (new $cls)->getTable();
                $this->check("{$short} -> {$table}", Schema::hasTable($table), 'fail', 'table does not exist');
            } catch (\Throwable $e) {
                $this->check("{$short} instantiates", false, 'fail', $e->getMessage());
            }
        }

        $this->section('Routes -> controller actions');
        $missing = 0;
        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();
            if ($action === 'Closure' || !str_contains($action, '@')) {
                continue;
            }
            [$ctrl, $method] = explode('@', $action, 2);
            if (!class_exists($ctrl) || !method_exists($ctrl, $method)) {
                $missing++;
                $this->check(($route->getName() ?: $route->uri()), false, 'fail', "missing {$action}");
            }
        }
        $this->check('All controller routes resolve to a real method', $missing === 0);

        $this->section('Storage & front-end assets');
        $this->check('public/storage symlink exists', file_exists(public_path('storage')));
        $this->check('storage/logs is writable', is_writable(storage_path('logs')));
        foreach ([
            'assets/vendor/bootstrap.min.css',
            'assets/vendor/bootstrap.bundle.min.js',
            'assets/vendor/bootstrap-icons/bootstrap-icons.min.css',
            'assets/vendor/chart.umd.min.js',
        ] as $asset) {
            $this->check("asset: {$asset}", File::exists(public_path($asset)));
        }

        $this->section('Core settings');
        if (Schema::hasTable('settings')) {
            foreach (['site_name', 'academic_year'] as $key) {
                $val = DB::table('settings')->where('key', $key)->value('value');
                $this->check("setting '{$key}' is set", !empty($val), 'warn', 'empty');
            }
        }

        $this->section('Data sanity');
        if (Schema::hasTable('users')) {
            $roles = DB::table('users')->selectRaw('role, count(*) c')->groupBy('role')->pluck('c', 'role');
            $this->line('  users by role: ' . $roles->map(fn ($c, $r) => "{$r}={$c}")->implode('  '));
        }

        $this->newLine();
        $this->line(sprintf('RESULT  ->  PASS: %d   WARN: %d   FAIL: %d', $this->pass, $this->warn, $this->fail));

        return $this->fail > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function section(string $title): void
    {
        $this->newLine();
        $this->line('--- ' . $title . ' ---');
    }

    private function check(string $label, bool $ok, string $level = 'fail', string $detail = ''): void
    {
        if ($ok) {
            $this->pass++;
            $this->line("  [PASS]  {$label}");
            return;
        }
        $suffix = $detail !== '' ? " ({$detail})" : '';
        if ($level === 'warn') {
            $this->warn++;
            $this->line("  [WARN]  {$label}{$suffix}");
            return;
        }
        $this->fail++;
        $this->line("  [FAIL]  {$label}{$suffix}");
    }

    /** @return string[] fully-qualified model class names discovered in app/Models */
    private function modelClasses(): array
    {
        $classes = [];
        foreach (File::glob(app_path('Models/*.php')) as $file) {
            $cls = 'App\\Models\\' . pathinfo($file, PATHINFO_FILENAME);
            if (class_exists($cls) && is_subclass_of($cls, \Illuminate\Database\Eloquent\Model::class)) {
                $classes[] = $cls;
            }
        }
        sort($classes);
        return $classes;
    }
}

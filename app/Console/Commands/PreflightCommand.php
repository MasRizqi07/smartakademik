<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class PreflightCommand extends Command
{
    protected $signature = 'app:preflight';

    protected $description = 'Verify production readiness invariants before serving traffic';

    public function handle(): int
    {
        $failed = false;

        $check = function (string $label, bool $ok, string $detail) use (&$failed): void {
            if ($ok) {
                $this->line("[PASS] {$label}");
            } else {
                $this->error("[FAIL] {$label}: {$detail}");
                $failed = true;
            }
        };

        $isProduction = app()->environment('production');

        $check(
            'Debug mode',
            ! ($isProduction && config('app.debug')),
            'APP_DEBUG must be false when APP_ENV=production'
        );

        $check(
            'Application key',
            ! empty(config('app.key')),
            'APP_KEY is empty'
        );

        $check(
            'Timezone',
            config('app.timezone') === 'Asia/Jakarta',
            'APP_TIMEZONE must be Asia/Jakarta'
        );

        $check(
            'Writable directories',
            is_writable(storage_path()) && is_writable(base_path('bootstrap/cache')),
            'storage and bootstrap/cache must be writable'
        );

        $check(
            'Session secure cookie',
            ! $isProduction || filter_var(config('session.secure'), FILTER_VALIDATE_BOOLEAN) === true,
            'SESSION_SECURE_COOKIE must be true under production'
        );

        $dbOk = false;
        $dbError = '';
        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');
            $dbOk = true;
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        $check('Database connectivity', $dbOk, $dbError !== '' ? $dbError : 'Database unreachable');

        if ($dbOk && Schema::hasTable('users')) {
            $hasDemoUsers = User::where('email', 'like', '%@smartakademik.test')->exists();
            $check(
                'Demo credentials absent',
                ! $hasDemoUsers,
                'Found @smartakademik.test demo user(s) in database'
            );
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}

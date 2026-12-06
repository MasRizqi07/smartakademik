<?php

namespace App\Providers;

use App\Models\Absensi;
use App\Models\NilaiFormatif;
use App\Policies\AbsensiPolicy;
use App\Policies\NilaiFormatifPolicy;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        Model::preventLazyLoading(! $this->app->isProduction());

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        Gate::policy(Absensi::class, AbsensiPolicy::class);
        Gate::policy(NilaiFormatif::class, NilaiFormatifPolicy::class);
    }
}

<?php

namespace App\Providers;

use App\Services\SystemSettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SystemSettingsService::class, static fn () => new SystemSettingsService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', static function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('inquiries', static function (Request $request): Limit {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(static function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many inquiry submissions. Please wait a minute before trying again.',
                    ], 429, $headers);
                });
        });

        RateLimiter::for('auth', static function (Request $request): Limit {
            $key = strtolower((string) $request->input('email', 'guest')) . '|' . $request->ip();

            return Limit::perMinute(10)->by($key);
        });
    }
}

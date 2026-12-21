<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        $loginResponse = function () {
            return redirect()->route('login')->withErrors([
                'login' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam 1 menit.',
            ]);
        };

        RateLimiter::for('login', function (Request $request) use ($loginResponse) {
            $login = Str::lower((string) $request->input('login', ''));

            return [
                Limit::perMinute(5)->by('ip:'.$request->ip())->response($loginResponse),
                Limit::perMinute(5)->by('user:'.$login)->response($loginResponse),
            ];
        });

        RateLimiter::for('chat', fn (Request $request) => Limit::perMinute(30)->by('chat:'.$request->ip()));

        RateLimiter::for('kiosk', fn (Request $request) => Limit::perMinute(120)->by('kiosk:'.$request->ip()));

        RateLimiter::for('kiosk-heavy', fn (Request $request) => Limit::perMinute(20)->by('kiosk-heavy:'.$request->ip()));
    }
}

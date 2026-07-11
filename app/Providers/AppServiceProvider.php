<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;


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
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Limite para el login: 5 intentos por minuto por IP+email
        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)->by(
                $request->input('email') . '|' . $request->ip()
            )->response(function () {
                return response()->json([
                    'mensaje' => 'Demasiados intentos. Espera 1 minuto.',
                    'retry_after' => 60
                ], 429);
            });
        });
    
        // Limite para API general: 60 peticiones por minuto por usuario
        RateLimiter::for('api', function ($request) {
            return $request->user()
                ? Limit::perMinute(60)->by($request->user()->id)
                : Limit::perMinute(10)->by($request->ip());
        });
    
        // Limite estricto para endpoints sensibles: 3 por hora
        RateLimiter::for('sensible', function ($request) {
            return Limit::perHour(3)->by($request->ip());
        });
    }
}

<?php

namespace App\Providers;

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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login-limiter', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())->response(function (Request $request, array $headers) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Too many login attempts. Please try again in a few minutes.'
                ], 429, $headers);
            });
        });

        RateLimiter::for('otp-limiter', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            $response = function (Request $request, array $headers) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Too many verification attempts. Please try again later.'
                ], 429, $headers);
            };

            return [
                Limit::perMinute(5)->by($request->ip() . '|' . $email)->response($response),
                Limit::perMinute(20)->by($request->ip())->response($response),
            ];
        });

        RateLimiter::for('password-reset-limiter', function (Request $request) {
            $email = strtolower((string) $request->input('email'));

            $response = function (Request $request, array $headers) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Too many password reset requests. Please try again later.'
                ], 429, $headers);
            };

            return [
                Limit::perMinute(3)->by($request->ip() . '|' . $email)->response($response),
                Limit::perMinute(10)->by($request->ip())->response($response),
            ];
        });

        RateLimiter::for('registration-limiter', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())->response(function (Request $request, array $headers) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Too many registration attempts. Please try again later.'
                ], 429, $headers);
            });
        });
    }
}

<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    // 1. Send user data to Google or GitHub Login Page
    public function redirect($provider)
    {
        $driver = Socialite::driver($provider)
            ->stateless()
            ->redirectUrl($this->callbackUrl($provider));

        if ($provider === 'google') {
            $driver->with(['prompt' => 'select_account']);
        } elseif ($provider === 'github') {
            $driver->with(['prompt' => 'login']);
        }

        return $driver->redirect();
    }

    // 2. Accept data from Google or GitHub after Login
    public function handleCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)
                ->stateless()
                ->redirectUrl($this->callbackUrl($provider))
                ->user();

            $email = $socialUser->getEmail();

            // Fallback for GitHub users who keep their email private
            if (! $email && $provider === 'github') {
                $email = $socialUser->getId() . '@github.local';
            }

            if (! $email) {
                return response()->json([
                    'error' => 'Unable to retrieve an email address from the social provider.'
                ], 422);
            }

            $providerIdField = $provider . '_id';
            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                    'email' => $email,
                    $providerIdField => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                    'password' => null,
                ]);
            } else {
                $user->update([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                    $providerIdField => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar() ?? $user->avatar,
                ]);
            }

            if ($user->two_factor_enabled) {
                return redirect($this->frontendUrl() . '/login?error=two_factor_required');
            }

            $token = $user->createToken('authToken')->plainTextToken;
            $avatarUrl = urlencode($socialUser->getAvatar() ?? '');

            return redirect($this->frontendUrl() . '/login-success?token=' . urlencode($token) . "&avatar={$avatarUrl}");
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'Social authentication failed. Please try again.'
            ], 500);
        }
    }

    private function callbackUrl(string $provider): string
    {
        return (string) (config("services.{$provider}.redirect") ?: url("/api/auth/{$provider}/callback"));
    }

    private function frontendUrl(): string
    {
        return rtrim((string) config('services.frontend.url', 'http://localhost:5173'), '/');
    }
}

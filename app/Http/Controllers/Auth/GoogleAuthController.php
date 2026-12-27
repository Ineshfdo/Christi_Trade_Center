<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->with(
                'error',
                'Google Sign-In is not configured yet. Please add GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env.'
            );
        }

        return $this->googleDriver()->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->with(
                'error',
                'Google Sign-In is not configured yet.'
            );
        }

        try {
            $googleUser = $this->googleDriver()->user();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')->with(
                'error',
                'Google authentication failed or was cancelled. Please try again.'
            );
        }

        $googleId = (string) $googleUser->getId();
        $email = $googleUser->getEmail();

        if (empty($email)) {
            return redirect()->route('login')->with(
                'error',
                'Your Google account did not share an email address.'
            );
        }

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                return redirect()->route('login')->with(
                    'error',
                    'Admin and superadmin accounts must sign in with email and password.'
                );
            }

            if (! $user->google_id) {
                $user->google_id = $googleId;
            }
            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
            }
            $user->save();
        } else {
            $user = new User();
            $user->name = $googleUser->getName() ?: Str::before($email, '@');
            $user->email = $email;
            $user->password = Hash::make(Str::random(32));
            $user->google_id = $googleId;
            $user->email_verified_at = now();
            // Google sign-ups are always normal customers, never admins
            $user->role = User::ROLE_USER;
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    private function googleDriver()
    {
        $driver = Socialite::driver('google');

        if (app()->environment('local')) {
            $driver->redirectUrl(url('/auth/google/callback'));
            $driver->setHttpClient(new Client(['verify' => false]));
        }

        return $driver;
    }
}

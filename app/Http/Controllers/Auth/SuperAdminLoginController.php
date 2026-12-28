<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SuperAdminLoginController extends Controller
{
    /**
     * Show the dedicated Sanctum-styled POS login page.
     */
    public function show(Request $request): Response|RedirectResponse
    {
        if ($this->hasValidPosSession($request)) {
            return redirect()->route('superadmin.index');
        }

        return response()
            ->view('auth.superadmin-login')
            ->withHeaders([
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
                'Pragma' => 'no-cache',
                'Expires' => 'Thu, 01 Jan 1970 00:00:00 GMT',
                'X-Robots-Tag' => 'noindex, nofollow, noarchive, nosnippet',
                'X-Frame-Options' => 'DENY',
                'Referrer-Policy' => 'no-referrer',
            ]);
    }

    /**
     * Authenticate strictly the superadmin account for the POS system.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $throttleKey = Str::transliterate($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => [trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => (int) ceil($seconds / 60),
                ])],
            ]);
        }

        $superAdminEmail = Str::lower(User::SUPERADMIN_EMAIL);

        if ($email !== $superAdminEmail) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$superAdminEmail])
            ->first();

        if (
            ! $user
            || ! $user->isSuperAdmin()
            || empty($user->email_verified_at)
            || ! Hash::check($validated['password'], (string) $user->password)
        ) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        RateLimiter::clear($throttleKey);

        $webGuard = Auth::guard('web');
        if ($webGuard->check()) {
            $webGuard->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $webGuard->login($user, false);
        $request->session()->regenerate();
        $request->session()->put('superadmin_pos_login', true);
        $request->session()->put('superadmin_ua_hash', hash('sha256', (string) $request->userAgent()));
        $request->session()->put('superadmin_signed_in_at', now()->timestamp);

        return redirect()->route('superadmin.index')->with('auth_toast', [
            'action' => 'login',
            'title' => 'Superadmin Signed In',
            'message' => 'Welcome back, ' . $user->name . '!',
        ]);
    }

    private function hasValidPosSession(Request $request): bool
    {
        $user = $request->user();
        if (! $user || ! $request->hasSession()) {
            return false;
        }

        $webGuard = Auth::guard('web');
        if (method_exists($webGuard, 'viaRemember') && $webGuard->viaRemember()) {
            return false;
        }

        if ($request->session()->get('superadmin_pos_login') !== true) {
            return false;
        }

        $expectedUaHash = (string) $request->session()->get('superadmin_ua_hash', '');
        $currentUaHash = hash('sha256', (string) $request->userAgent());
        if ($expectedUaHash === '' || ! hash_equals($expectedUaHash, $currentUaHash)) {
            return false;
        }

        return $user->isSuperAdmin() && ! empty($user->email_verified_at);
    }
}

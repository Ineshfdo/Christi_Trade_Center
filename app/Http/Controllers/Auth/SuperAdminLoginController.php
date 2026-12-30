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
     * Show the dedicated Sanctum-styled Admin & Superadmin login page.
     */
    public function show(Request $request): Response|RedirectResponse
    {
        if ($redirect = $this->redirectIfValidHiddenSession($request)) {
            return $redirect;
        }

        return $this->renderLoginView(route('superadmin.login.store'));
    }

    /**
     * Show a display-only decoy login page matching the hidden POS portal theme.
     */
    public function showDecoy(Request $request): Response
    {
        return $this->renderLoginView($request->getRequestUri());
    }

    /**
     * Reject submissions on decoy login pages without querying accounts or authenticating.
     *
     * @throws ValidationException
     */
    public function storeDecoy(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    private function renderLoginView(string $formAction): Response
    {
        return response()
            ->view('auth.superadmin-login', ['formAction' => $formAction])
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
     * Authenticate strictly Admin and Superadmin accounts through the hidden login page.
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

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        $isAuthorizedAccount = $user && ($user->isSuperAdminAccount() || $user->isAdmin());
        $needsEmailVerification = $user && $user->isSuperAdminAccount() && empty($user->email_verified_at);

        if (
            ! $isAuthorizedAccount
            || $needsEmailVerification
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
        $request->session()->put('hidden_admin_login', true);
        $request->session()->put('superadmin_pos_login', $user->canAccessPos());
        $request->session()->put('superadmin_ua_hash', hash('sha256', (string) $request->userAgent()));
        $request->session()->put('superadmin_signed_in_at', now()->timestamp);

        if ($user->isSuperAdminAccount()) {
            return redirect()->route('superadmin.index')->with('auth_toast', [
                'action' => 'login',
                'title' => 'Superadmin Signed In',
                'message' => 'Welcome back, ' . $user->name . '!',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('auth_toast', [
            'action' => 'login',
            'title' => 'Admin Signed In',
            'message' => 'Welcome back, ' . $user->name . '!',
        ]);
    }

    private function redirectIfValidHiddenSession(Request $request): ?RedirectResponse
    {
        $user = $request->user();
        if (! $user || ! $request->hasSession()) {
            return null;
        }

        $webGuard = Auth::guard('web');
        if (method_exists($webGuard, 'viaRemember') && $webGuard->viaRemember()) {
            return null;
        }

        if ($request->session()->get('hidden_admin_login') !== true) {
            return null;
        }

        $expectedUaHash = (string) $request->session()->get('superadmin_ua_hash', '');
        $currentUaHash = hash('sha256', (string) $request->userAgent());
        if ($expectedUaHash === '' || ! hash_equals($expectedUaHash, $currentUaHash)) {
            return null;
        }

        if ($user->isSuperAdminAccount() && ! empty($user->email_verified_at)) {
            return redirect()->route('superadmin.index');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return null;
    }
}

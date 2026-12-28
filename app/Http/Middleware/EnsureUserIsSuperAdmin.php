<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Enforce strict, multi-layered POS / superadmin verification and response hardening.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $request->hasSession()) {
            abort(403, 'Unauthorized. Superadmin POS access required.');
        }

        // Re-verify role and POS permission directly from the database on every request
        $freshUser = User::query()
            ->select(['id', 'email', 'role', 'can_access_pos', 'email_verified_at'])
            ->find($user->id);

        if (! $freshUser || ! $freshUser->canAccessPos()) {
            abort(403, 'Unauthorized. POS access has not been granted for this account.');
        }

        if ($freshUser->isSuperAdminAccount() && empty($freshUser->email_verified_at)) {
            abort(403, 'Unauthorized. Superadmin access required.');
        }

        // Reject remember-me sessions; require explicit login through the hidden login page
        $webGuard = Auth::guard('web');
        if (method_exists($webGuard, 'viaRemember') && $webGuard->viaRemember()) {
            $this->terminateSession($request);
            abort(403, 'Remember-me sessions are not permitted for POS access.');
        }

        // Require authentication specifically via the dedicated hidden login page
        if ($request->session()->get('hidden_admin_login') !== true && $request->session()->get('superadmin_pos_login') !== true) {
            $this->terminateSession($request);
            abort(403, 'Authorized POS login required.');
        }

        // Verify the request originates from the same User-Agent that signed in
        $expectedUaHash = (string) $request->session()->get('superadmin_ua_hash', '');
        $currentUaHash = hash('sha256', (string) $request->userAgent());
        if ($expectedUaHash === '' || ! hash_equals($expectedUaHash, $currentUaHash)) {
            $this->terminateSession($request);
            abort(403, 'Session security check failed. Please sign in again.');
        }

        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; base-uri 'self'; form-action 'self'"
        );

        return $response;
    }

    private function terminateSession(Request $request): void
    {
        $webGuard = Auth::guard('web');
        if ($webGuard->check() && method_exists($webGuard, 'logout')) {
            $webGuard->logout();
        }

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
    }
}

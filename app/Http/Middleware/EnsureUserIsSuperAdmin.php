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
     * Enforce strict, multi-layered superadmin verification and response hardening.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $request->hasSession()) {
            abort(403, 'Unauthorized. Superadmin access required.');
        }

        // Re-verify role and email verification directly from the database on every request
        $freshUser = User::query()
            ->select(['id', 'email', 'role', 'email_verified_at'])
            ->find($user->id);

        if (! $freshUser || ! $freshUser->isSuperAdmin() || empty($freshUser->email_verified_at)) {
            abort(403, 'Unauthorized. Superadmin access required.');
        }

        // Reject remember-me sessions for superadmin; require an explicit email/password login
        $webGuard = Auth::guard('web');
        if (method_exists($webGuard, 'viaRemember') && $webGuard->viaRemember()) {
            $this->terminateSession($request);
            abort(403, 'Remember-me sessions are not permitted for superadmin access.');
        }

        // Require authentication specifically via the dedicated hidden POS login page
        if ($request->session()->get('superadmin_pos_login') !== true) {
            $this->terminateSession($request);
            abort(403, 'POS login required.');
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

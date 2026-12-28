<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Require authenticated admin who signed in via the dedicated hidden login page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $request->hasSession()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $freshUser = User::query()
            ->select(['id', 'email', 'role'])
            ->find($user->id);

        if (! $freshUser || ! $freshUser->isAdmin()) {
            abort(403, 'Unauthorized. Admin access required.');
        }

        $webGuard = Auth::guard('web');
        if (method_exists($webGuard, 'viaRemember') && $webGuard->viaRemember()) {
            $this->terminateSession($request);
            abort(403, 'Remember-me sessions are not permitted for admin access.');
        }

        if ($request->session()->get('hidden_admin_login') !== true) {
            $this->terminateSession($request);
            abort(403, 'Please sign in through the authorized admin login page.');
        }

        $expectedUaHash = (string) $request->session()->get('superadmin_ua_hash', '');
        $currentUaHash = hash('sha256', (string) $request->userAgent());
        if ($expectedUaHash === '' || ! hash_equals($expectedUaHash, $currentUaHash)) {
            $this->terminateSession($request);
            abort(403, 'Session security check failed. Please sign in again.');
        }

        return $next($request);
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

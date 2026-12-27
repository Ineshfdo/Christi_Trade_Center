<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->instance(LoginResponse::class, new class implements LoginResponse {
            public function toResponse($request)
            {
                if ($request->user()?->isSuperAdmin()) {
                    $request->session()->regenerate();
                    $request->session()->put('superadmin_ua_hash', hash('sha256', (string) $request->userAgent()));
                    $request->session()->put('superadmin_signed_in_at', now()->timestamp);

                    if ($request->user()->isAdmin()) {
                        return redirect()->route('admin.dashboard')->with('auth_toast', [
                            'action' => 'login',
                            'title' => 'Admin & Superadmin Signed In',
                            'message' => 'Welcome back, ' . $request->user()->name . '!',
                        ]);
                    }

                    return redirect()->route('superadmin.index')->with('auth_toast', [
                        'action' => 'login',
                        'title' => 'Superadmin Signed In',
                        'message' => 'Welcome back, ' . $request->user()->name . '!',
                    ]);
                }

                if ($request->user()?->isAdmin()) {
                    return redirect()->route('admin.dashboard')->with('auth_toast', [
                        'action' => 'login',
                        'title' => 'Admin Signed In',
                        'message' => 'Welcome back, ' . $request->user()->name . '!',
                    ]);
                }

                return redirect('/')->with('auth_toast', [
                    'action' => 'login',
                    'title' => 'Signed In',
                    'message' => 'Welcome back, ' . $request->user()->name . '!',
                ]);
            }
        });

        $this->app->instance(RegisterResponse::class, new class implements RegisterResponse {
            public function toResponse($request)
            {
                return redirect('/')->with('auth_toast', [
                    'action' => 'register',
                    'title' => 'Account Created',
                    'message' => 'Welcome, ' . $request->user()->name . '!',
                ]);
            }
        });

        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {
            public function toResponse($request)
            {
                return redirect('/')->with('auth_toast', [
                    'action' => 'logout',
                    'title' => 'Signed Out',
                    'message' => 'You have been logged out.',
                ]);
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }
}

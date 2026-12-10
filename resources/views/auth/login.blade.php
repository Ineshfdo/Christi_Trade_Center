<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-5 text-center">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Sign In to Your Account</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Welcome back to Christi Trade Center</p>
        </div>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 rounded-xl bg-green-50 dark:bg-emerald-500/15 border border-green-200 dark:border-emerald-500/30 px-3.5 py-2.5 font-medium text-xs text-green-700 dark:text-emerald-300">
                {{ $value }}
            </div>
        @endsession

        @session('error')
            <div class="mb-4 rounded-xl bg-red-50 dark:bg-rose-500/15 border border-red-200 dark:border-rose-500/30 px-3.5 py-2.5 font-medium text-xs text-red-700 dark:text-rose-300">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <x-label for="password" value="{{ __('Password') }}" />
                    @if (Route::has('password.request'))
                        <a class="text-xs font-medium text-[#2C7A2C] dark:text-emerald-400 hover:underline" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="flex items-center cursor-pointer">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-xs sm:text-sm text-gray-600 dark:text-gray-300">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="pt-1">
                <x-button class="w-full">
                    {{ __('Sign In') }}
                </x-button>
            </div>
        </form>

        <div class="relative my-5">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-gray-200 dark:border-white/10"></div>
            </div>
            <div class="relative flex justify-center text-[11px] uppercase tracking-wider">
                <span class="px-2.5 bg-white dark:bg-[#121916] text-gray-400 dark:text-gray-500">or</span>
            </div>
        </div>

        <a href="{{ route('auth.google') }}"
            class="w-full inline-flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/15 bg-gray-50/70 dark:bg-[#19221e] text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-[#1f2b25] hover:border-gray-300 dark:hover:border-white/25 shadow-2xs transition-all">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z" />
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z" />
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z" />
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z" />
            </svg>
            <span>Continue with Google</span>
        </a>

        @if (Route::has('register'))
            <div class="mt-5 pt-4 border-t border-gray-100 dark:border-white/10 text-center text-xs text-gray-500 dark:text-gray-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">
                    Create Account
                </a>
            </div>
        @endif
    </x-authentication-card>
</x-guest-layout>

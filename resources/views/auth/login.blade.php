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

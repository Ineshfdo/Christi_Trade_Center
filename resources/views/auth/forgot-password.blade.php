<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-center">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Forgot Your Password?</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">
                Enter your email address and we will send you a password reset link.
            </p>
        </div>

        @session('status')
            <div class="mb-4 rounded-xl bg-green-50 dark:bg-emerald-500/15 border border-green-200 dark:border-emerald-500/30 px-3.5 py-2.5 font-medium text-xs text-green-700 dark:text-emerald-300">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <div class="pt-1">
                <x-button class="w-full">
                    {{ __('Email Password Reset Link') }}
                </x-button>
            </div>
        </form>

        <div class="mt-5 pt-4 border-t border-gray-100 dark:border-white/10 text-center text-xs text-gray-500 dark:text-gray-400">
            Remember your password?
            <a href="{{ route('login') }}" class="font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">
                Back to Sign In
            </a>
        </div>
    </x-authentication-card>
</x-guest-layout>

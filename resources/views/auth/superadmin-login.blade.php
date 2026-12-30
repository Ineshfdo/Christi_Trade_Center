<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-5 text-center">
            <h1 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Admin &amp; POS Sign In</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Christi Trade Center — Authorized Access</p>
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

        <form method="POST" action="{{ $formAction ?? route('superadmin.login.store') }}" class="space-y-4">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email Address') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <div>
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>

            <div class="pt-1">
                <x-button class="w-full">
                    {{ __('Sign In') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>

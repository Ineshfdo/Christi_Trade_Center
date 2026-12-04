<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-sm text-gray-600 dark:text-gray-300">
            We sent a <strong class="text-gray-900 dark:text-white">6-digit verification code</strong> to
            <span class="font-semibold text-gray-900 dark:text-white">{{ auth()->user()->email }}</span>.
            Please enter the code below to verify your email address.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 rounded-lg bg-green-50 dark:bg-emerald-500/15 border border-green-200 dark:border-emerald-500/30 px-3 py-2 font-medium text-xs text-green-700 dark:text-emerald-300">
                A new 6-digit verification code has been sent to your email address.
            </div>
        @endif

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('verification.verify-code') }}" class="space-y-4">
            @csrf

            <div>
                <x-label for="code" value="{{ __('Verification Code') }}" />
                <x-input
                    id="code"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    autocomplete="one-time-code"
                    required
                    autofocus
                    placeholder="000000"
                    class="block mt-1 w-full text-center text-2xl font-mono tracking-[0.4em] py-2.5"
                />
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">The code expires in 15 minutes.</p>
            </div>

            <button type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-white text-sm font-semibold shadow-sm hover:brightness-95 transition-all"
                style="background:#2C7A2C;">
                {{ __('Verify Email') }}
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-gray-100 dark:border-white/10 flex flex-wrap items-center justify-between gap-2">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="text-xs font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline focus:outline-none">
                    {{ __('Resend Verification Code') }}
                </button>
            </form>

            <div class="flex items-center gap-3">
                <a href="{{ route('profile.show') }}"
                    class="underline text-xs text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    {{ __('Edit Profile') }}
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="underline text-xs text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </x-authentication-card>
</x-guest-layout>

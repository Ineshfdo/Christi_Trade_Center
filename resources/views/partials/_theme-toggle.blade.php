@php
    $size = $size ?? 'default';
    $sizeClasses = $size === 'sm' ? 'w-8 h-8' : 'w-8 h-8 sm:w-9 sm:h-9';
@endphp
<button type="button"
    x-data="{ dark: document.documentElement.classList.contains('dark') }"
    @ctc-theme-changed.window="dark = $event.detail.dark"
    @click="window.ctcToggleTheme && window.ctcToggleTheme()"
    :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'"
    :title="dark ? 'Switch to light mode' : 'Switch to dark mode'"
    :aria-pressed="dark.toString()"
    class="relative inline-flex items-center justify-center {{ $sizeClasses }} rounded-full border border-gray-200/80 dark:border-white/15 bg-gray-100/80 dark:bg-white/[0.08] text-gray-600 dark:text-blue-400 hover:bg-gray-200/80 dark:hover:bg-white/[0.14] hover:text-gray-900 dark:hover:text-blue-300 focus:outline-none focus:ring-2 focus:ring-[#2C7A2C]/40 dark:focus:ring-blue-400/40 transition-all duration-200 shrink-0">
    <!-- Sun Icon (shown in dark mode to switch to light) -->
    <svg class="w-4 h-4 sm:w-[18px] sm:h-[18px] hidden dark:block" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
    </svg>
    <!-- Moon Icon (shown in light mode to switch to dark) -->
    <svg class="w-4 h-4 sm:w-[18px] sm:h-[18px] block dark:hidden" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
    </svg>
</button>

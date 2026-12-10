<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>My Profile — Christi Trade Center</title>
    @include('partials._pwa-head', ['themeEnabled' => true])

    @include('partials._theme-init', ['enabled' => true])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Lobster&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --it-green: #009246;
            --it-red: #C8102E;
            --it-white: #FFFFFF;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .font-brand {
            font-family: 'Lobster', cursive;
        }

        .tricolour {
            height: 4px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.12);
            background: linear-gradient(to right,
                    var(--it-green) 33.3%,
                    var(--it-white) 33.3% 66.6%,
                    #C8102E 66.6%);
        }

        .dark .tricolour {
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.35), 0 1px 4px rgba(0, 0, 0, 0.45);
        }

        @keyframes marquee-scroll {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .marquee-track {
            display: flex;
            width: max-content;
            will-change: transform;
            animation: marquee-scroll 36s linear infinite;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-[#0a0f0d] text-gray-800 dark:text-gray-100 antialiased transition-colors duration-200">
    <x-banner />

    <!-- Top Announcement Bar -->
    <div class="ctc-top-bar bg-[#C8102E] dark:bg-[#990d24] text-white text-[11px] sm:text-xs font-medium tracking-wide py-1.5 px-4 transition-colors duration-200">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-center">
            <span>Authentic Italian &amp; British Fine Foods in Sri Lanka</span>
            <span class="hidden sm:inline opacity-60">|</span>
            <span>WhatsApp Orders: 074 258 3875</span>
            <span class="hidden sm:inline opacity-60">|</span>
            <span>Bandkada Junction, Katuneriya, Wennappuwa</span>
            <span class="hidden md:inline opacity-60">|</span>
            <span class="hidden md:inline">Open Mon–Sat: 9:00 AM – 9:30 PM &middot; Sun: 9:30 AM – 2:30 PM</span>
        </div>
    </div>

    <!-- Storefront Header -->
    <header id="brx-header" class="bg-white dark:bg-[#111815] shadow-sm dark:shadow-black/30 border-b border-transparent dark:border-white/[0.06] sticky top-0 z-50 transition-colors duration-200">
        <div class="relative max-w-7xl mx-auto px-4 py-2.5 sm:py-3 flex items-center justify-between gap-3">
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full border border-gray-200 dark:border-white/15 bg-gray-50/80 dark:bg-white/[0.06] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                <span class="hidden sm:inline">Back to Store</span>
                <span class="sm:hidden">Store</span>
            </a>

            <a href="/" class="flex items-center gap-2.5 shrink-0">
                <div class="w-10 h-6 sm:w-12 sm:h-8 rounded overflow-hidden flex shadow-sm border border-gray-200 dark:border-white/20"
                    aria-label="Italian Flag">
                    <div class="flex-1" style="background:#009246;"></div>
                    <div class="flex-1 bg-white"></div>
                    <div class="flex-1" style="background:#C8102E;"></div>
                </div>
                <div class="leading-tight">
                    <span class="block font-brand text-xl sm:text-2xl text-gray-900 dark:text-white tracking-wide">Christi</span>
                    <span class="block text-[10px] sm:text-xs tracking-widest uppercase font-semibold text-[#2C7A2C] dark:text-emerald-400">Trade Center</span>
                </div>
            </a>

            <div class="flex items-center justify-end min-w-[70px] sm:min-w-[110px]">
                @include('partials._theme-toggle')
            </div>
        </div>

        <div class="tricolour"></div>
    </header>

    <!-- Page Heading -->
    @if (isset($header))
        <div class="bg-white dark:bg-[#121916] border-b border-gray-100 dark:border-white/[0.08] transition-colors duration-200">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-3">
                {{ $header }}
                
            </div>
        </div>
    @endif

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Storefront Footer -->
    <footer id="brx-footer" class="relative overflow-hidden bg-white dark:bg-[#0d1411] text-gray-600 dark:text-gray-400 mt-10 border-t border-gray-200 dark:border-white/[0.08] transition-colors duration-200">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-5 rounded overflow-hidden flex ring-1 ring-gray-200 dark:ring-white/20 shrink-0">
                    <div class="flex-1" style="background:#009246;"></div>
                    <div class="flex-1 bg-white"></div>
                    <div class="flex-1" style="background:#C8102E;"></div>
                </div>
                <span class="font-semibold text-gray-900 dark:text-white">Christi Trade Center</span>
                <span class="text-gray-500 dark:text-gray-400">&middot; Katuneriya, Wennappuwa</span>
            </div>
            <p class="text-[11px] text-gray-500 dark:text-gray-500">&copy; {{ date('Y') }} Christi Trade Center. All rights reserved.</p>
        </div>
    </footer>

    @stack('modals')
    @livewireScripts
    @include('partials._new-year')
</body>

</html>

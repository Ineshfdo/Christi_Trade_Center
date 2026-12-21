@props(['minimalHeader' => false, 'allowTheme' => true])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Christi Trade Center</title>
    @include('partials._pwa-head', ['themeEnabled' => $allowTheme])
    @include('partials._theme-init', ['enabled' => $allowTheme])
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        laravel: "#2C7A2C",
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Lobster&family=Playfair+Display:ital,wght@1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet">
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

        .font-serif {
            font-family: 'Poppins', sans-serif;
        }

        .font-cursive {
            font-family: 'Dancing Script', cursive;
        }

        .font-brand {
            font-family: 'Lobster', cursive;
        }

        .font-watermark {
            font-family: 'Playfair Display', serif;
            font-style: italic;
        }

        /* Italian flag tricolour stripe */
        .tricolour {
            height: 4px;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.12);
            background: linear-gradient(to right,
                    var(--it-green) 33.3%,
                    var(--it-white) 33.3% 66.6%,
                    #C8102E 66.6%);
        }

        /* Top announcement marquee loop */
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

        .dark .tricolour {
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.35), 0 1px 4px rgba(0, 0, 0, 0.45);
        }

        .dark input:-webkit-autofill,
        .dark input:-webkit-autofill:hover,
        .dark input:-webkit-autofill:focus,
        .dark textarea:-webkit-autofill {
            -webkit-text-fill-color: #f3f4f6;
            -webkit-box-shadow: 0 0 0px 1000px #0f1613 inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Clean typography styles for Policy & Terms pages */
        .prose h1,
        .prose h2,
        .prose h3,
        .prose h4 {
            font-weight: 700;
            color: #111827;
            margin-top: 1.4em;
            margin-bottom: 0.6em;
            line-height: 1.3;
        }

        .prose h1 {
            font-size: 1.5rem;
            margin-top: 0;
        }

        .prose h2 {
            font-size: 1.2rem;
        }

        .prose h3 {
            font-size: 1.05rem;
        }

        .prose p,
        .prose ul,
        .prose ol {
            margin-bottom: 0.9em;
            line-height: 1.65;
            color: #4b5563;
            font-size: 0.925rem;
        }

        .prose ul {
            list-style: disc;
            padding-left: 1.35em;
        }

        .prose ol {
            list-style: decimal;
            padding-left: 1.35em;
        }

        .prose li {
            margin-bottom: 0.35em;
        }

        .prose strong {
            color: #111827;
            font-weight: 600;
        }

        .prose a {
            color: #2C7A2C;
            text-decoration: underline;
        }

        .dark .prose h1,
        .dark .prose h2,
        .dark .prose h3,
        .dark .prose h4,
        .dark .prose strong {
            color: #f3f4f6;
        }

        .dark .prose p,
        .dark .prose ul,
        .dark .prose ol,
        .dark .prose li {
            color: #d1d5db;
        }

        .dark .prose a {
            color: #34d399;
        }
    </style>
</head>

<body
    class="bg-gray-50 text-gray-800 {{ $allowTheme ? 'dark:bg-[#0a0f0d] dark:text-gray-100 transition-colors duration-200' : '' }}">

    <!-- ══════════════  TOP IMPORTANT INFO BAR  ══════════════ -->
    <div
        class="ctc-top-bar bg-[#C8102E] {{ $allowTheme ? 'dark:bg-[#990d24]' : '' }} text-white text-[11px] sm:text-xs font-medium tracking-wide py-1.5 px-4 transition-colors duration-200">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-center">
            <a href="https://maps.app.goo.gl/FnzSaTyx3C8aMAfH7" target="_blank" rel="noopener noreferrer"
                class="sm:hidden inline-flex items-center gap-1 no-underline">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Bandkada Junction, Katuneriya, Wennappuwa</span>
            </a>
            <span class="hidden sm:inline">Authentic Italian &amp; British Fine Foods in Sri Lanka</span>
            <span class="hidden sm:inline opacity-60">|</span>
            <span class="hidden sm:inline">WhatsApp Orders: 074 258 3875</span>
            <span class="hidden md:inline opacity-60">|</span>
            <span class="hidden md:inline">Bandkada Junction, Katuneriya, Wennappuwa</span>
            <span class="hidden lg:inline opacity-60">|</span>
            <span class="hidden lg:inline">Open Mon–Sat: 9:00 AM – 9:30 PM &middot; Sun: 9:30 AM – 2:30 PM</span>
        </div>
    </div>

    <!-- ══════════════  HEADER  ══════════════ -->
    <header id="brx-header" x-data="{ mobileMenuOpen: false }"
        class="bg-white dark:bg-[#111815] shadow-sm dark:shadow-black/30 border-b border-transparent dark:border-white/[0.06] sticky top-0 z-50 transition-colors duration-200">
        <div
            class="relative max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 {{ $minimalHeader && $allowTheme ? 'py-5 sm:py-6' : 'py-3 sm:py-3.5' }} flex items-center {{ $minimalHeader ? 'justify-center' : 'justify-between' }} gap-4 lg:gap-6">

            <!-- Left: Logo -->
            <a href="/" class="flex items-center gap-3 shrink-0">
                <div class="w-12 h-7 sm:w-14 sm:h-9 rounded-md overflow-hidden flex shadow-sm border border-gray-200 dark:border-white/20"
                    aria-label="Italian Flag">
                    <div class="flex-1" style="background:#009246;"></div>
                    <div class="flex-1 bg-white"></div>
                    <div class="flex-1" style="background:#C8102E;"></div>
                </div>
                <div class="leading-tight">
                    <span
                        class="block font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide">Christi</span>
                    <span
                        class="block text-xs sm:text-sm tracking-widest uppercase font-semibold text-[#2C7A2C] dark:text-emerald-400">Trade
                        Center</span>
                </div>
            </a>

            @if ($minimalHeader && $allowTheme)
                <div class="absolute right-4 top-1/2 -translate-y-1/2">
                    @include('partials._theme-toggle')
                </div>
            @endif

            @if (!$minimalHeader)
                @php
                    $navCustomSections = \Illuminate\Support\Facades\Schema::hasTable('custom_sections')
                        ? \App\Models\CustomSection::where('is_active', true)->orderBy('id')->get()
                        : collect();
                @endphp
                <!-- Center: Nav Links -->
                <nav class="hidden lg:flex items-center justify-center gap-4 xl:gap-6 text-[13px] xl:text-sm font-medium text-gray-700 dark:text-gray-300"
                    aria-label="Main navigation">
                    <a href="/"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('/') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Home</a>
                    <a href="/products"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('products*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Foods</a>
                    <a href="{{ route('perfumes.index') }}"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('perfumes*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Perfumes</a>
                    <a href="{{ route('toys.index') }}"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('toys*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Toys</a>
                    <a href="{{ route('cosmetics.index') }}"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('cosmetics*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Cosmetics</a>
                    @foreach ($navCustomSections as $navSec)
                        <a href="{{ route('custom-sections.index', $navSec->slug) }}"
                            class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('category/' . $navSec->slug . '*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">{{ $navSec->name }}</a>
                    @endforeach
                    <a href="{{ route('gift-boxes.index') }}"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('gift-boxes*') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">Gift
                        Boxes</a>
                    <a href="{{ route('about') }}"
                        class="whitespace-nowrap pb-0.5 transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->is('about') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : '' }}">About
                        Us</a>
                </nav>

                <!-- Right: Search Pill + Theme Toggle + Account + Cart -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    @include('partials._search')

                    @if ($allowTheme)
                        @include('partials._theme-toggle')
                    @endif

                    <!-- Account -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open" aria-label="My Account"
                            class="inline-flex items-center gap-1.5 p-1.5 rounded-full text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            @auth
                                <span
                                    class="hidden sm:inline text-xs font-semibold text-gray-700 dark:text-gray-200 max-w-[90px] truncate">
                                    {{ explode(' ', auth()->user()->name)[0] }}
                                </span>
                            @endauth
                        </button>

                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white dark:bg-[#161f1b] rounded-xl shadow-lg dark:shadow-black/50 border border-gray-100 dark:border-white/10 py-1.5 z-50 text-xs">
                            @guest
                                <a href="{{ route('login') }}"
                                    class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5 font-medium">
                                    Sign In
                                </a>
                                <a href="{{ route('register') }}"
                                    class="block px-4 py-2 font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:bg-green-50 dark:hover:bg-emerald-500/10">
                                    Create Account
                                </a>
                            @else
                                <div class="px-4 py-2 border-b border-gray-100 dark:border-white/10">
                                    <p class="font-semibold text-gray-900 dark:text-white truncate">
                                        {{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                        {{ auth()->user()->email }}</p>
                                </div>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 font-semibold text-[#2C7A2C] dark:text-emerald-400 bg-green-50/70 dark:bg-emerald-500/10 hover:bg-green-100 dark:hover:bg-emerald-500/20">
                                        Admin Panel
                                    </a>
                                @endif
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5 font-medium">
                                    My Orders
                                </a>
                                <a href="{{ route('profile.show') }}"
                                    class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5 font-medium">
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-red-600 dark:text-rose-400 hover:bg-red-50 dark:hover:bg-rose-500/10 font-medium">
                                        Log Out
                                    </button>
                                </form>
                            @endguest
                        </div>
                    </div>

                    @auth
                        <!-- My Orders -->
                        <a href="{{ route('orders.index') }}" aria-label="My Orders" title="My Orders"
                            class="pt-1 pb-0.5 text-sm font-medium transition-all duration-200 hover:-translate-y-0.5 hover:text-[#C8102E] dark:hover:text-rose-400 after:content-[''] after:block after:h-0.5 after:bg-[#C8102E] dark:after:bg-rose-400 after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center {{ request()->routeIs('orders.index') || request()->routeIs('orders.show') ? 'font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-300' }}">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                </svg>
                                <span class="hidden sm:inline">Orders</span>
                            </span>
                        </a>
                    @endauth

                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" aria-label="Shopping Cart" x-data="{ count: {{ collect(session('cart', []))->sum('quantity') + count(session('gift_boxes', [])) }}, bump: false }"
                        @cart-updated.window="count = $event.detail.count; bump = true; setTimeout(() => bump = false, 350)"
                        class="relative p-1.5 rounded-full text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span x-text="count" :class="bump ? 'scale-125' : 'scale-100'"
                            class="absolute -top-1 -right-1 text-white text-[11px] rounded-full min-w-[1.25rem] h-5 px-1 flex items-center justify-center font-bold ring-2 ring-white dark:ring-[#111815] transition-transform duration-200"
                            style="background:#2C7A2C;">0</span>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen"
                        aria-label="Toggle navigation menu"
                        class="lg:hidden p-1.5 rounded-xl border border-gray-200 dark:border-white/15 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>

        @if (!$minimalHeader)
            @include('partials._search', ['variant' => 'mobile'])

            <!-- Mobile Slide-Down Navigation Drawer (visible below lg) -->
            <nav x-show="mobileMenuOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                aria-label="Mobile navigation"
                class="lg:hidden border-t border-gray-100 dark:border-white/10 bg-white dark:bg-[#111815] px-4 py-3 space-y-1">
                <div class="grid grid-cols-2 gap-1.5 text-sm font-medium">
                    <a href="/"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('/') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Home</a>
                    <a href="/products"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('products*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Foods</a>
                    <a href="{{ route('perfumes.index') }}"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('perfumes*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Perfumes</a>
                    <a href="{{ route('toys.index') }}"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('toys*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Toys</a>
                    <a href="{{ route('cosmetics.index') }}"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('cosmetics*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Cosmetics</a>
                    @foreach ($navCustomSections ?? [] as $navSec)
                        <a href="{{ route('custom-sections.index', $navSec->slug) }}"
                            class="px-3 py-2 rounded-xl transition-colors {{ request()->is('category/' . $navSec->slug . '*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">{{ $navSec->name }}</a>
                    @endforeach
                    <a href="{{ route('gift-boxes.index') }}"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('gift-boxes*') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">Gift
                        Boxes</a>
                    <a href="{{ route('about') }}"
                        class="px-3 py-2 rounded-xl transition-colors {{ request()->is('about') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">About
                        Us</a>
                    @auth
                        <a href="{{ route('orders.index') }}"
                            class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('orders.index') || request()->routeIs('orders.show') ? 'bg-red-50 dark:bg-rose-500/15 font-semibold text-[#C8102E] dark:text-rose-400' : 'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5' }}">My
                            Orders</a>
                    @endauth
                </div>
                <div
                    class="pt-2 mt-2 border-t border-gray-100 dark:border-white/10 text-[11px] text-gray-500 dark:text-gray-400 flex flex-wrap items-center justify-between gap-2 px-1">
                    <span>Bandkada Junction, Katuneriya</span>
                    <span>Mon–Sat: 9:00 AM – 9:30 PM</span>
                </div>
            </nav>
        @endif

        <!-- Italian flag tricolour accent bar -->
        <div class="tricolour"></div>
    </header>

    <!-- ══════════════  PAGE CONTENT  ══════════════ -->
    <main>
        {{ $slot }}
    </main>

    <!-- ══════════════  FOOTER  ══════════════ -->
    <footer id="brx-footer"
        class="relative overflow-hidden bg-white dark:bg-[#0d1411] text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-white/[0.08] transition-colors duration-200">

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-12 pb-8">

            <!-- 4-Column Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10 pb-8">

                <!-- Col 1: Brand & Socials -->
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-9 h-6 rounded overflow-hidden flex ring-1 ring-gray-200 dark:ring-white/20 shrink-0"
                            aria-label="Italian Flag">
                            <div class="flex-1" style="background:#009246;"></div>
                            <div class="flex-1 bg-white"></div>
                            <div class="flex-1" style="background:#C8102E;"></div>
                        </div>
                        <div>
                            <span
                                class="block text-sm font-semibold text-gray-900 dark:text-white tracking-tight">Christi
                                Trade
                                Center</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mb-4">
                        Bringing the finest Italian and British food traditions, body care, and designer fragrances to
                        Sri Lanka.
                    </p>
                    <div class="flex items-center gap-2">
                        <a href="https://wa.me/94742583875" target="_blank" rel="noopener noreferrer"
                            aria-label="WhatsApp"
                            class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/[0.06] border border-gray-200 dark:border-white/10 hover:bg-green-50 dark:hover:bg-emerald-500/15 hover:border-green-200 dark:hover:border-emerald-500/30 text-gray-600 dark:text-gray-300 hover:text-[#2C7A2C] dark:hover:text-emerald-400 flex items-center justify-center transition-all">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.094 1.328 2.391 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z" />
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/p/Christi-Trade-Center-Katuneriya-61557000356619/"
                            target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                            class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/[0.06] border border-gray-200 dark:border-white/10 hover:bg-gray-200 dark:hover:bg-white/15 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center justify-center transition-all">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="Instagram"
                            class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/[0.06] border border-gray-200 dark:border-white/10 hover:bg-gray-200 dark:hover:bg-white/15 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white flex items-center justify-center transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Reach Us -->
                <div>
                    <h3
                        class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-900 dark:text-gray-100 mb-3.5">
                        Reach Us
                    </h3>
                    <ul class="space-y-2.5 text-xs text-gray-600 dark:text-gray-400">
                        <li>
                            <a href="https://wa.me/94742583875" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                                <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-500 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>074 258 3875</span>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:ctcsrilanka1966@gmail.com"
                                class="flex items-center gap-2 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                                <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-500 shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>ctcsrilanka1966@gmail.com</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://maps.app.goo.gl/FnzSaTyx3C8aMAfH7" target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-start gap-2 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                                <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-500 mt-0.5 shrink-0"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Bandkada Junction, Katuneriya, Wennappuwa</span>
                            </a>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-500 mt-0.5 shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <div>Mon–Sat: 9:00 AM – 9:30 PM</div>
                                <div>Sun: 9:30 AM – 2:30 PM</div>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Col 3 & 4: Italian Range & British Range -->
                <div class="grid grid-cols-2 gap-6 sm:contents">
                    <div>
                        <h3
                            class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-900 dark:text-gray-100 mb-3.5">
                            Italian Range
                        </h3>
                        <ul class="space-y-1.5 text-xs text-gray-600 dark:text-gray-400">
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Lavazza &amp;
                                Gimoka Coffee</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Plasmon, Colussi
                                &amp; Frollini</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Star Gran Ragù
                                Sauces</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Extra Virgin
                                Olive Oil</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Malizia &amp;
                                Vidal Body Care</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">L'Oréal Elvive
                                Hair Care</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Designer
                                Perfumes</li>
                        </ul>
                    </div>

                    <div>
                        <h3
                            class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-900 dark:text-gray-100 mb-3.5">
                            British Range
                        </h3>
                        <ul class="space-y-1.5 text-xs text-gray-600 dark:text-gray-400">
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Al Shifa Natural
                                Bee Honey</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Nescafé Gold
                                &amp; Coffee-mate</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Crunchy &amp;
                                Creamy Peanut Butter</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Fruit Jams &amp;
                                Hershey's Syrup</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">John West
                                Mackerel &amp; Sardines</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Dove, Nivea
                                &amp; Palmolive</li>
                            <li class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Johnson's Baby
                                &amp; Gillette</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div
                class="border-t border-gray-200 dark:border-white/[0.08] pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-gray-500 dark:text-gray-500">
                <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-3 text-center sm:text-left">
                    <p>&copy; {{ date('Y') }} Christi Trade Center. All rights reserved.</p>
                    <p
                        class="text-[10px] text-gray-400/70 dark:text-gray-600/80 hover:text-gray-600 dark:hover:text-gray-400 transition-colors select-none">
                        Inesh Fernando
                    </p>
                </div>
                <p>Katuneriya, Wennappuwa &middot; Sri Lanka</p>
            </div>
        </div>
    </footer>

    @php($authToast = session('auth_toast'))
    <!-- Global Toast Notification -->
    <div x-data="{
        show: false,
        item: null,
        action: {{ Js::from($authToast['action'] ?? 'login') }},
        title: {{ Js::from($authToast['title'] ?? '') }},
        message: {{ Js::from($authToast['message'] ?? '') }},
        type: {{ $authToast ? "'auth'" : "'success'" }},
        timer: null
    }" x-init="@if ($authToast) $nextTick(() => { show = true; timer = setTimeout(() => show = false, 3500); }); @endif"
        @notify.window="item = $event.detail.item || null; action = $event.detail.action || 'login'; title = $event.detail.title || ''; message = $event.detail.message || ''; type = $event.detail.type || 'success'; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 3500)"
        x-show="show" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-6 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-6 scale-95"
        :class="type === 'error' ? 'border-red-200 dark:border-rose-500/30' : 'border-gray-200/90 dark:border-white/10'"
        class="fixed bottom-4 left-4 right-4 sm:bottom-auto sm:top-32 sm:left-auto sm:right-6 sm:w-96 z-50 flex items-center gap-3 bg-white/95 dark:bg-[#161f1b]/95 backdrop-blur-md border text-gray-800 dark:text-gray-100 p-3 rounded-2xl shadow-xl dark:shadow-black/60">
        <template x-if="item && type !== 'error' && type !== 'auth' && type !== 'gift'">
            <div
                class="relative w-12 h-12 rounded-xl overflow-hidden bg-white dark:bg-[#f2f4f3] border border-gray-200 dark:border-white/15 shrink-0">
                <img :src="item.image" :alt="item.name" class="w-full h-full object-contain p-0.5" />
            </div>
        </template>
        <template x-if="type === 'gift'">
            <span
                class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 ring-1 ring-emerald-200/80 dark:ring-emerald-500/30 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </span>
        </template>
        <template x-if="type === 'auth'">
            <span
                :class="action === 'logout' ?
                    'bg-gray-100 dark:bg-white/10 ring-1 ring-gray-200 dark:ring-white/15 text-gray-700 dark:text-gray-200' :
                    'bg-emerald-50 dark:bg-emerald-500/15 ring-1 ring-emerald-200/80 dark:ring-emerald-500/30 text-[#2C7A2C] dark:text-emerald-400'"
                class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0">
                <svg x-show="action === 'login'" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                <svg x-show="action === 'register'" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
                <svg x-show="action === 'logout'" class="w-5 h-5" fill="none" stroke="currentColor"
                    stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                </svg>
            </span>
        </template>
        <template x-if="type === 'error'">
            <span
                class="w-10 h-10 rounded-xl bg-red-50 dark:bg-rose-500/15 text-[#C8102E] dark:text-rose-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </span>
        </template>
        <div class="flex-1 min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-wider"
                :class="type === 'error' ? 'text-[#C8102E] dark:text-rose-400' : 'text-[#2C7A2C] dark:text-emerald-400'"
                x-text="type === 'error' ? 'Stock Limit Reached' : (type === 'auth' || type === 'gift' ? title : 'Added to Cart')">
            </p>
            <p x-text="item && type !== 'error' && type !== 'auth' && type !== 'gift' ? item.name : message"
                :class="type === 'error' ? 'text-xs font-medium text-gray-700 dark:text-gray-200 leading-snug' :
                    'text-xs font-semibold text-gray-900 dark:text-white truncate'">
            </p>
            <p x-show="item && type !== 'error' && type !== 'auth' && type !== 'gift'"
                class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                Qty: <span class="font-bold text-gray-800 dark:text-gray-100" x-text="item?.qty"></span>
                &middot; Rs. <span class="font-semibold text-gray-700 dark:text-gray-200" x-text="item?.price"></span>
            </p>
        </div>
        <a x-show="type !== 'auth'" href="{{ route('cart.index') }}"
            class="px-3 py-2 rounded-xl text-[11px] font-semibold text-white whitespace-nowrap shrink-0 hover:brightness-95 transition-all"
            style="background:#2C7A2C;">
            View Cart
        </a>
        <button type="button" @click="show = false" aria-label="Close notification"
            class="p-1 rounded-lg text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/10 transition-colors shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    @if (!($minimalHeader ?? false))
        <!-- Floating WhatsApp Button -->
        <a href="https://wa.me/94742583875" target="_blank" rel="noopener noreferrer"
            aria-label="Chat with us on WhatsApp" title="Chat on WhatsApp"
            class="fixed bottom-5 right-5 z-40 w-[52px] h-[52px] sm:w-14 sm:h-14 rounded-full text-white shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all flex items-center justify-center"
            style="background:#25D366;">
            <svg class="w-8 h-8 sm:w-9 sm:h-9" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <path
                    d="M16.01 4.5C9.67 4.5 4.52 9.64 4.52 15.98c0 2.04.53 4.03 1.54 5.79L4.4 27.5l5.88-1.54a11.46 11.46 0 0 0 5.73 1.53h.01c6.34 0 11.49-5.14 11.49-11.48 0-3.07-1.2-5.95-3.37-8.12A11.4 11.4 0 0 0 16.01 4.5Zm0 20.99h-.01a9.48 9.48 0 0 1-4.84-1.32l-.35-.21-3.49.92.93-3.4-.23-.36a9.47 9.47 0 0 1-1.46-5.14c0-5.23 4.26-9.49 9.5-9.49 2.53 0 4.91.99 6.7 2.78a9.42 9.42 0 0 1 2.77 6.71c0 5.24-4.26 9.51-9.52 9.51Zm5.21-7.12c-.29-.14-1.69-.83-1.95-.93-.26-.1-.45-.14-.64.14-.19.29-.74.93-.9 1.12-.17.19-.33.21-.62.07-.29-.14-1.21-.45-2.3-1.42-.85-.76-1.43-1.7-1.6-1.98-.17-.29-.02-.44.13-.59.13-.13.29-.33.43-.5.14-.17.19-.29.29-.48.1-.19.05-.36-.02-.5-.07-.14-.64-1.55-.88-2.12-.23-.56-.47-.48-.64-.49h-.55c-.19 0-.5.07-.76.36-.26.29-1 1-1 2.43s1.02 2.81 1.17 3c.14.19 2.02 3.09 4.89 4.33.68.3 1.22.47 1.63.61.69.22 1.31.19 1.8.11.55-.08 1.69-.69 1.93-1.36.24-.67.24-1.24.17-1.36-.07-.12-.26-.19-.55-.33Z" />
            </svg>
        </a>
    @endif

    @include('partials._snowflakes')
    @include('partials._halloween')
    @include('partials._new-year')
</body>

</html>

<x-layout>
    <style>
        @keyframes gallery-scroll-left {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-25%, 0, 0);
            }
        }

        @keyframes gallery-scroll-right {
            0% {
                transform: translate3d(-25%, 0, 0);
            }

            100% {
                transform: translate3d(0, 0, 0);
            }
        }

        .gallery-track-left {
            display: flex;
            width: max-content;
            will-change: transform;
            animation: gallery-scroll-left 100s linear infinite;
        }

        .gallery-track-right {
            display: flex;
            width: max-content;
            will-change: transform;
            animation: gallery-scroll-right 110s linear infinite;
        }

        .gallery-row:hover .gallery-track-left,
        .gallery-row:hover .gallery-track-right {
            animation-play-state: paused;
        }

        /* Subtle WhatsApp-style repeating doodle pattern (homepage only) */
        .home-doodle-bg {
            background-color: #f7f9f8;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180' fill='none'%3E%3Cg stroke='%232C7A2C' stroke-opacity='0.075' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3C!-- Coffee Cup --%3E%3Cpath d='M22 28h18v11a9 9 0 0 1-18 0V28Z'/%3E%3Cpath d='M40 31h3a3 3 0 0 1 0 6h-3'/%3E%3Cpath d='M27 21c0-2 2-3 2-5M33 21c0-2 2-3 2-5'/%3E%3C!-- Gift Box --%3E%3Crect x='118' y='24' width='22' height='18' rx='2'/%3E%3Cpath d='M116 24h26v5h-26zM129 24v18'/%3E%3Cpath d='M129 24c-3-4-7-4-7-1s4 1 7 1c3 0 7 2 7-1s-4-3-7 1Z'/%3E%3C!-- Perfume Bottle --%3E%3Crect x='74' y='80' width='18' height='22' rx='4'/%3E%3Crect x='79' y='73' width='8' height='7' rx='1'/%3E%3Cpath d='M83 70v3'/%3E%3C!-- Shopping Bag --%3E%3Cpath d='M24 128h20l2 18H22l2-18Z'/%3E%3Cpath d='M29 128v-4a5 5 0 0 1 10 0v4'/%3E%3C!-- Star / Sparkle --%3E%3Cpath d='M82 28l2 5 5 2-5 2-2 5-2-5-5-2 5-2 2-5Z'/%3E%3C!-- Leaf / Olive --%3E%3Cpath d='M140 132c8-8 16-6 18 2-8 6-14 4-18-2Z'/%3E%3Cpath d='M140 132l12-2'/%3E%3C!-- Toy Block / Heart --%3E%3Cpath d='M140 84c0-3 4-5 6-2 2-3 6-1 6 2 0 4-6 8-6 8s-6-4-6-8Z'/%3E%3C!-- Cookie / Biscuit --%3E%3Ccircle cx='88' cy='144' r='9'/%3E%3Ccircle cx='85' cy='142' r='1' fill='%232C7A2C' fill-opacity='0.075'/%3E%3Ccircle cx='91' cy='146' r='1' fill='%232C7A2C' fill-opacity='0.075'/%3E%3Ccircle cx='87' cy='148' r='1' fill='%232C7A2C' fill-opacity='0.075'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 180px 180px;
        }

        .dark .home-doodle-bg {
            background-color: #0a0f0d;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180' viewBox='0 0 180 180' fill='none'%3E%3Cg stroke='%234ade80' stroke-opacity='0.055' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 28h18v11a9 9 0 0 1-18 0V28Z'/%3E%3Cpath d='M40 31h3a3 3 0 0 1 0 6h-3'/%3E%3Cpath d='M27 21c0-2 2-3 2-5M33 21c0-2 2-3 2-5'/%3E%3Crect x='118' y='24' width='22' height='18' rx='2'/%3E%3Cpath d='M116 24h26v5h-26zM129 24v18'/%3E%3Cpath d='M129 24c-3-4-7-4-7-1s4 1 7 1c3 0 7 2 7-1s-4-3-7 1Z'/%3E%3Crect x='74' y='80' width='18' height='22' rx='4'/%3E%3Crect x='79' y='73' width='8' height='7' rx='1'/%3E%3Cpath d='M83 70v3'/%3E%3Cpath d='M24 128h20l2 18H22l2-18Z'/%3E%3Cpath d='M29 128v-4a5 5 0 0 1 10 0v4'/%3E%3Cpath d='M82 28l2 5 5 2-5 2-2 5-2-5-5-2 5-2 2-5Z'/%3E%3Cpath d='M140 132c8-8 16-6 18 2-8 6-14 4-18-2Z'/%3E%3Cpath d='M140 132l12-2'/%3E%3Cpath d='M140 84c0-3 4-5 6-2 2-3 6-1 6 2 0 4-6 8-6 8s-6-4-6-8Z'/%3E%3Ccircle cx='88' cy='144' r='9'/%3E%3Ccircle cx='85' cy='142' r='1' fill='%234ade80' fill-opacity='0.055'/%3E%3Ccircle cx='91' cy='146' r='1' fill='%234ade80' fill-opacity='0.055'/%3E%3Ccircle cx='87' cy='148' r='1' fill='%234ade80' fill-opacity='0.055'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>

    <div class="home-doodle-bg transition-colors duration-200">

        @if (($heroBanners ?? collect())->isNotEmpty())
            <!-- 4-Image Rotating Hero Banner Slider -->
            <section class="w-full" x-data="{
                active: 0,
                total: {{ $heroBanners->count() }},
                timer: null,
                start() {
                    this.stop();
                    if (this.total > 1) {
                        this.timer = setInterval(() => this.next(), 6000);
                    }
                },
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                }
            }" x-init="start()" @mouseenter="stop()"
                @mouseleave="start()">
                <div class="group relative w-full overflow-hidden bg-gray-900 aspect-[3/4] sm:aspect-[1920/680]">
                    @foreach ($heroBanners as $banner)
                        @php
                            $v = $banner->updated_at?->timestamp ?? 1;
                            $desktopFile = basename((string) $banner->image_path);
                            $desktopUrl = is_file(public_path('storage/' . $banner->image_path))
                                ? asset('storage/' . $banner->image_path)
                                : (is_file(public_path('images/banners/' . $desktopFile))
                                    ? asset('images/banners/' . $desktopFile)
                                    : asset('storage/' . $banner->image_path));

                            $mobileUrl = null;
                            if (!empty($banner->mobile_image_path)) {
                                $mobileFile = basename((string) $banner->mobile_image_path);
                                if (is_file(public_path('storage/' . $banner->mobile_image_path))) {
                                    $mobileUrl = asset('storage/' . $banner->mobile_image_path);
                                } elseif (is_file(public_path('images/banners/' . $mobileFile))) {
                                    $mobileUrl = asset('images/banners/' . $mobileFile);
                                }
                            }
                            if (!$mobileUrl && preg_match('/^(hero-\d+-[^.]+)\.jpg$/i', $desktopFile, $m)) {
                                $derivedMobile = $m[1] . '-mobile.jpg';
                                if (is_file(public_path('storage/banners/' . $derivedMobile))) {
                                    $mobileUrl = asset('storage/banners/' . $derivedMobile);
                                } elseif (is_file(public_path('images/banners/' . $derivedMobile))) {
                                    $mobileUrl = asset('images/banners/' . $derivedMobile);
                                }
                            }
                        @endphp
                        @if (!empty($banner->link_url))
                            <a href="{{ url($banner->link_url) }}" x-show="active === {{ $loop->index }}"
                                x-transition:enter="transition-opacity ease-out duration-500"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition-opacity ease-in duration-300"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                @if (!$loop->first) x-cloak @endif
                                class="absolute inset-0 block w-full h-full">
                            @else
                                <div x-show="active === {{ $loop->index }}"
                                    x-transition:enter="transition-opacity ease-out duration-500"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition-opacity ease-in duration-300"
                                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                    @if (!$loop->first) x-cloak @endif
                                    class="absolute inset-0 block w-full h-full">
                        @endif
                        @if ($mobileUrl)
                            <!-- Mobile Image (< sm) -->
                            <img src="{{ $mobileUrl }}?v={{ $v }}"
                                alt="{{ $banner->title ?: 'Promotional Banner ' . $banner->slot }}" loading="eager"
                                decoding="sync" @if ($loop->first) fetchpriority="high" @endif
                                class="sm:hidden w-full h-full object-cover" />
                        @else
                            <!-- Mobile Fallback if no mobile image uploaded (< sm) -->
                            <img src="{{ $desktopUrl }}?v={{ $v }}"
                                alt="" aria-hidden="true"
                                class="sm:hidden absolute inset-0 w-full h-full object-cover scale-110 blur-xl opacity-80 pointer-events-none" />
                            <img src="{{ $desktopUrl }}?v={{ $v }}"
                                alt="{{ $banner->title ?: 'Promotional Banner ' . $banner->slot }}" loading="eager"
                                decoding="sync" @if ($loop->first) fetchpriority="high" @endif
                                class="sm:hidden relative z-10 w-full h-full object-contain" />
                        @endif

                        <!-- Tablet & Desktop Image (>= sm) -->
                        <img src="{{ $desktopUrl }}?v={{ $v }}"
                            alt="{{ $banner->title ?: 'Promotional Banner ' . $banner->slot }}" loading="eager"
                            decoding="sync" @if ($loop->first) fetchpriority="high" @endif
                            class="hidden sm:block w-full h-full object-cover" />
                        @if (!empty($banner->title))
                            <div
                                class="absolute inset-x-0 bottom-0 z-20 bg-gradient-to-t from-black/65 via-black/20 to-transparent px-5 sm:px-8 py-5 sm:py-7">
                                <p class="text-white text-sm sm:text-xl font-bold tracking-wide drop-shadow">
                                    {{ $banner->title }}
                                </p>
                            </div>
                        @endif
                        @if (!empty($banner->link_url))
                            </a>
                        @else
                </div>
        @endif
        @endforeach

        @if ($heroBanners->count() > 1)
            <!-- Left Arrow -->
            <button type="button" @click="prev()" aria-label="Previous banner"
                class="opacity-0 group-hover:opacity-100 absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 dark:bg-black/65 hover:bg-white dark:hover:bg-black/90 text-gray-800 dark:text-white shadow backdrop-blur-sm flex items-center justify-center transition-all duration-200 z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>

            <!-- Right Arrow -->
            <button type="button" @click="next()" aria-label="Next banner"
                class="opacity-0 group-hover:opacity-100 absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/85 dark:bg-black/65 hover:bg-white dark:hover:bg-black/90 text-gray-800 dark:text-white shadow backdrop-blur-sm flex items-center justify-center transition-all duration-200 z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            <!-- Dots -->
            <div
                class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 absolute bottom-3 right-4 flex items-center gap-1.5 z-10">
                @foreach ($heroBanners as $banner)
                    <button type="button" @click="active = {{ $loop->index }}"
                        aria-label="Go to slide {{ $loop->iteration }}"
                        :class="active === {{ $loop->index }} ? 'w-6 bg-white' : 'w-2 bg-white/55 hover:bg-white/80'"
                        class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        @endif
    </div>
    </section>
    @endif

    <!-- Animated Photo Collection Showcase -->
    <section class="pt-7 sm:pt-10 pb-2 overflow-hidden">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 mb-6 text-center">

            <h2 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                Explore Our Collection
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1.5">
                Authentic flavors, pantry staples, and everyday essentials from around the world.
            </p>
        </div>

        <div class="relative max-w-[1600px] mx-auto space-y-3 sm:space-y-4">
            <!-- Soft Left & Right Edge Fades -->
            <div
                class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-24 z-10 bg-gradient-to-r from-[#f7f9f8] dark:from-[#0a0f0d] to-transparent">
            </div>
            <div
                class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-24 z-10 bg-gradient-to-l from-[#f7f9f8] dark:from-[#0a0f0d] to-transparent">
            </div>

            <!-- Row 1 (Scrolls Left) -->
            <div class="gallery-row overflow-hidden">
                <div class="gallery-track-left gap-3 sm:gap-4 px-1.5">
                    @foreach (array_merge($galleryRow1, $galleryRow1, $galleryRow1, $galleryRow1) as $photo)
                        <div
                            class="group relative w-40 h-28 sm:w-56 sm:h-36 rounded-2xl overflow-hidden bg-white dark:bg-[#121916] shadow-sm dark:shadow-black/40 ring-1 ring-black/5 dark:ring-white/10 shrink-0">
                            <img src="{{ $photo['src'] }}" alt="{{ $photo['label'] }}" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent">
                            </div>
                            <span
                                class="absolute bottom-2.5 left-3 right-3 text-[11px] sm:text-xs font-semibold text-white truncate drop-shadow-sm">
                                {{ $photo['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Row 2 (Scrolls Right) -->
            <div class="gallery-row overflow-hidden">
                <div class="gallery-track-right gap-3 sm:gap-4 px-1.5">
                    @foreach (array_merge($galleryRow2, $galleryRow2, $galleryRow2, $galleryRow2) as $photo)
                        <div
                            class="group relative w-40 h-28 sm:w-56 sm:h-36 rounded-2xl overflow-hidden bg-white dark:bg-[#121916] shadow-sm dark:shadow-black/40 ring-1 ring-black/5 dark:ring-white/10 shrink-0">
                            <img src="{{ $photo['src'] }}" alt="{{ $photo['label'] }}" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent">
                            </div>
                            <span
                                class="absolute bottom-2.5 left-3 right-3 text-[11px] sm:text-xs font-semibold text-white truncate drop-shadow-sm">
                                {{ $photo['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-14">
        <!-- Featured Products (2 Rows: 4 Italy + 4 UK) -->
        <div>
            <div
                class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-gray-200/80 dark:border-white/10 pb-4 mb-6">
                <div>
                    <div class="inline-flex items-center gap-2 mb-1">
                        <span class="w-5 h-0.5 rounded-full bg-[#2C7A2C] dark:bg-emerald-400"></span>
                        <span
                            class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#2C7A2C] dark:text-emerald-400">
                            Curated Selection
                        </span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                        Featured Foods
                    </h1>
                    <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        Handpicked Italian &amp; British fine foods and everyday essentials.
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                    class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors shrink-0">
                    <span>Shop All Foods</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                @forelse ($products as $product)
                    @include('products.product-card', ['product' => $product])
                @empty
                    <div
                        class="col-span-full bg-white dark:bg-[#121916] rounded-2xl border border-gray-200 dark:border-white/10 p-10 text-center text-sm text-gray-500 dark:text-gray-400">
                        No foods available right now.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Perfumes Rows (2 Rows = 4 Women + 4 Men Perfumes) -->
        @if (($perfumes ?? collect())->isNotEmpty())
            <div>
                <div
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-gray-200/80 dark:border-white/10 pb-4 mb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-1">
                            <span class="w-5 h-0.5 rounded-full bg-[#C8102E] dark:bg-rose-400"></span>
                            <span
                                class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#C8102E] dark:text-rose-400">
                                Signature Scents
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                            Perfumes &amp; Fragrances
                        </h2>
                    </div>
                    <a href="{{ route('perfumes.index') }}"
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors shrink-0">
                        <span>View All Perfumes</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach ($perfumes as $perfume)
                        @include('products.product-card', [
                            'product' => $perfume,
                            'showRoute' => 'perfumes.show',
                        ])
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Toys Row (1 Row = 4 Toys) -->
        @if (($toys ?? collect())->isNotEmpty())
            <div>
                <div
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-gray-200/80 dark:border-white/10 pb-4 mb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-1">
                            <span class="w-5 h-0.5 rounded-full bg-sky-600 dark:bg-sky-400"></span>
                            <span
                                class="text-[11px] font-bold uppercase tracking-[0.16em] text-sky-600 dark:text-sky-400">
                                Play &amp; Learn
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                            Toys &amp; Games
                        </h2>
                    </div>
                    <a href="{{ route('toys.index') }}"
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-sky-600 dark:hover:border-sky-400 hover:text-sky-600 dark:hover:text-sky-400 transition-colors shrink-0">
                        <span>View All Toys</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach ($toys as $toy)
                        @include('products.product-card', ['product' => $toy, 'showRoute' => 'toys.show'])
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Cosmetics Row (2 Rows = 8 Cosmetics: 4 L'Oréal Shampoos + 4 Dove Products) -->
        @if (($cosmetics ?? collect())->isNotEmpty())
            <div>
                <div
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-gray-200/80 dark:border-white/10 pb-4 mb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-1">
                            <span class="w-5 h-0.5 rounded-full bg-rose-600 dark:bg-rose-400"></span>
                            <span
                                class="text-[11px] font-bold uppercase tracking-[0.16em] text-rose-600 dark:text-rose-400">
                                Beauty &amp; Care
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                            Cosmetics
                        </h2>
                    </div>
                    <a href="{{ route('cosmetics.index') }}"
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-rose-600 dark:hover:border-rose-400 hover:text-rose-600 dark:hover:text-rose-400 transition-colors shrink-0">
                        <span>View All Cosmetics</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach ($cosmetics as $cosmetic)
                        @include('products.product-card', [
                            'product' => $cosmetic,
                            'showRoute' => 'cosmetics.show',
                        ])
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Custom Storefront Categories (e.g. Household Cleaning) -->
        @foreach ($customSections ?? collect() as $customSection)
            <div>
                <div
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 border-b border-gray-200/80 dark:border-white/10 pb-4 mb-6">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-1">
                            <span class="w-5 h-0.5 rounded-full bg-emerald-600 dark:bg-emerald-400"></span>
                            <span
                                class="text-[11px] font-bold uppercase tracking-[0.16em] text-emerald-700 dark:text-emerald-400">
                                Home &amp; Essentials
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                            {{ $customSection->name }}
                        </h2>
                    </div>
                    <a href="{{ route('custom-sections.index', $customSection->slug) }}"
                        class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-emerald-600 dark:hover:border-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors shrink-0">
                        <span>View All {{ $customSection->name }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach ($customSection->products as $customItem)
                        @include('products.product-card', [
                            'product' => $customItem,
                            'showRoute' => 'custom-sections.show',
                            'sectionSlug' => $customSection->slug,
                        ])
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
    </div>
</x-layout>

<x-layout>
    <section class="max-w-[1440px] mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Desktop Category Filter -->
            @include('partials._category-filter', ['categories' => $categories ?? collect()])

            <!-- Right Column: Our Products Header + Product Cards Directly Below -->
            <div class="lg:col-span-9 xl:col-span-10">
                <!-- Clean Header -->
                <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 60)" x-show="show" x-cloak
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-gray-200 dark:border-white/10 pb-4 mb-5">
                    <div>
                        <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                            Our Foods
                        </h1>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Authentic Italian &amp; British fine foods, body care, and essentials.
                        </p>
                    </div>

                    <!-- Origin Filter -->
                    <div class="flex flex-wrap items-center gap-2 text-xs font-medium shrink-0">
                        <a href="{{ request()->fullUrlWithQuery(['origin' => null, 'page' => null]) }}"
                            class="px-3.5 py-1.5 rounded-full border transition-colors {{ !request('origin') ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25 hover:text-gray-900 dark:hover:text-white' }}"
                            @if (!request('origin')) style="background:#2C7A2C;" @endif>
                            All
                        </a>
                        @foreach ($origins ?? [] as $origin)
                            <a href="{{ request()->fullUrlWithQuery(['origin' => $origin, 'page' => null]) }}"
                                class="px-3.5 py-1.5 rounded-full border transition-colors {{ request('origin') === $origin ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25 hover:text-gray-900 dark:hover:text-white' }}"
                                @if (request('origin') === $origin) style="background:#2C7A2C;" @endif>
                                {{ $origin }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Category Pills (< lg) -->
                @include('partials._category-filter', ['categories' => $categories ?? collect(), 'variant' => 'mobile'])

                <!-- Product Cards Directly Below "Our Products" -->
                @php
                    $hasProducts = isset($products) && $products->isNotEmpty();
                    $hasPerfumes = isset($matchingPerfumes) && $matchingPerfumes->isNotEmpty();
                    $hasToys = isset($matchingToys) && $matchingToys->isNotEmpty();
                    $hasCosmetics = isset($matchingCosmetics) && $matchingCosmetics->isNotEmpty();
                @endphp

                @if ($hasProducts)
                    @if (filled(request('s')) && ($hasPerfumes || $hasToys || $hasCosmetics))
                        <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                            Foods ({{ $products->total() }})
                        </h2>
                    @endif

                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                        @foreach ($products as $product)
                            @include('products.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($products instanceof \Illuminate\Pagination\AbstractPaginator && $products->total() > 0)
                        <div class="mt-8">
                            {{ $products->links('vendor.pagination.theme') }}
                        </div>
                    @endif
                @endif

                @if ($hasPerfumes)
                    <div class="{{ $hasProducts ? 'mt-10 pt-8 border-t border-gray-200 dark:border-white/10' : '' }}">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                            Perfumes ({{ $matchingPerfumes->count() }})
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                            @foreach ($matchingPerfumes as $perfume)
                                @include('products.product-card', ['product' => $perfume, 'showRoute' => 'perfumes.show'])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($hasToys)
                    <div class="{{ ($hasProducts || $hasPerfumes) ? 'mt-10 pt-8 border-t border-gray-200 dark:border-white/10' : '' }}">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                            Toys ({{ $matchingToys->count() }})
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                            @foreach ($matchingToys as $toy)
                                @include('products.product-card', ['product' => $toy, 'showRoute' => 'toys.show'])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($hasCosmetics)
                    <div class="{{ ($hasProducts || $hasPerfumes || $hasToys) ? 'mt-10 pt-8 border-t border-gray-200 dark:border-white/10' : '' }}">
                        <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                            Cosmetics ({{ $matchingCosmetics->count() }})
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                            @foreach ($matchingCosmetics as $cosmetic)
                                @include('products.product-card', ['product' => $cosmetic, 'showRoute' => 'cosmetics.show'])
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (!$hasProducts && !$hasPerfumes && !$hasToys && !$hasCosmetics)
                    <div
                        class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-200 dark:border-white/10 p-10 text-center text-sm text-gray-500 dark:text-gray-400">
                        {{ filled(request('s')) ? 'No foods, perfumes, toys, or cosmetics found.' : 'No foods found.' }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout>

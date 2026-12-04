<x-layout>
    <section class="max-w-[1440px] mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Desktop Category Filter -->
            @include('partials._category-filter', ['categories' => $categories ?? collect()])

            <!-- Right Column: Our Toys Header + Cards -->
            <div class="lg:col-span-9 xl:col-span-10">
                <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 60)" x-show="show" x-cloak
                    x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 -translate-y-4"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-gray-200 dark:border-white/10 pb-4 mb-5">
                    <div>
                        <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                            Our Toys
                        </h1>
                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Imported building blocks, educational toys, board games, and plush favourites.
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

                <!-- Toy Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                    @forelse ($toys ?? [] as $toy)
                        @include('products.product-card', ['product' => $toy, 'showRoute' => 'toys.show'])
                    @empty
                        <div
                            class="col-span-full bg-white dark:bg-[#121916] rounded-2xl border border-gray-200 dark:border-white/10 p-10 text-center text-sm text-gray-500 dark:text-gray-400">
                            No toys found.
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if (isset($toys) && $toys instanceof \Illuminate\Pagination\AbstractPaginator && $toys->total() > 0)
                    <div class="mt-8">
                        {{ $toys->links('vendor.pagination.theme') }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout>

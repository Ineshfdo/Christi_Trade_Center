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

                    @include('partials._category-search', ['label' => 'Foods'])
                </div>

                <!-- Mobile Category Pills (< lg) -->
                @include('partials._category-filter', ['categories' => $categories ?? collect(), 'variant' => 'mobile'])

                <!-- Product Cards Directly Below "Our Products" -->
                <div id="category-results">
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4">
                        @forelse ($products ?? [] as $product)
                            @include('products.product-card', ['product' => $product])
                        @empty
                            <div
                                class="col-span-full bg-white dark:bg-[#121916] rounded-2xl border border-gray-200 dark:border-white/10 p-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                No foods found.
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if (isset($products) && $products instanceof \Illuminate\Pagination\AbstractPaginator && $products->total() > 0)
                        <div class="mt-8">
                            {{ $products->links('vendor.pagination.theme') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layout>

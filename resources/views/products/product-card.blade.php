<article x-data="{ shown: false, hover: false }" x-init="setTimeout(() => shown = true, {{ 100 + ($loop->index ?? 0) * 90 }})" x-show="shown" x-cloak
    x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-8 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100" @mouseenter="hover = true" @mouseleave="hover = false"
    class="group relative bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/90 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 hover:shadow-lg dark:hover:shadow-black/50 dark:hover:border-emerald-500/30 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden flex flex-col h-full">

    @php
        $targetRoute = $showRoute ?? 'products.show';
        $routeParams = isset($sectionSlug) && $sectionSlug ? [$sectionSlug, $product] : $product;
        $cardHref = Route::has($targetRoute) ? route($targetRoute, $routeParams) : '#';
        $addCartUrl = match ($targetRoute) {
            'perfumes.show' => route('cart.add-item', ['type' => 'perfume', 'id' => $product->id]),
            'toys.show' => route('cart.add-item', ['type' => 'toy', 'id' => $product->id]),
            'cosmetics.show' => route('cart.add-item', ['type' => 'cosmetic', 'id' => $product->id]),
            'custom-sections.show' => route('cart.add-item', ['type' => 'custom', 'id' => $product->id]),
            default => route('cart.add', $product),
        };
    @endphp

    <!-- Product Image -->
    <a href="{{ $cardHref }}" class="relative block bg-white dark:bg-[#f2f4f3] border-b border-gray-100 dark:border-white/10 aspect-[4/3] overflow-hidden">
        <img src="{{ asset('storage/' . $product->image_1) }}" alt="{{ $product->name }}" loading="lazy"
            class="w-full h-full object-contain p-2 dark:brightness-[0.96] group-hover:scale-105 transition-all duration-500"
            @if ($product->image_2) :class="hover ? 'opacity-0' : 'opacity-100'" @endif
            onerror="this.style.display='none'; this.parentElement.querySelector('[data-fallback]')?.classList.remove('hidden');" />

        @if ($product->image_2)
            <img src="{{ asset('storage/' . $product->image_2) }}" alt="{{ $product->name }}" loading="lazy"
                class="absolute inset-0 w-full h-full object-contain p-2 dark:brightness-[0.96] group-hover:scale-105 transition-all duration-500"
                :class="hover ? 'opacity-100' : 'opacity-0'" onerror="this.style.display='none';" />
        @endif

        <!-- Fallback Placeholder -->
        <div data-fallback
            class="hidden w-full h-full [&:not(.hidden)]:flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-[#19221e] p-4 text-center">
            <svg class="w-10 h-10 mb-1.5 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>
            <span class="text-[11px] font-medium text-gray-400 dark:text-gray-500">{{ $product->brand ?? $product->category }}</span>
        </div>

        <!-- Discount & Stock Badges -->
        @if (!empty($product->discount_label))
            <span
                class="absolute top-2.5 left-2.5 z-20 text-[10px] font-bold px-2 py-0.5 rounded-full text-white bg-rose-600 shadow-sm tracking-wide">
                {{ $product->discount_label }}
            </span>
        @endif

        @if ($product->quantity <= 0)
            <span
                class="absolute top-2.5 right-2.5 z-20 text-[10px] font-semibold px-2 py-0.5 rounded-full text-white bg-red-600 shadow-sm">
                Out of Stock
            </span>
        @endif
    </a>

    <!-- Card Body -->
    <div class="p-3 sm:p-3.5 flex flex-col flex-1">
        <div class="flex items-center justify-between gap-2 mb-1">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-400 truncate">
                {{ $product->category }}
            </span>
            @if ($product->size_weight)
                <span class="text-[10px] font-medium text-gray-500 dark:text-gray-300 bg-gray-100 dark:bg-white/[0.08] px-1.5 py-0.5 rounded shrink-0">
                    {{ $product->size_weight }}
                </span>
            @endif
        </div>

        <a href="{{ $cardHref }}"
            class="block text-xs sm:text-sm font-semibold text-gray-900 dark:text-gray-100 group-hover:text-green-800 dark:group-hover:text-emerald-400 transition-colors leading-snug line-clamp-2 min-h-[2.4rem] mb-3">
            {{ $product->name }}
        </a>

        <!-- Price & Stock & Quick Add -->
        <div class="mt-auto pt-2.5 border-t border-gray-100 dark:border-white/[0.07]">
            <div class="flex items-center justify-between gap-2">
                <div>
                    @if (!empty($product->original_price) && (float) $product->original_price > (float) $product->selling_price)
                        <span class="block text-[11px] font-medium text-gray-400 dark:text-gray-500 line-through leading-tight">
                            Rs. {{ number_format($product->original_price, 2) }}
                        </span>
                    @endif
                    <span class="block text-sm sm:text-base font-bold tracking-tight text-[#2C7A2C] dark:text-emerald-400">
                        Rs. {{ number_format($product->selling_price, 2) }}
                    </span>
                    @if ($product->quantity > 0)
                        <span class="block text-[10px] font-medium text-emerald-700 dark:text-emerald-400">In Stock</span>
                    @else
                        <span class="block text-[10px] font-medium text-red-600 dark:text-rose-400">Out of Stock</span>
                    @endif
                </div>

                @if ($product->quantity > 0)
                    <button type="button" x-data="{ adding: false }" :disabled="adding"
                        @click.prevent="
                            adding = true;
                            fetch('{{ $addCartUrl }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ quantity: 1 })
                            })
                            .then(async res => ({ ok: res.ok, data: await res.json() }))
                            .then(({ ok, data }) => {
                                if (!ok) {
                                    window.dispatchEvent(new CustomEvent('notify', { detail: { type: 'error', message: data.message || 'Unable to add item.' } }));
                                    return;
                                }
                                window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                                window.dispatchEvent(new CustomEvent('notify', { detail: { item: data.item } }));
                            })
                            .finally(() => adding = false);
                        "
                        aria-label="Add 1 {{ $product->name }} to cart"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold text-white shadow-xs hover:brightness-95 active:scale-95 transition-all shrink-0 disabled:opacity-60"
                        style="background:#2C7A2C;">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span x-text="adding ? '...' : ' Add'"></span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</article>

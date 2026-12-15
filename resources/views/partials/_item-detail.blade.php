@php
    $images = collect([$item->image_1, $item->image_2, $item->image_3, $item->image_4])
        ->filter()
        ->map(fn ($img) => asset('storage/' . $img))
        ->values();
@endphp

<section class="max-w-7xl mx-auto px-4 py-6 sm:py-8">
    <!-- Back Link & Breadcrumb (Responsive Desktop & Mobile) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 mb-5">
        <a href="{{ $indexUrl }}"
            class="self-start inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white dark:bg-[#121916] border border-gray-200/90 dark:border-white/10 shadow-sm text-xs font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-[#19221e] hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">
            <svg class="w-3.5 h-3.5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
            <span>Back to {{ $sectionName }}</span>
        </a>

        <nav aria-label="Breadcrumb"
            class="flex items-center gap-1.5 text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 overflow-x-auto whitespace-nowrap pb-1 sm:pb-0">
            <a href="/" class="hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">Home</a>
            <span class="text-gray-300 dark:text-gray-600">/</span>
            <a href="{{ $indexUrl }}" class="hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">{{ $sectionName }}</a>
            <span class="text-gray-300 dark:text-gray-600">/</span>
            <a href="{{ $indexUrl }}?category={{ urlencode($item->category) }}"
                class="hover:text-gray-900 dark:hover:text-white transition-colors shrink-0">{{ $item->category }}</a>
            <span class="text-gray-300 dark:text-gray-600">/</span>
            <span class="text-gray-800 dark:text-gray-200 font-medium truncate max-w-[180px] sm:max-w-[260px]">{{ $item->name }}</span>
        </nav>
    </div>

    <!-- Product Main Card -->
    <div x-data="{
            images: {{ $images->toJson() }},
            activeIndex: 0,
            qty: 1,
            unitPrice: {{ (float) $item->selling_price }},
            maxQty: {{ max(1, (int) $item->quantity) }},
            loading: false,
            added: false,
            show: false,
            async addToCart() {
                if (this.loading || {{ $item->quantity <= 0 ? 'true' : 'false' }}) return;
                this.loading = true;
                try {
                    const res = await fetch('{{ $cartAddUrl }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify({ quantity: this.qty })
                    });
                    const data = await res.json();
                    if (res.ok) {
                        this.added = true;
                        window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                        window.dispatchEvent(new CustomEvent('notify', { detail: { ...data, type: 'success' } }));
                        setTimeout(() => this.added = false, 2000);
                    } else {
                        window.dispatchEvent(new CustomEvent('notify', { detail: { message: data.message || 'Cannot add more than available stock.', type: 'error' } }));
                    }
                } finally {
                    this.loading = false;
                }
            },
            get activeImage() { return this.images[this.activeIndex] || ''; },
            prevImage() { this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; },
            nextImage() { this.activeIndex = (this.activeIndex + 1) % this.images.length; },
            formatPrice(val) { return 'Rs. ' + Number(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
        }"
        x-init="setTimeout(() => show = true, 60)" x-show="show" x-cloak
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="bg-white dark:bg-[#121916] rounded-3xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 overflow-hidden p-5 sm:p-7 lg:p-9">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10 items-stretch">

            <!-- Left: Product Image Gallery -->
            <div class="lg:col-span-5 flex flex-col">
                <div
                    class="group relative aspect-square max-h-[450px] w-full rounded-2xl bg-white ring-1 ring-black/5 dark:ring-white/10 overflow-hidden mb-3">
                    @foreach ($images as $idx => $url)
                        <img src="{{ $url }}" alt="{{ $item->name }}"
                            x-show="activeIndex === {{ $idx }}"
                            x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-105"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute inset-0 w-full h-full object-contain p-3 group-hover:scale-105 transition-transform duration-500"
                            onerror="this.style.display='none'; if ({{ $idx }} === 0) this.parentElement.querySelector('[data-fallback]')?.classList.remove('hidden');" />
                    @endforeach
                    <div data-fallback
                        class="hidden w-full h-full [&:not(.hidden)]:flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-[#19221e] p-6 text-center">
                        <svg class="w-14 h-14 mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span class="text-xs font-medium text-gray-400 dark:text-gray-500">{{ $item->brand ?? $item->category }}</span>
                    </div>

                    <!-- Gallery Prev/Next Arrows (when >1 image) -->
                    <template x-if="images.length > 1">
                        <div>
                            <button type="button" @click="prevImage()" aria-label="Previous image"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 dark:bg-black/65 hover:bg-white dark:hover:bg-black/90 text-gray-800 dark:text-white shadow backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                &lsaquo;
                            </button>
                            <button type="button" @click="nextImage()" aria-label="Next image"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/90 dark:bg-black/65 hover:bg-white dark:hover:bg-black/90 text-gray-800 dark:text-white shadow backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                &rsaquo;
                            </button>
                        </div>
                    </template>
                </div>

                @if ($images->count() > 1)
                    <div class="grid grid-cols-4 gap-2.5">
                        @foreach ($images as $idx => $url)
                            <button type="button" @click="activeIndex = {{ $idx }}"
                                class="aspect-square rounded-xl overflow-hidden border-2 transition-all bg-white"
                                :class="activeIndex === {{ $idx }} ? 'border-[#2C7A2C] dark:border-emerald-400 ring-2 ring-green-200 dark:ring-emerald-500/30 scale-[0.98]' : 'border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25 opacity-80 hover:opacity-100'">
                                <img src="{{ $url }}" alt="{{ $item->name }}" class="w-full h-full object-contain p-1" />
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Product Details -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <!-- Category -->
                    <div class="mb-2.5">
                        <a href="{{ $indexUrl }}?category={{ urlencode($item->category) }}"
                            class="inline-block text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-green-50 dark:bg-emerald-500/15 hover:bg-green-100 dark:hover:bg-emerald-500/25 text-[#2C7A2C] dark:text-emerald-400 border border-transparent dark:border-emerald-500/25 transition-colors">
                            {{ $item->category }}
                        </a>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                        {{ $item->name }}
                    </h1>

                    <!-- Price, Live Total & Stock -->
                    <div class="flex flex-wrap items-center gap-3.5 pb-4 mb-5 border-b border-gray-100 dark:border-white/10">
                        <div class="flex flex-wrap items-baseline gap-2.5">
                            <span class="text-2xl sm:text-3xl font-bold tracking-tight text-[#2C7A2C] dark:text-emerald-400">
                                Rs. {{ number_format($item->selling_price, 2) }}
                            </span>
                            @if (!empty($item->original_price) && (float) $item->original_price > (float) $item->selling_price)
                                <span class="text-base sm:text-lg font-medium text-gray-400 dark:text-gray-500 line-through">
                                    Rs. {{ number_format($item->original_price, 2) }}
                                </span>
                            @endif
                            @if (!empty($item->discount_label))
                                <span class="inline-flex items-center text-xs font-bold px-2.5 py-0.5 rounded-full bg-rose-600 text-white shadow-xs">
                                    {{ $item->discount_label }}
                                </span>
                            @endif
                        </div>

                        @if ($item->quantity > 0)
                            <span
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                In Stock ({{ $item->quantity }} available)
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-red-50 dark:bg-rose-500/15 text-red-700 dark:text-rose-300 border border-red-200 dark:border-rose-500/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                Out of Stock
                            </span>
                        @endif

                        <span x-show="qty > 1" x-cloak
                            class="text-xs font-semibold text-gray-500 dark:text-gray-400 sm:ml-auto">
                            Subtotal: <span class="text-gray-900 dark:text-white font-bold" x-text="formatPrice(unitPrice * qty)"></span>
                        </span>
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <h2 class="text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-1.5">Description</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $item->description ?: 'Imported quality product available at Christi Trade Center, Bandkada Junction, Katuneriya, Wennappuwa.' }}
                        </p>
                    </div>

                    <!-- Specifications Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mb-6">
                        <div class="bg-gray-50/80 dark:bg-[#19221e] rounded-xl px-3.5 py-2.5 border border-gray-100 dark:border-white/[0.08]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Brand</span>
                            <span class="block text-xs font-semibold text-gray-800 dark:text-gray-100 truncate mt-0.5">{{ $item->brand ?: '—' }}</span>
                        </div>
                        <div class="bg-gray-50/80 dark:bg-[#19221e] rounded-xl px-3.5 py-2.5 border border-gray-100 dark:border-white/[0.08]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $sizeLabel ?? 'Pack Size' }}</span>
                            <span class="block text-xs font-semibold text-gray-800 dark:text-gray-100 truncate mt-0.5">{{ $item->size_weight ?: '—' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom: Actions + Store Assurance -->
                <div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-5">
                        @if ($item->quantity > 0)
                            <!-- Quantity Selector -->
                            <div
                                class="inline-flex items-center justify-between sm:justify-start border border-gray-200 dark:border-white/15 rounded-xl bg-gray-50 dark:bg-[#19221e] px-1.5 py-1 shrink-0">
                                <button type="button" aria-label="Decrease quantity"
                                    @click="if (qty > 1) qty--"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-white/10 hover:text-gray-900 dark:hover:text-white font-bold transition-colors">
                                    &minus;
                                </button>
                                <span x-text="qty" class="w-10 text-center text-sm font-bold text-gray-900 dark:text-white"></span>
                                <button type="button" aria-label="Increase quantity"
                                    @click="if (qty < maxQty) qty++"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-white/10 hover:text-gray-900 dark:hover:text-white font-bold transition-colors">
                                    &plus;
                                </button>
                            </div>

                            <!-- Primary Add to Cart Button -->
                            <button type="button"
                                @click="addToCart()"
                                :disabled="loading"
                                :class="added ? 'scale-[1.02] ring-2 ring-green-300 dark:ring-emerald-400/50' : ''"
                                class="flex-1 inline-flex items-center justify-center gap-2 text-white text-sm font-semibold py-3 px-6 rounded-xl shadow-sm transition-all duration-200 hover:brightness-95 active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed"
                                style="background:#2C7A2C;">
                                <svg x-show="!added && !loading" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                <svg x-show="added" x-cloak class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span x-text="loading ? 'Adding...' : (added ? 'Added to Cart!' : 'Add to Cart')"></span>
                            </button>

                            <!-- Compact WhatsApp Order Button -->
                            <a :href="'https://wa.me/94742583875?text=' + encodeURIComponent('Hi, I would like to order: {{ addslashes($item->name) }} - Qty: ' + qty)"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl border border-green-200 dark:border-emerald-500/30 bg-green-50 dark:bg-emerald-500/15 text-xs font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:bg-green-100 dark:hover:bg-emerald-500/25 transition-colors shrink-0">
                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.094 1.328 2.391 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z" />
                                </svg>
                                <span>Order on WhatsApp</span>
                            </a>
                        @else
                            <!-- Disabled Out of Stock Button -->
                            <button type="button" disabled
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-gray-200 dark:bg-white/10 text-gray-500 dark:text-gray-400 text-sm font-semibold py-3 px-6 rounded-xl cursor-not-allowed">
                                <span>Out of Stock — Cannot Add to Cart</span>
                            </button>
                        @endif
                    </div>

                    <!-- Store Assurance Strip -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-gray-100 dark:border-white/10 text-xs text-gray-600 dark:text-gray-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-gray-100">100% Authentic</div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">Direct Italy &amp; UK imports</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-gray-100">Store Pickup</div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">Katuneriya, Wennappuwa</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-gray-100">Quick Support</div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">Mon–Sat 9am – 9:30pm</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Items -->
    @if (isset($relatedItems) && $relatedItems->isNotEmpty())
        <div class="mt-10">
            <h2 class="font-brand text-xl sm:text-2xl text-gray-900 dark:text-white tracking-wide mb-4">
                Related {{ $sectionName }}
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach ($relatedItems as $rel)
                    @include('products.product-card', ['product' => $rel, 'showRoute' => $showRoute, 'sectionSlug' => $sectionSlug ?? null])
                @endforeach
            </div>
        </div>
    @endif
</section>

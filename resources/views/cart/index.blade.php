<x-layout>
    <section class="max-w-7xl mx-auto px-4 py-6 sm:py-8">
        <!-- Header -->
        <div
            class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-gray-200 dark:border-white/10 pb-4 mb-6">
            <div>
                <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                    Your Cart
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Review your selected Items
                </p>
            </div>


        </div>

        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                x-transition:leave="transition ease-in duration-300" x-transition:leave-end="opacity-0"
                class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-300 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (empty($cart) && empty($giftBoxes))
            <!-- Empty State -->
            <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 60)" x-show="show" x-cloak
                x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="bg-white dark:bg-[#121916] rounded-3xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-10 sm:p-14 text-center">
                <div
                    class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-green-50 dark:bg-emerald-500/15 border border-green-100 dark:border-emerald-500/25 flex items-center justify-center text-[#2C7A2C] dark:text-emerald-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Your shopping cart is empty</h2>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mb-6">
                    Explore our Italian, British, Australian, Korean, and Sri Lankan foods.
                </p>
                <a href="/products"
                    class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-white text-xs sm:text-sm font-semibold shadow-sm hover:brightness-95 transition-all"
                    style="background:#2C7A2C;">
                    Browse Foods
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left: Cart Items -->
                <div class="lg:col-span-8 space-y-3">
                    @foreach ($giftBoxes ?? [] as $box)
                        <div x-data="{ showItems: false }"
                            class="bg-white dark:bg-[#121916] rounded-2xl border-2 border-[#2C7A2C]/25 dark:border-emerald-500/35 shadow-sm dark:shadow-black/30 p-4 sm:p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div
                                        class="w-16 h-16 rounded-2xl overflow-hidden bg-green-50 dark:bg-emerald-950/60 border border-green-200 dark:border-emerald-500/30 shrink-0">
                                        <img src="{{ asset($box['packaging'] === 'box' ? 'images/gift-box.svg' : 'images/gift-bag.jpg') }}"
                                            alt="{{ $box['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag' }}"
                                            class="w-full h-full object-cover" />
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3
                                                class="text-sm sm:text-base font-bold text-gray-900 dark:text-white capitalize">
                                                Custom {{ $box['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag' }}
                                            </h3>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-300 border border-green-200 dark:border-emerald-500/30 capitalize">
                                                {{ $box['size'] }} &middot; Rs.
                                                {{ number_format($box['packaging_price'], 2) }}
                                            </span>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $box['decorated'] ? 'bg-amber-50 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30' : 'bg-gray-100 dark:bg-white/[0.08] text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-white/10' }}">
                                                {{ $box['decorated'] ? 'Decorated · Rs. ' . number_format($box['decoration_price'], 2) : 'No Decoration' }}
                                            </span>
                                        </div>

                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            Includes <span
                                                class="font-semibold text-gray-800 dark:text-gray-200">{{ $box['items_count'] }}</span>
                                            {{ \Illuminate\Support\Str::plural('item', $box['items_count']) }}
                                            (Items: Rs. {{ number_format($box['items_total'], 2) }})
                                        </p>

                                        @if (!empty($box['packaging_description']))
                                            <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">
                                                <span
                                                    class="font-semibold text-gray-700 dark:text-gray-200 capitalize">{{ $box['packaging'] }}
                                                    Note:</span>
                                                {{ $box['packaging_description'] }}
                                            </p>
                                        @endif

                                        @if (!empty($box['decoration_description']))
                                            <p class="text-xs text-gray-600 dark:text-gray-300 mt-0.5">
                                                <span
                                                    class="font-semibold text-gray-700 dark:text-gray-200">Decoration:</span>
                                                {{ $box['decoration_description'] }}
                                            </p>
                                        @endif

                                        @if (!empty($box['gift_note']))
                                            <p class="text-xs text-gray-600 dark:text-gray-300 italic mt-1">
                                                &ldquo;{{ $box['gift_note'] }}&rdquo;
                                            </p>
                                        @endif

                                        <button type="button" @click="showItems = !showItems"
                                            class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">
                                            <span
                                                x-text="showItems ? 'Hide included items' : 'View included items'"></span>
                                        </button>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center justify-between sm:justify-end gap-4 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100 dark:border-white/10 shrink-0">
                                    <div class="text-right">
                                        <div
                                            class="text-sm sm:text-base font-bold text-[#2C7A2C] dark:text-emerald-400">
                                            Rs. {{ number_format($box['total_price'], 2) }}
                                        </div>
                                        <div class="text-[11px] text-gray-400 dark:text-gray-500">Bundle Total</div>
                                    </div>

                                    <form action="{{ route('cart.remove-gift-box', $box['uid']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Remove gift box"
                                            class="p-1.5 rounded-lg text-gray-400 dark:text-gray-500 hover:text-red-600 dark:hover:text-rose-400 hover:bg-red-50 dark:hover:bg-rose-500/15 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Included Items Drawer -->
                            <div x-show="showItems" x-cloak
                                class="mt-3 pt-3 border-t border-gray-100 dark:border-white/10 space-y-2">
                                @foreach ($box['items'] as $bItem)
                                    <div
                                        class="flex items-center justify-between gap-3 text-xs text-gray-600 dark:text-gray-300">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <img src="{{ asset('storage/' . $bItem['image']) }}"
                                                alt="{{ $bItem['name'] }}"
                                                class="w-8 h-8 rounded-lg object-cover bg-gray-100 dark:bg-[#f2f4f3] shrink-0" />
                                            <span
                                                class="truncate font-medium text-gray-800 dark:text-gray-200">{{ $bItem['name'] }}</span>
                                            <span class="text-gray-400 dark:text-gray-500 shrink-0">&times;
                                                {{ $bItem['quantity'] }}</span>
                                        </div>
                                        <span class="font-semibold text-gray-800 dark:text-gray-100 shrink-0">
                                            Rs. {{ number_format($bItem['price'] * $bItem['quantity'], 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    @foreach ($cart as $cartKey => $item)
                        @php
                            $itemShowRoute = match ($item['type'] ?? 'product') {
                                'perfume' => 'perfumes.show',
                                'toy' => 'toys.show',
                                'cosmetic' => 'cosmetics.show',
                                default => 'products.show',
                            };
                            $itemHref = route($itemShowRoute, $item['id']);
                        @endphp
                        <div x-data="{ show: false }" x-init="setTimeout(() => show = true, {{ $loop->index * 60 }})" x-show="show" x-cloak
                            x-transition:enter="transition ease-out duration-400"
                            x-transition:enter-start="opacity-0 translate-y-3"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center gap-4">

                            <!-- Thumbnail -->
                            <a href="{{ $itemHref }}"
                                class="w-20 h-20 rounded-xl bg-gray-100 dark:bg-[#f2f4f3] overflow-hidden shrink-0 border border-gray-100 dark:border-white/10">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                    class="w-full h-full object-cover" />
                            </a>

                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <a href="{{ $itemHref }}"
                                    class="block text-sm font-semibold text-gray-900 dark:text-white hover:underline truncate">
                                    {{ $item['name'] }}
                                </a>
                                <div
                                    class="flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    @if (!empty($item['brand']))
                                        <span>{{ $item['brand'] }}</span>
                                    @endif
                                    @if (!empty($item['size_weight']))
                                        <span>&middot; {{ $item['size_weight'] }}</span>
                                    @endif
                                </div>
                                <div class="text-xs font-bold mt-1 text-[#2C7A2C] dark:text-emerald-400">
                                    Rs. {{ number_format($item['price'], 2) }} each
                                </div>
                            </div>

                            <!-- Quantity + Line Total + Remove -->
                            <div
                                class="flex items-center justify-between sm:justify-end gap-4 pt-2 sm:pt-0 border-t sm:border-t-0 border-gray-100 dark:border-white/10">
                                <form action="{{ route('cart.update', $cartKey) }}" method="POST"
                                    class="inline-flex items-center border border-gray-200 dark:border-white/15 rounded-xl bg-gray-50 dark:bg-[#19221e] px-1 py-0.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}"
                                        aria-label="Decrease quantity"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-white/10 hover:text-gray-900 dark:hover:text-white font-bold transition-colors">
                                        &minus;
                                    </button>
                                    <span class="w-8 text-center text-xs font-bold text-gray-900 dark:text-white">
                                        {{ $item['quantity'] }}
                                    </span>
                                    <button type="submit" name="quantity"
                                        value="{{ min($item['quantity'] + 1, $item['max_quantity']) }}"
                                        aria-label="Increase quantity"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-white/10 hover:text-gray-900 dark:hover:text-white font-bold transition-colors">
                                        &plus;
                                    </button>
                                </form>

                                <div class="text-right min-w-[90px]">
                                    <div class="text-sm font-bold text-gray-900 dark:text-white">
                                        Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </div>
                                </div>

                                <form action="{{ route('cart.remove', $cartKey) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Remove item"
                                        class="p-1.5 rounded-lg text-gray-400 dark:text-gray-500 hover:text-red-600 dark:hover:text-rose-400 hover:bg-red-50 dark:hover:bg-rose-500/15 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right: Order Summary -->
                <aside
                    class="lg:col-span-4 bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 sticky top-24">
                    <h2
                        class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100 pb-3 mb-4 border-b border-gray-100 dark:border-white/10">
                        Order Summary
                    </h2>

                    <div class="space-y-2.5 text-xs text-gray-600 dark:text-gray-400 mb-4">
                        <div class="flex justify-between">
                            <span>Cart Entries</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $totalCount }}</span>
                        </div>
                        @if (!empty($giftBoxes))
                            <div class="flex justify-between">
                                <span>Custom Gift Boxes / Bags</span>
                                <span
                                    class="font-semibold text-gray-900 dark:text-white">{{ count($giftBoxes) }}</span>
                            </div>
                        @endif
                        <div
                            class="flex justify-between text-sm font-bold text-gray-900 dark:text-white pt-2 border-t border-gray-100 dark:border-white/10">
                            <span>Subtotal</span>
                            <span class="text-[#2C7A2C] dark:text-emerald-400">Rs.
                                {{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>

                    @php
                        $waProductLines = collect($cart)
                            ->map(
                                fn($i) => "• {$i['name']} x{$i['quantity']} (Rs. " .
                                    number_format($i['price'] * $i['quantity'], 2) .
                                    ')',
                            )
                            ->implode("\n");
                        $waBoxLines = collect($giftBoxes ?? [])
                            ->map(function ($b) {
                                $pkg = $b['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag';
                                $dec = $b['decorated'] ? 'Decorated' : 'No Decoration';
                                $items = collect($b['items'])
                                    ->map(fn($i) => "  - {$i['name']} x{$i['quantity']}")
                                    ->implode("\n");
                                return "• Custom {$pkg} ({$b['size']}, {$dec}) - Rs. " .
                                    number_format($b['total_price'], 2) .
                                    "\n{$items}";
                            })
                            ->implode("\n");
                        $waLines = trim($waBoxLines . "\n" . $waProductLines);
                        $waText =
                            "Hi, I would like to place an order:\n\n" .
                            $waLines .
                            "\n\nTotal: Rs. " .
                            number_format($subtotal, 2);
                    @endphp

                    @auth
                        <a href="{{ Route::has('orders.create') ? route('orders.create') : '#' }}"
                            class="w-full inline-flex items-center justify-center gap-2 text-white text-sm font-semibold py-3 px-4 rounded-xl shadow-sm hover:brightness-95 transition-all mb-2.5"
                            style="background:#2C7A2C;">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>Place Order</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="w-full inline-flex items-center justify-center gap-2 bg-gray-200 dark:bg-white/10 text-gray-500 dark:text-gray-400 text-sm font-semibold py-3 px-4 rounded-xl cursor-not-allowed mb-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span>Place Order</span>
                        </button>

                        <div
                            class="mb-2.5 rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/30 p-3 text-xs text-amber-800 dark:text-amber-200">
                            <p class="font-medium mb-1.5">Please sign in or create an account to place an order.</p>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('login') }}"
                                    class="font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">Sign In</a>
                                <span class="text-amber-300 dark:text-amber-500/50">|</span>
                                <a href="{{ route('register') }}"
                                    class="font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">Create
                                    Account</a>
                            </div>
                        </div>
                    @endauth

                    <a href="https://wa.me/94742583875?text={{ urlencode($waText) }}" target="_blank"
                        rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 text-xs font-semibold py-2.5 px-4 rounded-xl border border-green-200 dark:border-emerald-500/30 bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 hover:bg-green-100 dark:hover:bg-emerald-500/25 transition-colors mb-2.5">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391.203 0 .406 0 .578.016.188.016.438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.297.5-.156.172-.313.391-.453.516-.156.141-.313.297-.141.594.172.297.766 1.266 1.656 2.047 1.141 1.016 2.094 1.328 2.391 1.484.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z" />
                        </svg>
                        <span>Order via WhatsApp</span>
                    </a>

                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full text-center text-xs font-semibold py-2 rounded-xl border border-gray-200 dark:border-white/15 text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-rose-400 hover:border-red-200 dark:hover:border-rose-500/40 hover:bg-red-50 dark:hover:bg-rose-500/15 transition-colors">
                            Clear Cart
                        </button>
                    </form>
                </aside>
            </div>
        @endif
    </section>
</x-layout>

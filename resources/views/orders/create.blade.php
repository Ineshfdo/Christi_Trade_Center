<x-layout>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <section class="max-w-7xl mx-auto px-4 py-6 sm:py-8"
        x-data="checkoutDelivery({
            subtotal: {{ (float) $subtotal }},
            shopLat: {{ (float) $shopLat }},
            shopLng: {{ (float) $shopLng }},
            shopAddress: @js($shopAddress),
            geocodeUrl: '{{ route('orders.geocode') }}',
            feeUrl: '{{ route('orders.delivery-fee') }}',
            csrfToken: '{{ csrf_token() }}',
            initialLat: {{ old('delivery_lat') ? (float) old('delivery_lat') : 'null' }},
            initialLng: {{ old('delivery_lng') ? (float) old('delivery_lng') : 'null' }},
            initialMapsUrl: @js(old('google_maps_url', ''))
        })">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-gray-200 dark:border-white/10 pb-4 mb-6">
            <div>
                <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                    Complete Your Order
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Transfer the total to our bank account below and upload your transaction receipt.
                </p>
            </div>


        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Bank Details + Checkout Form -->
            <div class="lg:col-span-7 space-y-5">

                <!-- Bank Transfer Details Card -->
                <div x-data="{ copied: false }"
                    class="bg-white dark:bg-[#121916] rounded-2xl border border-green-200 dark:border-emerald-500/30 shadow-sm dark:shadow-black/30 p-5 relative overflow-hidden">
                    <div class="flex items-center justify-between gap-2 pb-3 mb-3.5 border-b border-gray-100 dark:border-white/10">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-gray-900 dark:text-white">Bank Transfer Details</h2>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">Please deposit or transfer the exact total amount
                                </p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 border border-transparent dark:border-emerald-500/25"
                            x-text="formatLkr(grandTotal())">
                            Rs. {{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="bg-gray-50 dark:bg-[#19221e] rounded-xl p-3 border border-gray-100 dark:border-white/[0.08]">
                            <span
                                class="block text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Bank</span>
                            <span class="block font-semibold text-gray-900 dark:text-white mt-0.5">Commercial Bank</span>
                            <span class="block text-[11px] text-gray-500 dark:text-gray-400">Wennappuwa Branch</span>
                        </div>

                        <div class="bg-gray-50 dark:bg-[#19221e] rounded-xl p-3 border border-gray-100 dark:border-white/[0.08]">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Account
                                Name</span>
                            <span class="block font-semibold text-gray-900 dark:text-white mt-0.5">MDNK Fernando</span>
                        </div>

                        <div
                            class="bg-green-50/70 dark:bg-emerald-500/15 rounded-xl p-3 border border-green-200/80 dark:border-emerald-500/30 flex items-center justify-between gap-2">
                            <div>
                                <span
                                    class="block text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-emerald-300/80">Account
                                    Number</span>
                                <span
                                    class="block font-bold text-sm text-gray-900 dark:text-white tracking-wide mt-0.5">8002032326</span>
                            </div>
                            <button type="button"
                                @click="navigator.clipboard?.writeText('8002032326'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="px-2.5 py-1.5 rounded-lg bg-white dark:bg-[#121916] border border-green-200 dark:border-emerald-500/40 text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:bg-green-100 dark:hover:bg-emerald-500/25 transition-colors shrink-0">
                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Customer & Receipt Upload Form -->
                <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data"
                    x-data="{ previewUrl: null }"
                    class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 sm:p-6 space-y-4">
                    @csrf

                    <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100 pb-3 border-b border-gray-100 dark:border-white/10">
                        Customer &amp; Delivery Details
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="customer_name" name="customer_name"
                                value="{{ old('customer_name', auth()->user()?->name) }}" required
                                placeholder="e.g. Kasun Perera"
                                class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400" />
                            @error('customer_name')
                                <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Phone / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="customer_phone" name="customer_phone"
                                value="{{ old('customer_phone') }}" required placeholder="e.g. 077 123 4567"
                                class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400" />
                            @error('customer_phone')
                                <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_email" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                Email Address <span class="text-gray-400 dark:text-gray-500 font-normal">(optional)</span>
                            </label>
                            <input type="email" id="customer_email" name="customer_email"
                                value="{{ old('customer_email', auth()->user()?->email) }}"
                                placeholder="you@example.com"
                                class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400" />
                            @error('customer_email')
                                <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                City / Town <span class="text-gray-400 dark:text-gray-500 font-normal">(optional)</span>
                            </label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}"
                                @change="scheduleGeocode()"
                                placeholder="e.g. Wennappuwa"
                                class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400" />
                            @error('city')
                                <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="shipping_address" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Delivery Address <span class="text-red-500">*</span>
                        </label>
                        <textarea id="shipping_address" name="shipping_address" rows="2" required
                            @input.debounce.900ms="scheduleGeocode()"
                            placeholder="House No, Street, Town or paste a Google Maps link..."
                            class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Delivery Location Pin & Fee Calculator -->
                    <div class="rounded-2xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-[#19221e] p-3.5 sm:p-4 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-bold text-gray-800 dark:text-gray-100">
                                    Pin Delivery Location
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    From <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $shopAddress }}</span>
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="lookupAddress()"
                                    :disabled="loading"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white dark:bg-[#121916] border border-gray-200 dark:border-white/15 text-[11px] font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors disabled:opacity-50">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                    <span>Find Address</span>
                                </button>
                                <button type="button" @click="useCurrentLocation()"
                                    :disabled="loading"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#2C7A2C] text-white text-[11px] font-semibold hover:brightness-95 transition-all disabled:opacity-50">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <span>Use My Current Location</span>
                                </button>
                            </div>
                        </div>

                        <!-- Interactive Map -->
                        <div id="delivery-map" class="w-full h-52 rounded-xl overflow-hidden border border-gray-200 dark:border-white/10 z-0"></div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                            <p class="text-gray-500 dark:text-gray-400" x-show="!statusMessage">
                                Click on the map or drag the pin to your exact location for an accurate delivery fee.
                            </p>
                            <p x-show="statusMessage" x-text="statusMessage"
                                :class="statusError ? 'text-amber-600 dark:text-amber-400' : 'text-[#2C7A2C] dark:text-emerald-400 font-medium'"></p>

                            <a x-show="googleMapsUrl" :href="googleMapsUrl" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline shrink-0">
                                <span>Open in Google Maps</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <input type="hidden" name="delivery_lat" :value="deliveryLat ?? ''">
                        <input type="hidden" name="delivery_lng" :value="deliveryLng ?? ''">
                        <input type="hidden" name="google_maps_url" :value="googleMapsUrl ?? ''">
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">
                            Order Notes <span class="text-gray-400 dark:text-gray-500 font-normal">(optional)</span>
                        </label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}"
                            placeholder="Any special delivery instructions..."
                            class="w-full text-xs sm:text-sm rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-600/30 dark:focus:ring-emerald-400/30 focus:border-[#2C7A2C] dark:focus:border-emerald-400" />
                    </div>

                    <!-- Bank Transaction Receipt Upload -->
                    <div class="pt-2">
                        <label for="receipt_image" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Bank Transaction Receipt Image <span class="text-red-500">*</span>
                        </label>
                        <label for="receipt_image"
                            class="flex flex-col items-center justify-center border-2 border-dashed border-gray-300 dark:border-white/20 hover:border-[#2C7A2C] dark:hover:border-emerald-400 rounded-2xl p-5 bg-gray-50/70 dark:bg-[#19221e] hover:bg-green-50/30 dark:hover:bg-emerald-500/10 cursor-pointer transition-colors text-center">
                            <template x-if="!previewUrl">
                                <div>
                                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400 dark:text-gray-500" fill="none"
                                        stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                    <p class="text-xs font-semibold text-gray-700 dark:text-gray-200">Click to upload bank slip or
                                        screenshot</p>
                                    <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5">PNG, JPG or WEBP up to 4MB</p>
                                </div>
                            </template>
                            <template x-if="previewUrl">
                                <div class="space-y-2">
                                    <img :src="previewUrl" alt="Receipt Preview"
                                        class="max-h-44 mx-auto rounded-xl border border-gray-200 dark:border-white/15 shadow-sm object-contain bg-white" />
                                    <p class="text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400">
                                        Receipt selected — click to change
                                    </p>
                                </div>
                            </template>
                            <input type="file" id="receipt_image" name="receipt_image" accept="image/*" required
                                class="hidden"
                                @change="const f = $event.target.files[0]; if (f) { previewUrl = URL.createObjectURL(f); }" />
                        </label>
                        @error('receipt_image')
                            <p class="text-[11px] text-red-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                        @enderror

                        <div class="mt-2.5 flex items-center justify-between gap-2 text-[11px] text-gray-500 dark:text-gray-400">
                            <span>Receipt upload above is required.</span>
                            <a href="https://wa.me/94742583875" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 font-medium text-[#2C7A2C] dark:text-emerald-400 hover:underline shrink-0">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.172.969 2.328.078.156.125.344.016.547-.109.203-.156.328-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.656.188.328.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.625 1.609.328.156.516.125.703-.094.188-.219.813-.953 1.031-1.281.219-.328.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z" />
                                </svg>
                                <span>Also send via WhatsApp (optional)</span>
                            </a>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 text-white text-sm font-semibold py-3.5 px-6 rounded-xl shadow-sm hover:brightness-95 active:scale-[0.99] transition-all"
                        style="background:#2C7A2C;">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>Confirm &amp; Place Order</span>
                    </button>
                </form>
            </div>

            <!-- Right: Ordered Products Summary -->
            <aside class="lg:col-span-5 bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 sticky top-24">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100 dark:border-white/10">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100">
                        Your Foods ({{ $totalCount }})
                    </h2>
                    <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">
                        Edit Cart
                    </a>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-white/10 max-h-[380px] overflow-y-auto pr-1 mb-4">
                    @foreach ($giftBoxes ?? [] as $box)
                        <div class="py-3 flex items-start gap-3">
                            <div class="w-12 h-12 rounded-xl overflow-hidden bg-green-50 dark:bg-emerald-950/60 border border-green-200 dark:border-emerald-500/30 shrink-0">
                                <img src="{{ asset($box['packaging'] === 'box' ? 'images/gift-box.svg' : 'images/gift-bag.jpg') }}"
                                    alt="{{ $box['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag' }}"
                                    class="w-full h-full object-cover" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-gray-900 dark:text-white capitalize">
                                    Custom {{ $box['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag' }} ({{ $box['size'] }})
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $box['decorated'] ? 'Decorated' : 'No Decoration' }} &middot; {{ $box['items_count'] }} items
                                </p>
                            </div>
                            <div class="text-xs font-bold text-gray-900 dark:text-white shrink-0">
                                Rs. {{ number_format($box['total_price'], 2) }}
                            </div>
                        </div>
                    @endforeach

                    @foreach ($cart as $item)
                        <div class="py-3 flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-[#f2f4f3] border border-gray-100 dark:border-white/10 overflow-hidden shrink-0">
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                    class="w-full h-full object-cover" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-gray-900 dark:text-white truncate">{{ $item['name'] }}</p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    Qty: {{ $item['quantity'] }} &times; Rs. {{ number_format($item['price'], 2) }}
                                </p>
                            </div>
                            <div class="text-xs font-bold text-gray-900 dark:text-white shrink-0">
                                Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 pt-3 border-t border-gray-200 dark:border-white/10 text-xs text-gray-600 dark:text-gray-400">
                    <div class="flex justify-between">
                        <span>Items Subtotal</span>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Rs. {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center gap-2">
                        <span>
                            Delivery Fee
                            <template x-if="distanceKm !== null">
                                <span class="text-[11px] text-gray-400 dark:text-gray-500" x-text="'(' + distanceKm + ' km)'"></span>
                            </template>
                        </span>
                        <span class="font-semibold text-gray-800 dark:text-gray-200"
                            x-text="deliveryFee !== null ? formatLkr(deliveryFee) : 'Pin / Enter address'">
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span>Payment Method</span>
                        <span class="font-semibold text-gray-800 dark:text-gray-200">Bank Transfer</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-gray-900 dark:text-white pt-1.5 border-t border-gray-100 dark:border-white/10">
                        <span>Total Amount</span>
                        <span class="text-[#2C7A2C] dark:text-emerald-400" x-text="formatLkr(grandTotal())">
                            Rs. {{ number_format($subtotal, 2) }}
                        </span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <script>
        function checkoutDelivery(config) {
            return {
                subtotal: Number(config.subtotal || 0),
                shopLat: Number(config.shopLat),
                shopLng: Number(config.shopLng),
                shopAddress: config.shopAddress,
                geocodeUrl: config.geocodeUrl,
                feeUrl: config.feeUrl,
                csrfToken: config.csrfToken,
                deliveryLat: config.initialLat,
                deliveryLng: config.initialLng,
                googleMapsUrl: config.initialMapsUrl || '',
                deliveryFee: null,
                distanceKm: null,
                loading: false,
                statusMessage: '',
                statusError: false,
                map: null,
                shopMarker: null,
                customerMarker: null,
                routeLine: null,

                init() {
                    this.$nextTick(() => this.initMap());
                },

                initMap() {
                    if (typeof L === 'undefined' || !document.getElementById('delivery-map')) return;

                    this.map = L.map('delivery-map').setView([this.shopLat, this.shopLng], 12);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap',
                        maxZoom: 19,
                    }).addTo(this.map);

                    this.shopMarker = L.circleMarker([this.shopLat, this.shopLng], {
                        radius: 8,
                        color: '#ffffff',
                        weight: 2,
                        fillColor: '#2C7A2C',
                        fillOpacity: 1,
                    }).addTo(this.map).bindPopup(`<strong>Christi Trade Center</strong><br>${this.shopAddress}`);

                    this.map.on('click', (e) => {
                        this.setCustomerPin(e.latlng.lat, e.latlng.lng, true);
                    });

                    if (this.deliveryLat !== null && this.deliveryLng !== null) {
                        this.setCustomerPin(this.deliveryLat, this.deliveryLng, false);
                    }
                },

                grandTotal() {
                    return this.subtotal + (this.deliveryFee !== null ? Number(this.deliveryFee) : 0);
                },

                formatLkr(amount) {
                    return 'Rs. ' + Number(amount || 0).toLocaleString('en-LK', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    });
                },

                scheduleGeocode() {
                    const addr = document.getElementById('shipping_address')?.value?.trim() || '';
                    if (addr.length >= 6) {
                        this.lookupAddress(true);
                    }
                },

                async lookupAddress(silent = false) {
                    const addr = document.getElementById('shipping_address')?.value?.trim() || '';
                    const city = document.getElementById('city')?.value?.trim() || '';
                    const fullQuery = [addr, city].filter(Boolean).join(', ');

                    if (!fullQuery) {
                        if (!silent) {
                            this.statusError = true;
                            this.statusMessage = 'Please enter a delivery address or paste a Google Maps link first.';
                        }
                        return;
                    }

                    this.loading = true;
                    this.statusError = false;
                    this.statusMessage = 'Locating address & calculating delivery fee...';

                    try {
                        const res = await fetch(this.geocodeUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            body: JSON.stringify({ address: fullQuery }),
                        });

                        const data = await res.json();
                        if (!res.ok || !data.found) {
                            this.statusError = true;
                            this.statusMessage = data.message || 'Address not found. Please click your location on the map.';
                            return;
                        }

                        this.applyLocationResult(data);
                        this.updateMapPin(data.lat, data.lng);
                    } catch (e) {
                        this.statusError = true;
                        this.statusMessage = 'Could not connect to location service. Please pin your location on the map.';
                    } finally {
                        this.loading = false;
                    }
                },

                useCurrentLocation() {
                    if (!navigator.geolocation) {
                        this.statusError = true;
                        this.statusMessage = 'GPS geolocation is not supported by your browser. Please click on the map.';
                        return;
                    }

                    this.loading = true;
                    this.statusError = false;
                    this.statusMessage = 'Getting your current GPS location...';

                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            this.setCustomerPin(pos.coords.latitude, pos.coords.longitude, true);
                        },
                        () => {
                            this.loading = false;
                            this.statusError = true;
                            this.statusMessage = 'Location permission denied. Please enter your address or click on the map.';
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                },

                async setCustomerPin(lat, lng, fillAddressIfEmpty = false) {
                    this.deliveryLat = Number(lat.toFixed(6));
                    this.deliveryLng = Number(lng.toFixed(6));
                    this.updateMapPin(this.deliveryLat, this.deliveryLng);

                    this.loading = true;
                    this.statusError = false;
                    this.statusMessage = 'Calculating distance & delivery fee...';

                    try {
                        const addrEl = document.getElementById('shipping_address');
                        const needAddress = fillAddressIfEmpty && addrEl && !addrEl.value.trim();

                        const res = await fetch(this.feeUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            body: JSON.stringify({
                                lat: this.deliveryLat,
                                lng: this.deliveryLng,
                                include_address: needAddress,
                            }),
                        });

                        const data = await res.json();
                        if (res.ok) {
                            this.applyLocationResult(data);
                            if (needAddress && data.formatted_address && addrEl) {
                                addrEl.value = data.formatted_address;
                            }
                        }
                    } catch (e) {
                        this.statusError = true;
                        this.statusMessage = 'Could not calculate delivery fee right now.';
                    } finally {
                        this.loading = false;
                    }
                },

                applyLocationResult(data) {
                    this.deliveryLat = data.lat;
                    this.deliveryLng = data.lng;
                    this.distanceKm = data.distance_km;
                    this.deliveryFee = data.delivery_fee;
                    this.googleMapsUrl = data.google_maps_url || '';
                    this.statusError = false;
                    this.statusMessage = `Distance: ${data.distance_km} km · Delivery Fee: ${this.formatLkr(data.delivery_fee)}`;
                },

                updateMapPin(lat, lng) {
                    if (!this.map) return;

                    if (this.customerMarker) {
                        this.customerMarker.setLatLng([lat, lng]);
                    } else {
                        this.customerMarker = L.marker([lat, lng], { draggable: true }).addTo(this.map);
                        this.customerMarker.on('dragend', (e) => {
                            const pos = e.target.getLatLng();
                            this.setCustomerPin(pos.lat, pos.lng, false);
                        });
                    }

                    if (this.routeLine) {
                        this.routeLine.setLatLngs([[this.shopLat, this.shopLng], [lat, lng]]);
                    } else {
                        this.routeLine = L.polyline([[this.shopLat, this.shopLng], [lat, lng]], {
                            color: '#2C7A2C',
                            weight: 2.5,
                            dashArray: '6 6',
                        }).addTo(this.map);
                    }

                    const bounds = L.latLngBounds([[this.shopLat, this.shopLng], [lat, lng]]);
                    this.map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
                },
            };
        }
    </script>
</x-layout>

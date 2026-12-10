<x-layout>
    <section class="max-w-4xl mx-auto px-4 py-8 sm:py-10">
        <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 60)" x-show="show" x-cloak
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="bg-white dark:bg-[#121916] rounded-3xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-6 sm:p-8">

            <!-- Confirmation Header -->
            <div class="text-center pb-6 mb-6 border-b border-gray-100 dark:border-white/10">
                <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide">
                    Order Received!
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Thank you, <strong class="text-gray-800 dark:text-gray-200">{{ $order->customer_name }}</strong>. Your order
                    <span class="font-bold text-gray-900 dark:text-white">{{ $order->order_number }}</span> is pending bank receipt verification.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Delivery Details -->
                <div class="bg-gray-50/80 dark:bg-[#19221e] rounded-2xl p-4 border border-gray-100 dark:border-white/[0.08] text-xs space-y-2">
                    <h2 class="font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100 mb-2">Delivery Details</h2>
                    <p><span class="text-gray-400 dark:text-gray-500">Name:</span> <strong class="text-gray-800 dark:text-gray-200">{{ $order->customer_name }}</strong></p>
                    <p><span class="text-gray-400 dark:text-gray-500">Phone:</span> <strong class="text-gray-800 dark:text-gray-200">{{ $order->customer_phone }}</strong></p>
                    @if ($order->customer_email)
                        <p><span class="text-gray-400 dark:text-gray-500">Email:</span> <strong class="text-gray-800 dark:text-gray-200">{{ $order->customer_email }}</strong></p>
                    @endif
                    <p><span class="text-gray-400 dark:text-gray-500">Address:</span> <strong class="text-gray-800 dark:text-gray-200">{{ $order->shipping_address }}@if ($order->city), {{ $order->city }}@endif</strong></p>
                    @if ((float) ($order->delivery_fee ?? 0) > 0)
                        <p><span class="text-gray-400 dark:text-gray-500">Delivery Fee:</span>
                            <strong class="text-gray-800 dark:text-gray-200">Rs. {{ number_format((float) $order->delivery_fee, 2) }}</strong>
                            @if ($order->delivery_distance_km !== null)
                                <span class="text-gray-400 dark:text-gray-500">({{ number_format((float) $order->delivery_distance_km, 2) }} km)</span>
                            @endif
                        </p>
                    @endif
                    @if ($order->google_maps_url)
                        <p><span class="text-gray-400 dark:text-gray-500">Map Pin:</span>
                            <a href="{{ $order->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                class="font-semibold text-[#2C7A2C] dark:text-emerald-400 hover:underline">
                                View on Google Maps &nearr;
                            </a>
                        </p>
                    @endif
                    <p><span class="text-gray-400 dark:text-gray-500">Status:</span>
                        <span class="inline-block px-2 py-0.5 rounded-full font-semibold border capitalize {{ $order->status === 'cancelled' ? 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-500/30' : 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' }}">
                            {{ $order->status }}
                        </span>
                    </p>
                    @if ($order->status === 'cancelled')
                        <div class="mt-2 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/25 p-3 text-xs text-rose-700 dark:text-rose-300 space-y-1">
                            <p class="font-semibold">
                                Order Cancelled
                                @if ($order->cancelled_at)
                                    <span class="font-normal opacity-80">({{ $order->cancelled_at->format('d M Y, h:i A') }})</span>
                                @endif
                            </p>
                            @if ($order->cancellation_reason)
                                <p><strong>Reason:</strong> {{ $order->cancellation_reason }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Uploaded Receipt -->
                <div class="bg-gray-50/80 dark:bg-[#19221e] rounded-2xl p-4 border border-gray-100 dark:border-white/[0.08] text-xs">
                    <h2 class="font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100 mb-2">Bank Transfer Receipt</h2>
                    @if ($order->receipt_image)
                        <img src="{{ route('orders.receipt', $order) }}" alt="Bank Receipt"
                            class="max-h-40 rounded-xl border border-gray-200 dark:border-white/15 object-contain bg-white" />
                    @endif
                </div>
            </div>

            <!-- Ordered Products -->
            @if (!empty($order->items))
                <div class="mb-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100 mb-3">Ordered Foods</h2>
                    <div class="divide-y divide-gray-100 dark:divide-white/10 border border-gray-100 dark:border-white/[0.08] rounded-2xl px-4">
                        @foreach ($order->items as $item)
                            <div class="py-3 flex items-start justify-between gap-3 text-xs">
                                <div class="flex items-start gap-3 min-w-0">
                                    @if (!empty($item['image']))
                                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                            class="w-10 h-10 rounded-lg object-contain p-0.5 bg-white dark:bg-[#f2f4f3] border border-gray-100 dark:border-white/15 shrink-0" />
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-green-50 dark:bg-emerald-500/15 border border-green-100 dark:border-emerald-500/30 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $item['name'] }}</p>
                                        <p class="text-[11px] text-gray-500 dark:text-gray-400">Qty: {{ $item['quantity'] }}</p>
                                        @if (!empty($item['gift_box']['items']))
                                            <ul class="mt-1.5 space-y-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                                @foreach ($item['gift_box']['items'] as $bItem)
                                                    <li class="truncate">&bull; {{ $bItem['name'] }} &times; {{ $bItem['quantity'] }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                                <span class="font-bold text-gray-900 dark:text-white shrink-0">
                                    Rs. {{ number_format($item['price'] * $item['quantity'], 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-100 dark:border-white/10">
                <div class="text-sm font-bold text-gray-900 dark:text-white">
                    Total Paid: <span class="text-[#2C7A2C] dark:text-emerald-400">Rs. {{ number_format($order->total_amount, 2) }}</span>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-2.5 w-full sm:w-auto">
                    @if ($order->status === 'shipped' && auth()->id() === $order->user_id)
                        <form action="{{ route('orders.received', $order) }}" method="POST"
                            onsubmit="return confirm('Confirm that you have received Order {{ $order->order_number }}?');"
                            class="w-full sm:w-auto">
                            @csrf
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all"
                                style="background:#2C7A2C;">
                                &#10003; Package Received
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('orders.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#19221e] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-all">
                        My Orders
                    </a>

                    <a href="https://wa.me/94742583875?text={{ urlencode('Hello Christi Trade Center, here is my bank transfer receipt for Order #' . $order->order_number . ' (Rs. ' . number_format($order->total_amount, 2) . ').') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#19221e] text-xs font-medium text-gray-600 dark:text-gray-300 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-all">
                        <svg class="w-3.5 h-3.5 text-[#2C7A2C] dark:text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.188.109-1.922-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219 0-1.531.797-2.281 1.078-2.594.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.172.969 2.328.078.156.125.344.016.547-.109.203-.156.328-.313.516-.156.188-.328.406-.469.547-.156.156-.328.328-.141.656.188.328.844 1.391 1.813 2.25 1.25 1.109 2.297 1.453 2.625 1.609.328.156.516.125.703-.094.188-.219.813-.953 1.031-1.281.219-.328.438-.266.734-.156.297.109 1.891.891 2.219 1.047.328.156.547.234.625.375.078.141.078.813-.172 1.516z"/>
                        </svg>
                        <span>Send Receipt on WhatsApp (Optional)</span>
                    </a>

                    <a href="/products"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all"
                        style="background:#2C7A2C;">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>

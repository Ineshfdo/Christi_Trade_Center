<x-layout>
    @php
        $statusStyles = [
            'pending' => 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-500/30',
            'verified' => 'bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border-sky-200 dark:border-sky-500/30',
            'processing' => 'bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-500/30',
            'shipped' => 'bg-purple-50 dark:bg-purple-500/15 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-500/30',
            'delivered' => 'bg-emerald-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30',
            'cancelled' => 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-500/30',
        ];
        $progressSteps = ['pending', 'verified', 'processing', 'shipped', 'delivered'];
    @endphp

    <section class="max-w-5xl mx-auto px-4 py-8 sm:py-10">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-gray-200 dark:border-white/10 pb-4 mb-6">
            <div>
                <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                    My Orders
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Track your placed orders, receipts, and current delivery status.
                </p>
            </div>

            <a href="{{ route('products.index') }}"
                class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#121916] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                <span>Continue Shopping</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-300 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="bg-white dark:bg-[#121916] rounded-3xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-10 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                    </svg>
                </div>
                <h2 class="text-base font-bold text-gray-900 dark:text-white">No orders yet</h2>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1 mb-5">
                    When you place an order, you can track its verification and delivery status here.
                </p>
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all"
                    style="background:#2C7A2C;">
                    Browse Products
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    @php
                        $status = strtolower((string) $order->status);
                        $badgeClass = $statusStyles[$status] ?? $statusStyles['pending'];
                        $currentStepIdx = array_search($status, $progressSteps, true);
                    @endphp
                    <article class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 space-y-4">
                        <!-- Top Row: Order Number, Date, Status, Total -->
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-3.5 border-b border-gray-100 dark:border-white/10">
                            <div>
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <a href="{{ route('orders.show', $order) }}"
                                        class="text-sm sm:text-base font-bold text-gray-900 dark:text-white hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                                        {{ $order->order_number }}
                                    </a>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border capitalize {{ $badgeClass }}">
                                        {{ $status }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                                    Placed on {{ $order->created_at?->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <div class="text-left sm:text-right">
                                <p class="text-[11px] text-gray-400 dark:text-gray-500 uppercase tracking-wider font-semibold">Total Amount</p>
                                <p class="text-sm sm:text-base font-bold text-[#2C7A2C] dark:text-emerald-400">
                                    Rs. {{ number_format((float) $order->total_amount, 2) }}
                                </p>
                            </div>
                        </div>

                        <!-- Order Progress Stepper -->
                        @if ($status !== 'cancelled' && $currentStepIdx !== false)
                            <div class="grid grid-cols-5 gap-1.5 sm:gap-2">
                                @foreach ($progressSteps as $idx => $step)
                                    @php $reached = $idx <= $currentStepIdx; @endphp
                                    <div class="space-y-1">
                                        <div class="h-1.5 rounded-full {{ $reached ? 'bg-[#2C7A2C] dark:bg-emerald-400' : 'bg-gray-200 dark:bg-white/10' }}"></div>
                                        <p class="text-[10px] sm:text-[11px] capitalize text-center {{ $reached ? 'font-semibold text-gray-800 dark:text-gray-200' : 'text-gray-400 dark:text-gray-500' }}">
                                            {{ $step }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @elseif ($status === 'cancelled')
                            <div class="rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/25 px-3.5 py-2.5 text-xs text-rose-700 dark:text-rose-300 space-y-1">
                                <p class="font-semibold">
                                    Order Cancelled
                                    @if ($order->cancelled_at)
                                        <span class="font-normal opacity-80">on {{ $order->cancelled_at->format('d M Y, h:i A') }}</span>
                                    @endif
                                </p>
                                @if ($order->cancellation_reason)
                                    <p><span class="font-semibold">Reason:</span> {{ $order->cancellation_reason }}</p>
                                @else
                                    <p>Contact us on WhatsApp (074 258 3875) if you need assistance.</p>
                                @endif
                            </div>
                        @endif

                        <!-- Items & Delivery Summary -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center pt-1">
                            <div class="md:col-span-7 space-y-2">
                                @foreach (array_slice($order->items ?? [], 0, 3) as $item)
                                    <div class="flex items-center gap-2.5 text-xs">
                                        @if (!empty($item['image']))
                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                                class="w-9 h-9 rounded-lg object-contain p-0.5 bg-gray-50 dark:bg-[#f2f4f3] border border-gray-100 dark:border-white/15 shrink-0" />
                                        @else
                                            <div class="w-9 h-9 rounded-lg bg-green-50 dark:bg-emerald-500/15 border border-green-100 dark:border-emerald-500/30 text-[#2C7A2C] dark:text-emerald-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $item['name'] }}</p>
                                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                                Qty: {{ $item['quantity'] }} &middot; Rs. {{ number_format((float) $item['price'] * (int) $item['quantity'], 2) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                                @if (count($order->items ?? []) > 3)
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 pl-11">
                                        + {{ count($order->items) - 3 }} more item(s)
                                    </p>
                                @endif
                            </div>

                            <div class="md:col-span-5 flex flex-col sm:items-end gap-2 text-xs">
                                <div class="text-gray-500 dark:text-gray-400 sm:text-right">
                                    <p class="truncate max-w-xs">
                                        {{ $order->shipping_address }}{{ $order->city ? ', ' . $order->city : '' }}
                                    </p>
                                    @if ((float) ($order->delivery_fee ?? 0) > 0)
                                        <p class="text-[11px] mt-0.5">
                                            Delivery: Rs. {{ number_format((float) $order->delivery_fee, 2) }}
                                            @if ($order->delivery_distance_km !== null)
                                                ({{ number_format((float) $order->delivery_distance_km, 1) }} km)
                                            @endif
                                        </p>
                                    @endif
                                    @if ($order->customer_confirmed_at)
                                        <p class="text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400 mt-1">
                                            &#10003; Package received on {{ $order->customer_confirmed_at->format('d M Y, h:i A') }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 self-start sm:self-end">
                                    @if ($status === 'shipped')
                                        <form action="{{ route('orders.received', $order) }}" method="POST"
                                            onsubmit="return confirm('Confirm that you have received Order {{ $order->order_number }}?');">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all"
                                                style="background:#2C7A2C;">
                                                <span>&#10003; Package Received</span>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('orders.show', $order) }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 dark:border-white/15 bg-gray-50 dark:bg-[#19221e] text-xs font-semibold text-gray-800 dark:text-gray-100 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                                        <span>View Order Details</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($orders->hasPages())
                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layout>

<x-layout :minimalHeader="true" :allowTheme="false">
    @php
        $customSectionTabs = ($customSections ?? collect())->map(fn($s) => 'section-' . $s->id)->all();
        $validTabs = array_merge(
            ['overview', 'links', 'gallery', 'foods', 'perfumes', 'toys', 'cosmetics', 'orders', 'customers'],
            $customSectionTabs,
        );
    @endphp
    <section x-data="{
        tab: '{{ in_array($activeTab ?? 'overview', $validTabs) ? $activeTab ?? 'overview' : 'overview' }}',
        editCustomerOpen: false,
        customerEditing: {},
        setTab(t) {
            this.tab = t;
            const url = new URL(window.location);
            url.searchParams.set('tab', t);
            window.history.replaceState({}, '', url);
        },
        openCustomerEdit(c) {
            this.customerEditing = { ...c };
            this.editCustomerOpen = true;
        }
    }" class="w-full px-3 sm:px-6 py-4 sm:py-8">

        <!-- Admin Top Bar -->
        <div
            class="bg-white rounded-2xl border border-gray-200/80 shadow-sm px-4 py-4 sm:px-8 sm:py-6 mb-5 sm:mb-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div
                    class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-[11px] font-bold uppercase tracking-wider text-[#2C7A2C] mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#2C7A2C]"></span>
                    Admin Dashboard
                </div>
                <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 tracking-wide">
                    Store Dashboard
                </h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Manage catalog inventory, customer orders, accounts, and storefront media.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors shadow-xs">
                    <span>View Store</span>

                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:brightness-95 transition-all"
                        style="background:#C8102E;">
                        Log Out
                    </button>
                </form>
            </div>
        </div>

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-4 mb-5 sm:mb-8">
            <div class="bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400">Total
                        Catalog</span>

                </div>
                <span
                    class="block text-2xl sm:text-3xl font-bold text-gray-900 mt-2 sm:mt-3">{{ $totalProducts }}</span>
                <span class="block text-[11px] sm:text-xs text-gray-500 mt-1">Active products</span>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400">Out of
                        Stock</span>

                </div>
                <span
                    class="block text-2xl sm:text-3xl font-bold mt-2 sm:mt-3 {{ $outOfStockCount > 0 ? 'text-[#C8102E]' : 'text-gray-900' }}">
                    {{ $outOfStockCount }}
                </span>
                <span class="block text-[11px] sm:text-xs text-gray-500 mt-1">Need restock</span>
            </div>

            <button type="button" @click="setTab('orders')"
                class="group text-left bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-5 shadow-sm hover:border-[#2C7A2C]/50 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400">Total
                        Orders</span>

                </div>
                <span class="block text-2xl sm:text-3xl font-bold text-gray-900 mt-2 sm:mt-3">{{ $totalOrders }}</span>
                <span class="block text-[11px] sm:text-xs text-gray-500 mt-1">Tap to manage</span>
            </button>

            <button type="button" @click="setTab('orders')"
                class="group text-left bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-5 shadow-sm hover:border-[#2C7A2C]/50 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400">Pending</span>

                </div>
                <span class="block text-2xl sm:text-3xl font-bold mt-2 sm:mt-3"
                    style="color:#2C7A2C;">{{ $pendingOrders }}</span>
                <span class="block text-[11px] sm:text-xs text-gray-500 mt-1">Awaiting verification</span>
            </button>

            <button type="button" @click="setTab('customers')"
                class="group text-left col-span-2 sm:col-span-1 bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-5 shadow-sm hover:border-[#2C7A2C]/50 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-400">Customers</span>

                </div>
                <span class="block text-2xl sm:text-3xl font-bold text-gray-900 mt-2 sm:mt-3">{{ $totalUsers }}</span>
                <span class="block text-[11px] sm:text-xs text-gray-500 mt-1">Registered users</span>
            </button>
        </div>

        <!-- Highlighted Expiry Alert Section (30 Days or Less) -->
        <div id="expiring-section"
            class="mb-5 sm:mb-7 bg-white rounded-2xl shadow-sm overflow-hidden {{ ($expiringProducts ?? collect())->isNotEmpty() ? 'border-2 border-[#C8102E] ring-4 ring-red-50' : 'border border-gray-200/80' }}">
            @if (($expiringProducts ?? collect())->isNotEmpty())
                <div
                    class="px-4 py-4 sm:px-6 sm:py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-red-50/60 via-white to-white">
                    <div class="flex items-start gap-3.5">

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm sm:text-base font-bold text-gray-900">
                                    Expiry Alert: {{ $expiringCount }} Product(s) Expiring Within 30 Days
                                </h2>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#C8102E] border border-red-200/80">
                                    Action Needed
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                Products below are expired or within 30 days of their expire date (visible to admins
                                only).
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.expiring.email') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-xl text-xs sm:text-sm font-semibold text-white shadow-sm hover:brightness-95 transition-all"
                            style="background:#C8102E;">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <span>Email Expiry Report</span>
                        </button>
                    </form>
                </div>

                <!-- Mobile Expiry Cards -->
                <div class="md:hidden divide-y divide-gray-100">
                    @foreach ($expiringProducts as $exp)
                        <div class="p-4 space-y-3">
                            <div class="flex items-start gap-3">
                                @if (!empty($exp['image_1']))
                                    <img src="{{ asset('storage/' . $exp['image_1']) }}" alt="{{ $exp['name'] }}"
                                        class="w-14 h-14 rounded-xl object-contain p-1 bg-white border border-gray-200 shadow-2xs shrink-0" />
                                @endif
                                <div class="min-w-0 flex-1">
                                    @if (!empty($exp['show_url']))
                                        <a href="{{ $exp['show_url'] }}" target="_blank"
                                            class="font-bold text-sm text-gray-900 hover:text-[#2C7A2C] line-clamp-2 transition-colors">
                                            {{ $exp['name'] }}
                                        </a>
                                    @else
                                        <div class="font-bold text-sm text-gray-900 line-clamp-2">{{ $exp['name'] }}
                                        </div>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-0.5">
                                        {{ $exp['brand'] ?: '—' }}{{ !empty($exp['size_weight']) ? ' · ' . $exp['size_weight'] : '' }}{{ !empty($exp['origin']) ? ' · ' . $exp['origin'] : '' }}
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[11px] text-gray-600">
                                        <span
                                            class="font-mono bg-gray-100 px-2 py-0.5 rounded-md text-gray-700">{{ $exp['product_code'] }}</span>
                                        <span>{{ $exp['section_label'] }} &middot; {{ $exp['category'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold" style="color:#2C7A2C;">
                                    Rs. {{ number_format((float) ($exp['selling_price'] ?? 0), 2) }}
                                </span>
                                <span class="text-gray-500 font-medium">
                                    {{ $exp['quantity'] }} in stock
                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $exp['days_remaining'] <= 7 ? 'bg-red-50 text-[#C8102E] border border-red-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ $exp['days_remaining'] <= 7 ? 'bg-[#C8102E]' : 'bg-amber-500' }}"></span>
                                    @if ($exp['days_remaining'] < 0)
                                        Expired {{ abs($exp['days_remaining']) }}d ago
                                    @elseif ($exp['days_remaining'] === 0)
                                        Expires today
                                    @else
                                        {{ $exp['days_remaining'] }}d left
                                    @endif
                                </span>
                            </div>

                            <div
                                class="rounded-xl bg-gray-50 border border-gray-100 px-3 py-2 flex items-center justify-between text-[11px] tabular-nums">
                                <span class="text-gray-500">Mfg: <strong
                                        class="text-gray-700">{{ $exp['manufacture_date'] ? $exp['manufacture_date']->format('Y-m-d') : '—' }}</strong></span>
                                <span class="text-[#C8102E] font-bold">Exp:
                                    {{ $exp['expire_date']->format('Y-m-d') }}</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                @if (!empty($exp['show_url']))
                                    <a href="{{ $exp['show_url'] }}" target="_blank"
                                        class="w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-center text-xs font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                        View Product &nearr;
                                    </a>
                                @endif
                                <button type="button" @click="setTab('{{ $exp['tab'] }}')"
                                    class="w-full py-2 px-3 rounded-xl border border-emerald-200 bg-emerald-50 text-xs font-semibold text-[#2C7A2C] hover:bg-emerald-100 transition-colors {{ empty($exp['show_url']) ? 'col-span-2' : '' }}">
                                    Manage &rarr;
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Expiry Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr
                                class="bg-gray-50/90 text-[11px] uppercase tracking-wider text-gray-500 border-b border-gray-100">
                                <th class="py-3 px-5 font-semibold">Product</th>
                                <th class="py-3 px-4 font-semibold">Section / Code</th>
                                <th class="py-3 px-4 font-semibold">Price &amp; Stock</th>
                                <th class="py-3 px-4 font-semibold">Manufacture</th>
                                <th class="py-3 px-4 font-semibold">Expire Date</th>
                                <th class="py-3 px-4 font-semibold">Status</th>
                                <th class="py-3 px-5 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($expiringProducts as $exp)
                                <tr class="transition-colors hover:bg-gray-50/70">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3.5">
                                            @if (!empty($exp['image_1']))
                                                <img src="{{ asset('storage/' . $exp['image_1']) }}"
                                                    alt="{{ $exp['name'] }}"
                                                    class="w-12 h-12 rounded-xl object-contain p-1 bg-white border border-gray-200 shadow-2xs shrink-0" />
                                            @endif
                                            <div class="min-w-0">
                                                @if (!empty($exp['show_url']))
                                                    <a href="{{ $exp['show_url'] }}" target="_blank"
                                                        class="font-bold text-sm text-gray-900 hover:text-[#2C7A2C] block truncate max-w-[230px] transition-colors">
                                                        {{ $exp['name'] }}
                                                    </a>
                                                @else
                                                    <span
                                                        class="font-bold text-sm text-gray-900 block truncate max-w-[230px]">{{ $exp['name'] }}</span>
                                                @endif
                                                <span class="text-xs text-gray-500 block mt-0.5">
                                                    {{ $exp['brand'] ?: '—' }}{{ !empty($exp['size_weight']) ? ' · ' . $exp['size_weight'] : '' }}{{ !empty($exp['origin']) ? ' · ' . $exp['origin'] : '' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-xs text-gray-800">{{ $exp['section_label'] }}
                                        </div>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            <span
                                                class="font-mono bg-gray-100 px-1.5 py-0.5 rounded text-[11px] text-gray-700">{{ $exp['product_code'] }}</span>
                                            <span class="ml-1">{{ $exp['category'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-bold text-sm tabular-nums" style="color:#2C7A2C;">Rs.
                                            {{ number_format((float) ($exp['selling_price'] ?? 0), 2) }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5">{{ $exp['quantity'] }} in stock
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs text-gray-600 whitespace-nowrap tabular-nums">
                                        {{ $exp['manufacture_date'] ? $exp['manufacture_date']->format('Y-m-d') : '—' }}
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap tabular-nums">
                                        <span
                                            class="text-xs font-bold text-[#C8102E] bg-red-50/80 px-2.5 py-1 rounded-lg border border-red-100">
                                            {{ $exp['expire_date']->format('Y-m-d') }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $exp['days_remaining'] <= 7 ? 'bg-red-50 text-[#C8102E] border border-red-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                            <span
                                                class="w-1.5 h-1.5 rounded-full {{ $exp['days_remaining'] <= 7 ? 'bg-[#C8102E]' : 'bg-amber-500' }}"></span>
                                            @if ($exp['days_remaining'] < 0)
                                                Expired {{ abs($exp['days_remaining']) }} day(s) ago
                                            @elseif ($exp['days_remaining'] === 0)
                                                Expires today
                                            @else
                                                {{ $exp['days_remaining'] }} day(s) left
                                            @endif
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            @if (!empty($exp['show_url']))
                                                <a href="{{ $exp['show_url'] }}" target="_blank"
                                                    class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                                    View &nearr;
                                                </a>
                                            @endif
                                            <button type="button" @click="setTab('{{ $exp['tab'] }}')"
                                                class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-xs font-semibold text-[#2C7A2C] hover:bg-emerald-100 transition-colors">
                                                Manage &rarr;
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
        @endif

        <!-- Dashboard Workspace: Left Column Menu + Main Content -->
        @php
            $adminTabs = [
                'overview' => ['label' => 'Overview & Banners', 'count' => null],
                'links' => ['label' => 'Storefront Links', 'count' => ($customSections ?? collect())->count()],
                'gallery' => ['label' => 'Collection Gallery', 'count' => ($galleryItems ?? collect())->count()],
                'foods' => ['label' => 'Foods', 'count' => $foods->count()],
                'perfumes' => ['label' => 'Perfumes', 'count' => $perfumes->count()],
                'toys' => ['label' => 'Toys', 'count' => $toys->count()],
                'cosmetics' => ['label' => 'Cosmetics', 'count' => $cosmetics->count()],
            ];
            foreach ($customSections ?? [] as $sec) {
                $adminTabs['section-' . $sec->id] = [
                    'label' => $sec->name,
                    'count' => $sec->products->count(),
                ];
            }
            $adminTabs['orders'] = ['label' => 'Orders', 'count' => $totalOrders];
            $adminTabs['customers'] = ['label' => 'Customers', 'count' => $totalUsers];
        @endphp

        <div class="flex flex-col lg:flex-row lg:items-start gap-4 sm:gap-5">
            <!-- Sticky Mobile Horizontal Pill Nav / Desktop Left Column Menu -->
            <aside class="w-full lg:w-56 shrink-0 sticky top-2 z-30 lg:top-6">
                <nav aria-label="Dashboard menu"
                    class="bg-white/95 backdrop-blur-md lg:bg-white rounded-2xl border border-gray-200/80 shadow-sm p-2 lg:p-3">
                    <div class="hidden lg:block px-3 pt-1 pb-2.5 mb-1.5 border-b border-gray-100">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                            Navigation
                        </span>
                    </div>
                    <div class="flex lg:flex-col gap-1.5 lg:gap-1 overflow-x-auto lg:overflow-visible pb-0.5 lg:pb-0">
                        @foreach ($adminTabs as $key => $item)
                            <button type="button" @click="setTab('{{ $key }}')"
                                :class="tab === '{{ $key }}' ? 'text-white shadow-sm' :
                                    'text-gray-700 bg-gray-50/70 lg:bg-transparent hover:bg-gray-100 lg:hover:bg-gray-50 hover:text-gray-900'"
                                :style="tab === '{{ $key }}' ? 'background:#2C7A2C;' : ''"
                                class="shrink-0 lg:w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-left whitespace-nowrap transition-all">
                                <span class="lg:truncate">{{ $item['label'] }}</span>
                                @if (!is_null($item['count']))
                                    <span
                                        :class="tab === '{{ $key }}' ? 'bg-white/20 text-white' :
                                            'bg-gray-200/70 lg:bg-gray-100 text-gray-600'"
                                        class="px-2 py-0.5 rounded-full text-[11px] sm:text-xs font-bold tabular-nums shrink-0 transition-colors">
                                        {{ $item['count'] }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </nav>
            </aside>

            <!-- Main Content Column -->
            <div class="flex-1 min-w-0">

                <!-- TAB 1: Overview, Snowflakes & Hero Banners -->
                <div x-show="tab === 'overview'" x-cloak class="space-y-5 sm:space-y-8">
                    <!-- Storefront Effects: Christmas Snowflakes -->
                    <div
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div
                                class="w-11 h-11 rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 shrink-0 text-xl">
                                &#10052;
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900">Christmas Snowflakes</h2>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $snowflakesEnabled ?? false ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                        {{ $snowflakesEnabled ?? false ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                    Show gentle falling snowflakes across the storefront for the Christmas season.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('admin.settings.snowflakes') }}" method="POST"
                            class="w-full sm:w-auto shrink-0">
                            @csrf
                            <input type="hidden" name="enabled"
                                value="{{ $snowflakesEnabled ?? false ? '0' : '1' }}">
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:brightness-95 transition-all"
                                style="background:{{ $snowflakesEnabled ?? false ? '#C8102E' : '#2C7A2C' }};">
                                <span>{{ $snowflakesEnabled ?? false ? 'Disable Snowflakes' : 'Enable Snowflakes' }}</span>
                            </button>
                        </form>
                    </div>

                    <!-- Storefront Effects: Halloween Theme (October) -->
                    <div
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <div
                                class="w-11 h-11 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-600 shrink-0 text-xl">
                                &#127875;
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900">Halloween Theme</h2>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-50 text-orange-700 border border-orange-200">
                                        October
                                    </span>
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $halloweenEnabled ?? false ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                        {{ $halloweenEnabled ?? false ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                    Activate a spooky Halloween theme with autumn embers, bats, spiderweb corners, and festive orange &amp; midnight accents across the user storefront.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('admin.settings.halloween') }}" method="POST"
                            class="w-full sm:w-auto shrink-0">
                            @csrf
                            <input type="hidden" name="enabled"
                                value="{{ $halloweenEnabled ?? false ? '0' : '1' }}">
                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-sm hover:brightness-95 transition-all"
                                style="background:{{ $halloweenEnabled ?? false ? '#C8102E' : '#EA580C' }};">
                                <span>{{ $halloweenEnabled ?? false ? 'Disable Halloween' : 'Enable Halloween' }}</span>
                            </button>
                        </form>
                    </div>

                    <!-- Homepage Hero Banners (4 Rotating Slides) -->
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6">
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-6 border-b border-gray-100">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-gray-900">Homepage Hero Banners</h2>
                                <p class="text-sm text-gray-500 mt-0.5">Manage the 4 rotating promotional banner slides
                                    displayed at the top of the homepage.</p>
                            </div>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-600 self-start sm:self-auto">
                                4 Rotating Slides &middot; Display Only
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @for ($slot = 1; $slot <= 4; $slot++)
                                @php
                                    $banner = ($banners ?? collect())->get($slot);
                                    $isActive = $banner?->is_active ?? true;
                                @endphp
                                <form action="{{ route('admin.banners.update', $slot) }}" method="POST"
                                    enctype="multipart/form-data"
                                    class="rounded-2xl border border-gray-200 p-5 bg-gray-50/60 flex flex-col justify-between gap-4 hover:border-gray-300 transition-colors">
                                    @csrf

                                    <div class="space-y-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-lg bg-white border border-gray-200 text-xs font-bold uppercase tracking-wider text-gray-800 shadow-2xs">
                                                    Slide {{ $slot }}
                                                </span>
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                                    {{ $isActive ? 'Visible' : 'Hidden' }}
                                                </span>
                                            </div>
                                            <label
                                                class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer select-none">
                                                <input type="checkbox" name="is_active" value="1"
                                                    {{ $isActive ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded border-gray-300 text-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                <span>Active</span>
                                            </label>
                                        </div>

                                        <div
                                            class="relative aspect-[16/6] rounded-xl overflow-hidden bg-gray-200 border border-gray-200/90">
                                            @if ($banner && $banner->image_path)
                                                <img src="{{ asset('storage/' . $banner->image_path) }}"
                                                    alt="Slide {{ $slot }}"
                                                    class="w-full h-full object-cover {{ $isActive ? '' : 'opacity-50 grayscale' }}" />
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center text-xs font-medium text-gray-400">
                                                    No banner uploaded
                                                </div>
                                            @endif
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Banner
                                                Image</label>
                                            <input type="file" name="image" accept="image/*"
                                                class="block w-full rounded-xl border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Caption
                                                Title
                                                (optional)</label>
                                            <input type="text" name="title" value="{{ $banner?->title }}"
                                                placeholder="e.g. Authentic Italian &amp; British Fine Foods"
                                                class="w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl text-white text-sm font-semibold shadow-sm hover:brightness-95 transition-all"
                                        style="background:#2C7A2C;">
                                        Save Slide {{ $slot }}
                                    </button>
                                </form>
                            @endfor
                        </div>
                    </div>

                    <!-- About Us Page Images -->
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <div class="border-b border-gray-100 pb-4 mb-6">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">About Us Page Images</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Update the hero image and the 3 showroom photos
                                displayed
                                on the About Us page.</p>
                        </div>

                        @php
                            $aboutLabels = [
                                'about_hero_image' => 'Hero Right Image',
                                'about_gallery_1' => 'Showroom Featured (Daytime)',
                                'about_gallery_2' => 'Showroom Evening View',
                                'about_gallery_3' => 'Showroom Roadside View',
                            ];
                        @endphp

                        <form action="{{ route('admin.settings.about-images') }}" method="POST"
                            enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                @foreach ($aboutLabels as $key => $label)
                                    <div class="rounded-xl border border-gray-200 p-4 bg-gray-50/60 space-y-3">
                                        <span
                                            class="block text-xs font-bold uppercase tracking-wider text-gray-700">{{ $label }}</span>
                                        <div
                                            class="aspect-[4/3] rounded-xl overflow-hidden bg-white border border-gray-200">
                                            <img src="{{ asset($aboutImages[$key] ?? '') }}"
                                                alt="{{ $label }}" class="w-full h-full object-cover" />
                                        </div>
                                        <input type="file" name="{{ $key }}" accept="image/*"
                                            class="block w-full rounded-xl border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-white text-sm font-semibold shadow-sm hover:brightness-95 transition-all"
                                    style="background:#2C7A2C;">
                                    Save About Us Images
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- TAB: Collection Gallery (Explore Our Collection 2-Row Marquee) -->
                <div x-show="tab === 'gallery'" x-cloak class="space-y-6">
                    <!-- Add New Gallery Tile -->
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-1">Add Collection Gallery Tile</h2>
                        <p class="text-sm text-gray-500 mb-5">Add a new photo tile to the "Explore Our Collection"
                            scrolling
                            showcase on the homepage.</p>

                        <form action="{{ route('admin.gallery.store') }}" method="POST"
                            enctype="multipart/form-data"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end text-sm">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Label *</label>
                                <input type="text" name="label" required placeholder="e.g. Italian Coffee"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Row *</label>
                                <select name="row_number"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                    <option value="1">Row 1 (Scrolls Left)</option>
                                    <option value="2">Row 2 (Scrolls Right)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Order</label>
                                <input type="number" name="sort_order" min="0" value="9"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Image *</label>
                                <input type="file" name="image" accept="image/*" required
                                    class="w-full rounded-xl border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                            </div>
                            <div>
                                <button type="submit"
                                    class="w-full py-2.5 px-5 rounded-xl text-white font-semibold shadow-sm hover:brightness-95 transition-all"
                                    style="background:#2C7A2C;">
                                    Add Tile
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Existing Gallery Tiles Grid -->
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <div class="border-b border-gray-100 pb-4 mb-5">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Homepage Collection Gallery
                                ({{ ($galleryItems ?? collect())->count() }})</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Change any image, label, row, or visibility shown
                                in
                                "Explore Our Collection".</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach ($galleryItems ?? [] as $gItem)
                                <div class="rounded-xl border border-gray-200 p-4 bg-gray-50/50 space-y-3 text-sm">
                                    <form action="{{ route('admin.gallery.update', $gItem) }}" method="POST"
                                        enctype="multipart/form-data" class="space-y-3">
                                        @csrf
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold uppercase tracking-wider text-gray-600">Row
                                                {{ $gItem->row_number }} &middot; #{{ $gItem->sort_order }}</span>
                                            <label
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 cursor-pointer">
                                                <input type="checkbox" name="is_active" value="1"
                                                    {{ $gItem->is_active ? 'checked' : '' }}
                                                    class="rounded border-gray-300 text-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                <span>Active</span>
                                            </label>
                                        </div>

                                        <div
                                            class="aspect-[16/10] rounded-xl overflow-hidden bg-white border border-gray-200">
                                            <img src="{{ asset('storage/' . $gItem->image_path) }}"
                                                alt="{{ $gItem->label }}" class="w-full h-full object-cover" />
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Label</label>
                                            <input type="text" name="label" value="{{ $gItem->label }}"
                                                required
                                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label
                                                    class="block text-xs font-semibold text-gray-600 mb-1">Row</label>
                                                <select name="row_number"
                                                    class="w-full rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold">
                                                    <option value="1"
                                                        {{ $gItem->row_number === 1 ? 'selected' : '' }}>
                                                        Row 1</option>
                                                    <option value="2"
                                                        {{ $gItem->row_number === 2 ? 'selected' : '' }}>
                                                        Row 2</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-xs font-semibold text-gray-600 mb-1">Order</label>
                                                <input type="number" name="sort_order" min="0"
                                                    value="{{ $gItem->sort_order }}"
                                                    class="w-full rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs" />
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Change
                                                Image</label>
                                            <input type="file" name="image" accept="image/*"
                                                class="w-full text-xs text-gray-600" />
                                        </div>

                                        <button type="submit"
                                            class="w-full py-2 px-4 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all"
                                            style="background:#2C7A2C;">
                                            Save Tile
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.gallery.destroy', $gItem) }}" method="POST"
                                        onsubmit="return confirm('Delete gallery tile {{ addslashes($gItem->label) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full py-1.5 px-4 rounded-xl border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Foods -->
                <div x-show="tab === 'foods'" x-cloak>
                    @include('admin._catalog-section', [
                        'type' => 'foods',
                        'label' => 'Foods',
                        'singular' => 'Food Item',
                        'items' => $foods,
                        'showRoute' => 'products.show',
                        'publicUrl' => url('/products'),
                    ])
                </div>

                <!-- TAB 3: Perfumes -->
                <div x-show="tab === 'perfumes'" x-cloak>
                    @include('admin._catalog-section', [
                        'type' => 'perfumes',
                        'label' => 'Perfumes',
                        'singular' => 'Perfume',
                        'items' => $perfumes,
                        'showRoute' => 'perfumes.show',
                        'publicUrl' => route('perfumes.index'),
                    ])
                </div>

                <!-- TAB 4: Toys -->
                <div x-show="tab === 'toys'" x-cloak>
                    @include('admin._catalog-section', [
                        'type' => 'toys',
                        'label' => 'Toys',
                        'singular' => 'Toy',
                        'items' => $toys,
                        'showRoute' => 'toys.show',
                        'publicUrl' => route('toys.index'),
                    ])
                </div>

                <!-- TAB 5: Cosmetics -->
                <div x-show="tab === 'cosmetics'" x-cloak>
                    @include('admin._catalog-section', [
                        'type' => 'cosmetics',
                        'label' => 'Cosmetics',
                        'singular' => 'Cosmetic',
                        'items' => $cosmetics,
                        'showRoute' => 'cosmetics.show',
                        'publicUrl' => route('cosmetics.index'),
                    ])
                </div>

                <!-- TAB: Storefront Links (Custom Navbar Categories) -->
                <div x-show="tab === 'links'" x-cloak class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-1">Add Store Link</h2>
                        <p class="text-sm text-gray-500 mb-5">Create a new category link in the main website header
                            (for example: Cloths, Shoes, Electronics) with its own catalog page and products.</p>

                        <form action="{{ route('admin.sections.store') }}" method="POST"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end text-sm">
                            @csrf
                            <div class="lg:col-span-4">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Link Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Cloths"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                            </div>
                            <div class="lg:col-span-5">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Subtitle
                                    (optional)</label>
                                <input type="text" name="description"
                                    placeholder="e.g. Stylish apparel and accessories."
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                            </div>
                            <div class="sm:col-span-2 lg:col-span-3">
                                <button type="submit"
                                    class="w-full py-2.5 px-5 rounded-xl text-white font-semibold shadow-sm hover:brightness-95 transition-all"
                                    style="background:#2C7A2C;">
                                    Add Storefront Link
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <div class="border-b border-gray-100 pb-4 mb-5">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Active &amp; Custom Links
                                ({{ ($customSections ?? collect())->count() }})</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Edit link names, toggle visibility on the website
                                header, or manage each link's products.</p>
                        </div>

                        <div class="space-y-3">
                            @forelse ($customSections ?? [] as $sec)
                                <div
                                    class="rounded-xl border border-gray-200 p-4 bg-gray-50/50 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
                                    <form action="{{ route('admin.sections.update', $sec) }}" method="POST"
                                        class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center text-sm">
                                        @csrf
                                        @method('PUT')
                                        <div class="sm:col-span-3">
                                            <label
                                                class="block text-[11px] font-semibold text-gray-500 mb-1">Name</label>
                                            <input type="text" name="name" value="{{ $sec->name }}"
                                                required
                                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-semibold focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                                        </div>
                                        <div class="sm:col-span-6">
                                            <label
                                                class="block text-[11px] font-semibold text-gray-500 mb-1">Subtitle</label>
                                            <input type="text" name="description"
                                                value="{{ $sec->description }}" placeholder="Optional description"
                                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                                        </div>
                                        <div class="sm:col-span-1 flex items-center sm:pt-4">
                                            <label
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 cursor-pointer py-1">
                                                <input type="checkbox" name="is_active" value="1"
                                                    {{ $sec->is_active ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded border-gray-300 text-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                <span>Visible</span>
                                            </label>
                                        </div>
                                        <div class="sm:col-span-2 flex justify-end sm:pt-4">
                                            <button type="submit"
                                                class="w-full sm:w-auto px-4 py-2.5 sm:py-1.5 rounded-lg text-white text-xs font-semibold shadow-sm hover:brightness-95"
                                                style="background:#2C7A2C;">
                                                Save
                                            </button>
                                        </div>
                                    </form>

                                    <div
                                        class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-2 shrink-0 xl:pt-4">
                                        <button type="button" @click="setTab('section-{{ $sec->id }}')"
                                            class="px-2.5 sm:px-3.5 py-2 sm:py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-[#2C7A2C] text-xs font-semibold hover:bg-emerald-100 transition-colors text-center">
                                            Products ({{ $sec->products->count() }})
                                        </button>
                                        <a href="{{ route('custom-sections.index', $sec->slug) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="px-2.5 sm:px-3.5 py-2 sm:py-1.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-xs font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors text-center">
                                            View &nearr;
                                        </a>
                                        <form action="{{ route('admin.sections.destroy', $sec) }}" method="POST"
                                            onsubmit="return confirm('Delete link {{ addslashes($sec->name) }} and all its products?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full px-2.5 sm:px-3.5 py-2 sm:py-1.5 rounded-lg border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="py-10 text-center text-sm text-gray-500">
                                    No custom storefront links added yet. Add one above (e.g. Cloths).
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Dynamic Tabs for Each Admin-Defined Storefront Link -->
                @foreach ($customSections ?? [] as $sec)
                    <div x-show="tab === 'section-{{ $sec->id }}'" x-cloak>
                        @include('admin._catalog-section', [
                            'type' => 'section-' . $sec->id,
                            'customSection' => $sec,
                            'label' => $sec->name,
                            'singular' => \Illuminate\Support\Str::singular($sec->name),
                            'items' => $sec->products,
                            'showRoute' => 'custom-sections.show',
                            'publicUrl' => route('custom-sections.index', $sec->slug),
                        ])
                    </div>
                @endforeach

                <!-- TAB 6: Orders & Statuses -->
                <div x-show="tab === 'orders'" x-cloak
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div
                        class="px-4 py-4 sm:px-6 sm:py-6 border-b border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-xl font-bold text-gray-900">All Customer Orders
                                ({{ $totalOrders }})
                            </h2>
                            <p class="text-xs sm:text-base text-gray-500 mt-1">Verify bank transfer receipts, update
                                order
                                statuses, or view order details.</p>
                        </div>
                    </div>

                    <!-- Mobile Order Cards -->
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            <div class="p-4 space-y-3 text-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <a href="{{ route('orders.show', $order) }}" target="_blank"
                                            class="font-bold text-gray-900 hover:text-[#2C7A2C] underline">
                                            {{ $order->order_number }}
                                        </a>
                                        <div class="text-[11px] text-gray-400 mt-0.5">
                                            {{ $order->created_at?->format('M d, Y h:i A') }}
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="font-bold text-sm" style="color:#2C7A2C;">
                                            Rs. {{ number_format((float) $order->total_amount, 2) }}
                                        </div>
                                        <div class="text-[11px] text-gray-500">
                                            {{ collect($order->items ?? [])->sum('quantity') }} item(s)
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-gray-50/80 border border-gray-100 p-3 space-y-1 text-xs">
                                    <div class="font-semibold text-gray-800">{{ $order->customer_name }}</div>
                                    <div>
                                        <a href="tel:{{ $order->customer_phone }}"
                                            class="text-[#2C7A2C] font-medium underline">
                                            {{ $order->customer_phone }}
                                        </a>
                                    </div>
                                    <div class="text-gray-500 leading-snug">{{ $order->shipping_address }}</div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                                        class="flex-1 min-w-[130px]">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                            onchange="window.adminNotify && window.adminNotify('Updating order status...', 'info', 'Orders'); this.form.submit()"
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold capitalize focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                            @foreach ($orderStatuses as $status)
                                                <option value="{{ $status }}"
                                                    {{ $order->status === $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    @if ($order->receipt_image)
                                        <a href="{{ route('orders.receipt', $order) }}" target="_blank"
                                            class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                            Receipt
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                                        onsubmit="return confirm('Delete order {{ $order->order_number }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-2 rounded-xl border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 px-6 text-center text-sm text-gray-500">
                                No orders placed yet.
                            </div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                                    <th class="py-3 px-4 font-semibold">Order #</th>
                                    <th class="py-3 px-4 font-semibold">Customer</th>
                                    <th class="py-3 px-4 font-semibold">Items</th>
                                    <th class="py-3 px-4 font-semibold">Total</th>
                                    <th class="py-3 px-4 font-semibold">Receipt</th>
                                    <th class="py-3 px-4 font-semibold">Status</th>
                                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($orders as $order)
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-gray-900 whitespace-nowrap">
                                            <a href="{{ route('orders.show', $order) }}" target="_blank"
                                                class="hover:text-[#2C7A2C] underline">
                                                {{ $order->order_number }}
                                            </a>
                                            <div class="text-xs font-normal text-gray-400 mt-0.5">
                                                {{ $order->created_at?->format('M d, Y h:i A') }}</div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-gray-800">{{ $order->customer_name }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $order->customer_phone }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[200px]">
                                                {{ $order->shipping_address }}</div>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600 whitespace-nowrap">
                                            {{ collect($order->items ?? [])->sum('quantity') }} item(s)
                                        </td>
                                        <td class="py-3.5 px-4 font-bold whitespace-nowrap" style="color:#2C7A2C;">
                                            Rs. {{ number_format((float) $order->total_amount, 2) }}
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($order->receipt_image)
                                                <a href="{{ route('orders.receipt', $order) }}" target="_blank"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                                    View Receipt &nearr;
                                                </a>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                                                class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status"
                                                    onchange="window.adminNotify && window.adminNotify('Updating order status...', 'info', 'Orders'); this.form.submit()"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold capitalize focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                    @foreach ($orderStatuses as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $order->status === $status ? 'selected' : '' }}>
                                                            {{ ucfirst($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <form action="{{ route('admin.orders.destroy', $order) }}"
                                                method="POST"
                                                onsubmit="return confirm('Delete order {{ $order->order_number }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-12 px-6 text-center text-gray-500">No orders
                                            placed yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 7: Customers (Name, Email & Profile Photo Edit/Delete) -->
                <div x-show="tab === 'customers'" x-cloak
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div
                        class="px-4 py-4 sm:px-6 sm:py-6 border-b border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-xl font-bold text-gray-900">Customers ({{ $totalUsers }})
                            </h2>
                            <p class="text-xs sm:text-base text-gray-500 mt-1">Edit customer names, emails, profile
                                photos, or
                                remove accounts.</p>
                        </div>
                    </div>

                    <!-- Mobile Customer Cards -->
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            @php
                                $cPayload = [
                                    'id' => $customer->id,
                                    'name' => $customer->name,
                                    'email' => $customer->email,
                                    'photo_url' => $customer->profile_photo_url,
                                    'has_photo' => (bool) $customer->profile_photo_path,
                                    'update_url' => route('admin.customers.update', $customer),
                                ];
                            @endphp
                            <div class="p-4 space-y-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $customer->profile_photo_url }}" alt="{{ $customer->name }}"
                                        class="w-11 h-11 rounded-full object-cover border border-gray-200 bg-gray-100 shrink-0" />
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-gray-900 truncate">
                                            {{ $customer->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">{{ $customer->email }}</div>
                                        <div class="text-[11px] text-gray-400 mt-0.5">Joined
                                            {{ $customer->created_at?->format('M d, Y') }}</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" @click="openCustomerEdit({{ Js::from($cPayload) }})"
                                        class="w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                        onsubmit="return confirm('Delete customer {{ addslashes($customer->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full py-2 px-3 rounded-xl border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 px-6 text-center text-sm text-gray-500">
                                No customers registered yet.
                            </div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                                    <th class="py-3 px-4 font-semibold">Customer</th>
                                    <th class="py-3 px-4 font-semibold">Email</th>
                                    <th class="py-3 px-4 font-semibold">Joined</th>
                                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($customers as $customer)
                                    @php
                                        $cPayload = [
                                            'id' => $customer->id,
                                            'name' => $customer->name,
                                            'email' => $customer->email,
                                            'photo_url' => $customer->profile_photo_url,
                                            'has_photo' => (bool) $customer->profile_photo_path,
                                            'update_url' => route('admin.customers.update', $customer),
                                        ];
                                    @endphp
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $customer->profile_photo_url }}"
                                                    alt="{{ $customer->name }}"
                                                    class="w-11 h-11 rounded-full object-cover border border-gray-200 bg-gray-100 shrink-0" />
                                                <span
                                                    class="font-semibold text-gray-900">{{ $customer->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600">{{ $customer->email }}</td>
                                        <td class="py-3.5 px-4 text-gray-500 whitespace-nowrap">
                                            {{ $customer->created_at?->format('M d, Y') }}</td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <button type="button"
                                                    @click="openCustomerEdit({{ Js::from($cPayload) }})"
                                                    class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-xs font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                                    Edit
                                                </button>
                                                <form action="{{ route('admin.customers.destroy', $customer) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete customer {{ addslashes($customer->name) }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 px-6 text-center text-gray-500">No customers
                                            registered yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Customer Modal -->
        <div x-show="editCustomerOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-4 overflow-y-auto">
            <div @click.outside="editCustomerOpen = false"
                class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md max-h-[92vh] overflow-y-auto p-4 sm:p-6">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                    <h3 class="text-base font-bold text-gray-900">Edit Customer</h3>
                    <button type="button" @click="editCustomerOpen = false"
                        class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
                </div>

                <form :action="customerEditing.update_url" method="POST" enctype="multipart/form-data"
                    class="space-y-4 text-sm">
                    @csrf
                    @method('PUT')

                    <div class="flex items-center gap-4">
                        <img :src="customerEditing.photo_url"
                            class="w-14 h-14 rounded-full object-cover border border-gray-200 bg-gray-100 shrink-0" />
                        <div class="flex-1 space-y-1.5">
                            <label class="block text-xs font-semibold text-gray-700">Profile Photo</label>
                            <input type="file" name="profile_photo" accept="image/*"
                                class="w-full rounded-xl border border-gray-200 bg-white px-2 py-1 text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                            <label x-show="customerEditing.has_photo"
                                class="inline-flex items-center gap-1.5 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_photo" value="1"
                                    class="rounded border-gray-300 text-red-600" />
                                <span>Remove current photo</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Full Name *</label>
                        <input type="text" name="name" x-model="customerEditing.name" required
                            class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="customerEditing.email" required
                            class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-sm focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>

                    <div class="flex gap-2 pt-3 border-t border-gray-100 sm:justify-end">
                        <button type="button" @click="editCustomerOpen = false"
                            class="flex-1 sm:flex-initial px-4 py-2.5 sm:py-2 rounded-xl border border-gray-200 font-semibold text-gray-600 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 sm:flex-initial px-5 py-2.5 sm:py-2 rounded-xl text-white font-semibold shadow-sm hover:brightness-95"
                            style="background:#2C7A2C;">
                            Save Customer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Admin Floating JS Notification Toasts -->
        @php
            $adminFlashSuccess = session('success');
            $adminFlashErrors = $errors->all();
        @endphp
        <div x-data="{
            toasts: [],
            add(detail) {
                const id = Date.now() + Math.random();
                const type = detail.type || 'success';
                const title = detail.title || (type === 'error' ? 'Action Failed' : (type === 'info' ? 'Notice' : 'Success'));
                const toast = { id, type, title, message: detail.message || '' };
                this.toasts.push(toast);
                setTimeout(() => this.remove(id), detail.duration || 4500);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }" x-init="window.adminNotify = (message, type = 'success', title = '', duration = 4500) => {
            window.dispatchEvent(new CustomEvent('admin-notify', { detail: { message, type, title, duration } }));
        };
        const flashSuccess = {{ Js::from($adminFlashSuccess) }};
        const flashErrors = {{ Js::from($adminFlashErrors) }};
        if (flashSuccess) {
            $nextTick(() => window.adminNotify(flashSuccess, 'success', 'Saved'));
        }
        flashErrors.forEach((err) => {
            $nextTick(() => window.adminNotify(err, 'error', 'Validation Error'));
        });" @admin-notify.window="add($event.detail)"
            class="fixed top-3 left-3 right-3 sm:left-auto sm:top-5 sm:right-5 z-50 flex flex-col gap-2.5 sm:w-96 pointer-events-none">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 translate-x-4 scale-95"
                    :class="{
                        'border-emerald-200': toast.type === 'success',
                        'border-red-200': toast.type === 'error',
                        'border-sky-200': toast.type === 'info'
                    }"
                    class="pointer-events-auto flex items-center gap-3 bg-white/95 backdrop-blur-md border rounded-2xl px-4 py-3.5 shadow-lg">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold leading-snug"
                            :class="{
                                'text-[#2C7A2C]': toast.type === 'success',
                                'text-[#C8102E]': toast.type === 'error',
                                'text-sky-700': toast.type === 'info'
                            }"
                            x-text="toast.message"></p>
                    </div>
                    <button type="button" @click="remove(toast.id)" aria-label="Close notification"
                        class="p-1 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>
    </section>
</x-layout>

<x-layout :minimalHeader="true">
    @php
        $customSectionTabs = ($customSections ?? collect())->map(fn($s) => 'section-' . $s->id)->all();
        $validTabs = array_merge(
            [
                'foods',
                'perfumes',
                'toys',
                'cosmetics',
                'orders',
                'completed_orders',
                'cancelled_orders',
                'customers',
                'overview',
                'links',
                'gallery',
            ],
            $customSectionTabs,
        );
    @endphp
    <style>
        /* Comprehensive Dark Mode theme for Admin Dashboard (matches storefront #0a0f0d / #121916 / #19221e palette) */
        .dark #admin-dashboard .bg-white,
        .dark #admin-dashboard .bg-white\/95 {
            background-color: #121916 !important;
        }

        .dark #admin-dashboard .bg-gray-50,
        .dark #admin-dashboard .bg-gray-50\/50,
        .dark #admin-dashboard .bg-gray-50\/60,
        .dark #admin-dashboard .bg-gray-50\/70,
        .dark #admin-dashboard .bg-gray-50\/80 {
            background-color: #19221e !important;
        }

        .dark #admin-dashboard .bg-gray-100,
        .dark #admin-dashboard .bg-gray-200,
        .dark #admin-dashboard .bg-gray-200\/70 {
            background-color: rgba(255, 255, 255, 0.08) !important;
        }

        .dark #admin-dashboard .bg-gray-300 {
            background-color: rgba(255, 255, 255, 0.22) !important;
        }

        .dark #admin-dashboard input[type="file"]::file-selector-button {
            background-color: rgba(16, 185, 129, 0.16) !important;
            color: #6ee7b7 !important;
        }

        .dark #admin-dashboard .hover\:bg-gray-50:hover,
        .dark #admin-dashboard .hover\:bg-gray-50\/60:hover,
        .dark #admin-dashboard .hover\:bg-gray-100:hover,
        .dark #admin-dashboard .hover\:bg-gray-200:hover,
        .dark #admin-dashboard .hover\:bg-gray-200\/80:hover {
            background-color: rgba(255, 255, 255, 0.1) !important;
        }

        .dark #admin-dashboard .border-gray-100,
        .dark #admin-dashboard .border-gray-200,
        .dark #admin-dashboard .border-gray-200\/80,
        .dark #admin-dashboard .border-gray-200\/90,
        .dark #admin-dashboard .border-gray-300 {
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .dark #admin-dashboard .divide-gray-100> :not([hidden])~ :not([hidden]) {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        .dark #admin-dashboard .text-gray-900 {
            color: #f9fafb !important;
        }

        .dark #admin-dashboard .text-gray-800 {
            color: #f3f4f6 !important;
        }

        .dark #admin-dashboard .text-gray-700 {
            color: #e5e7eb !important;
        }

        .dark #admin-dashboard .text-gray-600 {
            color: #d1d5db !important;
        }

        .dark #admin-dashboard .text-gray-500 {
            color: #9ca3af !important;
        }

        .dark #admin-dashboard .text-gray-400 {
            color: #9ca3af !important;
        }

        .dark #admin-dashboard input:not([type="checkbox"]):not([type="radio"]),
        .dark #admin-dashboard select,
        .dark #admin-dashboard textarea {
            background-color: #0f1613 !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #f3f4f6 !important;
            color-scheme: dark;
        }

        .dark #admin-dashboard input::placeholder,
        .dark #admin-dashboard textarea::placeholder {
            color: #6b7280 !important;
        }

        .dark #admin-dashboard [style*="color:#2C7A2C"],
        .dark #admin-dashboard [style*="color: #2C7A2C"],
        .dark #admin-dashboard .text-\[\#2C7A2C\] {
            color: #34d399 !important;
        }

        .dark #admin-dashboard .text-\[\#C8102E\],
        .dark #admin-dashboard .text-red-700,
        .dark #admin-dashboard .text-red-600 {
            color: #fb7185 !important;
        }

        .dark #admin-dashboard .bg-emerald-50,
        .dark #admin-dashboard .bg-emerald-50\/70 {
            background-color: rgba(16, 185, 129, 0.14) !important;
        }

        .dark #admin-dashboard .border-emerald-200,
        .dark #admin-dashboard .border-emerald-200\/70 {
            border-color: rgba(16, 185, 129, 0.3) !important;
        }

        .dark #admin-dashboard .text-emerald-700 {
            color: #6ee7b7 !important;
        }

        .dark #admin-dashboard .bg-red-50,
        .dark #admin-dashboard .bg-red-50\/70,
        .dark #admin-dashboard .bg-red-100 {
            background-color: rgba(244, 63, 94, 0.14) !important;
        }

        .dark #admin-dashboard .border-red-200 {
            border-color: rgba(244, 63, 94, 0.3) !important;
        }

        .dark #admin-dashboard .bg-amber-50,
        .dark #admin-dashboard .bg-amber-50\/70,
        .dark #admin-dashboard .bg-amber-100 {
            background-color: rgba(245, 158, 11, 0.14) !important;
        }

        .dark #admin-dashboard .border-amber-100,
        .dark #admin-dashboard .border-amber-200,
        .dark #admin-dashboard .border-amber-300 {
            border-color: rgba(245, 158, 11, 0.32) !important;
        }

        .dark #admin-dashboard .text-amber-600,
        .dark #admin-dashboard .text-amber-700,
        .dark #admin-dashboard .text-amber-800 {
            color: #fcd34d !important;
        }

        .dark #admin-dashboard .bg-blue-50 {
            background-color: rgba(59, 130, 246, 0.15) !important;
        }

        .dark #admin-dashboard .text-blue-700 {
            color: #93c5fd !important;
        }

        .dark #admin-dashboard .bg-sky-50 {
            background-color: rgba(14, 165, 233, 0.15) !important;
        }

        .dark #admin-dashboard .border-sky-100,
        .dark #admin-dashboard .border-sky-200 {
            border-color: rgba(14, 165, 233, 0.3) !important;
        }

        .dark #admin-dashboard .text-sky-600,
        .dark #admin-dashboard .text-sky-700 {
            color: #7dd3fc !important;
        }

        .dark #admin-dashboard .bg-orange-50 {
            background-color: rgba(249, 115, 22, 0.15) !important;
        }

        .dark #admin-dashboard .border-orange-100,
        .dark #admin-dashboard .border-orange-200 {
            border-color: rgba(249, 115, 22, 0.3) !important;
        }

        .dark #admin-dashboard .text-orange-600,
        .dark #admin-dashboard .text-orange-700 {
            color: #fdba74 !important;
        }

        .dark #admin-dashboard .from-red-50\/60 {
            --tw-gradient-from: rgba(244, 63, 94, 0.12) !important;
            --tw-gradient-via: #121916 !important;
            --tw-gradient-to: #121916 !important;
        }

        .dark #admin-dashboard .ring-red-50 {
            --tw-ring-color: rgba(244, 63, 94, 0.18) !important;
        }

        /* Enhanced Hero & KPI Cards */
        #admin-dashboard .admin-hero-card {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 28px -14px rgba(15, 23, 42, 0.08);
        }

        .dark #admin-dashboard .admin-hero-card {
            background: #121916 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 12px 32px -12px rgba(0, 0, 0, 0.65);
        }

        #admin-dashboard .admin-hero-grid {
            background-image: radial-gradient(rgba(15, 23, 42, 0.06) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .dark #admin-dashboard .admin-hero-grid {
            background-image: radial-gradient(rgba(255, 255, 255, 0.055) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        #admin-dashboard .admin-kpi-card {
            background: #ffffff;
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        }

        #admin-dashboard .admin-kpi-card:hover {
            transform: translateY(-2px);
        }

        .dark #admin-dashboard .admin-kpi-card {
            background: #121916 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            box-shadow: 0 8px 24px -10px rgba(0, 0, 0, 0.55);
        }

        .dark #admin-dashboard .admin-kpi-card:hover {
            border-color: rgba(255, 255, 255, 0.18) !important;
            box-shadow: 0 14px 30px -10px rgba(0, 0, 0, 0.75);
        }

        .dark #admin-dashboard .kpi-icon-emerald {
            background-color: rgba(16, 185, 129, 0.14) !important;
            color: #34d399 !important;
            border-color: rgba(16, 185, 129, 0.28) !important;
        }

        .dark #admin-dashboard .kpi-icon-rose {
            background-color: rgba(244, 63, 94, 0.14) !important;
            color: #fb7185 !important;
            border-color: rgba(244, 63, 94, 0.28) !important;
        }

        .dark #admin-dashboard .kpi-icon-sky {
            background-color: rgba(14, 165, 233, 0.14) !important;
            color: #38bdf8 !important;
            border-color: rgba(14, 165, 233, 0.28) !important;
        }

        .dark #admin-dashboard .kpi-icon-amber {
            background-color: rgba(245, 158, 11, 0.14) !important;
            color: #fbbf24 !important;
            border-color: rgba(245, 158, 11, 0.28) !important;
        }

        /* Keep product image backgrounds crisp white in both light and dark mode */
        #admin-dashboard .product-img-white,
        .dark #admin-dashboard .product-img-white {
            background-color: #ffffff !important;
        }
    </style>
    <section id="admin-dashboard" x-data="{
        tab: '{{ in_array($activeTab ?? 'foods', $validTabs) ? $activeTab ?? 'foods' : 'foods' }}',
        editCustomerOpen: false,
        customerEditing: {},
        cancelModalOpen: false,
        cancelOrderNumber: '',
        cancelActionUrl: '',
        cancelReason: '',
        setTab(t) {
            this.tab = t;
            const url = new URL(window.location);
            url.searchParams.set('tab', t);
            window.history.replaceState({}, '', url);
        },
        openCustomerEdit(c) {
            this.customerEditing = { ...c };
            this.editCustomerOpen = true;
        },
        openCancelModal(orderNumber, actionUrl, existingReason = '') {
            this.cancelOrderNumber = orderNumber;
            this.cancelActionUrl = actionUrl;
            this.cancelReason = existingReason || '';
            this.cancelModalOpen = true;
        },
        handleStatusChange(selectEl, orderNumber, actionUrl, currentStatus) {
            if (selectEl.value === 'cancelled') {
                selectEl.value = currentStatus;
                this.openCancelModal(orderNumber, actionUrl);
                return;
            }
            window.adminNotify && window.adminNotify('Updating order status...', 'info', 'Orders');
            selectEl.form.submit();
        }
    }"
        class="max-w-[1440px] mx-auto px-3 sm:px-6 py-4 sm:py-6 space-y-5">

        <!-- Admin Top Bar -->
        <div
            class="admin-hero-card relative overflow-hidden rounded-2xl border border-gray-200/80 px-5 py-5 sm:px-7 sm:py-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <!-- Subtle Dot Mesh -->
            <div
                class="admin-hero-grid pointer-events-none absolute inset-0 opacity-60 [mask-image:radial-gradient(ellipse_at_top_left,black_25%,transparent_75%)]">
            </div>

            <!-- Left: Title & Subtitle -->
            <div class="relative z-10">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1
                        class="font-serif text-xl sm:text-2xl lg:text-[28px] font-bold text-gray-900 tracking-tight leading-tight">
                        Store Dashboard
                    </h1>
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#2C7A2C]">
                        <span class="relative flex h-1.5 w-1.5">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span
                                class="relative inline-flex rounded-full h-1.5 w-1.5 bg-[#2C7A2C] dark:bg-emerald-400"></span>
                        </span>
                        Admin Live
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-xl leading-relaxed">
                    Manage catalog inventory, customer orders, accounts, and storefront media.
                </p>
            </div>

            <!-- Right: Action Controls -->
            <div class="relative z-10 grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 shrink-0">
                @if (auth()->user()?->canAccessPos())
                    <a href="{{ route('superadmin.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-emerald-200 dark:border-emerald-500/30 bg-emerald-50 dark:bg-emerald-500/15 text-sm font-semibold text-[#2C7A2C] dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-500/25 transition-all shadow-sm">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                        </svg>
                        <span>Superadmin POS</span>
                    </a>
                @endif
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
                    class="group inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-white/[0.04] text-sm font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] hover:text-[#2C7A2C] dark:hover:border-emerald-400/50 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-300 transition-all shadow-sm">
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-[#2C7A2C] dark:group-hover:text-emerald-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    <span>View Store</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl text-sm font-semibold text-white border border-white/10 shadow-sm hover:shadow-md hover:shadow-red-600/20 hover:brightness-110 active:scale-[0.98] transition-all"
                        style="background: linear-gradient(135deg, #D91434 0%, #A90D26 100%); box-shadow: inset 0 1px 0 rgba(255,255,255,0.18), 0 4px 12px -4px rgba(200,16,46,0.45);">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Database Switcher Bar (Below Store Dashboard Header) -->
        @php
            $isDb2 = ($activeDatabase ?? 'db1') === 'db2';
            $nextDb = $isDb2 ? 'db1' : 'db2';
        @endphp
        <div
            class="admin-hero-card relative overflow-hidden rounded-2xl border {{ $isDb2 ? 'border-amber-300/80 dark:border-amber-500/30' : 'border-emerald-200/80 dark:border-emerald-500/20' }} px-5 py-3.5 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 shadow-sm">
            <div class="flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $isDb2 ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/25' : 'bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 border border-emerald-500/25' }}">
                    <!-- Database Cylinder Icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <ellipse cx="12" cy="5" rx="8" ry="3"></ellipse>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 5v6c0 1.657 3.582 3 8 3s8-1.343 8-3V5"></path>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 11v6c0 1.657 3.582 3 8 3s8-1.343 8-3v-6"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-bold text-gray-900 dark:text-white">Active Database:</span>
                        @if (!$isDb2)
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200/80 dark:border-emerald-500/30 text-[11px] font-bold text-[#2C7A2C] dark:text-emerald-300">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                                Database 1 · Primary (Protected)
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 dark:bg-amber-500/15 border border-amber-200/80 dark:border-amber-500/30 text-[11px] font-bold text-amber-700 dark:text-amber-300">
                                Database 2 · Clean Copy (0 Products)
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        @if (!$isDb2)
                            Primary database is protected and cannot be deleted. Toggle to Database 2 for a full copy of
                            users &amp; orders with all products removed.
                        @else
                            Running on Database 2 ({{ $secondaryDbStats['users_count'] ?? 0 }} users,
                            {{ $secondaryDbStats['products_count'] ?? 0 }} products). Database 1 remains safely
                            protected.
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <!-- Sleek Segmented Database Toggle -->
                <div
                    class="inline-flex items-center p-1 rounded-xl bg-gray-100 dark:bg-black/40 border border-gray-200/80 dark:border-white/10 shadow-inner">
                    <form method="POST" action="{{ route('admin.settings.database') }}">
                        @csrf
                        <input type="hidden" name="database" value="db1">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <button type="submit" @if (!$isDb2) disabled @endif
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ !$isDb2 ? 'bg-[#2C7A2C] text-white shadow-sm shadow-emerald-900/30 cursor-default' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-white/5 cursor-pointer' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            <span>DB 1 · Primary</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.settings.database') }}"
                        @if (!$isDb2) onsubmit="return confirm('Switch to Database 2 (Exact copy of Database 1 with all products removed)? Database 1 remains protected.');" @endif>
                        @csrf
                        <input type="hidden" name="database" value="db2">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <button type="submit" @if ($isDb2) disabled @endif
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all {{ $isDb2 ? 'bg-amber-500 text-gray-950 shadow-sm shadow-amber-900/30 cursor-default' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-white/60 dark:hover:bg-white/5 cursor-pointer' }}">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <ellipse cx="12" cy="5" rx="8" ry="3"></ellipse>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 5v6c0 1.657 3.582 3 8 3s8-1.343 8-3V5"></path>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 11v6c0 1.657 3.582 3 8 3s8-1.343 8-3v-6"></path>
                            </svg>
                            <span>DB 2 · Clean</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            <!-- Total Catalog -->
            <div
                class="admin-kpi-card group relative overflow-hidden rounded-2xl border border-gray-200/80 p-4 sm:p-5 shadow-sm hover:border-emerald-300/80 hover:shadow-md">
                <div
                    class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-emerald-500/10 dark:bg-emerald-500/[0.08] blur-2xl group-hover:bg-emerald-500/15 transition-colors">
                </div>
                <div class="relative z-10 flex items-start justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-gray-400 pt-1">
                        Total Catalog
                    </span>
                    <div
                        class="kpi-icon-emerald w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 text-[#2C7A2C] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                </div>
                <span
                    class="relative z-10 block text-2xl sm:text-[32px] font-bold tabular-nums text-gray-900 mt-2.5 sm:mt-3 leading-none">
                    {{ $totalProducts }}
                </span>
                <div class="relative z-10 flex items-center justify-between gap-2 mt-2.5">
                    <span class="text-[11px] sm:text-xs text-gray-500">Active products</span>
                    <span
                        class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-full">
                        In store
                    </span>
                </div>
            </div>

            <!-- Out of Stock -->
            <div
                class="admin-kpi-card group relative overflow-hidden rounded-2xl border border-gray-200/80 p-4 sm:p-5 shadow-sm {{ $outOfStockCount > 0 ? 'hover:border-red-300/80' : 'hover:border-emerald-300/80' }} hover:shadow-md">
                <div
                    class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full {{ $outOfStockCount > 0 ? 'bg-rose-500/10 dark:bg-rose-500/[0.08]' : 'bg-emerald-500/10 dark:bg-emerald-500/[0.06]' }} blur-2xl transition-colors">
                </div>
                <div class="relative z-10 flex items-start justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-gray-400 pt-1">
                        Out of Stock
                    </span>
                    @if ($outOfStockCount > 0)
                        <div
                            class="kpi-icon-rose w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-red-50 border border-red-200/70 text-[#C8102E] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                    @else
                        <div
                            class="kpi-icon-emerald w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 text-[#2C7A2C] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    @endif
                </div>
                <span
                    class="relative z-10 block text-2xl sm:text-[32px] font-bold tabular-nums mt-2.5 sm:mt-3 leading-none {{ $outOfStockCount > 0 ? 'text-[#C8102E]' : 'text-gray-900' }}">
                    {{ $outOfStockCount }}
                </span>
                <div class="relative z-10 flex items-center justify-between gap-2 mt-2.5">
                    <span class="text-[11px] sm:text-xs text-gray-500">Need restock</span>
                    @if ($outOfStockCount > 0)
                        <span
                            class="inline-flex items-center gap-1 text-[10px] font-semibold text-[#C8102E] bg-red-50 dark:bg-rose-500/15 px-2 py-0.5 rounded-full">
                            Attention
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 rounded-full">
                            Healthy
                        </span>
                    @endif
                </div>
            </div>

            <!-- Total Orders -->
            <button type="button" @click="setTab('orders')"
                class="admin-kpi-card group relative overflow-hidden text-left rounded-2xl border border-gray-200/80 p-4 sm:p-5 shadow-sm hover:border-sky-300/80 hover:shadow-md">
                <div
                    class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-sky-500/10 dark:bg-sky-500/[0.08] blur-2xl group-hover:bg-sky-500/15 transition-colors">
                </div>
                <div class="relative z-10 flex items-start justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-gray-400 pt-1">
                        Total Orders
                    </span>
                    <div
                        class="kpi-icon-sky w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-sky-50 border border-sky-200/70 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                </div>
                <span
                    class="relative z-10 block text-2xl sm:text-[32px] font-bold tabular-nums text-gray-900 mt-2.5 sm:mt-3 leading-none">
                    {{ $totalOrders }}
                </span>
                <div class="relative z-10 flex items-center justify-between gap-2 mt-2.5">
                    <span class="text-[11px] sm:text-xs text-gray-500">Tap to manage</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-sky-500 group-hover:translate-x-0.5 transition-all"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </button>

            <!-- Customers -->
            <button type="button" @click="setTab('customers')"
                class="admin-kpi-card group relative overflow-hidden text-left rounded-2xl border border-gray-200/80 p-4 sm:p-5 shadow-sm hover:border-amber-300/80 hover:shadow-md">
                <div
                    class="pointer-events-none absolute -right-6 -top-6 w-24 h-24 rounded-full bg-amber-500/10 dark:bg-amber-500/[0.08] blur-2xl group-hover:bg-amber-500/15 transition-colors">
                </div>
                <div class="relative z-10 flex items-start justify-between gap-2">
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-gray-400 pt-1">
                        Users
                    </span>
                    <div
                        class="kpi-icon-amber w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.9"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                </div>
                <span
                    class="relative z-10 block text-2xl sm:text-[32px] font-bold tabular-nums text-gray-900 mt-2.5 sm:mt-3 leading-none">
                    {{ $totalUsers }}
                </span>
                <div class="relative z-10 flex items-center justify-between gap-2 mt-2.5">
                    <span class="text-[11px] sm:text-xs text-gray-500">Registered users</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-amber-500 group-hover:translate-x-0.5 transition-all"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </div>
            </button>
        </div>

        <!-- Highlighted Expiry Alert Section (30 Days or Less) -->
        <div id="expiring-section"
            class="bg-white rounded-2xl shadow-sm overflow-hidden {{ ($expiringProducts ?? collect())->isNotEmpty() ? 'border-2 border-[#C8102E] ring-4 ring-red-50' : 'hidden' }}">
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
                                        class="product-img-white w-14 h-14 rounded-xl object-contain p-1 bg-white border border-gray-200 shadow-2xs shrink-0" />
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
                                                    class="product-img-white w-12 h-12 rounded-xl object-contain p-1 bg-white border border-gray-200 shadow-2xs shrink-0" />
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
            @endif
        </div>

        <!-- Dashboard Workspace: Left Column Menu + Main Content -->
        @php
            $catalogNav = [
                'foods' => ['label' => 'Foods', 'count' => $foods->count()],
                'perfumes' => ['label' => 'Perfumes', 'count' => $perfumes->count()],
                'toys' => ['label' => 'Toys', 'count' => $toys->count()],
                'cosmetics' => ['label' => 'Cosmetics', 'count' => $cosmetics->count()],
            ];
            foreach ($customSections ?? [] as $sec) {
                $catalogNav['section-' . $sec->id] = [
                    'label' => $sec->name,
                    'count' => $sec->products->count(),
                ];
            }

            $salesNav = [
                'orders' => ['label' => 'Orders', 'count' => $totalOrders],
                'completed_orders' => ['label' => 'Completed Orders', 'count' => $totalCompletedOrders],
                'cancelled_orders' => ['label' => 'Cancelled Orders', 'count' => $totalCancelledOrders],
                'customers' => ['label' => 'Users', 'count' => $totalUsers],
            ];

            $storefrontNav = [
                'overview' => ['label' => 'Settings & Banners', 'count' => null],
                'links' => ['label' => 'Add New Category', 'count' => ($customSections ?? collect())->count()],
                'gallery' => ['label' => 'Collection Gallery', 'count' => ($galleryItems ?? collect())->count()],
            ];

            $navGroups = [
                'Catalog' => $catalogNav,
                'Sales & Users' => $salesNav,
                'Storefront' => $storefrontNav,
            ];
        @endphp

        <div class="flex flex-col lg:flex-row lg:items-start gap-4 sm:gap-5">
            <!-- Mobile Grouped Grid Menu / Desktop Sticky Left Column Menu -->
            <aside class="w-full lg:w-60 shrink-0 lg:sticky lg:top-4 z-20">
                <nav aria-label="Dashboard menu"
                    class="bg-white/95 backdrop-blur-md lg:bg-white rounded-2xl border border-gray-200/80 shadow-sm p-3">
                    <!-- Mobile grouped navigation (all sections visible like desktop) -->
                    <div class="lg:hidden space-y-3">
                        @foreach ($navGroups as $groupTitle => $groupItems)
                            <div class="{{ !$loop->first ? 'pt-2.5 border-t border-gray-100' : '' }}">
                                <div class="px-1 pb-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                        {{ $groupTitle }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                                    @foreach ($groupItems as $key => $item)
                                        <button type="button" @click="setTab('{{ $key }}')"
                                            :class="tab === '{{ $key }}' ? 'text-white shadow-sm' :
                                                'text-gray-700 bg-gray-50 hover:bg-gray-100'"
                                            :style="tab === '{{ $key }}' ? 'background:#2C7A2C;' : ''"
                                            class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-left transition-all">
                                            <span class="truncate">{{ $item['label'] }}</span>
                                            @if (!is_null($item['count']))
                                                <span
                                                    :class="tab === '{{ $key }}' ? 'bg-white/20 text-white' :
                                                        'bg-gray-200/70 text-gray-600'"
                                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums shrink-0">
                                                    {{ $item['count'] }}
                                                </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Desktop grouped navigation -->
                    <div class="hidden lg:block space-y-3">
                        @foreach ($navGroups as $groupTitle => $groupItems)
                            <div class="{{ !$loop->first ? 'pt-3 border-t border-gray-100' : '' }}">
                                <div class="px-3 pb-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                        {{ $groupTitle }}
                                    </span>
                                </div>
                                <div class="space-y-1">
                                    @foreach ($groupItems as $key => $item)
                                        <button type="button" @click="setTab('{{ $key }}')"
                                            :class="tab === '{{ $key }}' ? 'text-white shadow-sm' :
                                                'text-gray-700 hover:bg-gray-50 hover:text-gray-900'"
                                            :style="tab === '{{ $key }}' ? 'background:#2C7A2C;' : ''"
                                            class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs sm:text-[13px] font-semibold text-left transition-all">
                                            <span class="truncate">{{ $item['label'] }}</span>
                                            @if (!is_null($item['count']))
                                                <span
                                                    :class="tab === '{{ $key }}' ? 'bg-white/20 text-white' :
                                                        'bg-gray-100 text-gray-600'"
                                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums shrink-0 transition-colors">
                                                    {{ $item['count'] }}
                                                </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </nav>
            </aside>

            <!-- Main Content Column -->
            <div class="flex-1 min-w-0">

                <!-- TAB 1: Overview, Snowflakes & Hero Banners -->
                <div x-show="tab === 'overview'" x-cloak x-data="{ overviewSection: 'themes' }" class="space-y-5">
                    <!-- Quick Section Filter Bar -->
                    <div
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-3 sm:px-5 sm:py-3.5 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach (['themes' => 'Seasonal Themes', 'banners' => 'Hero Banners (4)', 'about' => 'About Us Images'] as $secKey => $secLabel)
                                <button type="button" @click="overviewSection = '{{ $secKey }}'"
                                    :class="overviewSection === '{{ $secKey }}'
                                        ?
                                        'bg-[#2C7A2C] text-white shadow-xs' :
                                        'bg-gray-100 text-gray-600 hover:bg-gray-200/80 hover:text-gray-900'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all">
                                    {{ $secLabel }}
                                </button>
                            @endforeach
                        </div>
                        <a href="/" target="_blank" rel="noopener noreferrer"
                            class="text-xs font-semibold text-[#2C7A2C] hover:underline">
                            Preview Storefront &nearr;
                        </a>
                    </div>

                    <!-- Seasonal Storefront Themes (3-Column Unified Card) -->
                    <div x-show="overviewSection === 'themes'"
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6">
                        <div
                            class="pb-4 mb-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-gray-900">Seasonal Storefront Themes
                                </h2>
                                <p class="text-xs sm:text-sm text-gray-500">Toggle festive visual effects across the
                                    website.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <!-- Christmas Snowflakes -->
                            <div
                                class="rounded-2xl border border-gray-200 bg-gray-50/50 p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-100 flex items-center justify-center text-sky-600 shrink-0 text-lg">
                                        &#10052;
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-bold text-gray-900 truncate">Christmas Snowflakes
                                            </h3>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $snowflakesEnabled ?? false ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                                {{ $snowflakesEnabled ?? false ? 'On' : 'Off' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5 truncate">
                                            Falling snowflakes on storefront
                                        </p>
                                    </div>
                                </div>

                                <form action="{{ route('admin.settings.snowflakes') }}" method="POST"
                                    class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="enabled"
                                        value="{{ $snowflakesEnabled ?? false ? '0' : '1' }}">
                                    <button type="submit" role="switch"
                                        aria-checked="{{ $snowflakesEnabled ?? false ? 'true' : 'false' }}"
                                        title="{{ $snowflakesEnabled ?? false ? 'Disable Snowflakes' : 'Enable Snowflakes' }}"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-[#2C7A2C]/40 {{ $snowflakesEnabled ?? false ? 'bg-[#2C7A2C]' : 'bg-gray-300' }}">
                                        <span
                                            class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $snowflakesEnabled ?? false ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </div>

                            <!-- Halloween Theme -->
                            <div
                                class="rounded-2xl border border-gray-200 bg-gray-50/50 p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-600 shrink-0 text-lg">
                                        &#127875;
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-bold text-gray-900 truncate">Halloween Theme</h3>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $halloweenEnabled ?? false ? 'bg-orange-50 text-orange-700 border border-orange-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                                {{ $halloweenEnabled ?? false ? 'On' : 'Off' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5 truncate">
                                            Embers, bats &amp; orange accents
                                        </p>
                                    </div>
                                </div>

                                <form action="{{ route('admin.settings.halloween') }}" method="POST"
                                    class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="enabled"
                                        value="{{ $halloweenEnabled ?? false ? '0' : '1' }}">
                                    <button type="submit" role="switch"
                                        aria-checked="{{ $halloweenEnabled ?? false ? 'true' : 'false' }}"
                                        title="{{ $halloweenEnabled ?? false ? 'Disable Halloween' : 'Enable Halloween' }}"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-orange-500/40 {{ $halloweenEnabled ?? false ? 'bg-orange-500' : 'bg-gray-300' }}">
                                        <span
                                            class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $halloweenEnabled ?? false ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </div>

                            <!-- Happy New Year Theme -->
                            <div
                                class="rounded-2xl border border-gray-200 bg-gray-50/50 p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0 text-lg">
                                        &#127878;
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-bold text-gray-900 truncate">Happy New Year Theme
                                            </h3>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $newYearEnabled ?? false ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                                {{ $newYearEnabled ?? false ? 'On' : 'Off' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-0.5 truncate">
                                            Fireworks, confetti &amp; New Year badge
                                        </p>
                                    </div>
                                </div>

                                <form action="{{ route('admin.settings.new-year') }}" method="POST"
                                    class="shrink-0">
                                    @csrf
                                    <input type="hidden" name="enabled"
                                        value="{{ $newYearEnabled ?? false ? '0' : '1' }}">
                                    <button type="submit" role="switch"
                                        aria-checked="{{ $newYearEnabled ?? false ? 'true' : 'false' }}"
                                        title="{{ $newYearEnabled ?? false ? 'Disable Happy New Year' : 'Enable Happy New Year' }}"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500/40 {{ $newYearEnabled ?? false ? 'bg-amber-500' : 'bg-gray-300' }}">
                                        <span
                                            class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform {{ $newYearEnabled ?? false ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Homepage Hero Banners (4 Rotating Slides) -->
                    <div x-show="overviewSection === 'banners'"
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6">
                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-5 border-b border-gray-100">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-gray-900">Homepage Hero Banners</h2>
                                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Manage the 4 rotating slides at the
                                    top of the homepage (1920 &times; 680 recommended).</p>
                            </div>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-600 self-start sm:self-auto">
                                4 Slides &middot; 5s Rotation
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                            @for ($slot = 1; $slot <= 4; $slot++)
                                @php
                                    $banner = ($banners ?? collect())->get($slot);
                                    $isActive = $banner?->is_active ?? true;
                                @endphp
                                <form action="{{ route('admin.banners.update', $slot) }}" method="POST"
                                    enctype="multipart/form-data"
                                    class="rounded-2xl border border-gray-200 p-4 bg-gray-50/60 flex flex-col justify-between gap-3.5 hover:border-gray-300 transition-colors">
                                    @csrf

                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-white border border-gray-200 text-xs font-bold uppercase tracking-wider text-gray-800">
                                                    Slide {{ $slot }}
                                                </span>
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                                                    {{ $isActive ? 'Visible' : 'Hidden' }}
                                                </span>
                                            </div>
                                            <label
                                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 cursor-pointer select-none">
                                                <input type="checkbox" name="is_active" value="1"
                                                    {{ $isActive ? 'checked' : '' }}
                                                    class="w-4 h-4 rounded border-gray-300 text-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                <span>Active</span>
                                            </label>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start">
                                            <div class="sm:col-span-8">
                                                <span
                                                    class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Desktop
                                                    &amp; Tablet</span>
                                                <div class="relative rounded-xl overflow-hidden bg-gray-200 border border-gray-200/90"
                                                    style="aspect-ratio: 1920 / 680;">
                                                    @if ($banner && $banner->image_path)
                                                        <img src="{{ asset('storage/' . $banner->image_path) }}?v={{ $banner->updated_at?->timestamp ?? 1 }}"
                                                            alt="Slide {{ $slot }} Desktop"
                                                            class="w-full h-full object-cover {{ $isActive ? '' : 'opacity-50 grayscale' }}" />
                                                    @else
                                                        <div
                                                            class="w-full h-full flex items-center justify-center text-xs font-medium text-gray-400">
                                                            No desktop banner
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="sm:col-span-4">
                                                <span
                                                    class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Mobile</span>
                                                <div class="relative rounded-xl overflow-hidden bg-gray-200 border border-gray-200/90 mx-auto max-w-[120px] sm:max-w-none"
                                                    style="aspect-ratio: 3 / 4;">
                                                    @if ($banner && $banner->mobile_image_path)
                                                        <img src="{{ asset('storage/' . $banner->mobile_image_path) }}?v={{ $banner->updated_at?->timestamp ?? 1 }}"
                                                            alt="Slide {{ $slot }} Mobile"
                                                            class="w-full h-full object-cover {{ $isActive ? '' : 'opacity-50 grayscale' }}" />
                                                    @else
                                                        <div
                                                            class="w-full h-full flex items-center justify-center text-[10px] text-center px-1 font-medium text-gray-400">
                                                            No mobile banner
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 gap-2.5">
                                            <div>
                                                <label
                                                    class="block text-[11px] font-semibold text-gray-600 mb-1">Replace
                                                    Desktop / Tablet Image</label>
                                                <input type="file" name="image" accept="image/*"
                                                    class="block w-full rounded-xl border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                                            </div>

                                            <div>
                                                <label
                                                    class="block text-[11px] font-semibold text-gray-600 mb-1">Replace
                                                    Mobile Image (3:4 Portrait)</label>
                                                <input type="file" name="mobile_image" accept="image/*"
                                                    class="block w-full rounded-xl border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                                            </div>

                                            <div>
                                                <label
                                                    class="block text-[11px] font-semibold text-gray-600 mb-1">Caption
                                                    Title (optional)</label>
                                                <input type="text" name="title" value="{{ $banner?->title }}"
                                                    placeholder="e.g. Authentic Italian &amp; British Fine Foods"
                                                    class="w-full rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs sm:text-sm text-gray-800 placeholder:text-gray-400 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="w-full py-2 px-4 rounded-xl text-white text-xs sm:text-sm font-semibold shadow-xs hover:brightness-95 transition-all"
                                        style="background:#2C7A2C;">
                                        Save Slide {{ $slot }}
                                    </button>
                                </form>
                            @endfor
                        </div>
                    </div>

                    <!-- About Us Page Images -->
                    <div x-show="overviewSection === 'about'"
                        class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-4 sm:p-6">
                        <div class="border-b border-gray-100 pb-4 mb-5">
                            <h2 class="text-base sm:text-lg font-bold text-gray-900">About Us Page Images</h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Update the hero image and 3 showroom
                                photos displayed on the About Us page.</p>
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
                            enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                @foreach ($aboutLabels as $key => $label)
                                    <div class="rounded-xl border border-gray-200 p-3.5 bg-gray-50/60 space-y-2.5">
                                        <span
                                            class="block text-[11px] font-bold uppercase tracking-wider text-gray-700">{{ $label }}</span>
                                        <div
                                            class="aspect-[4/3] rounded-xl overflow-hidden bg-white border border-gray-200">
                                            <img src="{{ asset($aboutImages[$key] ?? '') }}"
                                                alt="{{ $label }}" class="w-full h-full object-cover" />
                                        </div>
                                        <input type="file" name="{{ $key }}" accept="image/*"
                                            class="block w-full rounded-xl border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-white text-xs sm:text-sm font-semibold shadow-sm hover:brightness-95 transition-all"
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
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end text-sm">
                            @csrf
                            <div class="lg:col-span-5">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Label *</label>
                                <input type="text" name="label" required placeholder="e.g. Italian Coffee"
                                    class="w-full rounded-xl border border-gray-200 px-3.5 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                            </div>
                            <div class="lg:col-span-4">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Image *</label>
                                <input type="file" name="image" accept="image/*" required
                                    class="w-full rounded-xl border border-gray-200 bg-white px-2 py-1.5 text-xs text-gray-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#2C7A2C] hover:file:bg-emerald-100 cursor-pointer" />
                            </div>
                            <div class="sm:col-span-2 lg:col-span-3">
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

                <!-- TAB: Add New Category (Custom Storefront Categories) -->
                <div x-show="tab === 'links'" x-cloak class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-1">Add New Category to the Store</h2>
                        <p class="text-sm text-gray-500 mb-5">Create a new category in the main website header
                            (for example: Cloths, Shoes, Electronics) with its own catalog page and products.</p>

                        <form action="{{ route('admin.sections.store') }}" method="POST"
                            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end text-sm">
                            @csrf
                            <div class="lg:col-span-4">
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Category Name *</label>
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
                                    Add Category
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm p-6">
                        <div class="border-b border-gray-100 pb-4 mb-5">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Active Store Categories
                                ({{ ($customSections ?? collect())->count() }})</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Edit category names, toggle visibility on the
                                website
                                header, or manage each category's products.</p>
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
                                            onsubmit="return confirm('Delete category {{ addslashes($sec->name) }} and all its products?');">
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
                                    No custom store categories added yet. Add one above (e.g. Cloths).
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
                                    @if ($order->google_maps_url)
                                        <div>
                                            <a href="{{ $order->google_maps_url }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-[#2C7A2C] font-semibold underline">
                                                View on Google Maps
                                                ({{ $order->delivery_distance_km !== null ? number_format((float) $order->delivery_distance_km, 1) . ' km' : 'Pin' }})
                                                &nearr;
                                            </a>
                                        </div>
                                    @endif
                                    @if ($order->status === 'cancelled' && $order->cancellation_reason)
                                        <div
                                            class="mt-1 rounded-lg bg-red-50 border border-red-200 px-2.5 py-1.5 text-[11px] text-red-700">
                                            <strong>Cancelled:</strong> {{ $order->cancellation_reason }}
                                        </div>
                                    @endif
                                    @if ($order->customer_confirmed_at)
                                        <div
                                            class="mt-1 rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-semibold text-[#2C7A2C]">
                                            &#10003; Customer confirmed receipt
                                            ({{ $order->customer_confirmed_at->format('M d, h:i A') }})
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <form action="{{ route('admin.orders.status', $order) }}" method="POST"
                                        class="flex-1 min-w-[130px]">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                            @change="handleStatusChange($event.target, '{{ $order->order_number }}', '{{ route('admin.orders.status', $order) }}', '{{ $order->status }}')"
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

                                    @if ($order->status !== 'cancelled')
                                        <button type="button"
                                            @click="openCancelModal('{{ $order->order_number }}', '{{ route('admin.orders.status', $order) }}')"
                                            class="px-3 py-2 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-xs font-semibold hover:bg-amber-100 transition-colors">
                                            Cancel
                                        </button>
                                    @endif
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
                                            @if ($order->google_maps_url)
                                                <a href="{{ $order->google_maps_url }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-block text-[11px] font-semibold text-[#2C7A2C] hover:underline mt-0.5">
                                                    Google Maps
                                                    ({{ $order->delivery_distance_km !== null ? number_format((float) $order->delivery_distance_km, 1) . ' km' : 'Pin' }})
                                                    &nearr;
                                                </a>
                                            @endif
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
                                                    @change="handleStatusChange($event.target, '{{ $order->order_number }}', '{{ route('admin.orders.status', $order) }}', '{{ $order->status }}')"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold capitalize focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                    @foreach ($orderStatuses as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $order->status === $status ? 'selected' : '' }}>
                                                            {{ ucfirst($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                            @if ($order->status === 'cancelled' && $order->cancellation_reason)
                                                <div
                                                    class="text-[11px] text-red-600 mt-1 max-w-[180px] whitespace-normal leading-snug">
                                                    Reason: {{ $order->cancellation_reason }}
                                                </div>
                                            @endif
                                            @if ($order->customer_confirmed_at)
                                                <div
                                                    class="text-[11px] font-semibold text-[#2C7A2C] mt-1 whitespace-normal">
                                                    &#10003; Customer confirmed
                                                    ({{ $order->customer_confirmed_at->format('M d, h:i A') }})
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                @if ($order->status !== 'cancelled')
                                                    <button type="button"
                                                        @click="openCancelModal('{{ $order->order_number }}', '{{ route('admin.orders.status', $order) }}')"
                                                        class="px-3 py-1.5 rounded-lg border border-amber-200 bg-amber-50 text-amber-800 text-xs font-semibold hover:bg-amber-100 transition-colors">
                                                        Cancel
                                                    </button>
                                                @endif
                                            </div>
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

                    <!-- Cancel Order Reason Modal -->
                    <div x-show="cancelModalOpen" x-cloak
                        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4"
                        @keydown.escape.window="cancelModalOpen = false">
                        <div class="w-full max-w-md rounded-2xl bg-white border border-gray-200 shadow-xl p-5 sm:p-6 space-y-4"
                            @click.outside="cancelModalOpen = false">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-bold text-gray-900">
                                        Cancel Order <span class="text-[#C8102E]" x-text="cancelOrderNumber"></span>
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Provide a reason. The customer will see this on their My Orders page.
                                    </p>
                                </div>
                                <button type="button" @click="cancelModalOpen = false"
                                    class="p-1 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100">
                                    &times;
                                </button>
                            </div>

                            <div class="flex flex-wrap gap-1.5">
                                @foreach (['Invalid or unclear bank receipt', 'Item out of stock', 'Delivery area not covered', 'Customer requested cancellation'] as $preset)
                                    <button type="button" @click="cancelReason = @js($preset)"
                                        class="px-2.5 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-[11px] font-medium text-gray-700 transition-colors">
                                        {{ $preset }}
                                    </button>
                                @endforeach
                            </div>

                            <form :action="cancelActionUrl" method="POST" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">
                                        Cancellation Reason <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="cancellation_reason" x-model="cancelReason" rows="3" required
                                        placeholder="Explain why this order is being cancelled..."
                                        class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs sm:text-sm text-gray-800 focus:border-[#C8102E] focus:ring-[#C8102E]"></textarea>
                                </div>

                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" @click="cancelModalOpen = false"
                                        class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                        Keep Order
                                    </button>
                                    <button type="submit"
                                        class="px-4 py-2 rounded-xl bg-[#C8102E] text-white text-xs font-semibold hover:brightness-95">
                                        Confirm Cancellation
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- TAB 7: Completed Orders (accepted_orders table) -->
                <div x-show="tab === 'completed_orders'" x-cloak
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div
                        class="px-4 py-4 sm:px-6 sm:py-6 border-b border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-xl font-bold text-gray-900">Completed Orders
                                ({{ $totalCompletedOrders }})
                            </h2>
                            <p class="text-xs sm:text-base text-gray-500 mt-1">
                                Delivered orders confirmed by customers or marked delivered by admin (stored in
                                <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">accepted_orders</code>).
                            </p>
                        </div>
                    </div>

                    <!-- Mobile Completed Order Cards -->
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($completedOrders as $cOrder)
                            <div class="p-4 space-y-3 text-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        @if ($cOrder->order_id)
                                            <a href="{{ route('orders.show', $cOrder->order_id) }}" target="_blank"
                                                class="font-bold text-gray-900 hover:text-[#2C7A2C] underline">
                                                {{ $cOrder->order_number }}
                                            </a>
                                        @else
                                            <span class="font-bold text-gray-900">{{ $cOrder->order_number }}</span>
                                        @endif
                                        <div class="text-[11px] text-gray-400 mt-0.5">
                                            Completed {{ $cOrder->completed_at?->format('M d, Y h:i A') }}
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="font-bold text-sm" style="color:#2C7A2C;">
                                            Rs. {{ number_format((float) $cOrder->total_amount, 2) }}
                                        </div>
                                        <div class="text-[11px] text-gray-500">
                                            {{ collect($cOrder->items ?? [])->sum('quantity') }} item(s)
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-gray-50/80 border border-gray-100 p-3 space-y-1 text-xs">
                                    <div class="font-semibold text-gray-800">{{ $cOrder->customer_name }}</div>
                                    <div class="text-gray-600">{{ $cOrder->customer_phone }}</div>
                                    <div class="text-gray-500 leading-snug">{{ $cOrder->shipping_address }}</div>
                                    @if ($cOrder->google_maps_url)
                                        <div>
                                            <a href="{{ $cOrder->google_maps_url }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-[#2C7A2C] font-semibold underline">
                                                View on Google Maps &nearr;
                                            </a>
                                        </div>
                                    @endif
                                    <div class="pt-1">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#2C7A2C] border border-emerald-200">
                                            &#10003; Delivered ({{ ucfirst($cOrder->confirmed_by) }})
                                        </span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    @if ($cOrder->order_id && $cOrder->receipt_image)
                                        <a href="{{ route('orders.receipt', $cOrder->order_id) }}" target="_blank"
                                            class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                            Receipt
                                        </a>
                                    @endif

                                    <form action="{{ route('admin.completed-orders.destroy', $cOrder) }}"
                                        method="POST"
                                        onsubmit="return confirm('Remove completed order {{ $cOrder->order_number }}?');">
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
                                No completed orders yet.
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
                                    <th class="py-3 px-4 font-semibold">Confirmed</th>
                                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($completedOrders as $cOrder)
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-gray-900 whitespace-nowrap">
                                            @if ($cOrder->order_id)
                                                <a href="{{ route('orders.show', $cOrder->order_id) }}"
                                                    target="_blank" class="hover:text-[#2C7A2C] underline">
                                                    {{ $cOrder->order_number }}
                                                </a>
                                            @else
                                                {{ $cOrder->order_number }}
                                            @endif
                                            <div class="text-xs font-normal text-gray-400 mt-0.5">
                                                {{ $cOrder->completed_at?->format('M d, Y h:i A') }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-gray-800">{{ $cOrder->customer_name }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $cOrder->customer_phone }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[200px]">
                                                {{ $cOrder->shipping_address }}
                                            </div>
                                            @if ($cOrder->google_maps_url)
                                                <a href="{{ $cOrder->google_maps_url }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-block text-[11px] font-semibold text-[#2C7A2C] hover:underline mt-0.5">
                                                    Google Maps
                                                    ({{ $cOrder->delivery_distance_km !== null ? number_format((float) $cOrder->delivery_distance_km, 1) . ' km' : 'Pin' }})
                                                    &nearr;
                                                </a>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600 whitespace-nowrap">
                                            {{ collect($cOrder->items ?? [])->sum('quantity') }} item(s)
                                        </td>
                                        <td class="py-3.5 px-4 font-bold whitespace-nowrap" style="color:#2C7A2C;">
                                            Rs. {{ number_format((float) $cOrder->total_amount, 2) }}
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($cOrder->order_id && $cOrder->receipt_image)
                                                <a href="{{ route('orders.receipt', $cOrder->order_id) }}"
                                                    target="_blank"
                                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                                    View Receipt &nearr;
                                                </a>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-[#2C7A2C] border border-emerald-200">
                                                &#10003;
                                                {{ $cOrder->confirmed_by === 'customer' ? 'Customer' : 'Admin' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <form action="{{ route('admin.completed-orders.destroy', $cOrder) }}"
                                                method="POST"
                                                onsubmit="return confirm('Remove completed order {{ $cOrder->order_number }}?');">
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
                                        <td colspan="7" class="py-12 px-6 text-center text-gray-500">
                                            No completed orders yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 8: Cancelled Orders -->
                <div x-show="tab === 'cancelled_orders'" x-cloak
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div
                        class="px-4 py-4 sm:px-6 sm:py-6 border-b border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-xl font-bold text-gray-900">Cancelled Orders
                                ({{ $totalCancelledOrders }})
                            </h2>
                            <p class="text-xs sm:text-base text-gray-500 mt-1">
                                Orders that were cancelled along with their cancellation reasons.
                            </p>
                        </div>
                    </div>

                    <!-- Mobile Cancelled Order Cards -->
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($cancelledOrders as $xOrder)
                            <div class="p-4 space-y-3 text-sm">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <a href="{{ route('orders.show', $xOrder) }}" target="_blank"
                                            class="font-bold text-gray-900 hover:text-[#2C7A2C] underline">
                                            {{ $xOrder->order_number }}
                                        </a>
                                        <div class="text-[11px] text-gray-400 mt-0.5">
                                            Cancelled
                                            {{ ($xOrder->cancelled_at ?? $xOrder->updated_at)?->format('M d, Y h:i A') }}
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="font-bold text-sm text-[#C8102E]">
                                            Rs. {{ number_format((float) $xOrder->total_amount, 2) }}
                                        </div>
                                        <div class="text-[11px] text-gray-500">
                                            {{ collect($xOrder->items ?? [])->sum('quantity') }} item(s)
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-gray-50/80 border border-gray-100 p-3 space-y-1 text-xs">
                                    <div class="font-semibold text-gray-800">{{ $xOrder->customer_name }}</div>
                                    <div class="text-gray-600">{{ $xOrder->customer_phone }}</div>
                                    <div class="text-gray-500 leading-snug">{{ $xOrder->shipping_address }}</div>
                                    @if ($xOrder->cancellation_reason)
                                        <div
                                            class="mt-1 rounded-lg bg-red-50 border border-red-200 px-2.5 py-1.5 text-[11px] text-red-700">
                                            <strong>Reason:</strong> {{ $xOrder->cancellation_reason }}
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <form action="{{ route('admin.orders.status', $xOrder) }}" method="POST"
                                        class="flex-1 min-w-[130px]">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                            onchange="window.adminNotify && window.adminNotify('Updating order status...', 'info', 'Orders'); this.form.submit()"
                                            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold capitalize focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                            @foreach ($orderStatuses as $status)
                                                <option value="{{ $status }}"
                                                    {{ $xOrder->status === $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    <form action="{{ route('admin.orders.destroy', $xOrder) }}" method="POST"
                                        onsubmit="return confirm('Delete order {{ $xOrder->order_number }}?');">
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
                                No cancelled orders.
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
                                    <th class="py-3 px-4 font-semibold">Reason</th>
                                    <th class="py-3 px-4 font-semibold">Status</th>
                                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($cancelledOrders as $xOrder)
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-gray-900 whitespace-nowrap">
                                            <a href="{{ route('orders.show', $xOrder) }}" target="_blank"
                                                class="hover:text-[#2C7A2C] underline">
                                                {{ $xOrder->order_number }}
                                            </a>
                                            <div class="text-xs font-normal text-gray-400 mt-0.5">
                                                {{ ($xOrder->cancelled_at ?? $xOrder->updated_at)?->format('M d, Y h:i A') }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-gray-800">{{ $xOrder->customer_name }}
                                            </div>
                                            <div class="text-xs text-gray-500">{{ $xOrder->customer_phone }}</div>
                                            <div class="text-xs text-gray-400 truncate max-w-[200px]">
                                                {{ $xOrder->shipping_address }}
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600 whitespace-nowrap">
                                            {{ collect($xOrder->items ?? [])->sum('quantity') }} item(s)
                                        </td>
                                        <td class="py-3.5 px-4 font-bold whitespace-nowrap text-[#C8102E]">
                                            Rs. {{ number_format((float) $xOrder->total_amount, 2) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-red-700 max-w-[240px]">
                                            {{ $xOrder->cancellation_reason ?: '—' }}
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <form action="{{ route('admin.orders.status', $xOrder) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status"
                                                    onchange="window.adminNotify && window.adminNotify('Updating order status...', 'info', 'Orders'); this.form.submit()"
                                                    class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold capitalize focus:border-[#2C7A2C] focus:ring-[#2C7A2C]">
                                                    @foreach ($orderStatuses as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $xOrder->status === $status ? 'selected' : '' }}>
                                                            {{ ucfirst($status) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <form action="{{ route('admin.orders.destroy', $xOrder) }}"
                                                method="POST"
                                                onsubmit="return confirm('Delete order {{ $xOrder->order_number }}?');">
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
                                        <td colspan="7" class="py-12 px-6 text-center text-gray-500">
                                            No cancelled orders.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 9: Customers (Name, Email & Profile Photo Edit/Delete) -->
                <div x-show="tab === 'customers'" x-cloak
                    class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div
                        class="px-4 py-4 sm:px-6 sm:py-6 border-b border-gray-100 flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-xl font-bold text-gray-900">Users ({{ $totalUsers }})
                            </h2>
                            <p class="text-xs sm:text-base text-gray-500 mt-1">Manage all users, toggle roles between
                                Customer and Admin, or edit customer details.</p>
                        </div>
                    </div>

                    <!-- Mobile User Cards -->
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($customers as $customer)
                            @php
                                $isSelf = auth()->id() === $customer->id;
                                $isAdminUser = $customer->isAdmin();
                                $isProtectedPrimary = $customer->isProtectedPrimaryAdmin();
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
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-semibold text-sm text-gray-900 truncate">
                                                {{ $customer->name }}</span>
                                            @if ($isSelf)
                                                <span
                                                    class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">You</span>
                                            @endif
                                            <span
                                                class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $isAdminUser ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $isProtectedPrimary ? 'Primary Admin' : ($isAdminUser ? 'Admin' : 'Customer') }}
                                            </span>
                                        </div>
                                        <div class="text-xs text-gray-500 truncate">{{ $customer->email }}</div>
                                        <div class="text-[11px] text-gray-400 mt-0.5">Joined
                                            {{ $customer->created_at?->format('M d, Y') }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span class="text-xs font-medium text-gray-600">Role:
                                        {{ $isAdminUser ? 'Admin' : 'Customer' }}</span>
                                    @if ($isSelf || $isProtectedPrimary)
                                        <button type="button" disabled
                                            title="{{ $isProtectedPrimary ? 'Primary admin account is protected and cannot be changed to Customer' : 'You cannot change your own role' }}"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-100/70 text-emerald-800 text-xs font-semibold opacity-70 cursor-not-allowed">
                                            <span
                                                class="w-7 h-4 rounded-full bg-emerald-600 relative inline-flex items-center px-0.5">
                                                <span class="w-3 h-3 rounded-full bg-white translate-x-3"></span>
                                            </span>
                                            {{ $isProtectedPrimary ? 'Locked (Primary)' : 'Locked (You)' }}
                                        </button>
                                    @else
                                        <form action="{{ route('admin.users.toggle-role', $customer) }}"
                                            method="POST"
                                            onsubmit="return confirm('Change {{ addslashes($customer->name) }} role to {{ $isAdminUser ? 'Customer' : 'Admin' }}?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                title="Switch role to {{ $isAdminUser ? 'Customer' : 'Admin' }}"
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors {{ $isAdminUser ? 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'border-gray-200 bg-white text-gray-700 hover:border-emerald-400' }}">
                                                <span
                                                    class="w-7 h-4 rounded-full relative inline-flex items-center px-0.5 transition-colors {{ $isAdminUser ? 'bg-emerald-600' : 'bg-gray-300' }}">
                                                    <span
                                                        class="w-3 h-3 rounded-full bg-white transition-transform {{ $isAdminUser ? 'translate-x-3' : 'translate-x-0' }}"></span>
                                                </span>
                                                {{ $isAdminUser ? 'Admin' : 'Customer' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                @if ($isAdminUser && auth()->user()?->isPrimaryPosAdmin())
                                    <div class="flex items-center justify-between gap-2 pt-1 border-t border-gray-100">
                                        <span class="text-xs font-medium text-gray-600">POS Access:</span>
                                        @if ($customer->isPrimaryPosAdmin())
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">
                                                POS Enabled (Primary)
                                            </span>
                                        @else
                                            <form action="{{ route('admin.users.toggle-pos-access', $customer) }}"
                                                method="POST"
                                                onsubmit="return confirm('{{ $customer->can_access_pos ? 'Revoke' : 'Grant' }} POS access for {{ addslashes($customer->name) }}?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors {{ $customer->can_access_pos ? 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'border-gray-200 bg-white text-gray-700 hover:border-emerald-400' }}">
                                                    <span class="w-7 h-4 rounded-full relative inline-flex items-center px-0.5 transition-colors {{ $customer->can_access_pos ? 'bg-emerald-600' : 'bg-gray-300' }}">
                                                        <span class="w-3 h-3 rounded-full bg-white transition-transform {{ $customer->can_access_pos ? 'translate-x-3' : 'translate-x-0' }}"></span>
                                                    </span>
                                                    {{ $customer->can_access_pos ? 'POS Allowed' : 'Grant POS' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif

                                @if (!$isAdminUser)
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="openCustomerEdit({{ Js::from($cPayload) }})"
                                            class="w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-700 text-xs font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.customers.destroy', $customer) }}"
                                            method="POST"
                                            onsubmit="return confirm('Delete user {{ addslashes($customer->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full py-2 px-3 rounded-xl border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="py-12 px-6 text-center text-sm text-gray-500">
                                No users registered yet.
                            </div>
                        @endforelse
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr
                                    class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                                    <th class="py-3 px-4 font-semibold">User</th>
                                    <th class="py-3 px-4 font-semibold">Email</th>
                                    <th class="py-3 px-4 font-semibold">Role</th>
                                    <th class="py-3 px-4 font-semibold">Joined</th>
                                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($customers as $customer)
                                    @php
                                        $isSelf = auth()->id() === $customer->id;
                                        $isAdminUser = $customer->isAdmin();
                                        $isProtectedPrimary = $customer->isProtectedPrimaryAdmin();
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
                                                <div class="flex items-center gap-2">
                                                    <span
                                                        class="font-semibold text-gray-900">{{ $customer->name }}</span>
                                                    @if ($isSelf)
                                                        <span
                                                            class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">You</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-600">{{ $customer->email }}</td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($isSelf || $isProtectedPrimary)
                                                <button type="button" disabled
                                                    title="{{ $isProtectedPrimary ? 'Primary admin account is protected and cannot be changed to Customer' : 'You cannot change your own role while logged in as admin' }}"
                                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-100/70 text-emerald-800 text-xs font-semibold opacity-70 cursor-not-allowed">
                                                    <span
                                                        class="w-7 h-4 rounded-full bg-emerald-600 relative inline-flex items-center px-0.5">
                                                        <span
                                                            class="w-3 h-3 rounded-full bg-white translate-x-3"></span>
                                                    </span>
                                                    {{ $isProtectedPrimary ? 'Primary Admin (Protected)' : 'Admin (You)' }}
                                                </button>
                                            @else
                                                <form action="{{ route('admin.users.toggle-role', $customer) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Change {{ addslashes($customer->name) }} role to {{ $isAdminUser ? 'Customer' : 'Admin' }}?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        title="Click to switch role to {{ $isAdminUser ? 'Customer' : 'Admin' }}"
                                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors {{ $isAdminUser ? 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'border-gray-200 bg-white text-gray-700 hover:border-emerald-400' }}">
                                                        <span
                                                            class="w-7 h-4 rounded-full relative inline-flex items-center px-0.5 transition-colors {{ $isAdminUser ? 'bg-emerald-600' : 'bg-gray-300' }}">
                                                            <span
                                                                class="w-3 h-3 rounded-full bg-white transition-transform {{ $isAdminUser ? 'translate-x-3' : 'translate-x-0' }}"></span>
                                                        </span>
                                                        {{ $isAdminUser ? 'Admin' : 'Customer' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-gray-500 whitespace-nowrap">
                                            {{ $customer->created_at?->format('M d, Y') }}</td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            @if ($isAdminUser && auth()->user()?->isPrimaryPosAdmin())
                                                @if ($customer->isPrimaryPosAdmin())
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">
                                                        POS Enabled (Primary)
                                                    </span>
                                                @else
                                                    <form action="{{ route('admin.users.toggle-pos-access', $customer) }}"
                                                        method="POST"
                                                        class="inline-block"
                                                        onsubmit="return confirm('{{ $customer->can_access_pos ? 'Revoke' : 'Grant' }} POS access for {{ addslashes($customer->name) }}?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            title="{{ $customer->can_access_pos ? 'Click to revoke POS access' : 'Click to grant POS access' }}"
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors {{ $customer->can_access_pos ? 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'border-gray-200 bg-white text-gray-700 hover:border-emerald-400' }}">
                                                            <span class="w-7 h-4 rounded-full relative inline-flex items-center px-0.5 transition-colors {{ $customer->can_access_pos ? 'bg-emerald-600' : 'bg-gray-300' }}">
                                                                <span class="w-3 h-3 rounded-full bg-white transition-transform {{ $customer->can_access_pos ? 'translate-x-3' : 'translate-x-0' }}"></span>
                                                            </span>
                                                            {{ $customer->can_access_pos ? 'POS Allowed' : 'Grant POS' }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @elseif (!$isAdminUser)
                                                <div class="inline-flex items-center gap-1.5">
                                                    <button type="button"
                                                        @click="openCustomerEdit({{ Js::from($cPayload) }})"
                                                        class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-gray-700 text-xs font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                                        Edit
                                                    </button>
                                                    <form action="{{ route('admin.customers.destroy', $customer) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Delete user {{ addslashes($customer->name) }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-[#C8102E] text-xs font-semibold hover:bg-red-100 transition-colors">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400 italic">Protected</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 px-6 text-center text-gray-500">No users
                                            registered yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Order Reason Modal -->
        <div x-show="cancelModalOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4"
            @keydown.escape.window="cancelModalOpen = false">
            <div class="w-full max-w-md rounded-2xl bg-white border border-gray-200 shadow-xl p-5 sm:p-6 space-y-4"
                @click.outside="cancelModalOpen = false">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">
                            Cancel Order <span class="text-[#C8102E]" x-text="cancelOrderNumber"></span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Provide a reason. The customer will see this on their My Orders page.
                        </p>
                    </div>
                    <button type="button" @click="cancelModalOpen = false"
                        class="p-1 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100">
                        &times;
                    </button>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach (['Invalid or unclear bank receipt', 'Item out of stock', 'Delivery area not covered', 'Customer requested cancellation'] as $preset)
                        <button type="button" @click="cancelReason = @js($preset)"
                            class="px-2.5 py-1 rounded-full bg-gray-100 hover:bg-gray-200 text-[11px] font-medium text-gray-700 transition-colors">
                            {{ $preset }}
                        </button>
                    @endforeach
                </div>

                <form :action="cancelActionUrl" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Cancellation Reason <span class="text-red-500">*</span>
                        </label>
                        <textarea name="cancellation_reason" x-model="cancelReason" rows="3" required
                            placeholder="Explain why this order is being cancelled..."
                            class="w-full rounded-xl border border-gray-200 px-3 py-2 text-xs sm:text-sm text-gray-800 focus:border-[#C8102E] focus:ring-[#C8102E]"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" @click="cancelModalOpen = false"
                            class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                            Keep Order
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-xl bg-[#C8102E] text-white text-xs font-semibold hover:brightness-95">
                            Confirm Cancellation
                        </button>
                    </div>
                </form>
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
    <script src="{{ asset('js/sinhala-ime.js') }}" defer></script>
</x-layout>

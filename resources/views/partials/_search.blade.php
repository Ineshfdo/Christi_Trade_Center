@if (($variant ?? 'desktop') === 'mobile')
    <!-- Mobile Search Row (visible below md) -->
    <div class="md:hidden px-3 pb-2.5">
        <form role="search" action="/products" method="get" class="relative flex items-center">
            <input type="search" name="s" value="{{ request('s') }}" placeholder="Search for foods..."
                aria-label="Search for foods"
                class="w-full bg-gray-100 dark:bg-[#19221e] text-xs text-gray-800 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 rounded-full pl-3.5 pr-9 py-2 border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-[#1e2924] focus:border-[#2C7A2C] dark:focus:border-emerald-500 focus:outline-none transition-colors" />
            <button type="submit" aria-label="Search" class="absolute right-1 p-1.5 rounded-full text-white"
                style="background:#2C7A2C;">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </button>
        </form>
    </div>
@else
    <!-- Compact Pill Search -->
    <form role="search" action="/products" method="get"
        class="hidden md:flex items-center bg-gray-100 dark:bg-[#19221e] border border-transparent dark:border-white/[0.08] rounded-full px-3.5 py-1.5 gap-2 text-gray-500 dark:text-gray-400 focus-within:bg-white dark:focus-within:bg-[#1e2924] focus-within:ring-2 focus-within:ring-gray-300 dark:focus-within:ring-emerald-500/40 transition-all">
        <svg class="w-4 h-4 shrink-0 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input id="header-search-input" type="search" name="s" value="{{ request('s') }}"
            placeholder="Search..." aria-label="Search foods"
            class="bg-transparent text-xs text-gray-700 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none w-32 lg:w-40" />
    </form>
@endif

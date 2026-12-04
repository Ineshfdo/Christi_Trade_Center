@if (($variant ?? 'desktop') === 'mobile')
    <!-- Mobile Category Pills (< lg) -->
    <div class="lg:hidden flex items-center gap-2 overflow-x-auto pb-3 mb-4 text-xs font-medium">
        <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}"
            class="px-3 py-1.5 rounded-full border whitespace-nowrap transition-colors {{ !request('category') ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25' }}"
            @if (!request('category')) style="background:#2C7A2C;" @endif>
            All Categories
        </a>
        @foreach ($categories ?? [] as $cat)
            <a href="{{ request()->fullUrlWithQuery(['category' => $cat->category, 'page' => null]) }}"
                class="px-3 py-1.5 rounded-full border whitespace-nowrap transition-colors {{ request('category') === $cat->category ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25' }}"
                @if (request('category') === $cat->category) style="background:#2C7A2C;" @endif>
                {{ $cat->category }}
            </a>
        @endforeach
    </div>
@else
    <!-- Left Column: Desktop Category Filter -->
    <aside
        class="hidden lg:block lg:col-span-3 xl:col-span-2 bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-4 sticky top-24">
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 dark:border-white/10">
            <h2 class="text-xs font-bold uppercase tracking-widest text-gray-800 dark:text-gray-100">Categories</h2>
            @if (request()->hasAny(['s', 'origin', 'category']))
                <a href="/products"
                    class="text-[11px] font-semibold text-[#C8102E] dark:text-rose-400 hover:underline transition-colors">
                    Reset
                </a>
            @endif
        </div>

        <ul class="space-y-1 text-xs">
            <li>
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}"
                    class="flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-150 {{ !request('category') ? 'text-white font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white' }}"
                    @if (!request('category')) style="background:#2C7A2C;" @endif>
                    <span>All Categories</span>
                    <span
                        class="text-[11px] {{ !request('category') ? 'text-white/90 font-semibold' : 'text-gray-400 dark:text-gray-500 font-medium' }}">
                        {{ ($categories ?? collect())->sum('total') }}
                    </span>
                </a>
            </li>
            @foreach ($categories ?? [] as $cat)
                @php $isActiveCat = request('category') === $cat->category; @endphp
                <li>
                    <a href="{{ request()->fullUrlWithQuery(['category' => $cat->category, 'page' => null]) }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-150 {{ $isActiveCat ? 'text-white font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white' }}"
                        @if ($isActiveCat) style="background:#2C7A2C;" @endif>
                        <span class="truncate pr-2">{{ $cat->category }}</span>
                        <span
                            class="text-[11px] shrink-0 {{ $isActiveCat ? 'text-white/90 font-semibold' : 'text-gray-400 dark:text-gray-500 font-medium' }}">
                            {{ $cat->total }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>
@endif

@if (($variant ?? 'desktop') === 'mobile')
    @if (!empty($collections) && $collections->count() > 0)
        <!-- Mobile Collection Pills (< lg) -->
        <div class="lg:hidden flex items-center gap-2 overflow-x-auto pb-2 mb-2 text-xs font-medium">
            <a href="{{ request()->fullUrlWithQuery(['collection' => null, 'page' => null]) }}"
                class="px-3 py-1.5 rounded-full border whitespace-nowrap transition-colors {{ !request('collection') ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25' }}"
                @if (!request('collection')) style="background:#C8102E;" @endif>
                All Perfumes
            </a>
            @foreach ($collections as $col)
                <a href="{{ request()->fullUrlWithQuery(['collection' => $col->collection, 'page' => null]) }}"
                    class="px-3 py-1.5 rounded-full border whitespace-nowrap transition-colors {{ request('collection') === $col->collection ? 'text-white border-transparent' : 'bg-white dark:bg-[#121916] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25' }}"
                    @if (request('collection') === $col->collection) style="background:#C8102E;" @endif>
                    {{ $col->collection }}
                </a>
            @endforeach
        </div>
    @endif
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
    @php
        $categoryList = collect($categories ?? [])->values();
        $categoryLimit = 20;
        $hasMoreCategories = $categoryList->count() > $categoryLimit;
        $activeIndex = $categoryList->search(fn ($c) => request('category') === $c->category);
        $startExpanded = $activeIndex !== false && $activeIndex >= $categoryLimit;
    @endphp
    <aside x-data="{ expanded: {{ $startExpanded ? 'true' : 'false' }} }"
        class="hidden lg:block lg:col-span-3 xl:col-span-2 bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-4 sticky top-24">
        @if (!empty($collections) && $collections->count() > 0)
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 dark:border-white/10">
                <h2 class="text-xs font-bold uppercase tracking-widest text-gray-800 dark:text-gray-100">Sections</h2>
                @if (request()->hasAny(['s', 'category', 'collection']))
                    <a href="{{ url()->current() }}"
                        class="text-[11px] font-semibold text-[#C8102E] dark:text-rose-400 hover:underline transition-colors">
                        Reset
                    </a>
                @endif
            </div>

            <ul class="space-y-1 text-xs mb-5">
                <li>
                    <a href="{{ request()->fullUrlWithQuery(['collection' => null, 'page' => null]) }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-150 {{ !request('collection') ? 'text-white font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white' }}"
                        @if (!request('collection')) style="background:#C8102E;" @endif>
                        <span>All Perfumes</span>
                        <span
                            class="text-[11px] {{ !request('collection') ? 'text-white/90 font-semibold' : 'text-gray-400 dark:text-gray-500 font-medium' }}">
                            {{ $collections->sum('total') }}
                        </span>
                    </a>
                </li>
                @foreach ($collections as $col)
                    @php $isActiveCol = request('collection') === $col->collection; @endphp
                    <li>
                        <a href="{{ request()->fullUrlWithQuery(['collection' => $col->collection, 'page' => null]) }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-150 {{ $isActiveCol ? 'text-white font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white' }}"
                            @if ($isActiveCol) style="background:#C8102E;" @endif>
                            <span class="truncate pr-2">{{ $col->collection }}</span>
                            <span
                                class="text-[11px] shrink-0 {{ $isActiveCol ? 'text-white/90 font-semibold' : 'text-gray-400 dark:text-gray-500 font-medium' }}">
                                {{ $col->total }}
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 dark:border-white/10">
            <h2 class="text-xs font-bold uppercase tracking-widest text-gray-800 dark:text-gray-100">Categories</h2>
            @if (empty($collections) && request()->hasAny(['s', 'category']))
                <a href="{{ url()->current() }}"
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
                        {{ $categoryList->sum('total') }}
                    </span>
                </a>
            </li>
            @foreach ($categoryList as $cat)
                @php $isActiveCat = request('category') === $cat->category; @endphp
                <li @if ($loop->index >= $categoryLimit) x-show="expanded" x-cloak @endif>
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

        @if ($hasMoreCategories)
            <button type="button" @click="expanded = !expanded"
                class="mt-3 w-full flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-[#2C7A2C] dark:text-emerald-400 bg-emerald-50/70 dark:bg-emerald-500/10 hover:bg-emerald-100/80 dark:hover:bg-emerald-500/20 border border-emerald-200/70 dark:border-emerald-500/20 transition-colors">
                <span x-text="expanded ? 'Show Less' : 'Show More ({{ $categoryList->count() - $categoryLimit }})'"></span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        @endif
    </aside>
@endif

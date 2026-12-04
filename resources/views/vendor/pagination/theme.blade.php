@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-end gap-1.5">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-gray-300 dark:text-gray-600 cursor-not-allowed">
                &lsaquo;
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-white dark:bg-[#121916] border border-gray-200 dark:border-white/10 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                &lsaquo;
            </a>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1.5 text-xs text-gray-400 dark:text-gray-500">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                            class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-xs font-bold text-white"
                            style="background:#2C7A2C;">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                            class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-white dark:bg-[#121916] border border-gray-200 dark:border-white/10 text-xs font-medium text-gray-700 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-emerald-500/15 hover:border-green-300 dark:hover:border-emerald-500/40 transition-colors">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg bg-white dark:bg-[#121916] border border-gray-200 dark:border-white/10 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 transition-colors">
                &rsaquo;
            </a>
        @else
            <span aria-disabled="true"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-gray-300 dark:text-gray-600 cursor-not-allowed">
                &rsaquo;
            </span>
        @endif
    </nav>
@endif

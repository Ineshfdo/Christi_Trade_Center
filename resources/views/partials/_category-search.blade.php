@php
    $searchLabel = $label ?? 'Products';
    $preserveParams = collect(request()->only(['category', 'collection', 'brand', 'origin']))
        ->filter(fn ($v) => filled($v))
        ->all();
@endphp

<form role="search" method="get" action="{{ url()->current() }}" data-category-search-form
    class="w-full sm:w-72 md:w-80 shrink-0">
    @foreach ($preserveParams as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
    @endforeach

    <div
        class="relative flex items-center rounded-full border border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] shadow-sm hover:border-gray-300 dark:hover:border-white/20 focus-within:border-[#2C7A2C] dark:focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-[#2C7A2C]/15 dark:focus-within:ring-emerald-500/25 transition-all duration-200 pl-3.5 pr-1 py-1 gap-2">
        <svg class="w-4 h-4 shrink-0 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>

        <input type="search" name="s" value="{{ request('s') }}" data-category-search-input
            placeholder="Search {{ strtolower($searchLabel) }}..."
            aria-label="Search {{ strtolower($searchLabel) }}"
            autocomplete="off"
            class="w-full bg-transparent text-xs sm:text-sm text-gray-800 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none py-1" />

        <button type="submit"
            class="shrink-0 inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-[11px] sm:text-xs font-semibold text-white shadow-sm hover:brightness-110 active:scale-95 transition-all cursor-pointer"
            style="background:#2C7A2C;">
            <span>Enter</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
            </svg>
        </button>
    </div>
</form>

@once
<script>
    (function () {
        const initCategorySearch = () => {
            const form = document.querySelector('[data-category-search-form]');
            const input = document.querySelector('[data-category-search-input]');
            if (!form || !input || form.dataset.searchBound) return;
            form.dataset.searchBound = '1';

            let controller = null;

            const buildUrl = () => {
                const url = new URL(window.location.href);
                url.searchParams.delete('page');
                const trimmed = input.value.trim();
                if (trimmed) {
                    url.searchParams.set('s', trimmed);
                } else {
                    url.searchParams.delete('s');
                }
                return url.toString();
            };

            const runSearch = async () => {
                const targetUrl = buildUrl();
                if (controller) controller.abort();
                controller = new AbortController();

                try {
                    const res = await fetch(targetUrl, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: controller.signal,
                    });
                    if (!res.ok) throw new Error('Search request failed');
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextResults = doc.getElementById('category-results');
                    const currentResults = document.getElementById('category-results');
                    if (nextResults && currentResults) {
                        currentResults.innerHTML = nextResults.innerHTML;
                        window.history.replaceState({}, '', targetUrl);
                    } else {
                        window.location.href = targetUrl;
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        window.location.href = targetUrl;
                    }
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                runSearch();
            });

            input.addEventListener('search', () => {
                if (!input.value.trim()) {
                    runSearch();
                }
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCategorySearch);
        } else {
            initCategorySearch();
        }
    })();
</script>
@endonce

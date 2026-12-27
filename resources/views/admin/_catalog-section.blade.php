@php
    $posSinhalaType = match ($type) {
        'foods' => 'product',
        'perfumes' => 'perfume',
        'toys' => 'toy',
        'cosmetics' => 'cosmetic',
        default => 'custom',
    };
    $catalogIndex = $items->map(fn ($i) => [
        'id' => $i->id,
        'name' => (string) ($i->name ?? ''),
        'product_code' => (string) ($i->product_code ?? ''),
        'category' => (string) ($i->category ?? ''),
        'brand' => (string) ($i->brand ?? ''),
        'origin' => (string) ($i->origin ?? ''),
    ])->values();
@endphp

<div x-data="{
    search: '',
    page: 1,
    perPage: 20,
    allItems: @js($catalogIndex),
    addOpen: false,
    editOpen: false,
    editing: {},
    init() {
        this.$watch('search', () => { this.page = 1; });
    },
    openEdit(item) {
        this.editing = { ...item };
        this.editOpen = true;
    },
    matches(item) {
        if (!this.search.trim()) return true;
        const q = this.search.toLowerCase();
        return (item.name || '').toLowerCase().includes(q) ||
            (item.product_code || '').toLowerCase().includes(q) ||
            (item.category || '').toLowerCase().includes(q) ||
            (item.brand || '').toLowerCase().includes(q) ||
            (item.origin || '').toLowerCase().includes(q);
    },
    filteredIds() {
        return this.allItems.filter(i => this.matches(i)).map(i => i.id);
    },
    totalFiltered() {
        return this.filteredIds().length;
    },
    totalPages() {
        return Math.max(1, Math.ceil(this.totalFiltered() / this.perPage));
    },
    isVisible(id) {
        const ids = this.filteredIds();
        const start = (this.page - 1) * this.perPage;
        return ids.slice(start, start + this.perPage).includes(id);
    },
    goToPage(p) {
        const max = this.totalPages();
        this.page = Math.min(Math.max(1, p), max);
    }
}" class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">

    <!-- Section Toolbar -->
    <div
        class="px-4 py-4 sm:px-5 border-b border-gray-100 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-gray-900">Manage {{ $label }} ({{ $items->count() }})
            </h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Add, edit, delete {{ strtolower($label) }} and update
                their 4 product images.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 shrink-0">
            <input type="search" x-model="search" placeholder="Search {{ strtolower($label) }}..."
                class="w-full sm:w-56 rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 sm:py-2 text-sm focus:bg-white focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
            <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center px-3.5 py-2.5 sm:py-2 rounded-xl border border-gray-200 text-xs sm:text-sm font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] whitespace-nowrap transition-colors">
                    View Live
                </a>
                <button type="button" @click="addOpen = true"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl text-xs sm:text-sm font-semibold text-white shadow-sm hover:brightness-95 whitespace-nowrap transition-all"
                    style="background:#2C7A2C;">
                    <span> Add {{ $singular }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Item Cards -->
    <div class="md:hidden divide-y divide-gray-100">
        @forelse ($items as $item)
            @php
                $updateUrl = isset($customSection)
                    ? route('admin.sections.products.update', [
                        'section' => $customSection->id,
                        'customProduct' => $item->id,
                    ])
                    : route('admin.catalog.update', ['type' => $type, 'id' => $item->id]);
                $destroyUrl = isset($customSection)
                    ? route('admin.sections.products.destroy', [
                        'section' => $customSection->id,
                        'customProduct' => $item->id,
                    ])
                    : route('admin.catalog.destroy', ['type' => $type, 'id' => $item->id]);
                $itemUrl = isset($customSection)
                    ? route($showRoute, [$customSection->slug, $item])
                    : route($showRoute, $item);
                $payload = [
                    'id' => $item->id,
                    'product_code' => $item->product_code,
                    'category' => $item->category,
                    'name' => $item->name,
                    'sinhala_name' => $sinhalaLabelNames["{$posSinhalaType}-{$item->id}"] ?? '',
                    'brand' => $item->brand,
                    'origin' => $item->origin,
                    'size_weight' => $item->size_weight,
                    'description' => $item->description,
                    'cost_price' => $item->cost_price,
                    'selling_price' => $item->selling_price,
                    'quantity' => $item->quantity,
                    'manufacture_date' => $item->manufacture_date?->format('Y-m-d'),
                    'expire_date' => $item->expire_date?->format('Y-m-d'),
                    'image_1' => $item->image_1 ? asset('storage/' . $item->image_1) : null,
                    'image_2' => $item->image_2 ? asset('storage/' . $item->image_2) : null,
                    'image_3' => $item->image_3 ? asset('storage/' . $item->image_3) : null,
                    'image_4' => $item->image_4 ? asset('storage/' . $item->image_4) : null,
                    'update_url' => $updateUrl,
                ];
                $daysToExpire = $item->expire_date ? (int) now()->startOfDay()->diffInDays($item->expire_date->copy()->startOfDay(), false) : null;
                $isExpired = $daysToExpire !== null && $daysToExpire < 0;
                $isExpiringSoon = $daysToExpire !== null && $daysToExpire >= 0 && $daysToExpire <= 30;
            @endphp
            <div x-show="isVisible({{ $item->id }})"
                class="p-4 space-y-3 {{ $isExpired ? 'bg-red-50/70' : ($isExpiringSoon ? 'bg-amber-50/70' : '') }}">
                <div class="flex items-start gap-3">
                    <img src="{{ asset('storage/' . $item->image_1) }}" alt="{{ $item->name }}"
                        class="product-img-white w-14 h-14 rounded-xl object-contain p-1 bg-white border border-gray-200 shrink-0" />
                    <div class="min-w-0 flex-1">
                        <a href="{{ $itemUrl }}" target="_blank"
                            class="font-semibold text-sm text-gray-900 hover:text-[#2C7A2C] line-clamp-2">
                            {{ $item->name }}
                        </a>
                        <div class="text-xs text-gray-500 mt-0.5">
                            {{ $item->brand ?: '—' }}{{ $item->size_weight ? ' · ' . $item->size_weight : '' }}
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[11px] text-gray-500">
                            <span
                                class="font-mono bg-gray-100 px-2 py-0.5 rounded-md text-gray-700">{{ $item->product_code }}</span>
                            <span>{{ $item->category }}</span>
                            @if ($item->origin)
                                <span>&middot; {{ $item->origin }}</span>
                            @endif
                        </div>
                        @if ($item->manufacture_date || $item->expire_date)
                            <div class="flex flex-wrap items-center gap-2 mt-1.5 text-[11px]">
                                @if ($item->manufacture_date)
                                    <span class="text-gray-500">Mfg: {{ $item->manufacture_date->format('Y-m-d') }}</span>
                                @endif
                                @if ($item->expire_date)
                                    <span class="px-2 py-0.5 rounded-full font-semibold {{ $isExpired ? 'bg-red-100 text-[#C8102E] border border-red-200' : ($isExpiringSoon ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'text-gray-600 bg-gray-100') }}">
                                        Exp: {{ $item->expire_date->format('Y-m-d') }}
                                        @if ($isExpired)
                                            (Expired)
                                        @elseif ($isExpiringSoon)
                                            ({{ $daysToExpire === 0 ? 'Today' : $daysToExpire . 'd left' }})
                                        @endif
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <span class="font-bold text-sm" style="color:#2C7A2C;">
                        Rs. {{ number_format((float) $item->selling_price, 2) }}
                    </span>
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->quantity > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                        {{ $item->quantity > 0 ? $item->quantity . ' in stock' : 'Out of stock' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="openEdit({{ Js::from($payload) }})"
                        class="w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-xs text-gray-700 font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                        Edit
                    </button>
                    <form action="{{ $destroyUrl }}" method="POST"
                        onsubmit="return confirm('Delete {{ addslashes($item->name) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full py-2 px-3 rounded-xl border border-red-200 bg-red-50 text-xs text-[#C8102E] font-semibold hover:bg-red-100 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-10 px-4 text-center text-sm text-gray-500">No {{ strtolower($label) }} found.</div>
        @endforelse
    </div>

    <!-- Desktop Items Table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50/80 text-xs uppercase tracking-wider text-gray-500 border-b border-gray-100">
                    <th class="py-3 px-4 font-semibold">Item</th>
                    <th class="py-3 px-4 font-semibold">Code</th>
                    <th class="py-3 px-4 font-semibold">Category</th>
                    <th class="py-3 px-4 font-semibold">Origin</th>
                    <th class="py-3 px-4 font-semibold">Price</th>
                    <th class="py-3 px-4 font-semibold">Stock</th>
                    <th class="py-3 px-4 font-semibold">Mfg / Exp Date</th>
                    <th class="py-3 px-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($items as $item)
                    @php
                        $updateUrl = isset($customSection)
                            ? route('admin.sections.products.update', [
                                'section' => $customSection->id,
                                'customProduct' => $item->id,
                            ])
                            : route('admin.catalog.update', ['type' => $type, 'id' => $item->id]);
                        $destroyUrl = isset($customSection)
                            ? route('admin.sections.products.destroy', [
                                'section' => $customSection->id,
                                'customProduct' => $item->id,
                            ])
                            : route('admin.catalog.destroy', ['type' => $type, 'id' => $item->id]);
                        $itemUrl = isset($customSection)
                            ? route($showRoute, [$customSection->slug, $item])
                            : route($showRoute, $item);
                        $payload = [
                            'id' => $item->id,
                            'product_code' => $item->product_code,
                            'category' => $item->category,
                            'name' => $item->name,
                            'sinhala_name' => $sinhalaLabelNames["{$posSinhalaType}-{$item->id}"] ?? '',
                            'brand' => $item->brand,
                            'origin' => $item->origin,
                            'size_weight' => $item->size_weight,
                            'description' => $item->description,
                            'cost_price' => $item->cost_price,
                            'selling_price' => $item->selling_price,
                            'quantity' => $item->quantity,
                            'manufacture_date' => $item->manufacture_date?->format('Y-m-d'),
                            'expire_date' => $item->expire_date?->format('Y-m-d'),
                            'image_1' => $item->image_1 ? asset('storage/' . $item->image_1) : null,
                            'image_2' => $item->image_2 ? asset('storage/' . $item->image_2) : null,
                            'image_3' => $item->image_3 ? asset('storage/' . $item->image_3) : null,
                            'image_4' => $item->image_4 ? asset('storage/' . $item->image_4) : null,
                            'update_url' => $updateUrl,
                        ];
                        $daysToExpire = $item->expire_date ? (int) now()->startOfDay()->diffInDays($item->expire_date->copy()->startOfDay(), false) : null;
                        $isExpired = $daysToExpire !== null && $daysToExpire < 0;
                        $isExpiringSoon = $daysToExpire !== null && $daysToExpire >= 0 && $daysToExpire <= 30;
                    @endphp
                    <tr x-show="isVisible({{ $item->id }})" class="transition-colors {{ $isExpired ? 'bg-red-50/70 hover:bg-red-50' : ($isExpiringSoon ? 'bg-amber-50/70 hover:bg-amber-50' : 'hover:bg-gray-50/60') }}">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $item->image_1) }}" alt="{{ $item->name }}"
                                    class="product-img-white w-12 h-12 rounded-xl object-contain p-1 bg-white border border-gray-200 shrink-0" />
                                <div class="min-w-0">
                                    <a href="{{ $itemUrl }}" target="_blank"
                                        class="font-semibold text-gray-900 hover:text-[#2C7A2C] truncate block max-w-[200px]">
                                        {{ $item->name }}
                                    </a>
                                    <span class="text-xs text-gray-500">{{ $item->brand ?: '—' }}
                                        {{ $item->size_weight ? '· ' . $item->size_weight : '' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-xs text-gray-600 whitespace-nowrap">
                            {{ $item->product_code }}</td>
                        <td class="py-3.5 px-4 text-gray-700 whitespace-nowrap">{{ $item->category }}</td>
                        <td class="py-3.5 px-4 text-gray-600 whitespace-nowrap">{{ $item->origin ?: '—' }}</td>
                        <td class="py-3.5 px-4 font-semibold whitespace-nowrap" style="color:#2C7A2C;">
                            Rs. {{ number_format((float) $item->selling_price, 2) }}
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->quantity > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                {{ $item->quantity > 0 ? $item->quantity . ' in stock' : 'Out of stock' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap text-xs">
                            <div class="text-gray-500">Mfg: {{ $item->manufacture_date ? $item->manufacture_date->format('Y-m-d') : '—' }}</div>
                            @if ($item->expire_date)
                                <div class="mt-0.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $isExpired ? 'bg-red-100 text-[#C8102E] border border-red-200' : ($isExpiringSoon ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'text-gray-700') }}">
                                    Exp: {{ $item->expire_date->format('Y-m-d') }}
                                    @if ($isExpired)
                                        · Expired
                                    @elseif ($isExpiringSoon)
                                        · {{ $daysToExpire === 0 ? 'Today' : $daysToExpire . 'd left' }}
                                    @endif
                                </div>
                            @else
                                <div class="text-gray-400">Exp: —</div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" @click="openEdit({{ Js::from($payload) }})"
                                    class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 font-semibold hover:border-[#2C7A2C] hover:text-[#2C7A2C] transition-colors">
                                    Edit
                                </button>
                                <form action="{{ $destroyUrl }}" method="POST"
                                    onsubmit="return confirm('Delete {{ addslashes($item->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-xs text-[#C8102E] font-semibold hover:bg-red-100 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 px-4 text-center text-gray-500">No {{ strtolower($label) }}
                            found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Bar (20 per page) -->
    <div x-show="totalFiltered() > perPage" x-cloak
        class="px-4 py-3.5 sm:px-5 border-t border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
        <p class="text-gray-500">
            Showing
            <span class="font-semibold text-gray-800" x-text="totalFiltered() === 0 ? 0 : ((page - 1) * perPage + 1)"></span>
            &ndash;
            <span class="font-semibold text-gray-800" x-text="Math.min(page * perPage, totalFiltered())"></span>
            of
            <span class="font-semibold text-gray-800" x-text="totalFiltered()"></span>
        </p>

        <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" @click="goToPage(page - 1)" :disabled="page <= 1"
                class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] disabled:opacity-40 disabled:pointer-events-none transition-colors">
                &larr; Prev
            </button>

            <template x-for="p in totalPages()" :key="p">
                <button type="button" @click="goToPage(p)"
                    :class="page === p
                        ? 'bg-[#2C7A2C] text-white border-[#2C7A2C]'
                        : 'bg-white text-gray-700 border-gray-200 hover:border-[#2C7A2C] hover:text-[#2C7A2C]'"
                    class="min-w-[32px] px-2.5 py-1.5 rounded-lg border font-semibold transition-colors"
                    x-text="p"></button>
            </template>

            <button type="button" @click="goToPage(page + 1)" :disabled="page >= totalPages()"
                class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white font-semibold text-gray-700 hover:border-[#2C7A2C] hover:text-[#2C7A2C] disabled:opacity-40 disabled:pointer-events-none transition-colors">
                Next &rarr;
            </button>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div x-show="addOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-4 overflow-y-auto">
        <div @click.outside="addOpen = false"
            class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-2xl max-h-[92vh] overflow-y-auto p-4 sm:p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Add New {{ $singular }}</h3>
                <button type="button" @click="addOpen = false"
                    class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
            </div>

            <form
                action="{{ isset($customSection) ? route('admin.sections.products.store', $customSection->id) : route('admin.catalog.store', $type) }}"
                method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Product Code *</label>
                        <input type="text" name="product_code" required placeholder="e.g. IT-1099"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Category *</label>
                        <input type="text" name="category" required placeholder="e.g. Coffee & Beverages"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Name *</label>
                        <input type="text" name="name" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Sinhala Name (optional &mdash; for labels only)</label>
                        <input type="text" name="sinhala_name" placeholder="Auto-generated if left empty"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Size / Weight</label>
                        <input type="text" name="size_weight" placeholder="e.g. 250g, 100ml"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Stock Quantity *</label>
                        <input type="number" name="quantity" min="0" value="10" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Cost Price (Rs.) *</label>
                        <input type="number" step="0.01" min="0" name="cost_price" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Selling Price (Rs.) *</label>
                        <input type="number" step="0.01" min="0" name="selling_price" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Manufacture Date</label>
                        <input type="date" name="manufacture_date"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Expire Date</label>
                        <input type="date" name="expire_date"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-gray-100">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Image 1 (Primary) *</label>
                        <input type="file" name="image_1" accept="image/*" required
                            class="w-full text-xs text-gray-600" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Image 2</label>
                        <input type="file" name="image_2" accept="image/*"
                            class="w-full text-xs text-gray-600" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Image 3</label>
                        <input type="file" name="image_3" accept="image/*"
                            class="w-full text-xs text-gray-600" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Image 4</label>
                        <input type="file" name="image_4" accept="image/*"
                            class="w-full text-xs text-gray-600" />
                    </div>
                </div>

                <div class="flex gap-2 pt-3 border-t border-gray-100 sm:justify-end">
                    <button type="button" @click="addOpen = false"
                        class="flex-1 sm:flex-initial px-4 py-2.5 sm:py-2 rounded-xl border border-gray-200 font-semibold text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 sm:flex-initial px-5 py-2.5 sm:py-2 rounded-xl text-white font-semibold shadow-sm hover:brightness-95"
                        style="background:#2C7A2C;">
                        Save {{ $singular }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div x-show="editOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-4 overflow-y-auto">
        <div @click.outside="editOpen = false"
            class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-2xl max-h-[92vh] overflow-y-auto p-4 sm:p-6">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900">Edit {{ $singular }}: <span
                        x-text="editing.name"></span></h3>
                <button type="button" @click="editOpen = false"
                    class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
            </div>

            <form :action="editing.update_url" method="POST" enctype="multipart/form-data"
                class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Product Code *</label>
                        <input type="text" name="product_code" x-model="editing.product_code" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Category *</label>
                        <input type="text" name="category" x-model="editing.category" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Name *</label>
                        <input type="text" name="name" x-model="editing.name" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Sinhala Name (optional &mdash; for labels only)</label>
                        <input type="text" name="sinhala_name" x-model="editing.sinhala_name" placeholder="Auto-generated if left empty"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Size / Weight</label>
                        <input type="text" name="size_weight" x-model="editing.size_weight"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Stock Quantity *</label>
                        <input type="number" name="quantity" min="0" x-model="editing.quantity" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Cost Price (Rs.) *</label>
                        <input type="number" step="0.01" min="0" name="cost_price"
                            x-model="editing.cost_price" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Selling Price (Rs.) *</label>
                        <input type="number" step="0.01" min="0" name="selling_price"
                            x-model="editing.selling_price" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Manufacture Date</label>
                        <input type="date" name="manufacture_date" x-model="editing.manufacture_date"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Expire Date</label>
                        <input type="date" name="expire_date" x-model="editing.expire_date"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2" x-model="editing.description"
                            class="w-full rounded-lg border border-gray-200 px-3 py-2 focus:border-[#2C7A2C] focus:ring-[#2C7A2C]"></textarea>
                    </div>
                </div>

                <!-- 4 Images Update & Delete -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-gray-100">
                    <template x-for="slot in [1, 2, 3, 4]" :key="slot">
                        <div class="rounded-xl border border-gray-200 p-2.5 bg-gray-50/50 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-gray-700"
                                    x-text="'Image ' + slot + (slot === 1 ? ' (Primary)' : '')"></span>
                                <label x-show="slot > 1 && editing['image_' + slot]"
                                    class="inline-flex items-center gap-1 text-[11px] text-red-600 cursor-pointer">
                                    <input type="checkbox" :name="'remove_image_' + slot" value="1"
                                        class="rounded border-gray-300 text-red-600" />
                                    <span>Remove</span>
                                </label>
                            </div>
                            <div
                                class="product-img-white h-20 rounded-lg bg-white border border-gray-200 flex items-center justify-center overflow-hidden">
                                <img x-show="editing['image_' + slot]" :src="editing['image_' + slot]"
                                    class="h-full w-full object-contain p-1" />
                                <span x-show="!editing['image_' + slot]" class="text-[11px] text-gray-400">No
                                    image</span>
                            </div>
                            <input type="file" :name="'image_' + slot" accept="image/*"
                                class="w-full text-[11px] text-gray-600" />
                        </div>
                    </template>
                </div>

                <div class="flex gap-2 pt-3 border-t border-gray-100 sm:justify-end">
                    <button type="button" @click="editOpen = false"
                        class="flex-1 sm:flex-initial px-4 py-2.5 sm:py-2 rounded-xl border border-gray-200 font-semibold text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 sm:flex-initial px-5 py-2.5 sm:py-2 rounded-xl text-white font-semibold shadow-sm hover:brightness-95"
                        style="background:#2C7A2C;">
                        Update {{ $singular }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

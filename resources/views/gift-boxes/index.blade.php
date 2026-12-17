<x-layout>
    <section class="max-w-[1440px] mx-auto px-4 sm:px-6 py-6 sm:py-8 pb-24 lg:pb-8" x-data="{
        products: {{ $catalog->toJson() }},
        selectedCategory: 'All',
        selectedSubcategory: 'All',
        selectedSubSubcategory: 'All',
        openDropdown: null,
        search: '',
        page: 1,
        perPage: 9,
        packaging: 'box',
        boxSize: 'small',
        sizePrices: { small: 350, medium: 450, large: 500 },
        decorated: false,
        decorationFee: 500,
        packagingDescription: '',
        savedPackagingDescription: '',
        decorationDescription: '',
        savedDecorationDescription: '',
        giftNote: '',
        savedGiftNote: '',
        selected: {},
        loading: false,
    
        get packagingPrice() {
            if (this.packaging === 'normal_bag') {
                return 0;
            }
    
            return this.sizePrices[this.boxSize] || 0;
        },
    
        get decorationPrice() {
            return this.decorated ? this.decorationFee : 0;
        },
    
        get filteredProducts() {
            const q = this.search.trim().toLowerCase();
            return this.products.filter(p => {
                const matchCat = this.selectedCategory === 'All' || p.category === this.selectedCategory;
                const matchSub = this.selectedSubcategory === 'All' || p.subcategory === this.selectedSubcategory;
                const matchSubSub = this.selectedSubSubcategory === 'All' || p.sub_subcategory === this.selectedSubSubcategory;
                const matchQuery = !q || p.name.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q) || (p.origin || '').toLowerCase().includes(q) || (p.subcategory || '').toLowerCase().includes(q) || (p.sub_subcategory || '').toLowerCase().includes(q);
                return matchCat && matchSub && matchSubSub && matchQuery;
            });
        },
    
        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredProducts.length / this.perPage));
        },
    
        get paginatedProducts() {
            const start = (this.page - 1) * this.perPage;
            return this.filteredProducts.slice(start, start + this.perPage);
        },
    
        setCategory(cat) {
            if (cat === 'All') {
                this.selectedCategory = 'All';
                this.selectedSubcategory = 'All';
                this.selectedSubSubcategory = 'All';
                this.openDropdown = null;
                this.page = 1;
                return;
            }
    
            if (this.selectedCategory === cat) {
                this.openDropdown = this.openDropdown === cat ? null : cat;
            } else {
                this.selectedCategory = cat;
                this.selectedSubcategory = 'All';
                this.selectedSubSubcategory = 'All';
                this.openDropdown = cat;
                this.page = 1;
            }
        },
    
        setSubcategory(cat, sub) {
            this.selectedCategory = cat;
            this.selectedSubcategory = sub;
            this.selectedSubSubcategory = 'All';
            this.openDropdown = cat;
            this.page = 1;
        },
    
        setSubSubcategory(cat, sub, subSub) {
            this.selectedCategory = cat;
            this.selectedSubcategory = sub;
            this.selectedSubSubcategory = subSub;
            this.openDropdown = cat;
            this.page = 1;
        },
    
        get selectedItems() {
            return Object.values(this.selected);
        },
    
        get totalItemsCount() {
            return this.selectedItems.reduce((sum, item) => sum + item.quantity, 0);
        },
    
        get itemsSubtotal() {
            return this.selectedItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },
    
        get totalAmount() {
            return this.itemsSubtotal + this.packagingPrice + this.decorationPrice;
        },
    
        updateAutoSize() {
            const count = this.totalItemsCount;
            if (count >= 7) {
                this.boxSize = 'large';
            } else if (count >= 4) {
                this.boxSize = 'medium';
            } else {
                this.boxSize = 'small';
            }
        },
    
        toggleProduct(product) {
            if (this.selected[product.uid]) {
                const copy = { ...this.selected };
                delete copy[product.uid];
                this.selected = copy;
            } else {
                this.selected = {
                    ...this.selected,
                    [product.uid]: { ...product, quantity: 1 }
                };
            }
            this.updateAutoSize();
        },
    
        increment(uid) {
            const item = this.selected[uid];
            if (!item) return;
            if (item.quantity >= item.stock) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: `Only ${item.stock} available in stock for ${item.name}.`, type: 'error' }
                }));
                return;
            }
            this.selected = {
                ...this.selected,
                [uid]: { ...item, quantity: item.quantity + 1 }
            };
            this.updateAutoSize();
        },
    
        decrement(uid) {
            const item = this.selected[uid];
            if (!item) return;
            if (item.quantity <= 1) {
                const copy = { ...this.selected };
                delete copy[uid];
                this.selected = copy;
            } else {
                this.selected = {
                    ...this.selected,
                    [uid]: { ...item, quantity: item.quantity - 1 }
                };
            }
            this.updateAutoSize();
        },
    
        formatPrice(val) {
            return 'Rs. ' + Number(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    
        get whatsappUrl() {
            const pkg = this.packaging === 'box' ? 'Gift Box' : 'Gift Bag';
            const sizeLabel = this.boxSize.charAt(0).toUpperCase() + this.boxSize.slice(1);
            const pkgDesc = (this.savedPackagingDescription || this.packagingDescription).trim();
            const pkgDescLine = pkgDesc ? `\n${pkg} Details: ${pkgDesc}` : '';
            const decLabel = this.decorated ? `Decorated (+${this.formatPrice(this.decorationPrice)})` : 'No Decoration (Rs. 0.00)';
            const decDesc = this.decorated ? (this.savedDecorationDescription || this.decorationDescription).trim() : '';
            const decDescLine = decDesc ? `\nDecoration Details: ${decDesc}` : '';
            const lines = this.selectedItems.map(i => `• ${i.name} x${i.quantity} (${this.formatPrice(i.price * i.quantity)})`).join('\n');
            const noteVal = (this.savedGiftNote || this.giftNote).trim();
            const noteLine = noteVal ? `\nGift Note: ${noteVal}` : '';
            const text = `Hello Christi Trade Center, I would like to order a custom ${pkg}:\n\nPackaging: ${pkg} (${sizeLabel} - ${this.formatPrice(this.packagingPrice)})${pkgDescLine}\nDecoration: ${decLabel}${decDescLine}${noteLine}\n\nItems:\n${lines || 'No items selected yet'}\n\nTotal: ${this.formatPrice(this.totalAmount)}`;
            return 'https://wa.me/94742583875?text=' + encodeURIComponent(text);
        },
    
        async addGiftToCart() {
            if (this.loading || this.selectedItems.length === 0) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('gift-boxes.add-to-cart') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({
                        packaging: this.packaging,
                        size: this.boxSize,
                        decorated: this.decorated,
                        packaging_description: (this.savedPackagingDescription || this.packagingDescription).trim(),
                        decoration_description: this.decorated ? (this.savedDecorationDescription || this.decorationDescription).trim() : '',
                        gift_note: (this.savedGiftNote || this.giftNote).trim(),
                        items: this.selectedItems.map(i => ({ id: i.id, type: i.type, quantity: i.quantity }))
                    })
                });
                const data = await res.json();
                if (res.ok) {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: data.cart_count } }));
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            type: data.type || 'gift',
                            title: data.title || 'Gift Added to Cart',
                            message: data.message
                        }
                    }));
                } else {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: data.message || 'Could not add gift items to cart.', type: 'error' }
                    }));
                }
            } finally {
                this.loading = false;
            }
        }
    }">

        <!-- Page Heading -->
        <div class="border-b border-gray-200 dark:border-white/10 pb-4 mb-6">
            <span
                class="inline-block text-[11px] font-semibold uppercase tracking-widest mb-1 text-[#2C7A2C] dark:text-emerald-400">Custom
                Gifting</span>
            <h1 class="font-brand text-2xl sm:text-3xl text-gray-900 dark:text-white tracking-wide leading-tight">
                Build Your Own Gift Box or Bag
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                Choose a gift box or bag, decide whether to decorate it, and pick from Products, Perfumes, and Toys.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left Column: Desktop Categories Sidebar (matches /products) -->
            <aside
                class="hidden lg:block lg:col-span-3 xl:col-span-2 bg-white dark:bg-[#121916] rounded-2xl border border-gray-200/80 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-4 sticky top-28">
                <h2
                    class="text-xs font-bold uppercase tracking-wider text-gray-900 dark:text-white pb-2.5 mb-2.5 border-b border-gray-100 dark:border-white/10">
                    Categories
                </h2>

                <ul class="space-y-1 text-xs">
                    <li>
                        <button type="button" @click="setCategory('All')"
                            :class="selectedCategory === 'All' ?
                                'bg-green-50 dark:bg-emerald-500/15 font-semibold text-[#2C7A2C] dark:text-emerald-400' :
                                'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white'"
                            class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl transition-colors text-left">
                            <span>All Items</span>
                            <span class="text-[11px] opacity-75" x-text="products.length"></span>
                        </button>
                    </li>
                    @foreach ($categories as $cat)
                        <li>
                            <button type="button" @click="setCategory({{ Js::from($cat['name']) }})"
                                :class="selectedCategory === {{ Js::from($cat['name']) }} ?
                                    'bg-green-50 dark:bg-emerald-500/15 font-semibold text-[#2C7A2C] dark:text-emerald-400' :
                                    'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/[0.06] hover:text-gray-900 dark:hover:text-white'"
                                class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-xl transition-colors text-left">
                                <span class="truncate">{{ $cat['name'] }}</span>
                                <span class="inline-flex items-center gap-1 text-[11px] opacity-75 shrink-0">
                                    <span>{{ $cat['total'] }}</span>
                                    @if (!empty($cat['subcategories']) && count($cat['subcategories']) > 0)
                                        <svg class="w-3 h-3 transition-transform duration-200"
                                            :class="openDropdown === {{ Js::from($cat['name']) }} ? 'rotate-180' : ''"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    @endif
                                </span>
                            </button>

                            @if (!empty($cat['subcategories']) && count($cat['subcategories']) > 0)
                                <ul x-show="openDropdown === {{ Js::from($cat['name']) }}" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="mt-1 ml-2.5 pl-2.5 border-l border-green-200 dark:border-emerald-500/30 space-y-0.5 text-[11px]">
                                    <li>
                                        <button type="button"
                                            @click="setSubcategory({{ Js::from($cat['name']) }}, 'All')"
                                            :class="selectedSubcategory === 'All' ?
                                                'font-semibold text-[#2C7A2C] dark:text-emerald-400' :
                                                'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                                            class="w-full text-left py-1 px-1.5 rounded-lg transition-colors">
                                            All {{ $cat['name'] }}
                                        </button>
                                    </li>
                                    @foreach ($cat['subcategories'] as $sub)
                                        <li>
                                            <button type="button"
                                                @click="setSubcategory({{ Js::from($cat['name']) }}, {{ Js::from($sub['name']) }})"
                                                :class="selectedSubcategory === {{ Js::from($sub['name']) }} ?
                                                    'font-semibold text-[#2C7A2C] dark:text-emerald-400 bg-green-50/60 dark:bg-emerald-500/10' :
                                                    'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                                                class="w-full flex items-center justify-between gap-1.5 py-1 px-1.5 rounded-lg transition-colors text-left">
                                                <span class="truncate">{{ $sub['name'] }}</span>
                                                <span class="opacity-70 shrink-0">{{ $sub['total'] }}</span>
                                            </button>
                                            @if (!empty($sub['children']) && count($sub['children']) > 0)
                                                <ul x-show="selectedSubcategory === {{ Js::from($sub['name']) }}"
                                                    x-cloak x-transition:enter="transition ease-out duration-150"
                                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                                    x-transition:enter-end="opacity-100 translate-y-0"
                                                    class="mt-1 ml-2.5 pl-2.5 border-l border-green-200/80 dark:border-emerald-500/20 space-y-0.5 text-[10.5px]">
                                                    @foreach ($sub['children'] as $child)
                                                        <li>
                                                            <button type="button"
                                                                @click="setSubSubcategory({{ Js::from($cat['name']) }}, {{ Js::from($sub['name']) }}, {{ Js::from($child['name']) }})"
                                                                :class="selectedSubSubcategory ===
                                                                    {{ Js::from($child['name']) }} ?
                                                                    'font-semibold text-[#2C7A2C] dark:text-emerald-400 bg-green-50/50 dark:bg-emerald-500/10' :
                                                                    'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                                                                class="w-full flex items-center justify-between gap-1.5 py-1 px-1.5 rounded-lg transition-colors text-left">
                                                                <span class="truncate">{{ $child['name'] }}</span>
                                                                <span
                                                                    class="opacity-70 shrink-0">{{ $child['total'] }}</span>
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- Center Column: Packaging Options + Product Picker -->
            <div class="lg:col-span-6 xl:col-span-7 space-y-6">

                <!-- Step 1: Packaging & Decoration -->
                <div
                    class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-100 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 sm:p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span
                            class="w-6 h-6 rounded-full text-white text-xs font-bold flex items-center justify-center shrink-0"
                            style="background:#2C7A2C;">1</span>
                        <h2 class="text-sm sm:text-base font-bold text-gray-900 dark:text-white">Choose Packaging &amp;
                            Decoration</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
                        <!-- Gift Box Option -->
                        <button type="button" @click="packaging = 'box'"
                            :class="packaging === 'box' ?
                                'border-[#2C7A2C] dark:border-emerald-500 bg-green-50/60 dark:bg-emerald-500/15 ring-2 ring-[#2C7A2C]/20 dark:ring-emerald-500/25' :
                                'border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] hover:border-gray-300 dark:hover:border-white/25'"
                            class="text-left p-4 rounded-xl border transition-all flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                :class="packaging === 'box' ? 'bg-[#2C7A2C] text-white' :
                                    'bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                </svg>
                            </span>
                            <div>
                                <span class="block text-sm font-bold text-gray-900 dark:text-white">Gift Box</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400 mt-0.5">Sturdy presentation
                                    box for hampers</span>
                            </div>
                        </button>

                        <!-- Gift Bag Option -->
                        <button type="button" @click="packaging = 'bag'"
                            :class="packaging === 'bag' ?
                                'border-[#2C7A2C] dark:border-emerald-500 bg-green-50/60 dark:bg-emerald-500/15 ring-2 ring-[#2C7A2C]/20 dark:ring-emerald-500/25' :
                                'border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] hover:border-gray-300 dark:hover:border-white/25'"
                            class="text-left p-4 rounded-xl border transition-all flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                :class="packaging === 'bag' ? 'bg-[#2C7A2C] text-white' :
                                    'bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                </svg>
                            </span>
                            <div>
                                <span class="block text-sm font-bold text-gray-900 dark:text-white">Gift Bag</span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400 mt-0.5">Boutique carry bag
                                    for quick gifting</span>
                            </div>
                        </button>

                        <!-- Normal Bag Option (Free) -->
                        <button type="button" @click="packaging = 'normal_bag'"
                            :class="packaging === 'normal_bag' ?
                                'border-[#2C7A2C] dark:border-emerald-500 bg-green-50/60 dark:bg-emerald-500/15 ring-2 ring-[#2C7A2C]/20 dark:ring-emerald-500/25' :
                                'border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] hover:border-gray-300 dark:hover:border-white/25'"
                            class="text-left p-4 rounded-xl border transition-all flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                :class="packaging === 'normal_bag' ? 'bg-[#2C7A2C] text-white' :
                                    'bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400'">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                                </svg>
                            </span>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="block text-sm font-bold text-gray-900 dark:text-white">Normal
                                        Bag</span>
                                    <span
                                        class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/20 text-[#2C7A2C] dark:text-emerald-300">Free</span>
                                </div>
                                <span class="block text-xs text-gray-500 dark:text-gray-400 mt-0.5">Standard carry bag
                                    at no extra cost</span>
                            </div>
                        </button>
                    </div>

                    <!-- Describe Selected Box / Bag -->
                    <div class="mb-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="packaging_description"
                                class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <span
                                    x-text="packaging === 'box' ? 'Describe Your Gift Box (Optional)' : 'Describe Your Gift Bag (Optional)'"></span>
                            </label>
                            <span x-show="savedPackagingDescription" x-cloak
                                class="text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400">
                                Saved &checkmark;
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <input id="packaging_description" type="text" x-model="packagingDescription"
                                maxlength="300"
                                @keydown.enter.prevent="savedPackagingDescription = packagingDescription.trim()"
                                :placeholder="packaging === 'box' ? 'e.g. Black luxury box, floral pattern...' :
                                    'e.g. Cream boutique bag, pastel look...'"
                                class="flex-1 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2 text-xs sm:text-sm focus:border-[#2C7A2C] dark:focus:border-emerald-400 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400/30 focus:outline-none" />
                            <button type="button" @click="savedPackagingDescription = packagingDescription.trim()"
                                class="px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all shrink-0"
                                style="background:#2C7A2C;">
                                Enter
                            </button>
                        </div>
                    </div>

                    <!-- Box/Bag Size & Decoration Toggle -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label
                                    class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <span x-text="packaging === 'box' ? 'Box Size' : 'Bag Size'"></span>
                                </label>
                                <span class="text-[10px] text-gray-400 dark:text-gray-500">Auto-fits item count</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" @click="boxSize = 'small'"
                                    :class="boxSize === 'small' ? 'text-white border-transparent' :
                                        'bg-gray-50 dark:bg-[#19221e] text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-[#212d28]'"
                                    :style="boxSize === 'small' ? 'background:#2C7A2C;' : ''"
                                    class="py-2 px-1.5 rounded-xl border text-xs font-semibold transition-colors">
                                    <span class="block">Small</span>
                                    <span class="block text-[10px] opacity-85"
                                        x-text="packaging === 'normal_bag' ? '1–3 · Free' : '1–3 · Rs. 350'"></span>
                                </button>
                                <button type="button" @click="boxSize = 'medium'"
                                    :class="boxSize === 'medium' ? 'text-white border-transparent' :
                                        'bg-gray-50 dark:bg-[#19221e] text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-[#212d28]'"
                                    :style="boxSize === 'medium' ? 'background:#2C7A2C;' : ''"
                                    class="py-2 px-1.5 rounded-xl border text-xs font-semibold transition-colors">
                                    <span class="block">Medium</span>
                                    <span class="block text-[10px] opacity-85"
                                        x-text="packaging === 'normal_bag' ? '4–6 · Free' : '4–6 · Rs. 450'"></span>
                                </button>
                                <button type="button" @click="boxSize = 'large'"
                                    :class="boxSize === 'large' ? 'text-white border-transparent' :
                                        'bg-gray-50 dark:bg-[#19221e] text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-[#212d28]'"
                                    :style="boxSize === 'large' ? 'background:#2C7A2C;' : ''"
                                    class="py-2 px-1.5 rounded-xl border text-xs font-semibold transition-colors">
                                    <span class="block">Large</span>
                                    <span class="block text-[10px] opacity-85"
                                        x-text="packaging === 'normal_bag' ? '7+ · Free' : '7+ · Rs. 500'"></span>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                                Decoration
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="decorated = true"
                                    :class="decorated ? 'text-white border-transparent' :
                                        'bg-gray-50 dark:bg-[#19221e] text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-[#212d28]'"
                                    :style="decorated ? 'background:#2C7A2C;' : ''"
                                    class="py-2 px-3 rounded-xl border text-xs font-semibold transition-colors">
                                    <span class="block">Decorated</span>
                                    <span class="block text-[10px] opacity-85">Rs. 500</span>
                                </button>
                                <button type="button" @click="decorated = false"
                                    :class="!decorated ? 'text-white border-transparent' :
                                        'bg-gray-50 dark:bg-[#19221e] text-gray-700 dark:text-gray-200 border-gray-200 dark:border-white/10 hover:bg-gray-100 dark:hover:bg-[#212d28]'"
                                    :style="!decorated ? 'background:#2C7A2C;' : ''"
                                    class="py-2 px-3 rounded-xl border text-xs font-semibold transition-colors">
                                    <span class="block">No Decoration</span>
                                    <span class="block text-[10px] opacity-85">Rs. 0</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Decoration Description (shown when Decorated is selected) -->
                    <div x-show="decorated" x-cloak class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="decoration_description"
                                class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                Describe Decoration (Optional)
                            </label>
                            <span x-show="savedDecorationDescription" x-cloak
                                class="text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400">
                                Saved &checkmark;
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <input id="decoration_description" type="text" x-model="decorationDescription"
                                maxlength="300"
                                @keydown.enter.prevent="savedDecorationDescription = decorationDescription.trim()"
                                placeholder="e.g. Gold satin ribbon, birthday tag, red roses..."
                                class="flex-1 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2 text-xs sm:text-sm focus:border-[#2C7A2C] dark:focus:border-emerald-400 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400/30 focus:outline-none" />
                            <button type="button" @click="savedDecorationDescription = decorationDescription.trim()"
                                class="px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all shrink-0"
                                style="background:#2C7A2C;">
                                Enter
                            </button>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="gift_note"
                                class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                Gift Message (Optional)
                            </label>
                            <span x-show="savedGiftNote" x-cloak
                                class="text-[11px] font-semibold text-[#2C7A2C] dark:text-emerald-400">
                                Saved &checkmark;
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <input id="gift_note" type="text" x-model="giftNote" maxlength="300"
                                @keydown.enter.prevent="savedGiftNote = giftNote.trim()"
                                placeholder="Write a short note to include with your gift..."
                                class="flex-1 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-2 text-xs sm:text-sm focus:border-[#2C7A2C] dark:focus:border-emerald-400 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400/30 focus:outline-none" />
                            <button type="button" @click="savedGiftNote = giftNote.trim()"
                                class="px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 transition-all shrink-0"
                                style="background:#2C7A2C;">
                                Enter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Select Products, Perfumes & Toys -->
                <div
                    class="bg-white dark:bg-[#121916] rounded-2xl border border-gray-100 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2">
                            <span
                                class="w-6 h-6 rounded-full text-white text-xs font-bold flex items-center justify-center shrink-0"
                                style="background:#2C7A2C;">2</span>
                            <h2 class="text-sm sm:text-base font-bold text-gray-900 dark:text-white">Click Items to Add
                            </h2>
                        </div>

                        <input type="search" x-model="search" @input="page = 1" placeholder="Search ..."
                            class="w-full sm:w-60 rounded-full border border-gray-200 dark:border-white/15 bg-gray-50 dark:bg-[#0f1613] text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 px-3.5 py-1.5 text-xs focus:bg-white dark:focus:bg-[#161f1b] focus:border-[#2C7A2C] dark:focus:border-emerald-400 focus:ring-[#2C7A2C] dark:focus:ring-emerald-400/30 focus:outline-none" />
                    </div>

                    <!-- Mobile Category Filter Pills (< lg) -->
                    <div class="lg:hidden flex items-center gap-2 overflow-x-auto pb-2 mb-4">
                        <button type="button" @click="setCategory('All')"
                            :class="selectedCategory === 'All' ? 'text-white border-transparent' :
                                'bg-gray-50 dark:bg-[#19221e] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:text-gray-900 dark:hover:text-white'"
                            :style="selectedCategory === 'All' ? 'background:#2C7A2C;' : ''"
                            class="px-3 py-1 rounded-full border text-xs font-semibold whitespace-nowrap transition-colors">
                            All
                        </button>
                        @foreach ($categories as $cat)
                            <button type="button" @click="setCategory({{ Js::from($cat['name']) }})"
                                :class="selectedCategory === {{ Js::from($cat['name']) }} ? 'text-white border-transparent' :
                                    'bg-gray-50 dark:bg-[#19221e] text-gray-600 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:text-gray-900 dark:hover:text-white'"
                                :style="selectedCategory === {{ Js::from($cat['name']) }} ? 'background:#2C7A2C;' : ''"
                                class="px-3 py-1 rounded-full border text-xs font-semibold whitespace-nowrap transition-colors">
                                {{ $cat['name'] }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Mobile Subcategory Pills (< lg) -->
                    @foreach ($categories as $cat)
                        @if (!empty($cat['subcategories']) && count($cat['subcategories']) > 0)
                            <div x-show="selectedCategory === {{ Js::from($cat['name']) }}" x-cloak
                                class="lg:hidden flex items-center gap-1.5 overflow-x-auto pb-2 mb-3">
                                <button type="button" @click="setSubcategory({{ Js::from($cat['name']) }}, 'All')"
                                    :class="selectedSubcategory === 'All' ?
                                        'bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 border-[#2C7A2C] dark:border-emerald-400' :
                                        'bg-white dark:bg-[#19221e] text-gray-500 dark:text-gray-300 border-gray-200 dark:border-white/10'"
                                    class="px-2.5 py-1 rounded-full border text-[11px] font-semibold whitespace-nowrap transition-colors">
                                    All {{ $cat['name'] }}
                                </button>
                                @foreach ($cat['subcategories'] as $sub)
                                    <button type="button"
                                        @click="setSubcategory({{ Js::from($cat['name']) }}, {{ Js::from($sub['name']) }})"
                                        :class="selectedSubcategory === {{ Js::from($sub['name']) }} ?
                                            'bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 border-[#2C7A2C] dark:border-emerald-400' :
                                            'bg-white dark:bg-[#19221e] text-gray-500 dark:text-gray-300 border-gray-200 dark:border-white/10'"
                                        class="px-2.5 py-1 rounded-full border text-[11px] font-semibold whitespace-nowrap transition-colors">
                                        {{ $sub['name'] }} ({{ $sub['total'] }})
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @endforeach

                    <!-- Clickable Product Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <template x-for="product in paginatedProducts" :key="product.uid">
                            <div @click="toggleProduct(product)"
                                :class="selected[product.uid] ?
                                    'border-[#2C7A2C] dark:border-emerald-500 ring-2 ring-[#2C7A2C]/20 dark:ring-emerald-500/25 bg-green-50/30 dark:bg-emerald-500/10' :
                                    'border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/25 bg-white dark:bg-[#19221e]'"
                                class="cursor-pointer rounded-xl border overflow-hidden transition-all flex flex-col">
                                <div
                                    class="relative aspect-[4/3] bg-white dark:bg-[#f2f4f3] border-b border-gray-100 dark:border-white/10 overflow-hidden">
                                    <img :src="product.image" :alt="product.name" loading="lazy"
                                        class="w-full h-full object-contain p-2 dark:brightness-[0.96]" />
                                    <span x-show="selected[product.uid]" x-cloak
                                        class="absolute top-2 right-2 w-6 h-6 rounded-full text-white flex items-center justify-center shadow"
                                        style="background:#2C7A2C;">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            stroke-width="3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    </span>
                                </div>

                                <div class="p-2.5 flex-1 flex flex-col">
                                    <span
                                        class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-400 truncate"
                                        x-text="product.origin || product.category"></span>
                                    <h3 class="text-xs font-semibold text-gray-900 dark:text-gray-100 line-clamp-2 mt-0.5 mb-2"
                                        x-text="product.name"></h3>

                                    <div
                                        class="mt-auto flex items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-white/10">
                                        <span class="text-xs font-bold text-[#2C7A2C] dark:text-emerald-400"
                                            x-text="formatPrice(product.price)"></span>

                                        <div x-show="selected[product.uid]" x-cloak @click.stop
                                            class="inline-flex items-center border border-gray-200 dark:border-white/15 rounded-lg bg-white dark:bg-[#121916] shadow-xs">
                                            <button type="button" @click="decrement(product.uid)"
                                                class="px-2 py-1 text-xs font-bold text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">&minus;</button>
                                            <span class="px-1.5 text-xs font-bold text-gray-900 dark:text-white"
                                                x-text="selected[product.uid]?.quantity"></span>
                                            <button type="button" @click="increment(product.uid)"
                                                class="px-2 py-1 text-xs font-bold text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">&plus;</button>
                                        </div>

                                        <span x-show="!selected[product.uid]"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-white shadow-sm hover:brightness-95 transition-all"
                                            style="background:#2C7A2C;">
                                            Select
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Pagination Controls -->
                    <div x-show="totalPages > 1" x-cloak
                        class="mt-6 pt-4 border-t border-gray-100 dark:border-white/10 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Page <span class="font-semibold text-gray-800 dark:text-gray-200" x-text="page"></span>
                            of <span class="font-semibold text-gray-800 dark:text-gray-200"
                                x-text="totalPages"></span>
                            (<span x-text="filteredProducts.length"></span> items)
                        </p>

                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" @click="if (page > 1) page--" :disabled="page <= 1"
                                class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 disabled:opacity-40 disabled:cursor-not-allowed">
                                &lsaquo; Prev
                            </button>

                            <template x-for="p in totalPages" :key="p">
                                <button type="button" @click="page = p"
                                    :class="page === p ? 'text-white border-transparent' :
                                        'bg-white dark:bg-[#19221e] text-gray-700 dark:text-gray-300 border-gray-200 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/10'"
                                    :style="page === p ? 'background:#2C7A2C;' : ''"
                                    class="w-8 h-8 rounded-lg border text-xs font-semibold transition-colors"
                                    x-text="p">
                                </button>
                            </template>

                            <button type="button" @click="if (page < totalPages) page++"
                                :disabled="page >= totalPages"
                                class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-white/10 bg-white dark:bg-[#19221e] text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-white/10 disabled:opacity-40 disabled:cursor-not-allowed">
                                Next &rsaquo;
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Gift Summary -->
            <aside id="gift-summary-card"
                class="lg:col-span-3 bg-white dark:bg-[#121916] rounded-2xl border border-gray-100 dark:border-white/[0.08] shadow-sm dark:shadow-black/30 p-5 lg:sticky lg:top-28 scroll-mt-24">
                <h2
                    class="text-xs font-bold uppercase tracking-wider text-gray-900 dark:text-white pb-3 border-b border-gray-100 dark:border-white/10 mb-4">
                    Your Gift Summary
                </h2>

                <div
                    class="space-y-2 text-xs text-gray-600 dark:text-gray-400 pb-4 border-b border-gray-100 dark:border-white/10 mb-4">
                    <div class="flex justify-between">
                        <span>Packaging</span>
                        <span class="font-semibold text-gray-900 dark:text-white capitalize"
                            x-text="(packaging === 'box' ? 'Gift Box' : (packaging === 'normal_bag' ? 'Normal Bag' : 'Gift Bag')) + ' (' + boxSize + ')'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Box / Bag Fee</span>
                        <span class="font-semibold text-gray-900 dark:text-white"
                            x-text="packaging === 'normal_bag' ? 'Free (Rs. 0.00)' : formatPrice(packagingPrice)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Decoration</span>
                        <span class="font-semibold text-gray-900 dark:text-white"
                            x-text="decorated ? 'Decorated (' + formatPrice(decorationPrice) + ')' : 'No Decoration (Rs. 0.00)'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Selected Items</span>
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="totalItemsCount"></span>
                    </div>
                    <div x-show="savedPackagingDescription" x-cloak class="pt-1">
                        <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500"
                            x-text="packaging === 'box' ? 'Box Note' : 'Bag Note'"></span>
                        <span class="block text-xs text-gray-800 dark:text-gray-200"
                            x-text="savedPackagingDescription"></span>
                    </div>
                    <div x-show="decorated && savedDecorationDescription" x-cloak class="pt-1">
                        <span
                            class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500">Decoration
                            Note</span>
                        <span class="block text-xs text-gray-800 dark:text-gray-200"
                            x-text="savedDecorationDescription"></span>
                    </div>
                    <div x-show="savedGiftNote" x-cloak class="pt-1">
                        <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500">Gift
                            Message</span>
                        <span class="block text-xs italic text-gray-800 dark:text-gray-200"
                            x-text="'“' + savedGiftNote + '”'"></span>
                    </div>
                </div>

                <!-- Selected Items List -->
                <div class="space-y-2.5 max-h-60 overflow-y-auto mb-4">
                    <template x-if="selectedItems.length === 0">
                        <p class="text-xs text-gray-400 dark:text-gray-500 text-center py-6">
                            Click any items to add them to your gift.
                        </p>
                    </template>

                    <template x-for="item in selectedItems" :key="item.uid">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-gray-800 dark:text-gray-200 truncate" x-text="item.name">
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400"
                                    x-text="item.quantity + ' × ' + formatPrice(item.price)"></p>
                            </div>
                            <span class="font-semibold text-gray-900 dark:text-white shrink-0"
                                x-text="formatPrice(item.price * item.quantity)"></span>
                        </div>
                    </template>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-100 dark:border-white/10 mb-4">
                    <span class="text-sm font-bold text-gray-900 dark:text-white">Estimated Total</span>
                    <span class="text-base font-bold text-[#2C7A2C] dark:text-emerald-400"
                        x-text="formatPrice(totalAmount)"></span>
                </div>

                <button type="button" @click="addGiftToCart()" :disabled="loading || selectedItems.length === 0"
                    class="w-full inline-flex items-center justify-center gap-2 text-white text-sm font-semibold py-3 px-4 rounded-xl shadow-sm hover:brightness-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed mb-2.5"
                    style="background:#2C7A2C;">
                    <span x-text="loading ? 'Adding...' : 'Add Gift Box to Cart'"></span>
                </button>

                <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer"
                    :class="selectedItems.length === 0 ? 'pointer-events-none opacity-50' : ''"
                    class="w-full inline-flex items-center justify-center gap-2 text-xs font-semibold py-2.5 px-4 rounded-xl border border-green-200 dark:border-emerald-500/30 bg-green-50 dark:bg-emerald-500/15 text-[#2C7A2C] dark:text-emerald-400 hover:bg-green-100 dark:hover:bg-emerald-500/25 transition-colors">
                    <span>Order Gift on WhatsApp</span>
                </a>
            </aside>
        </div>

        <!-- Mobile Sticky Gift Summary Bar (visible below lg) -->
        <div
            class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 dark:bg-[#121916]/95 backdrop-blur-md border-t border-gray-200 dark:border-white/10 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] dark:shadow-[0_-4px_24px_rgba(0,0,0,0.5)] px-4 py-2.5 pr-20 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium truncate">
                    <span x-text="totalItemsCount"></span> item(s) &middot;
                    <span class="capitalize"
                        x-text="(packaging === 'box' ? 'Box' : 'Bag') + ' (' + boxSize + ')'"></span>
                </div>
                <div class="text-sm font-bold text-[#2C7A2C] dark:text-emerald-400" x-text="formatPrice(totalAmount)">
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button"
                    @click="document.getElementById('gift-summary-card')?.scrollIntoView({ behavior: 'smooth' })"
                    class="px-3 py-2 rounded-xl border border-gray-200 dark:border-white/15 bg-white dark:bg-[#19221e] text-xs font-semibold text-gray-700 dark:text-gray-200 hover:border-[#2C7A2C] dark:hover:border-emerald-400 hover:text-[#2C7A2C] dark:hover:text-emerald-400 transition-colors">
                    Summary
                </button>
                <button type="button" @click="addGiftToCart()" :disabled="loading || selectedItems.length === 0"
                    class="px-3.5 py-2 rounded-xl text-white text-xs font-semibold shadow-sm hover:brightness-95 disabled:opacity-50 transition-all"
                    style="background:#2C7A2C;">
                    <span x-text="loading ? 'Adding...' : 'Add Gift'"></span>
                </button>
            </div>
        </div>
    </section>
</x-layout>

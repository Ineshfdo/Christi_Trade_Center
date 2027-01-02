(function () {
    'use strict';

    const appEl = document.getElementById('pos-app');
    if (!appEl) return;

    const CONFIG = {
        catalogUrl: appEl.dataset.catalogUrl,
        generateCodeUrl: appEl.dataset.generateCodeUrl,
        storeProductUrl: appEl.dataset.storeProductUrl,
        updatePriceBaseUrl: appEl.dataset.updatePriceBaseUrl,
        billsUrl: appEl.dataset.billsUrl,
        storeBillUrl: appEl.dataset.storeBillUrl,
        emailDailyUrl: appEl.dataset.emailDailyUrl,
        voidBaseUrl: appEl.dataset.voidBaseUrl,
        shopName: appEl.dataset.shopName || 'Christi Trade Center',
        shopAddress: appEl.dataset.shopAddress || '',
        shopPhone: appEl.dataset.shopPhone || '',
        cashierName: appEl.dataset.cashierName || 'Super Admin',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        draftStorageKey: 'ctc_pos_current_bill_v1',
    };

    const state = {
        catalog: [],
        catalogMap: new Map(),
        searchQuery: '',
        activeResultIndex: -1,
        modalActiveResultIndex: -1,
        hasNavigatedResults: false,
        cart: [],
        paymentMethod: 'cash',
        amountTendered: '',
        editingPriceKey: null,
        selectedBillKey: null,
        lastAddedKey: null,
        removingItemKey: null,
        removeModalMode: 'item',
        voidingBillId: null,
        isSubmitting: false,
        latestBills: [],
        dailyHistory: [],
        todayColomboDate: '',
        afterTenPmCheckedDate: null,
    };

    // DOM refs
    const els = {
        kpiRevenue: document.getElementById('kpi-revenue'),
        kpiBills: document.getElementById('kpi-bills'),
        kpiProfit: document.getElementById('kpi-profit'),
        searchInput: document.getElementById('pos-search'),
        searchFeedback: document.getElementById('pos-search-feedback'),
        catalogStatus: document.getElementById('catalog-status-text'),
        resultsWrap: document.getElementById('product-results-wrap'),
        productGrid: document.getElementById('pos-product-grid'),
        catalogModal: document.getElementById('catalog-modal'),
        catalogModalCount: document.getElementById('catalog-modal-count'),
        catalogModalSearch: document.getElementById('catalog-modal-search'),
        catalogModalGrid: document.getElementById('catalog-modal-grid'),
        billItemCount: document.getElementById('bill-item-count'),
        liveTime: document.getElementById('register-live-time'),
        customerName: document.getElementById('bill-customer-name'),
        billItemsContainer: document.getElementById('bill-items-container'),
        lineItemsEl: document.getElementById('summary-line-items'),
        totalQtyEl: document.getElementById('summary-total-qty'),
        subtotalEl: document.getElementById('summary-subtotal'),
        totalEl: document.getElementById('summary-total'),
        payButtons: Array.from(document.querySelectorAll('.pay-btn')),
        cashModal: document.getElementById('cash-modal'),
        cashInput: document.getElementById('input-cash-tendered'),
        saveCashBtn: document.getElementById('btn-save-cash-bill'),
        confirmCashBtn: document.getElementById('btn-confirm-cash-bill'),
        cashFullEl: document.getElementById('cash-full-amount'),
        changeEl: document.getElementById('summary-change'),
        clearBtn: document.getElementById('btn-clear-bill'),
        completeBtn: document.getElementById('btn-complete-bill'),
        toasts: document.getElementById('pos-toasts'),
        // Modals
        priceEditModal: document.getElementById('price-edit-modal'),
        priceEditForm: document.getElementById('price-edit-form'),
        priceEditLabel: document.getElementById('price-edit-item-label'),
        priceEditHint: document.getElementById('price-edit-catalog-hint'),
        priceEditInput: document.getElementById('price-edit-input'),
        applyPriceSubmitBtn: document.getElementById('btn-apply-price-submit'),
        receiptModal: document.getElementById('receipt-modal'),
        receiptPaper: document.getElementById('receipt-paper'),
        receiptPageLink: document.getElementById('btn-open-receipt-page'),
        printReceiptBtn: document.getElementById('btn-print-receipt'),
        newProductModal: document.getElementById('new-product-modal'),
        newProductForm: document.getElementById('new-product-form'),
        newProductDept: document.getElementById('new-product-department'),
        newProductCode: document.getElementById('new-product-code'),
        generateCodeBtn: document.getElementById('btn-generate-code'),
        newProductName: document.getElementById('new-product-name'),
        saveNewProductBtn: document.getElementById('btn-save-new-product'),
        historyModal: document.getElementById('history-modal'),
        historySummaryCards: document.getElementById('history-summary-cards'),
        historyDailyStrip: document.getElementById('history-daily-strip'),
        historySearch: document.getElementById('history-search'),
        historyStatus: document.getElementById('history-status'),
        historyDate: document.getElementById('history-date'),
        historyFilterBtn: document.getElementById('btn-history-filter'),
        emailDailyBtn: document.getElementById('btn-email-daily-report'),
        historyTableBody: document.getElementById('history-table-body'),
        voidModal: document.getElementById('void-modal'),
        voidBillForm: document.getElementById('void-bill-form'),
        voidBillLabel: document.getElementById('void-bill-number-label'),
        voidReasonInput: document.getElementById('void-reason-input'),
        voidRestoreStock: document.getElementById('void-restore-stock'),
        removeItemModal: document.getElementById('remove-item-modal'),
        removeModalTitle: document.getElementById('remove-modal-title'),
        removeModalMessage: document.getElementById('remove-modal-message'),
        removeItemName: document.getElementById('remove-item-name'),
        confirmRemoveItemBtn: document.getElementById('btn-confirm-remove-item'),
        actionConfirmModal: document.getElementById('pos-action-confirm-modal'),
        actionConfirmTitle: document.getElementById('pos-confirm-modal-title'),
        actionConfirmMessage: document.getElementById('pos-confirm-modal-message'),
        actionConfirmDetails: document.getElementById('pos-confirm-modal-details'),
        actionConfirmCloseBtn: document.getElementById('btn-pos-confirm-close'),
        actionConfirmCancelBtn: document.getElementById('btn-pos-confirm-cancel'),
        actionConfirmAcceptBtn: document.getElementById('btn-pos-confirm-accept'),
    };

    let pendingConfirmResolve = null;

    function resolvePosConfirmation(confirmed) {
        const resolve = pendingConfirmResolve;
        pendingConfirmResolve = null;
        closeModal(els.actionConfirmModal);
        if (resolve) resolve(Boolean(confirmed));
    }

    function askPosConfirmation({ title, messageHtml, detailsHtml, confirmLabel }) {
        if (!els.actionConfirmModal) {
            return Promise.resolve(true);
        }
        if (pendingConfirmResolve) {
            pendingConfirmResolve(false);
            pendingConfirmResolve = null;
        }
        if (els.actionConfirmTitle) els.actionConfirmTitle.textContent = title || 'Confirm Action';
        if (els.actionConfirmMessage) els.actionConfirmMessage.innerHTML = messageHtml || '';
        if (els.actionConfirmDetails) {
            els.actionConfirmDetails.innerHTML = detailsHtml || '';
            els.actionConfirmDetails.style.display = detailsHtml ? 'grid' : 'none';
        }
        if (els.actionConfirmAcceptBtn) {
            els.actionConfirmAcceptBtn.textContent = confirmLabel || 'Confirm';
        }
        openModal(els.actionConfirmModal);
        els.actionConfirmAcceptBtn?.focus();
        return new Promise((resolve) => {
            pendingConfirmResolve = resolve;
        });
    }

    function money(value) {
        const num = Number(value) || 0;
        return 'Rs. ' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function plainAmount(value) {
        const num = Number(value) || 0;
        return num.toFixed(2);
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = 'toast ' + (type || '');
        toast.textContent = message;
        els.toasts.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 2800);
    }

    let searchFeedbackTimer = null;

    function showSearchFeedback(tagLabel, productName, variant = 'success', qtyValue = null) {
        if (!els.searchFeedback) return;
        if (searchFeedbackTimer) {
            clearTimeout(searchFeedbackTimer);
        }

        let iconSvg = `<svg width="13.5" height="13.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>`;
        if (variant === 'qty') {
            iconSvg = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"></path><path d="M16 16h5v5"></path></svg>`;
        } else if (variant === 'warn') {
            iconSvg = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
        }

        const qtyBadge = qtyValue !== null && qtyValue !== undefined
            ? `<span class="search-feedback-qty">&times;${escapeHtml(qtyValue)}</span>`
            : '';

        els.searchFeedback.className = 'search-feedback' + (variant === 'qty' ? ' is-qty' : (variant === 'warn' ? ' is-warn' : ''));
        els.searchFeedback.innerHTML = `
            <span class="search-feedback-icon">${iconSvg}</span>
            <span class="search-feedback-tag">${escapeHtml(tagLabel)}</span>
            <span class="search-feedback-name">${escapeHtml(productName)}</span>
            ${qtyBadge}
        `;
        els.searchFeedback.title = `${tagLabel}: ${productName}${qtyValue !== null && qtyValue !== undefined ? ` (${qtyValue})` : ''}`;

        searchFeedbackTimer = setTimeout(() => {
            if (els.searchFeedback) {
                els.searchFeedback.className = 'search-feedback hidden';
                els.searchFeedback.innerHTML = '';
            }
        }, 3800);
    }

    function openModal(modal) {
        if (modal) modal.classList.remove('hidden');
    }

    function closeModal(modal) {
        if (modal) modal.classList.add('hidden');
    }

    function updateClock() {
        const now = new Date();
        if (els.liveTime) {
            els.liveTime.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        if (now.getHours() >= 22 && CONFIG.billsUrl) {
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const d = String(now.getDate()).padStart(2, '0');
            const todayKey = `${y}-${m}-${d}`;
            if (state.afterTenPmCheckedDate !== todayKey) {
                state.afterTenPmCheckedDate = todayKey;
                fetch(CONFIG.billsUrl, { headers: { Accept: 'application/json' } }).catch(() => {});
            }
        }
    }

    function updateSummaryKpis(summary) {
        if (!summary) return;
        if (els.kpiRevenue) els.kpiRevenue.textContent = money(summary.today_revenue);
        if (els.kpiBills) els.kpiBills.textContent = String(summary.today_bills ?? 0);
        if (els.kpiProfit) els.kpiProfit.textContent = money(summary.today_profit);
    }

    async function loadCatalog(showSuccessToast) {
        if (els.catalogStatus) {
            els.catalogStatus.textContent = 'Refreshing stock...';
        }
        try {
            const res = await fetch(CONFIG.catalogUrl, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Failed to load catalog');
            const data = await res.json();
            state.catalog = Array.isArray(data.items) ? data.items : [];
            state.catalogMap = new Map(state.catalog.map((item) => [item.key, item]));

            // Sync in-cart stock ceilings with live inventory
            state.cart = state.cart.filter((line) => {
                if (line.is_custom || !state.catalogMap.has(line.key)) {
                    return true;
                }
                const fresh = state.catalogMap.get(line.key);
                if (fresh.quantity <= 0) {
                    return false;
                }
                line.max_stock = fresh.quantity;
                if (line.quantity > fresh.quantity) {
                    line.quantity = fresh.quantity;
                }
                return true;
            });

            renderCatalog();
            renderBill();
            if (showSuccessToast) {
                showToast('Inventory stock refreshed (' + state.catalog.length + ' items)', 'success');
            }
        } catch (err) {
            if (els.catalogStatus) {
                els.catalogStatus.textContent = 'Unable to load catalog. Click Refresh Stock to retry.';
            }
            showToast(err.message || 'Catalog fetch failed', 'error');
        }
    }

    function getFilteredCatalog(queryText, includeAllWhenEmpty = false) {
        const term = String(queryText || '').trim().toLowerCase();
        if (term === '') {
            return includeAllWhenEmpty ? state.catalog : [];
        }

        return state.catalog.filter((item) => {
            const haystack = (
                (item.product_code || '') + ' ' +
                (item.name || '') + ' ' +
                (item.sinhala_name || '') + ' ' +
                (item.brand || '') + ' ' +
                (item.category || '') + ' ' +
                (item.department || '')
            ).toLowerCase();

            return haystack.includes(term);
        });
    }

    function buildProductRowsFragment(items) {
        const cartQtyByKey = new Map(state.cart.map((c) => [c.key, c.quantity]));
        const fragment = document.createDocumentFragment();

        items.forEach((item) => {
            const inCartQty = cartQtyByKey.get(item.key) || 0;
            const outOfStock = item.quantity <= 0;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'product-row' + (inCartQty > 0 ? ' in-cart' : '');
            btn.dataset.addKey = item.key;
            btn.disabled = outOfStock;

            let stockClass = 'stock-ok';
            let stockLabel = item.quantity + ' left';
            if (outOfStock) {
                stockClass = 'stock-out';
                stockLabel = 'Out';
            } else if (item.quantity <= 5) {
                stockClass = 'stock-low';
                stockLabel = 'Low: ' + item.quantity;
            }

            const cartBadgeHtml = inCartQty > 0
                ? `<span class="row-cart-qty">${inCartQty} in bill</span>`
                : (outOfStock ? '' : `<span class="row-add-tag">+ Add</span>`);

            const subText = [item.brand, item.size_weight, item.department, item.category].filter(Boolean).join(' · ');

            btn.innerHTML = `
                <div class="row-main">
                    <div class="row-title-line">
                        <span class="row-name">${escapeHtml(item.name)}</span>
                    </div>
                    <div class="row-sub">${escapeHtml(subText)}</div>
                </div>
                <div class="row-right">
                    <span class="stock-pill ${stockClass}">${stockLabel}</span>
                    <span class="row-price">${money(item.selling_price)}</span>
                    ${cartBadgeHtml}
                </div>
            `;

            fragment.appendChild(btn);
        });

        return fragment;
    }

    function renderCatalogModalList(preserveIndex = false) {
        if (!els.catalogModalGrid) return;
        const term = els.catalogModalSearch ? els.catalogModalSearch.value : '';
        const items = getFilteredCatalog(term, true);
        if (els.catalogModalCount) {
            els.catalogModalCount.textContent = `(${items.length} product${items.length === 1 ? '' : 's'})`;
        }
        if (items.length === 0) {
            state.modalActiveResultIndex = -1;
            els.catalogModalGrid.innerHTML =
                '<div style="text-align:center;padding:24px 16px;color:#64748b;">No matching products found.</div>';
            return;
        }
        els.catalogModalGrid.innerHTML = '';
        els.catalogModalGrid.appendChild(buildProductRowsFragment(items));

        const enabledRows = getEnabledRowsFor(els.catalogModalGrid);
        if (!preserveIndex || state.modalActiveResultIndex < 0) {
            state.modalActiveResultIndex = enabledRows.length > 0 ? 0 : -1;
        }
        syncGridHighlight(els.catalogModalGrid, 'modalActiveResultIndex', false);
    }

    function renderCatalog() {
        const term = state.searchQuery.trim();
        if (term === '') {
            if (els.catalogStatus) {
                els.catalogStatus.textContent = `${state.catalog.length} products indexed — type or scan a code to search`;
            }
            els.resultsWrap.classList.add('hidden');
            els.productGrid.innerHTML = '';
        } else {
            els.resultsWrap.classList.remove('hidden');
            const items = getFilteredCatalog(term, false);
            if (els.catalogStatus) {
                els.catalogStatus.textContent = `Found ${items.length} matching product${items.length === 1 ? '' : 's'}`;
            }

            if (items.length === 0) {
                els.productGrid.innerHTML =
                    '<div style="text-align:center;padding:24px 16px;color:#64748b;">No matching products found.</div>';
            } else {
                els.productGrid.innerHTML = '';
                els.productGrid.appendChild(buildProductRowsFragment(items.slice(0, 180)));

                const enabledRows = getEnabledResultRows();
                state.activeResultIndex = enabledRows.length > 0 ? 0 : -1;
                syncActiveResultHighlight(false);
            }
        }

        if (els.catalogModal && !els.catalogModal.classList.contains('hidden')) {
            renderCatalogModalList(true);
        }
    }

    function getEnabledRowsFor(gridEl) {
        return Array.from(gridEl?.querySelectorAll('.product-row:not(:disabled)') || []);
    }

    function syncGridHighlight(gridEl, stateKey, scrollIntoView) {
        if (!gridEl) return null;
        const enabledRows = getEnabledRowsFor(gridEl);
        gridEl.querySelectorAll('.product-row.is-active').forEach((row) => row.classList.remove('is-active'));

        if (enabledRows.length === 0 || state[stateKey] < 0) {
            state[stateKey] = -1;
            return null;
        }

        if (state[stateKey] >= enabledRows.length) {
            state[stateKey] = enabledRows.length - 1;
        }

        const activeRow = enabledRows[state[stateKey]];
        if (activeRow) {
            activeRow.classList.add('is-active');
            if (scrollIntoView) {
                activeRow.scrollIntoView({ block: 'nearest' });
            }
        }
        return activeRow;
    }

    function moveGridSelection(gridEl, stateKey, delta) {
        const enabledRows = getEnabledRowsFor(gridEl);
        if (enabledRows.length === 0) return null;

        if (state[stateKey] < 0) {
            state[stateKey] = delta > 0 ? 0 : enabledRows.length - 1;
        } else {
            state[stateKey] = (state[stateKey] + delta + enabledRows.length) % enabledRows.length;
        }
        return syncGridHighlight(gridEl, stateKey, true);
    }

    function getEnabledResultRows() {
        return getEnabledRowsFor(els.productGrid);
    }

    function syncActiveResultHighlight(scrollIntoView) {
        return syncGridHighlight(els.productGrid, 'activeResultIndex', scrollIntoView);
    }

    function moveResultSelection(delta) {
        state.hasNavigatedResults = true;
        moveGridSelection(els.productGrid, 'activeResultIndex', delta);
    }

    function resetSearchAfterSelect() {
        state.searchQuery = '';
        state.activeResultIndex = -1;
        state.hasNavigatedResults = false;
        els.searchInput.value = '';
        renderCatalog();
        els.searchInput.focus();
    }

    function addCatalogItemToCart(key) {
        const item = state.catalogMap.get(key);
        if (!item) return false;

        if (item.quantity <= 0) {
            showToast(item.name + ' is out of stock.', 'error');
            return false;
        }

        const existing = state.cart.find((line) => line.key === key);
        let feedbackTag = 'Added';
        let feedbackVariant = 'success';
        let feedbackQty = 1;

        if (existing) {
            if (existing.quantity >= item.quantity) {
                showToast(`Max stock reached for ${item.name} (${item.quantity}).`, 'warn');
                showSearchFeedback('Max Stock', item.name, 'warn', item.quantity);
                return false;
            }
            existing.quantity += 1;
            feedbackTag = 'Qty Updated';
            feedbackVariant = 'qty';
            feedbackQty = existing.quantity;
        } else {
            state.cart.push({
                key: item.key,
                id: item.id,
                type: item.type,
                product_code: item.product_code,
                name: item.name,
                brand: item.brand,
                size_weight: item.size_weight,
                catalog_price: item.selling_price,
                unit_price: item.selling_price,
                max_stock: item.quantity,
                quantity: 1,
                is_custom: false,
            });
        }

        state.selectedBillKey = item.key;
        state.lastAddedKey = item.key;
        renderCatalog();
        renderBill();
        if (els.billItemsContainer) {
            els.billItemsContainer.scrollTop = els.billItemsContainer.scrollHeight;
        }
        showSearchFeedback(feedbackTag, item.name, feedbackVariant, feedbackQty);
        return true;
    }

    function addCustomItemToCart(name, unitPrice, qty) {
        const uid = 'adhoc-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        state.cart.push({
            key: uid,
            id: null,
            type: 'adhoc',
            product_code: 'CUSTOM',
            name: name,
            brand: '',
            size_weight: '',
            catalog_price: unitPrice,
            unit_price: unitPrice,
            max_stock: 10000,
            quantity: qty,
            is_custom: true,
        });
        state.selectedBillKey = uid;
        state.lastAddedKey = uid;
        renderBill();
        showSearchFeedback('Added', name, 'success', qty);
    }

    function computeTotals() {
        let subtotal = 0;
        let totalUnits = 0;

        state.cart.forEach((line) => {
            subtotal += Number(line.unit_price) * Number(line.quantity);
            totalUnits += Number(line.quantity);
        });

        subtotal = Math.round(subtotal * 100) / 100;
        const total = subtotal;

        let changeDue = 0;
        let cashShort = false;
        if (state.paymentMethod === 'cash' && state.amountTendered !== '') {
            const tendered = Number(state.amountTendered) || 0;
            if (tendered < total) {
                cashShort = true;
                changeDue = Math.round((total - tendered) * 100) / 100;
            } else {
                changeDue = Math.round((tendered - total) * 100) / 100;
            }
        }

        return {
            subtotal,
            total,
            totalUnits,
            changeDue,
            cashShort,
        };
    }

    function updateBillSummary() {
        const totals = computeTotals();
        els.billItemCount.textContent = totals.totalUnits + (totals.totalUnits === 1 ? ' item' : ' items');

        if (els.lineItemsEl) els.lineItemsEl.textContent = String(state.cart.length);
        if (els.totalQtyEl) els.totalQtyEl.textContent = String(totals.totalUnits);
        els.subtotalEl.textContent = money(totals.subtotal);
        els.totalEl.textContent = money(totals.total);

        if (els.cashFullEl) els.cashFullEl.textContent = plainAmount(totals.total);

        if (els.changeEl) {
            if (totals.cashShort) {
                els.changeEl.textContent = '-' + plainAmount(totals.changeDue);
                els.changeEl.className = 'cash-readonly-box short';
            } else {
                els.changeEl.textContent = plainAmount(totals.changeDue);
                els.changeEl.className = 'cash-readonly-box';
            }
        }

        const hasItems = state.cart.length > 0;
        els.clearBtn.disabled = !hasItems || state.isSubmitting;
        els.completeBtn.disabled = !hasItems || state.isSubmitting;
        if (els.saveCashBtn) {
            els.saveCashBtn.disabled = !hasItems || state.isSubmitting || totals.cashShort;
        }
        if (els.confirmCashBtn) {
            els.confirmCashBtn.disabled = !hasItems || state.isSubmitting || totals.cashShort;
        }

        saveDraftBill();
    }

    function renderBill() {
        if (state.cart.length === 0) {
            els.billItemsContainer.innerHTML = `
                <div class="empty-bill">
                    <strong>No items in current bill</strong>
                    <span>Search or scan a product code above to start billing.</span>
                </div>
            `;
        } else {
            const fragment = document.createDocumentFragment();
            state.cart.forEach((line) => {
                const row = document.createElement('div');
                const isSelected = state.selectedBillKey === line.key;
                row.className = 'bill-item' + (isSelected ? ' is-selected' : '');
                const lineTotal = (Number(line.unit_price) * Number(line.quantity));
                const priceChanged = !line.is_custom && Math.abs(line.unit_price - line.catalog_price) > 0.001;
                const stockHint = line.is_custom ? 'Custom' : `${line.max_stock} left`;
                const titleAttr = escapeHtml([line.name, line.size_weight, line.product_code, stockHint].filter(Boolean).join(' · '));

                row.innerHTML = `
                    <div class="bill-item-info" tabindex="-1" data-select-line-key="${escapeHtml(line.key)}" title="${titleAttr} — Click to select, then press F4 (price) or Delete (remove)">
                        <span class="bill-item-name">${escapeHtml(line.name)}</span>
                        <span class="bill-item-stock">(${escapeHtml(stockHint)})</span>
                    </div>
                    <div class="bill-item-controls">
                        <div class="qty-stepper">
                            <button type="button" class="qty-btn" data-dec-key="${escapeHtml(line.key)}">-</button>
                            <input type="text" inputmode="numeric" pattern="[0-9]*" class="qty-val" value="${line.quantity}" data-qty-key="${escapeHtml(line.key)}" aria-label="Quantity for ${escapeHtml(line.name)}">
                            <button type="button" class="qty-btn" data-inc-key="${escapeHtml(line.key)}">+</button>
                        </div>
                        <button type="button" class="unit-price-btn" data-edit-price-key="${escapeHtml(line.key)}" title="Click or press F4 to update stock price">
                            ${money(line.unit_price)} each${priceChanged ? ' *' : ''}
                        </button>
                        <span class="line-total">${money(lineTotal)}</span>
                        <button type="button" class="bill-item-remove" data-remove-key="${escapeHtml(line.key)}" title="Remove ${escapeHtml(line.name)}" aria-label="Remove ${escapeHtml(line.name)}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </div>
                `;
                fragment.appendChild(row);
            });
            els.billItemsContainer.innerHTML = '';
            els.billItemsContainer.appendChild(fragment);
        }

        updateBillSummary();
    }

    function saveDraftBill() {
        try {
            const customerName = els.customerName ? els.customerName.value : '';
            if (state.cart.length === 0 && customerName.trim() === '' && state.paymentMethod === 'cash') {
                localStorage.removeItem(CONFIG.draftStorageKey);
                return;
            }
            localStorage.setItem(
                CONFIG.draftStorageKey,
                JSON.stringify({
                    cart: state.cart,
                    customerName,
                    paymentMethod: state.paymentMethod,
                })
            );
        } catch {
            // ignore storage quota errors
        }
    }

    function restoreDraftBill() {
        try {
            const raw = localStorage.getItem(CONFIG.draftStorageKey);
            if (!raw) return;
            const parsed = JSON.parse(raw);
            if (parsed && Array.isArray(parsed.cart)) {
                state.cart = parsed.cart.filter((line) => line && line.key && line.name && Number(line.quantity) > 0);
            }
            if (parsed && typeof parsed.customerName === 'string' && els.customerName) {
                els.customerName.value = parsed.customerName;
            }
            if (parsed && ['cash', 'card', 'bank_transfer'].includes(parsed.paymentMethod)) {
                state.paymentMethod = parsed.paymentMethod;
                els.payButtons.forEach((b) => b.classList.toggle('active', b.dataset.method === state.paymentMethod));
            }
        } catch {
            // ignore malformed storage data
        }
    }

    function updateLineQty(key, nextQty) {
        const idx = state.cart.findIndex((c) => c.key === key);
        if (idx === -1) return;

        const line = state.cart[idx];
        const qty = parseInt(nextQty, 10);

        if (!Number.isFinite(qty) || qty <= 0) {
            state.cart.splice(idx, 1);
            if (state.selectedBillKey === key) state.selectedBillKey = null;
            if (state.lastAddedKey === key) state.lastAddedKey = null;
        } else if (!line.is_custom && qty > line.max_stock) {
            line.quantity = line.max_stock;
            showToast(`Only ${line.max_stock} available for ${line.name}.`, 'warn');
            showSearchFeedback('Max Stock', line.name, 'warn', line.max_stock);
        } else {
            line.quantity = qty;
            showSearchFeedback('Qty Updated', line.name, 'qty', line.quantity);
        }

        renderCatalog();
        renderBill();
    }

    function clearCurrentBill() {
        state.cart = [];
        state.selectedBillKey = null;
        state.lastAddedKey = null;
        state.amountTendered = '';
        els.cashInput.value = '';
        els.customerName.value = '';
        try {
            localStorage.removeItem(CONFIG.draftStorageKey);
        } catch {
            // ignore storage errors
        }
        renderCatalog();
        renderBill();
    }

    function initiateCheckout() {
        if (state.cart.length === 0 || state.isSubmitting) return;
        if (state.paymentMethod === 'cash') {
            const totals = computeTotals();
            state.amountTendered = totals.total > 0 ? totals.total.toFixed(2) : '0.00';
            els.cashInput.value = state.amountTendered;
            renderBill();
            openModal(els.cashModal);
            els.cashInput.focus();
            els.cashInput.select();
            return;
        }
        submitBill(true);
    }

    async function submitBill(shouldPrint = true) {
        if (state.cart.length === 0 || state.isSubmitting) return;
        const totals = computeTotals();
        if (totals.cashShort) {
            showToast('Cash tendered is less than total payable.', 'error');
            return;
        }

        closeModal(els.cashModal);
        state.isSubmitting = true;
        els.completeBtn.classList.add('is-loading');
        renderBill();

        const payload = {
            customer_name: els.customerName.value.trim() || null,
            payment_method: state.paymentMethod,
            discount_type: 'fixed',
            discount_value: 0,
            service_charge: 0,
            amount_tendered: state.paymentMethod === 'cash' && state.amountTendered !== ''
                ? Number(state.amountTendered)
                : null,
            items: state.cart.map((line) => ({
                is_custom: Boolean(line.is_custom),
                type: line.is_custom ? null : line.type,
                id: line.is_custom ? null : line.id,
                name: line.name,
                quantity: line.quantity,
                unit_price: line.unit_price,
            })),
        };

        try {
            const res = await fetch(CONFIG.storeBillUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstErr || data.message || 'Unable to complete bill.');
            }

            updateSummaryKpis(data.summary);
            clearCurrentBill();
            showToast(data.message || 'Bill saved!', 'success');
            if (shouldPrint) {
                renderReceiptModal(data.bill);
                openModal(els.receiptModal);
                setTimeout(() => {
                    window.print();
                }, 120);
            }
            await loadCatalog(false);
        } catch (err) {
            showToast(err.message || 'Billing failed.', 'error');
        } finally {
            state.isSubmitting = false;
            els.completeBtn.classList.remove('is-loading');
            renderBill();
        }
    }

    function buildCtcCrestSvg() {
        return `
            <svg class="thermal-crest-svg" viewBox="0 0 100 100" aria-hidden="true">
                <defs>
                    <pattern id="ctc-print-hatch" width="4" height="4" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                        <rect width="2.2" height="4" fill="#000000" />
                    </pattern>
                </defs>
                <circle cx="50" cy="50" r="47" class="ctc-crest-bg ctc-crest-outer" stroke-width="2.5" />
                <circle cx="50" cy="50" r="41.5" fill="none" class="ctc-crest-inner" stroke-width="1.2" />
                <circle cx="50" cy="5.5" r="1.6" class="ctc-crest-dot" />
                <circle cx="50" cy="94.5" r="1.6" class="ctc-crest-dot" />
                <circle cx="5.5" cy="50" r="1.6" class="ctc-crest-dot" />
                <circle cx="94.5" cy="50" r="1.6" class="ctc-crest-dot" />
                <rect x="32.5" y="22" width="35" height="19" rx="3.5" fill="#ffffff" class="ctc-flag-border" stroke-width="1.3" />
                <clipPath id="ctc-flag-clip-modal">
                    <rect x="33.2" y="22.7" width="33.6" height="17.6" rx="2.8" />
                </clipPath>
                <g clip-path="url(#ctc-flag-clip-modal)">
                    <rect x="33" y="22.5" width="11.3" height="18" class="ctc-flag-green" />
                    <rect x="44.3" y="22.5" width="11.4" height="18" class="ctc-flag-white" />
                    <rect x="55.7" y="22.5" width="11.3" height="18" class="ctc-flag-red" />
                </g>
                <text x="49.2" y="60.5" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-style="italic" font-weight="700" font-size="18.5" class="ctc-crest-script">Christi</text>
                <text x="50" y="73.5" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-weight="800" font-size="6" class="ctc-crest-sub">TRADE CENTER</text>
            </svg>
        `;
    }

    function renderReceiptModal(bill) {
        if (!bill) return;

        const num = (val) => (Number(val) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const qtyStr = (val) => {
            const q = Number(val) || 0;
            return Math.abs(q - Math.round(q)) < 0.001 ? String(Math.round(q)) : q.toFixed(2);
        };

        const items = Array.isArray(bill.items) ? bill.items : [];
        let totalQty = 0;
        let itemSavings = 0;

        const itemsHtml = items.map((item) => {
            const selling = Number(item.unit_price) || 0;
            const retail = item.catalog_price !== undefined && item.catalog_price !== null
                ? Number(item.catalog_price)
                : selling;
            const qty = Number(item.quantity) || 0;
            const lineTotal = Number(item.line_total) || (selling * qty);
            totalQty += qty;
            if (retail > selling) {
                itemSavings += (retail - selling) * qty;
            }
            return `
                <div class="thermal-item">
                    <div class="thermal-item-name">${escapeHtml(String(item.name || '').toUpperCase())}</div>
                    <div class="thermal-grid-4">
                        <span></span>
                        <span>${qtyStr(qty)}</span>
                        <span>${num(selling)}</span>
                        <span class="thermal-item-total">${num(lineTotal)}</span>
                    </div>
                </div>
            `;
        }).join('');

        const discountAmt = Number(bill.discount_amount) || 0;
        const serviceCharge = Number(bill.service_charge) || 0;
        const totalSavings = itemSavings + discountAmt;
        const changeNum = Number(bill.change_due) || 0;
        const changeText = Math.abs(changeNum) < 0.005 ? '0.00' : num(changeNum);
        const payMethodLabel = bill.payment_method_label || 'Cash';
        const payLabel = bill.payment_method === 'cash'
            ? 'Cash Paid'
            : `${escapeHtml(payMethodLabel)} Paid`;
        const paidAmount = bill.amount_tendered !== null && bill.amount_tendered !== undefined
            ? Number(bill.amount_tendered)
            : Number(bill.total_amount);

        const voidBanner = bill.status === 'voided'
            ? `<div class="thermal-void-stamp">VOIDED BILL</div>`
            : '';

        const dateText = bill.receipt_date || '';
        const timeText = bill.receipt_time || '';
        const dateTimeText = dateText
            ? `${escapeHtml(dateText)}  ${escapeHtml(timeText)}`
            : escapeHtml(bill.created_at || '');

        const customerName = String(bill.customer_name || '').trim();
        const customerPhone = String(bill.customer_phone || '').trim();
        const customerHtml = customerName && customerName.toLowerCase() !== 'walk-in customer'
            ? `<div class="thermal-customer-line">Customer : ${escapeHtml(customerName)}${customerPhone ? ` (${escapeHtml(customerPhone)})` : ''}</div>`
            : '';

        const discountRow = discountAmt > 0.004
            ? `<div class="thermal-total-row"><span>Discount</span><span class="thermal-total-val">-${num(discountAmt)}</span></div>`
            : '';
        const serviceRow = serviceCharge > 0.004
            ? `<div class="thermal-total-row"><span>Service Charge</span><span class="thermal-total-val">${num(serviceCharge)}</span></div>`
            : '';
        const savingsBox = totalSavings > 0.004
            ? `<div class="thermal-savings-box">Your Total Savings : Rs. ${num(totalSavings)}</div>`
            : '';

        els.receiptPaper.innerHTML = `
            <div class="thermal-header">
                <div class="thermal-crest-row">
                    <span class="thermal-crest-tag">Imported</span>
                    ${buildCtcCrestSvg()}
                    <span class="thermal-crest-tag">Retail</span>
                </div>
                <div class="thermal-shop">${escapeHtml(CONFIG.shopName)}</div>
                <div class="thermal-tagline">Imported Foods &bull; Perfumes &bull; Essentials</div>
                <div class="thermal-address">${escapeHtml((CONFIG.shopAddress || 'BANDKADA JUNCTION,KATUNERIYA').replace(/,(?!\s)/g, ', '))}</div>
                <div class="thermal-tel">Tel : ${escapeHtml((CONFIG.shopPhone || '074 258 3875 / 07777-48 663').replace(/\s*\/\s*/g, '  |  '))}</div>
            </div>
            ${voidBanner}
            <div class="thermal-rule-solid"></div>
            <div class="thermal-meta-grid">
                <span class="thermal-meta-strong">Bill : ${escapeHtml(bill.bill_number)}</span>
                <span class="thermal-meta-right">${dateTimeText}</span>
                <span>Cashier : ${escapeHtml(bill.cashier_name)}</span>
                <span class="thermal-meta-right">Pay : ${escapeHtml(payMethodLabel)}</span>
            </div>
            ${customerHtml}
            <div class="thermal-table-head">
                <div class="thermal-col-label">Item Name</div>
                <div class="thermal-grid-4">
                    <span></span>
                    <span>Qty</span>
                    <span>Price</span>
                    <span>Amount</span>
                </div>
            </div>
            ${itemsHtml}
            <div class="thermal-rule-solid"></div>
            <div class="thermal-summary-top">
                <span>Items: ${items.length}</span>
                <span>Total Qty: ${qtyStr(totalQty)}</span>
            </div>
            <div class="thermal-totals-list">
                <div class="thermal-total-row">
                    <span>Subtotal</span>
                    <span class="thermal-total-val">${num(bill.subtotal)}</span>
                </div>
                ${discountRow}
                ${serviceRow}
            </div>
            <div class="thermal-net-box">
                <span>NET TOTAL</span>
                <span class="thermal-total-val">Rs. ${num(bill.total_amount)}</span>
            </div>
            <div class="thermal-payment-box">
                <div class="thermal-total-row">
                    <span>${payLabel}</span>
                    <span class="thermal-total-val">${num(paidAmount)}</span>
                </div>
                <div class="thermal-total-row">
                    <span>Change</span>
                    <span class="thermal-total-val">${changeText}</span>
                </div>
            </div>
            ${savingsBox}
            <div class="thermal-footer">
                <div class="thermal-footer-thanks">Thank You For Shopping With Us!</div>
                <div class="thermal-footer-sub">Christi Trade Center &bull; Authentic Imported Goods</div>
                <div class="thermal-footer-note">Please Come Again</div>
            </div>
        `;

        els.receiptPageLink.href = bill.receipt_url || '#';
    }

    async function loadBillsHistory() {
        els.historyTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#64748b;">Loading bills...</td></tr>';

        const params = new URLSearchParams();
        if (els.historySearch.value.trim()) params.set('q', els.historySearch.value.trim());
        if (els.historyStatus.value) params.set('status', els.historyStatus.value);
        if (els.historyDate.value) params.set('date', els.historyDate.value);

        try {
            const res = await fetch(`${CONFIG.billsUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Failed to load bills history.');
            const data = await res.json();
            state.latestBills = Array.isArray(data.bills) ? data.bills : [];
            state.dailyHistory = Array.isArray(data.daily_history) ? data.daily_history : [];
            if (typeof data.today_date === 'string' && data.today_date !== '') {
                state.todayColomboDate = data.today_date;
            }
            updateSummaryKpis(data.summary);
            renderHistorySummary(data.summary);
            renderDailyHistoryStrip(state.dailyHistory);
            renderHistoryRows(state.latestBills);
            syncEmailDailyButtonState();
        } catch (err) {
            els.historyTableBody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:#dc2626;">${escapeHtml(err.message)}</td></tr>`;
        }
    }

    function formatShortDateLabel(isoDate) {
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(isoDate || '');
        if (!match) return isoDate || '';
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const mIdx = Number.parseInt(match[2], 10) - 1;
        return `${match[3]} ${months[mIdx] || match[2]}`;
    }

    function renderDailyHistoryStrip(days) {
        if (!els.historyDailyStrip) return;
        const selectedDate = (els.historyDate.value || '').trim();
        const todayDate = state.todayColomboDate || getColomboTodayDateString();
        const currentMonthPrefix = todayDate.slice(0, 7);
        const visibleDays = days.filter((day) => String(day.date || '').startsWith(currentMonthPrefix));
        const allClass = selectedDate === ''
            ? 'history-day-chip history-all-days-chip is-active'
            : 'history-day-chip history-all-days-chip';
        let daysHtml = '';
        if (selectedDate !== '' && !visibleDays.some((d) => d.date === selectedDate)) {
            const matchedDay = days.find((d) => d.date === selectedDate);
            const shortSelected = escapeHtml(formatShortDateLabel(selectedDate));
            const dotClass = matchedDay?.emailed ? 'history-day-dot is-sent' : 'history-day-dot is-pending';
            const totalSales = matchedDay ? matchedDay.total_sales : 0;
            const tooltip = matchedDay
                ? `${matchedDay.date_label} · ${matchedDay.bills_count} bills · ${money(matchedDay.total_sales)} · ${matchedDay.emailed ? 'Emailed' : 'Not Emailed'}`
                : selectedDate;
            daysHtml += `<button type="button" class="history-day-chip is-active" data-history-day="${escapeHtml(selectedDate)}" title="${escapeHtml(tooltip)}"><span class="${dotClass}" aria-hidden="true"></span><span>${shortSelected} &middot; ${money(totalSales)}</span></button>`;
        }
        visibleDays.forEach((day) => {
            const active = selectedDate === day.date;
            const cls = active ? 'history-day-chip is-active' : 'history-day-chip';
            const dotClass = day.emailed ? 'history-day-dot is-sent' : 'history-day-dot is-pending';
            const mailLabel = day.emailed ? 'Emailed' : 'Not Emailed';
            const shortDate = escapeHtml((day.date_label || '').replace(/\s+\d{4}$/, ''));
            const tooltip = `${day.date_label} · ${day.bills_count} bills · ${money(day.total_sales)} · ${mailLabel}`;
            daysHtml += `<button type="button" class="${cls}" data-history-day="${escapeHtml(day.date)}" title="${escapeHtml(tooltip)}"><span class="${dotClass}" aria-hidden="true"></span><span>${shortDate} &middot; ${money(day.total_sales)}</span></button>`;
        });
        const historyIcon = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path><path d="M12 7v5l4 2"></path></svg>';
        const allDaysBtn = `<button type="button" class="${allClass}" data-history-day="" title="View all days sales history">${historyIcon}<span>All Days</span></button>`;
        els.historyDailyStrip.innerHTML = `<div class="history-daily-days">${daysHtml}</div>${allDaysBtn}`;
    }

    let isSendingDailyEmail = false;

    function getColomboEmailWindowStatus() {
        try {
            const parts = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Colombo',
                weekday: 'short',
                hour: 'numeric',
                hourCycle: 'h23',
            }).formatToParts(new Date());
            const weekday = parts.find((p) => p.type === 'weekday')?.value || '';
            const hour = Number.parseInt(parts.find((p) => p.type === 'hour')?.value || '0', 10);
            const isSunday = weekday === 'Sun';
            const requiredHour = isSunday ? 14 : 21;
            const active = Number.isFinite(hour) && hour >= requiredHour;
            return {
                active,
                tooltip: active
                    ? 'Email daily sales report'
                    : (isSunday
                        ? 'Active on Sunday after 2:00 PM (Sri Lanka time)'
                        : 'Active Monday–Saturday after 9:00 PM (Sri Lanka time)'),
            };
        } catch (err) {
            const now = new Date();
            const isSunday = now.getDay() === 0;
            const active = now.getHours() >= (isSunday ? 14 : 21);
            return {
                active,
                tooltip: active
                    ? 'Email daily sales report'
                    : (isSunday
                        ? 'Active on Sunday after 2:00 PM'
                        : 'Active Monday–Saturday after 9:00 PM'),
            };
        }
    }

    function getColomboTodayDateString() {
        try {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Colombo',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
            }).formatToParts(new Date());
            const y = parts.find((p) => p.type === 'year')?.value;
            const m = parts.find((p) => p.type === 'month')?.value;
            const d = parts.find((p) => p.type === 'day')?.value;
            if (y && m && d) return `${y}-${m}-${d}`;
        } catch (err) {
            // Fallback to local calendar date
        }
        const now = new Date();
        return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    }

    function getEmailDailyEligibility() {
        const selectedDate = (els.historyDate?.value || '').trim();
        if (selectedDate === '') {
            return {
                hidden: true,
                active: false,
                label: 'Email Day Sales',
                tooltip: '',
            };
        }

        const days = Array.isArray(state.dailyHistory) ? state.dailyHistory : [];
        const matchedDay = days.find((d) => d.date === selectedDate);
        const todayDate = state.todayColomboDate || getColomboTodayDateString();

        if (matchedDay && matchedDay.emailed) {
            return {
                hidden: false,
                active: false,
                label: 'Already Emailed',
                tooltip: `Daily sales email has already been sent for ${matchedDay.date_label || selectedDate}.`,
            };
        }

        const windowStatus = getColomboEmailWindowStatus();
        if (!windowStatus.active) {
            return {
                hidden: false,
                active: false,
                label: 'Email Day Sales',
                tooltip: windowStatus.tooltip,
            };
        }

        if (selectedDate === todayDate && !matchedDay) {
            return {
                hidden: false,
                active: false,
                label: 'Email Day Sales',
                tooltip: 'No paid bills recorded for today yet.',
            };
        }

        return {
            hidden: false,
            active: true,
            label: 'Email Day Sales',
            tooltip: matchedDay
                ? `Email daily sales report for ${matchedDay.date_label || selectedDate}`
                : 'Email daily sales report',
        };
    }

    function syncHistoryFilterControls() {
        const hasSpecificDate = (els.historyDate?.value || '').trim() !== '';
        if (els.historyDate) {
            els.historyDate.style.display = hasSpecificDate ? 'none' : '';
        }
        if (els.historyFilterBtn) {
            els.historyFilterBtn.style.display = hasSpecificDate ? 'none' : '';
        }
    }

    function syncEmailDailyButtonState() {
        syncHistoryFilterControls();
        if (!els.emailDailyBtn || isSendingDailyEmail) return;
        const status = getEmailDailyEligibility();
        els.emailDailyBtn.style.display = status.hidden ? 'none' : '';
        els.emailDailyBtn.disabled = !status.active;
        els.emailDailyBtn.textContent = status.label;
        els.emailDailyBtn.title = status.tooltip;
    }

    async function handleEmailDailyReport() {
        if (!CONFIG.emailDailyUrl || !els.emailDailyBtn) return;
        const eligibility = getEmailDailyEligibility();
        if (!eligibility.active) {
            syncEmailDailyButtonState();
            showToast(eligibility.tooltip, 'warn');
            return;
        }
        isSendingDailyEmail = true;
        els.emailDailyBtn.disabled = true;
        els.emailDailyBtn.textContent = 'Sending...';
        try {
            const res = await fetch(CONFIG.emailDailyUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                },
                body: JSON.stringify({
                    date: els.historyDate.value || '',
                }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || 'Unable to send daily sales email.');
            }
            showToast(data.message || 'Daily sales email sent.', 'success');
            await loadBillsHistory();
        } catch (err) {
            showToast(err.message || 'Email failed.', 'error');
        } finally {
            isSendingDailyEmail = false;
            syncEmailDailyButtonState();
        }
    }

    function renderHistorySummary(summary) {
        if (!summary) return;
        const m = summary.by_method || {};
        els.historySummaryCards.innerHTML = `
            <div class="history-stat"><div class="kpi-label">Today Revenue</div><div class="kpi-value green">${money(summary.today_revenue)}</div></div>
            <div class="history-stat"><div class="kpi-label">Today Profit</div><div class="kpi-value amber">${money(summary.today_profit)}</div></div>
            <div class="history-stat"><div class="kpi-label">Cash</div><div class="kpi-value">${money(m.cash)}</div></div>
            <div class="history-stat"><div class="kpi-label">Card</div><div class="kpi-value">${money(m.card)}</div></div>
            <div class="history-stat"><div class="kpi-label">Transfer</div><div class="kpi-value">${money(m.bank_transfer)}</div></div>
        `;
    }

    function renderHistoryRows(bills) {
        if (bills.length === 0) {
            els.historyTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#64748b;">No bills found.</td></tr>';
            return;
        }

        const fragment = document.createDocumentFragment();
        bills.forEach((bill) => {
            const tr = document.createElement('tr');
            const customerTitle = bill.customer_phone ? `Phone: ${bill.customer_phone}` : '';

            tr.innerHTML = `
                <td><strong>${escapeHtml(bill.bill_number)}</strong></td>
                <td style="color:#475569;">${escapeHtml(bill.created_at)}</td>
                <td title="${escapeHtml(customerTitle)}">${escapeHtml(bill.customer_name)}</td>
                <td class="is-center">${bill.items_count}</td>
                <td>${escapeHtml(bill.payment_method_label)}</td>
                <td class="is-num"><strong>${money(bill.total_amount)}</strong></td>
                <td class="is-num">
                    <button type="button" class="btn" style="padding:4px 10px;font-size:11.5px;" data-preview-bill-id="${bill.id}">Receipt</button>
                </td>
            `;
            fragment.appendChild(tr);
        });
        els.historyTableBody.innerHTML = '';
        els.historyTableBody.appendChild(fragment);
    }

    async function submitVoidBill(e) {
        e.preventDefault();
        if (!state.voidingBillId) return;

        try {
            const res = await fetch(`${CONFIG.voidBaseUrl}/${state.voidingBillId}/void`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                },
                body: JSON.stringify({
                    void_reason: els.voidReasonInput.value.trim() || null,
                    restore_stock: els.voidRestoreStock.checked,
                }),
            });

            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Unable to void bill.');
            }

            closeModal(els.voidModal);
            showToast(data.message || 'Bill voided.', 'success');
            updateSummaryKpis(data.summary);
            await Promise.all([loadBillsHistory(), loadCatalog(false)]);
        } catch (err) {
            showToast(err.message || 'Void failed.', 'error');
        }
    }

    // Event bindings
    els.searchInput.addEventListener('input', () => {
        state.searchQuery = els.searchInput.value;
        state.hasNavigatedResults = false;
        renderCatalog();
    });

    function handleSearchKeydown(e) {
        if (e.key === 'ArrowDown') {
            if (!els.resultsWrap.classList.contains('hidden')) {
                e.preventDefault();
                moveResultSelection(1);
            }
            return;
        }

        if (e.key === 'ArrowUp') {
            if (!els.resultsWrap.classList.contains('hidden')) {
                e.preventDefault();
                moveResultSelection(-1);
            }
            return;
        }

        if (e.key !== 'Enter') return;
        e.preventDefault();
        const term = state.searchQuery.trim().toLowerCase();
        if (!term) return;

        if (term && !state.hasNavigatedResults) {
            const exact = state.catalog.find((item) => item.product_code && item.product_code.toLowerCase() === term);
            if (exact) {
                if (addCatalogItemToCart(exact.key)) {
                    resetSearchAfterSelect();
                }
                return;
            }
        }

        const enabledRows = getEnabledResultRows();
        const activeRow = enabledRows[state.activeResultIndex] || (enabledRows.length === 1 ? enabledRows[0] : null);
        if (activeRow) {
            if (addCatalogItemToCart(activeRow.dataset.addKey)) {
                resetSearchAfterSelect();
            }
        } else {
            showToast('No in-stock product matches "' + state.searchQuery.trim() + '".', 'warn');
        }
    }

    els.searchInput.addEventListener('keydown', handleSearchKeydown);
    els.productGrid.addEventListener('keydown', handleSearchKeydown);
    function handleCatalogModalKeydown(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            moveGridSelection(els.catalogModalGrid, 'modalActiveResultIndex', 1);
            return;
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();
            moveGridSelection(els.catalogModalGrid, 'modalActiveResultIndex', -1);
            return;
        }

        if (e.key === 'Enter') {
            if (e.target?.closest('[data-close-modal]')) return;
            e.preventDefault();
            const enabledRows = getEnabledRowsFor(els.catalogModalGrid);
            const activeRow = enabledRows[state.modalActiveResultIndex] || (enabledRows.length === 1 ? enabledRows[0] : null);
            if (activeRow) {
                if (addCatalogItemToCart(activeRow.dataset.addKey)) {
                    closeModal(els.catalogModal);
                    resetSearchAfterSelect();
                }
            }
        }
    }

    document.getElementById('btn-pos-search')?.addEventListener('click', () => {
        if (!els.catalogModal) return;
        if (els.catalogModalSearch) {
            els.catalogModalSearch.value = els.searchInput.value.trim();
        }
        openModal(els.catalogModal);
        renderCatalogModalList(false);
        els.catalogModalSearch?.focus();
    });

    els.catalogModalSearch?.addEventListener('input', () => renderCatalogModalList(false));
    els.catalogModal?.addEventListener('keydown', handleCatalogModalKeydown);

    els.catalogModalGrid?.addEventListener('click', (e) => {
        const card = e.target.closest('[data-add-key]');
        if (!card || card.disabled) return;
        const enabledRows = getEnabledRowsFor(els.catalogModalGrid);
        const clickedIdx = enabledRows.indexOf(card);
        if (clickedIdx !== -1) {
            state.modalActiveResultIndex = clickedIdx;
        }
        if (addCatalogItemToCart(card.dataset.addKey)) {
            closeModal(els.catalogModal);
            resetSearchAfterSelect();
        }
    });

    els.productGrid.addEventListener('click', (e) => {
        const card = e.target.closest('[data-add-key]');
        if (!card || card.disabled) return;
        if (addCatalogItemToCart(card.dataset.addKey)) {
            resetSearchAfterSelect();
        }
    });

    function requestRemoveLine(line) {
        if (!line) return;
        if (!els.removeItemModal) {
            updateLineQty(line.key, 0);
            return;
        }
        state.removeModalMode = 'item';
        state.removingItemKey = line.key;
        if (els.removeModalTitle) els.removeModalTitle.textContent = 'Remove Product';
        if (els.removeModalMessage) {
            els.removeModalMessage.innerHTML = `Are you sure you want to remove <strong>${escapeHtml(line.name)}</strong> from the current bill?`;
        } else if (els.removeItemName) {
            els.removeItemName.textContent = line.name;
        }
        if (els.confirmRemoveItemBtn) els.confirmRemoveItemBtn.textContent = 'Remove Product';
        openModal(els.removeItemModal);
        els.confirmRemoveItemBtn?.focus();
    }

    function requestClearBill() {
        if (state.cart.length === 0 || state.isSubmitting) return;
        if (!els.removeItemModal) {
            clearCurrentBill();
            return;
        }
        state.removeModalMode = 'clear';
        state.removingItemKey = null;
        const count = state.cart.length;
        if (els.removeModalTitle) els.removeModalTitle.textContent = 'Clear Bill';
        if (els.removeModalMessage) {
            els.removeModalMessage.innerHTML = `Are you sure you want to clear the whole bill (<strong>${count} ${count === 1 ? 'product' : 'products'}</strong>)?`;
        }
        if (els.confirmRemoveItemBtn) els.confirmRemoveItemBtn.textContent = 'Clear Bill';
        openModal(els.removeItemModal);
        els.confirmRemoveItemBtn?.focus();
    }

    function openPriceEditModal(line) {
        if (!line) return;
        state.editingPriceKey = line.key;
        state.selectedBillKey = line.key;
        if (els.priceEditLabel) els.priceEditLabel.textContent = line.name;
        if (els.priceEditHint) {
            els.priceEditHint.textContent = line.is_custom
                ? 'Custom item'
                : `Catalog selling price: ${money(line.catalog_price)}`;
        }
        if (els.priceEditInput) {
            els.priceEditInput.value = String(line.unit_price);
        }
        renderBill();
        openModal(els.priceEditModal);
        els.priceEditInput.focus();
        els.priceEditInput.select();
    }

    function openPriceEditForBillProduct() {
        if (els.actionConfirmModal && !els.actionConfirmModal.classList.contains('hidden')) {
            return;
        }
        if (els.priceEditModal && !els.priceEditModal.classList.contains('hidden')) {
            els.priceEditForm?.requestSubmit();
            return;
        }
        const otherOpen = Array.from(document.querySelectorAll('.modal-backdrop:not(.hidden)'))
            .some((m) => m !== els.priceEditModal);
        if (otherOpen) {
            return;
        }
        const focusedRowKey = document.activeElement?.closest('.bill-item')
            ?.querySelector('[data-edit-price-key]')?.dataset.editPriceKey;
        const targetLine = (focusedRowKey && state.cart.find((c) => c.key === focusedRowKey))
            || (state.selectedBillKey && state.cart.find((c) => c.key === state.selectedBillKey))
            || (state.lastAddedKey && state.cart.find((c) => c.key === state.lastAddedKey))
            || state.cart[state.cart.length - 1];
        if (!targetLine) {
            showToast('Add a product to the bill first to update its price (F4).', 'warn');
            return;
        }
        openPriceEditModal(targetLine);
    }

    els.billItemsContainer.addEventListener('click', (e) => {
        const decBtn = e.target.closest('[data-dec-key]');
        if (decBtn) {
            const line = state.cart.find((c) => c.key === decBtn.dataset.decKey);
            if (!line) return;
            state.selectedBillKey = line.key;
            if (line.quantity <= 1) {
                requestRemoveLine(line);
            } else {
                updateLineQty(line.key, line.quantity - 1);
            }
            return;
        }
        const incBtn = e.target.closest('[data-inc-key]');
        if (incBtn) {
            const line = state.cart.find((c) => c.key === incBtn.dataset.incKey);
            if (line) {
                state.selectedBillKey = line.key;
                updateLineQty(line.key, line.quantity + 1);
            }
            return;
        }
        const editPriceBtn = e.target.closest('[data-edit-price-key]');
        if (editPriceBtn) {
            const line = state.cart.find((c) => c.key === editPriceBtn.dataset.editPriceKey);
            openPriceEditModal(line);
            return;
        }
        const removeBtn = e.target.closest('[data-remove-key]');
        if (removeBtn) {
            const line = state.cart.find((c) => c.key === removeBtn.dataset.removeKey);
            requestRemoveLine(line);
            return;
        }
        const selectLineEl = e.target.closest('[data-select-line-key]');
        if (selectLineEl) {
            const key = selectLineEl.dataset.selectLineKey;
            const line = state.cart.find((c) => c.key === key);
            if (!line) return;
            state.selectedBillKey = line.key;
            renderBill();
            const newlyRendered = els.billItemsContainer.querySelector(`[data-select-line-key="${CSS.escape(line.key)}"]`);
            newlyRendered?.focus({ preventScroll: true });
        }
    });

    function syncLiveQtyInput(qtyInput) {
        const key = qtyInput?.dataset.qtyKey;
        const line = state.cart.find((c) => c.key === key);
        if (!line) return;

        const cleaned = qtyInput.value.replace(/\D+/g, '');
        if (qtyInput.value !== cleaned) {
            qtyInput.value = cleaned;
        }

        if (cleaned === '') {
            return;
        }

        const parsed = parseInt(cleaned, 10);
        if (!Number.isFinite(parsed) || parsed <= 0) {
            return;
        }

        if (!line.is_custom && parsed > line.max_stock) {
            line.quantity = line.max_stock;
            qtyInput.value = String(line.max_stock);
            showToast(`Only ${line.max_stock} available for ${line.name}.`, 'warn');
            showSearchFeedback('Max Stock', line.name, 'warn', line.max_stock);
        } else {
            line.quantity = parsed;
            showSearchFeedback('Qty Updated', line.name, 'qty', line.quantity);
        }

        const row = qtyInput.closest('.bill-item');
        const lineTotalEl = row?.querySelector('.line-total');
        if (lineTotalEl) {
            lineTotalEl.textContent = money(Number(line.unit_price) * Number(line.quantity));
        }
        renderCatalog();
        updateBillSummary();
    }

    els.billItemsContainer.addEventListener('focusin', (e) => {
        const qtyInput = e.target.closest('[data-qty-key]');
        if (!qtyInput) return;
        state.selectedBillKey = qtyInput.dataset.qtyKey;
        els.billItemsContainer.querySelectorAll('.bill-item').forEach((row) => {
            const rowKey = row.querySelector('[data-qty-key]')?.dataset.qtyKey;
            row.classList.toggle('is-selected', rowKey === state.selectedBillKey);
        });
        qtyInput.select();
    });

    els.billItemsContainer.addEventListener('input', (e) => {
        const qtyInput = e.target.closest('[data-qty-key]');
        if (qtyInput) {
            syncLiveQtyInput(qtyInput);
        }
    });

    els.billItemsContainer.addEventListener('keydown', (e) => {
        const qtyInput = e.target.closest('[data-qty-key]');
        if (!qtyInput) return;
        const line = state.cart.find((c) => c.key === qtyInput.dataset.qtyKey);
        if (!line) return;

        if (e.key === 'Enter') {
            e.preventDefault();
            const cleaned = qtyInput.value.replace(/\D+/g, '');
            const parsed = parseInt(cleaned, 10);
            if (cleaned === '') {
                qtyInput.value = String(line.quantity);
                renderBill();
            } else if (Number.isFinite(parsed) && parsed <= 0) {
                qtyInput.value = String(line.quantity);
                requestRemoveLine(line);
                return;
            } else {
                updateLineQty(line.key, parsed);
            }
            els.searchInput?.focus();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            updateLineQty(line.key, line.quantity + 1);
            const nextInput = els.billItemsContainer.querySelector(`[data-qty-key="${CSS.escape(line.key)}"]`);
            nextInput?.focus();
            nextInput?.select();
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (line.quantity <= 1) {
                requestRemoveLine(line);
            } else {
                updateLineQty(line.key, line.quantity - 1);
                const nextInput = els.billItemsContainer.querySelector(`[data-qty-key="${CSS.escape(line.key)}"]`);
                nextInput?.focus();
                nextInput?.select();
            }
        }
    });

    els.billItemsContainer.addEventListener('change', (e) => {
        const qtyInput = e.target.closest('[data-qty-key]');
        if (qtyInput) {
            const line = state.cart.find((c) => c.key === qtyInput.dataset.qtyKey);
            const cleaned = qtyInput.value.replace(/\D+/g, '');
            if (cleaned === '') {
                if (line) qtyInput.value = String(line.quantity);
                renderBill();
                return;
            }
            const parsed = parseInt(cleaned, 10);
            if (line && Number.isFinite(parsed) && parsed <= 0) {
                qtyInput.value = String(line.quantity);
                requestRemoveLine(line);
                return;
            }
            updateLineQty(qtyInput.dataset.qtyKey, parsed);
        }
    });

    els.confirmRemoveItemBtn?.addEventListener('click', () => {
        if (state.removeModalMode === 'clear') {
            clearCurrentBill();
            state.removeModalMode = 'item';
            closeModal(els.removeItemModal);
            showToast('Cleared current bill.', 'info');
            els.searchInput?.focus();
            return;
        }
        if (!state.removingItemKey) return;
        const removedLine = state.cart.find((c) => c.key === state.removingItemKey);
        updateLineQty(state.removingItemKey, 0);
        state.removingItemKey = null;
        closeModal(els.removeItemModal);
        if (removedLine) {
            showToast(`Removed ${removedLine.name} from bill.`, 'info');
        }
    });

    els.customerName?.addEventListener('input', saveDraftBill);

    els.payButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.paymentMethod = btn.dataset.method || 'cash';
            els.payButtons.forEach((b) => b.classList.toggle('active', b === btn));
            renderBill();
        });
    });

    function applyCashCalculation() {
        const totals = computeTotals();
        const raw = els.cashInput.value.trim();

        if (raw === '') {
            state.amountTendered = totals.total > 0 ? totals.total.toFixed(2) : '';
            els.cashInput.value = state.amountTendered;
        } else {
            const parsed = Math.max(0, Number(raw) || 0);
            state.amountTendered = String(parsed);
        }

        renderBill();

        const updated = computeTotals();
        if (updated.cashShort) {
            showToast('Given amount is short by ' + money(updated.changeDue), 'warn');
            els.cashInput.focus();
            els.cashInput.select();
        } else if (state.cart.length > 0 && els.confirmCashBtn) {
            els.confirmCashBtn.focus();
        }
    }

    els.cashInput.addEventListener('input', () => {
        state.amountTendered = els.cashInput.value;
        renderBill();
    });

    els.cashInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyCashCalculation();
        }
    });

    els.saveCashBtn?.addEventListener('click', () => submitBill(false));
    els.confirmCashBtn?.addEventListener('click', () => submitBill(true));

    els.clearBtn.addEventListener('click', requestClearBill);
    els.completeBtn.addEventListener('click', initiateCheckout);

    document.getElementById('btn-refresh-catalog')?.addEventListener('click', () => loadCatalog(true));

    async function fetchGeneratedCode() {
        if (!CONFIG.generateCodeUrl || !els.newProductDept || !els.newProductCode) return;
        const dept = encodeURIComponent(els.newProductDept.value || 'product');
        if (els.generateCodeBtn) els.generateCodeBtn.disabled = true;
        try {
            const res = await fetch(`${CONFIG.generateCodeUrl}?department=${dept}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) throw new Error('Unable to generate item code.');
            const data = await res.json();
            if (data.code) {
                els.newProductCode.value = data.code;
                els.newProductCode.dataset.autoGenerated = '1';
            }
        } catch (err) {
            showToast(err.message || 'Code generation failed.', 'error');
        } finally {
            if (els.generateCodeBtn) els.generateCodeBtn.disabled = false;
        }
    }

    document.getElementById('btn-open-new-product')?.addEventListener('click', () => {
        if (!els.newProductForm) return;
        els.newProductForm.reset();
        els.newProductCode.dataset.autoGenerated = '1';
        openModal(els.newProductModal);
        fetchGeneratedCode();
        els.newProductName?.focus();
    });

    els.generateCodeBtn?.addEventListener('click', fetchGeneratedCode);

    els.newProductCode?.addEventListener('input', () => {
        els.newProductCode.dataset.autoGenerated = '0';
    });

    els.newProductDept?.addEventListener('change', () => {
        if (els.newProductCode?.dataset.autoGenerated !== '0' || els.newProductCode?.value.trim() === '') {
            fetchGeneratedCode();
        }
    });

    els.newProductForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!CONFIG.storeProductUrl || !els.saveNewProductBtn || pendingConfirmResolve) return;

        const productName = (els.newProductName?.value || '').trim();
        const productCode = (els.newProductCode?.value || '').trim().toUpperCase();
        const deptLabel = els.newProductDept?.selectedOptions?.[0]?.textContent?.trim() || 'Catalog';
        const sellingPrice = Number(document.getElementById('new-product-price')?.value || 0);
        const costPrice = Number(document.getElementById('new-product-cost')?.value || 0);
        const qty = Number.parseInt(document.getElementById('new-product-qty')?.value || '0', 10) || 0;

        const confirmed = await askPosConfirmation({
            title: 'Confirm Create Product',
            messageHtml: `Do you want to create <strong>${escapeHtml(productName)}</strong> and send the notification email?`,
            detailsHtml: `
                <div><strong>Department:</strong> ${escapeHtml(deptLabel)} &middot; <strong>Code:</strong> ${escapeHtml(productCode)}</div>
                <div><strong>Selling Price:</strong> ${money(sellingPrice)} &middot; <strong>Cost Price:</strong> ${money(costPrice)} &middot; <strong>Stock Qty:</strong> ${qty}</div>
            `,
            confirmLabel: 'Yes, Create Product',
        });
        if (!confirmed) return;

        els.saveNewProductBtn.disabled = true;
        els.saveNewProductBtn.textContent = 'Saving...';

        try {
            const formData = new FormData(els.newProductForm);
            const res = await fetch(CONFIG.storeProductUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                },
                body: formData,
            });

            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstErr || data.message || 'Unable to save product.');
            }

            if (data.item) {
                state.catalog.unshift(data.item);
                state.catalogMap.set(data.item.key, data.item);
                renderCatalog();
            }

            closeModal(els.newProductModal);
            showToast(data.message || 'Product saved!', 'success');
        } catch (err) {
            showToast(err.message || 'Failed to save product.', 'error');
        } finally {
            els.saveNewProductBtn.disabled = false;
            els.saveNewProductBtn.textContent = 'Save Product';
        }
    });

    els.priceEditForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (pendingConfirmResolve) return;
        const line = state.cart.find((c) => c.key === state.editingPriceKey);
        const nextPrice = Number(els.priceEditInput.value);
        if (!line || !Number.isFinite(nextPrice) || nextPrice < 0) return;

        const roundedPrice = Math.round(nextPrice * 100) / 100;

        if (line.is_custom || !CONFIG.updatePriceBaseUrl) {
            line.unit_price = roundedPrice;
            renderBill();
            closeModal(els.priceEditModal);
            return;
        }

        const confirmed = await askPosConfirmation({
            title: 'Confirm Price Change',
            messageHtml: `Do you want to change the price of <strong>${escapeHtml(line.name)}</strong> and send the notification email?`,
            detailsHtml: `
                <div><strong>Current Price:</strong> ${money(line.catalog_price)}</div>
                <div><strong>New Price:</strong> <span style="color:#15803d;font-weight:700;">${money(roundedPrice)}</span></div>
            `,
            confirmLabel: 'Yes, Change Price',
        });
        if (!confirmed) return;

        if (els.applyPriceSubmitBtn) {
            els.applyPriceSubmitBtn.disabled = true;
            els.applyPriceSubmitBtn.textContent = 'Updating...';
        }

        try {
            const res = await fetch(`${CONFIG.updatePriceBaseUrl}/${line.type}/${line.id}/price`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CONFIG.csrfToken,
                },
                body: JSON.stringify({ selling_price: roundedPrice }),
            });

            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstErr || data.message || 'Unable to update stock price.');
            }

            const finalPrice = Number(data.selling_price ?? roundedPrice);
            line.unit_price = finalPrice;
            line.catalog_price = finalPrice;

            const catalogItem = state.catalogMap.get(line.key);
            if (catalogItem) {
                catalogItem.selling_price = finalPrice;
            }

            renderCatalog();
            renderBill();
            closeModal(els.priceEditModal);
            showToast(data.message || 'Stock price updated.', 'success');
            els.searchInput?.focus();
        } catch (err) {
            showToast(err.message || 'Price update failed.', 'error');
        } finally {
            if (els.applyPriceSubmitBtn) {
                els.applyPriceSubmitBtn.disabled = false;
                els.applyPriceSubmitBtn.textContent = 'Update Stock Price';
            }
        }
    });

    function openBillsHistory() {
        const otherOpen = Array.from(document.querySelectorAll('.modal-backdrop:not(.hidden)'))
            .some((m) => m !== els.historyModal);
        if (otherOpen) {
            return;
        }
        if (els.historySearch) {
            els.historySearch.value = '';
        }
        if (els.historyDate) {
            els.historyDate.value = state.todayColomboDate || getColomboTodayDateString();
        }
        syncEmailDailyButtonState();
        openModal(els.historyModal);
        loadBillsHistory();
    }

    document.getElementById('btn-open-history')?.addEventListener('click', openBillsHistory);

    els.historyFilterBtn?.addEventListener('click', loadBillsHistory);
    els.historyDate?.addEventListener('change', () => {
        syncEmailDailyButtonState();
        loadBillsHistory();
    });
    els.emailDailyBtn?.addEventListener('click', handleEmailDailyReport);
    els.historyDailyStrip?.addEventListener('click', (e) => {
        const dayBtn = e.target.closest('[data-history-day]');
        if (!dayBtn) return;
        els.historyDate.value = dayBtn.dataset.historyDay || '';
        syncEmailDailyButtonState();
        loadBillsHistory();
    });
    let historySearchTimer = null;
    els.historySearch.addEventListener('input', () => {
        if (historySearchTimer) {
            clearTimeout(historySearchTimer);
        }
        historySearchTimer = setTimeout(() => {
            historySearchTimer = null;
            loadBillsHistory();
        }, 250);
    });
    els.historySearch.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (historySearchTimer) {
                clearTimeout(historySearchTimer);
                historySearchTimer = null;
            }
            loadBillsHistory();
        }
    });

    els.historyTableBody.addEventListener('click', (e) => {
        const previewBtn = e.target.closest('[data-preview-bill-id]');
        if (previewBtn) {
            const billId = Number(previewBtn.dataset.previewBillId);
            const bill = state.latestBills.find((b) => b.id === billId);
            if (bill) {
                renderReceiptModal(bill);
                openModal(els.receiptModal);
            }
            return;
        }
        const voidBtn = e.target.closest('[data-void-bill-id]');
        if (voidBtn) {
            state.voidingBillId = Number(voidBtn.dataset.voidBillId);
            els.voidBillLabel.textContent = voidBtn.dataset.voidBillNo || '';
            els.voidReasonInput.value = '';
            els.voidRestoreStock.checked = true;
            openModal(els.voidModal);
        }
    });

    els.voidBillForm.addEventListener('submit', submitVoidBill);

    els.printReceiptBtn.addEventListener('click', () => {
        window.print();
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            closeModal(document.getElementById(btn.dataset.closeModal));
        });
    });

    els.actionConfirmAcceptBtn?.addEventListener('click', () => resolvePosConfirmation(true));
    els.actionConfirmCancelBtn?.addEventListener('click', () => resolvePosConfirmation(false));
    els.actionConfirmCloseBtn?.addEventListener('click', () => resolvePosConfirmation(false));

    function moveBillSelection(delta) {
        if (state.cart.length === 0) return;
        const currentIdx = state.selectedBillKey
            ? state.cart.findIndex((c) => c.key === state.selectedBillKey)
            : -1;
        const nextIdx = currentIdx === -1
            ? (delta > 0 ? 0 : state.cart.length - 1)
            : (currentIdx + delta + state.cart.length) % state.cart.length;
        const nextLine = state.cart[nextIdx];
        if (!nextLine) return;
        state.selectedBillKey = nextLine.key;
        renderBill();
        const rowInfo = els.billItemsContainer.querySelector(`[data-select-line-key="${CSS.escape(nextLine.key)}"]`);
        if (rowInfo) {
            rowInfo.focus({ preventScroll: true });
            rowInfo.closest('.bill-item')?.scrollIntoView({ block: 'nearest' });
        }
    }

    document.addEventListener('keydown', (e) => {
        if (els.catalogModal && !els.catalogModal.classList.contains('hidden') && !els.catalogModal.contains(e.target)) {
            if (['ArrowDown', 'ArrowUp', 'Enter'].includes(e.key)) {
                handleCatalogModalKeydown(e);
                return;
            }
        }
        const hasOpenModal = document.querySelectorAll('.modal-backdrop:not(.hidden)').length > 0;
        if (e.key === '/' && !hasOpenModal && document.activeElement !== els.searchInput && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            e.preventDefault();
            els.searchInput.focus();
            els.searchInput.select();
        } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            const activeTag = document.activeElement?.tagName;
            const searchDropdownOpen = !els.resultsWrap.classList.contains('hidden');
            const isEmptyMainSearch = document.activeElement === els.searchInput && !searchDropdownOpen && state.searchQuery.trim() === '';
            if (!hasOpenModal && (!['INPUT', 'TEXTAREA', 'SELECT'].includes(activeTag) || isEmptyMainSearch)) {
                if (state.cart.length > 0) {
                    e.preventDefault();
                    moveBillSelection(e.key === 'ArrowDown' ? 1 : -1);
                }
            }
        } else if (e.key === 'F4') {
            e.preventDefault();
            openPriceEditForBillProduct();
        } else if (e.key === 'F9') {
            e.preventDefault();
            openBillsHistory();
        } else if (e.key === 'Delete') {
            const activeTag = document.activeElement?.tagName;
            if (!hasOpenModal && !['INPUT', 'TEXTAREA', 'SELECT'].includes(activeTag)) {
                const line = (state.selectedBillKey && state.cart.find((c) => c.key === state.selectedBillKey))
                    || document.activeElement?.closest('.bill-item') && state.cart.find((c) => c.key === document.activeElement.closest('.bill-item').querySelector('[data-select-line-key]')?.dataset.selectLineKey);
                if (line) {
                    e.preventDefault();
                    requestRemoveLine(line);
                }
            }
        } else if (e.key === 'Escape') {
            if (els.actionConfirmModal && !els.actionConfirmModal.classList.contains('hidden')) {
                e.preventDefault();
                resolvePosConfirmation(false);
                return;
            }
            if (!hasOpenModal && state.searchQuery.trim() !== '') {
                resetSearchAfterSelect();
            }
        }
    });

    // Boot
    updateClock();
    syncEmailDailyButtonState();
    setInterval(() => {
        updateClock();
        syncEmailDailyButtonState();
    }, 1000);
    restoreDraftBill();
    renderBill();
    loadCatalog(false);
})();

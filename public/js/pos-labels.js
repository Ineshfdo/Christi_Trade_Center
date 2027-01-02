(() => {
    const app = document.getElementById('labels-app');
    if (!app) {
        return;
    }

    const catalogUrl = app.dataset.catalogUrl || '';
    const sinhalaSaveUrl = app.dataset.sinhalaSaveUrl || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const elItemCode = document.getElementById('label-item-code');
    const elSearchBtn = document.getElementById('btn-search-item');
    const elDropdown = document.getElementById('item-search-dropdown');
    const elRegNo = document.getElementById('label-reg-no');
    const elName = document.getElementById('label-name');
    const elSinhala = document.getElementById('label-sinhala');
    const elCode = document.getElementById('label-code');
    const elMfDate = document.getElementById('label-mf-date');
    const elExpDate = document.getElementById('label-exp-date');
    const elBatchNo = document.getElementById('label-batch-no');
    const elVolume = document.getElementById('label-volume');
    const elIngred = document.getElementById('label-ingred');
    const elPrice = document.getElementById('label-price');
    const elTagQty = document.getElementById('label-tag-qty');
    const elTagQtyHint = document.getElementById('tag-qty-hint');
    const elLabelSize = document.getElementById('label-size-select');
    const elLabelRotation = document.getElementById('label-rotation-select');
    const elPrintSettingsHint = document.getElementById('print-settings-hint');

    const LABEL_SIZE_STORAGE_KEY = 'ctc_xprinter_label_size_v2';
    const LABEL_ROTATION_STORAGE_KEY = 'ctc_xprinter_label_rotation_v1';
    const LABEL_DRAFT_STORAGE_KEY = 'ctc_labels_draft_v1';
    const DEFAULT_LABEL_SIZE = '50x50';
    const DEFAULT_LABEL_ROTATION = '0';
    const VALID_ROTATIONS = new Set(['0', '90', '-90', '180']);
    const LABEL_SIZES = {
        '50x50': { widthMm: 50, heightMm: 50, columns: 2, gapMm: 2, pageWidthMm: 102, pageHeightMm: 50 },
        '50x40': { widthMm: 50, heightMm: 40, columns: 1, gapMm: 0, pageWidthMm: 50, pageHeightMm: 40 },
        '60x40': { widthMm: 60, heightMm: 40, columns: 1, gapMm: 0, pageWidthMm: 60, pageHeightMm: 40 },
        '50x30': { widthMm: 50, heightMm: 30, columns: 1, gapMm: 0, pageWidthMm: 50, pageHeightMm: 30 },
    };

    const pageStyleEl = document.createElement('style');
    document.head.appendChild(pageStyleEl);

    let currentSizeKey = DEFAULT_LABEL_SIZE;
    let currentRotation = DEFAULT_LABEL_ROTATION;

    function getCurrentSizeSpec() {
        return LABEL_SIZES[currentSizeKey] || LABEL_SIZES[DEFAULT_LABEL_SIZE];
    }

    function updateQtyHint() {
        if (!elTagQtyHint) {
            return;
        }
        const spec = getCurrentSizeSpec();
        const qty = Math.min(500, Math.max(1, Number.parseInt(elTagQty?.value || '1', 10) || 1));
        const totalLabels = qty * spec.columns;
        if (spec.columns > 1) {
            const rowWord = qty === 1 ? 'row' : 'rows';
            elTagQtyHint.textContent = `Qty ${qty} = ${totalLabels} labels (${qty} ${rowWord} × ${spec.columns})`;
        } else {
            const labelWord = totalLabels === 1 ? 'label' : 'labels';
            elTagQtyHint.textContent = `Qty ${qty} = ${totalLabels} ${labelWord}`;
        }
    }

    function applyLabelSize(sizeKey) {
        currentSizeKey = LABEL_SIZES[sizeKey] ? sizeKey : DEFAULT_LABEL_SIZE;
        const spec = getCurrentSizeSpec();
        const rowHeightMm = Math.max(20, spec.pageHeightMm - 2);

        document.documentElement.style.setProperty('--print-page-w', `${spec.pageWidthMm}mm`);
        document.documentElement.style.setProperty('--print-row-h', `${rowHeightMm}mm`);
        document.documentElement.style.setProperty('--print-cols', String(spec.columns));
        document.documentElement.style.setProperty('--print-col-w', `${spec.widthMm}mm`);
        document.documentElement.style.setProperty('--print-col-gap', `${spec.gapMm}mm`);

        if (elPrintSheet) {
            elPrintSheet.classList.toggle('is-compact', spec.heightMm <= 32);
            elPrintSheet.classList.toggle('is-medium', spec.heightMm > 32 && spec.heightMm <= 42);
        }

        // Leave @page size as auto so Chromium does not treat landscape-aspect rolls (e.g. 102x50mm) as rotated Landscape pages.
        pageStyleEl.textContent = '@page { size: auto; margin: 0mm; }';

        if (elPrintSettingsHint) {
            const paperText = currentSizeKey === '50x50'
                ? '102×50mm (or 100×50mm)'
                : `${spec.pageWidthMm}×${spec.pageHeightMm}mm`;
            elPrintSettingsHint.innerHTML =
                `Print settings: Layout: <strong>Portrait</strong> &middot; Paper size: <strong>${paperText}</strong> &middot; Margins: <strong>None</strong> &middot; Scale: <strong>100%</strong>`;
        }

        updateQtyHint();
    }

    function applyLabelRotation(rotationValue) {
        const normalized = VALID_ROTATIONS.has(String(rotationValue)) ? String(rotationValue) : DEFAULT_LABEL_ROTATION;
        currentRotation = normalized;
        document.documentElement.style.setProperty('--print-rotate-deg', `${normalized}deg`);

        if (elPrintSheet) {
            elPrintSheet.dataset.rotation = normalized;
        }
        if (elPreviewSticker) {
            elPreviewSticker.style.transform = normalized === '0' ? '' : `rotate(${normalized}deg)`;
        }
        if (elPreviewBox) {
            elPreviewBox.classList.toggle('is-rotated-90', normalized === '90' || normalized === '-90');
        }
    }

    const elPrintBtn = document.getElementById('btn-print-labels');
    const elStatusBanner = document.getElementById('status-banner');
    const elPrintSheet = document.getElementById('print-sheet');

    const elPreviewBox = document.getElementById('preview-box');
    const elPreviewSticker = document.getElementById('preview-sticker');
    const elPreviewReg = document.getElementById('preview-reg');
    const elPreviewName = document.getElementById('preview-name');
    const elPreviewSinhala = document.getElementById('preview-sinhala');
    const elPreviewMf = document.getElementById('preview-mf');
    const elPreviewExp = document.getElementById('preview-exp');
    const elPreviewBatch = document.getElementById('preview-batch');
    const elPreviewVolume = document.getElementById('preview-volume');
    const elPreviewIngred = document.getElementById('preview-ingred');
    const elPreviewPrice = document.getElementById('preview-price');
    const elPreviewBarcode = document.getElementById('preview-barcode');

    let catalog = [];
    let filteredResults = [];
    let activeResultIndex = -1;
    let selectedItem = null;
    let sinhalaSaveTimer = null;

    function showStatus(message, type = 'info') {
        if (!elStatusBanner) {
            return;
        }
        elStatusBanner.textContent = message;
        elStatusBanner.className = `status-banner is-visible is-${type}`;
    }

    function clearStatus() {
        if (!elStatusBanner) {
            return;
        }
        elStatusBanner.textContent = '';
        elStatusBanner.className = 'status-banner';
    }

    function formatPlainPrice(val) {
        const num = Number.parseFloat(val);
        const safe = Number.isFinite(num) && num >= 0 ? num : 0;
        return safe.toFixed(2);
    }

    function renderBarcodeSvg(svgEl, codeText) {
        if (!svgEl) {
            return;
        }
        while (svgEl.firstChild) {
            svgEl.removeChild(svgEl.firstChild);
        }

        const raw = (codeText || '000000').trim() || '000000';
        const bars = [2, 1, 1, 2];
        for (let i = 0; i < raw.length; i++) {
            const c = raw.charCodeAt(i);
            bars.push(((c >> 4) & 3) + 1);
            bars.push(((c >> 2) & 3) + 1);
            bars.push((c & 3) + 1);
            bars.push(((c + i) % 3) + 1);
        }
        bars.push(2, 1, 1, 2);

        const totalUnits = bars.reduce((sum, w) => sum + w, 0);
        const viewWidth = 220;
        const unitWidth = viewWidth / Math.max(totalUnits, 1);
        let x = 0;

        for (let idx = 0; idx < bars.length; idx++) {
            const w = bars[idx] * unitWidth;
            if (idx % 2 === 0) {
                const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                rect.setAttribute('x', x.toFixed(2));
                rect.setAttribute('y', '0');
                rect.setAttribute('width', Math.max(w, 0.9).toFixed(2));
                rect.setAttribute('height', '30');
                rect.setAttribute('fill', '#000000');
                rect.setAttribute('shape-rendering', 'crispEdges');
                svgEl.appendChild(rect);
            }
            x += w;
        }
    }

    function updatePreview() {
        const itemCodeVal = (elItemCode?.value || '').trim();
        const codeVal = (elCode?.value || '').trim() || itemCodeVal || '000000';
        const regVal = (elRegNo?.value || '').trim() || '26/3259';
        const nameVal = ((elName?.value || '').trim() || 'SELECT A PRODUCT').toUpperCase();
        const sinhalaVal = (elSinhala?.value || '').trim();
        const mfVal = (elMfDate?.value || '').trim();
        const expVal = (elExpDate?.value || '').trim();
        const batchVal = (elBatchNo?.value || '').trim();
        const volumeVal = ((elVolume?.value || '').trim() || '—').toUpperCase();
        const ingredVal = ((elIngred?.value || '').trim() || 'SEE ON PACK').toUpperCase();
        const priceVal = elPrice?.value || '0';

        if (elPreviewName) elPreviewName.textContent = nameVal;
        if (elPreviewSinhala) elPreviewSinhala.textContent = sinhalaVal;
        if (elPreviewMf) elPreviewMf.textContent = mfVal || '—';
        if (elPreviewExp) elPreviewExp.textContent = expVal || '—';
        if (elPreviewBatch) elPreviewBatch.textContent = batchVal || '—';
        if (elPreviewVolume) elPreviewVolume.textContent = volumeVal;
        if (elPreviewIngred) elPreviewIngred.textContent = ingredVal;
        if (elPreviewPrice) elPreviewPrice.textContent = formatPlainPrice(priceVal);
        if (elPreviewReg) elPreviewReg.textContent = regVal;

        renderBarcodeSvg(elPreviewBarcode, codeVal);
    }

    async function persistSinhalaName() {
        if (!selectedItem || !sinhalaSaveUrl) {
            return;
        }
        const sinhalaVal = (elSinhala?.value || '').trim();
        selectedItem.sinhala_name = sinhalaVal;

        try {
            await fetch(sinhalaSaveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    type: selectedItem.type,
                    id: selectedItem.id,
                    sinhala_name: sinhalaVal,
                }),
            });
        } catch (err) {
            // Non-blocking background persistence for label Sinhala override
        }
    }

    function scheduleSinhalaSave() {
        if (!selectedItem) {
            return;
        }
        if (sinhalaSaveTimer) {
            clearTimeout(sinhalaSaveTimer);
        }
        sinhalaSaveTimer = setTimeout(persistSinhalaName, 450);
    }

    function closeDropdown() {
        if (!elDropdown) {
            return;
        }
        elDropdown.classList.remove('is-open');
        filteredResults = [];
        activeResultIndex = -1;
    }

    function fillFormFromItem(item) {
        selectedItem = item;
        const code = item.product_code || String(item.id);
        if (elItemCode) elItemCode.value = code;
        if (elName) elName.value = (item.name || '').toUpperCase();
        if (elSinhala) elSinhala.value = item.sinhala_name || '';
        if (elCode) elCode.value = code;
        if (elMfDate) elMfDate.value = item.manufacture_date || '';
        if (elExpDate) elExpDate.value = item.expire_date || '';
        if (elVolume) elVolume.value = (item.size_weight || '').toUpperCase();
        if (elIngred && !elIngred.value.trim()) elIngred.value = 'SEE ON PACK';
        if (elPrice) elPrice.value = Number.isFinite(Number(item.selling_price)) ? Number(item.selling_price).toFixed(2) : '';
        if (elTagQty && (!elTagQty.value || Number(elTagQty.value) < 1)) {
            elTagQty.value = '1';
        }
        closeDropdown();
        clearStatus();
        updatePreview();
        saveDraft();
    }

    function saveDraft() {
        try {
            const payload = {
                selectedItem: selectedItem ? { type: selectedItem.type, id: selectedItem.id } : null,
                itemCode: elItemCode?.value || '',
                regNo: elRegNo?.value || '',
                name: elName?.value || '',
                sinhala: elSinhala?.value || '',
                code: elCode?.value || '',
                mfDate: elMfDate?.value || '',
                expDate: elExpDate?.value || '',
                batchNo: elBatchNo?.value || '',
                volume: elVolume?.value || '',
                ingred: elIngred?.value || '',
                price: elPrice?.value || '',
                tagQty: elTagQty?.value || '1',
            };
            localStorage.setItem(LABEL_DRAFT_STORAGE_KEY, JSON.stringify(payload));
        } catch (err) {
            // Ignore localStorage access restrictions
        }
    }

    function restoreDraft() {
        try {
            const raw = localStorage.getItem(LABEL_DRAFT_STORAGE_KEY);
            if (!raw) {
                return;
            }
            const draft = JSON.parse(raw);
            if (!draft || typeof draft !== 'object') {
                return;
            }
            if (draft.selectedItem && draft.selectedItem.id !== undefined) {
                selectedItem = draft.selectedItem;
            }
            if (elItemCode && typeof draft.itemCode === 'string') elItemCode.value = draft.itemCode;
            if (elRegNo && typeof draft.regNo === 'string' && draft.regNo.trim() !== '') elRegNo.value = draft.regNo;
            if (elName && typeof draft.name === 'string') elName.value = draft.name;
            if (elSinhala && typeof draft.sinhala === 'string') elSinhala.value = draft.sinhala;
            if (elCode && typeof draft.code === 'string') elCode.value = draft.code;
            if (elMfDate && typeof draft.mfDate === 'string') elMfDate.value = draft.mfDate;
            if (elExpDate && typeof draft.expDate === 'string') elExpDate.value = draft.expDate;
            if (elBatchNo && typeof draft.batchNo === 'string') elBatchNo.value = draft.batchNo;
            if (elVolume && typeof draft.volume === 'string') elVolume.value = draft.volume;
            if (elIngred && typeof draft.ingred === 'string') elIngred.value = draft.ingred;
            if (elPrice && typeof draft.price === 'string') elPrice.value = draft.price;
            if (elTagQty && typeof draft.tagQty === 'string' && draft.tagQty !== '') elTagQty.value = draft.tagQty;
        } catch (err) {
            // Ignore malformed localStorage payload
        }
    }

    function clearDraft() {
        selectedItem = null;
        try {
            localStorage.removeItem(LABEL_DRAFT_STORAGE_KEY);
        } catch (err) {
            // Ignore localStorage access restrictions
        }
    }

    function renderDropdown(matches) {
        if (!elDropdown) {
            return;
        }
        while (elDropdown.firstChild) {
            elDropdown.removeChild(elDropdown.firstChild);
        }

        filteredResults = matches;
        activeResultIndex = matches.length > 0 ? 0 : -1;

        if (matches.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'search-empty';
            empty.textContent = 'No matching product found in catalog.';
            elDropdown.appendChild(empty);
            elDropdown.classList.add('is-open');
            return;
        }

        matches.forEach((item, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'search-item' + (idx === 0 ? ' is-active' : '');
            btn.setAttribute('role', 'option');

            const main = document.createElement('div');
            main.className = 'search-item-main';

            const nameEl = document.createElement('span');
            nameEl.className = 'search-item-name';
            nameEl.textContent = item.name || 'Unnamed Product';

            const metaEl = document.createElement('span');
            metaEl.className = 'search-item-meta';
            const parts = [
                item.product_code || `#${item.id}`,
                item.sinhala_name || '',
                item.size_weight || '',
            ].filter(Boolean);
            metaEl.textContent = parts.join(' · ');

            main.appendChild(nameEl);
            main.appendChild(metaEl);

            const priceEl = document.createElement('span');
            priceEl.className = 'search-item-price';
            priceEl.textContent = `Rs. ${formatPlainPrice(item.selling_price)}`;

            btn.appendChild(main);
            btn.appendChild(priceEl);

            btn.addEventListener('click', () => fillFormFromItem(item));
            elDropdown.appendChild(btn);
        });

        elDropdown.classList.add('is-open');
    }

    function updateDropdownHighlight() {
        if (!elDropdown) {
            return;
        }
        const nodes = elDropdown.querySelectorAll('.search-item');
        nodes.forEach((node, idx) => {
            const active = idx === activeResultIndex;
            node.classList.toggle('is-active', active);
            if (active) {
                node.scrollIntoView({ block: 'nearest' });
            }
        });
    }

    function searchCatalog(queryText, showAllIfEmpty = false) {
        const q = (queryText || '').trim().toLowerCase();
        if (!q && !showAllIfEmpty) {
            closeDropdown();
            return;
        }

        const matches = catalog.filter((item) => {
            if (!q) {
                return true;
            }
            const code = (item.product_code || '').toLowerCase();
            const name = (item.name || '').toLowerCase();
            const sinhala = (item.sinhala_name || '').toLowerCase();
            const brand = (item.brand || '').toLowerCase();
            const category = (item.category || '').toLowerCase();
            return code.includes(q) || name.includes(q) || sinhala.includes(q) || brand.includes(q) || category.includes(q);
        }).slice(0, 25);

        renderDropdown(matches);
    }

    async function loadCatalog() {
        if (!catalogUrl) {
            return;
        }
        try {
            const res = await fetch(catalogUrl, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }
            const data = await res.json();
            catalog = Array.isArray(data.items) ? data.items : [];
            if (selectedItem && selectedItem.id !== undefined) {
                const matched = catalog.find(
                    (item) => String(item.id) === String(selectedItem.id) && item.type === selectedItem.type
                );
                if (matched) {
                    selectedItem = matched;
                }
            }
        } catch (err) {
            showStatus('Could not load product catalog. You can still type label fields manually.', 'error');
        }
    }

    function handlePrintLabels() {
        const nameVal = (elName?.value || '').trim();
        if (!nameVal) {
            showStatus('Please select a product or enter a product Name before printing.', 'error');
            elName?.focus();
            return;
        }

        if (selectedItem) {
            persistSinhalaName();
        }

        const qty = Math.min(500, Math.max(1, Number.parseInt(elTagQty?.value || '1', 10) || 1));
        if (elTagQty) {
            elTagQty.value = String(qty);
        }
        updatePreview();
        updateQtyHint();

        if (!elPrintSheet || !elPreviewSticker) {
            window.print();
            return;
        }

        while (elPrintSheet.firstChild) {
            elPrintSheet.removeChild(elPrintSheet.firstChild);
        }

        const spec = getCurrentSizeSpec();
        applyLabelSize(currentSizeKey);
        applyLabelRotation(currentRotation);

        for (let rowIdx = 0; rowIdx < qty; rowIdx++) {
            const rowEl = document.createElement('div');
            rowEl.className = 'print-row';

            for (let colIdx = 0; colIdx < spec.columns; colIdx++) {
                const cellEl = document.createElement('div');
                cellEl.className = 'print-cell';

                const clone = elPreviewSticker.cloneNode(true);
                clone.removeAttribute('id');
                clone.style.transform = '';
                clone.querySelectorAll('[id]').forEach((node) => node.removeAttribute('id'));

                cellEl.appendChild(clone);
                rowEl.appendChild(cellEl);
            }

            elPrintSheet.appendChild(rowEl);
        }

        window.print();
    }

    if (elItemCode) {
        elItemCode.addEventListener('input', () => {
            searchCatalog(elItemCode.value, false);
            updatePreview();
            saveDraft();
        });

        elItemCode.addEventListener('keydown', (e) => {
            if (!elDropdown?.classList.contains('is-open')) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const exact = catalog.find(
                        (item) => (item.product_code || '').toLowerCase() === elItemCode.value.trim().toLowerCase()
                    );
                    if (exact) {
                        fillFormFromItem(exact);
                        focusNextField(elItemCode);
                    } else if (elItemCode.value.trim() === '') {
                        focusNextField(elItemCode);
                    } else {
                        searchCatalog(elItemCode.value, true);
                    }
                }
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (filteredResults.length > 0) {
                    activeResultIndex = (activeResultIndex + 1) % filteredResults.length;
                    updateDropdownHighlight();
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (filteredResults.length > 0) {
                    activeResultIndex = (activeResultIndex - 1 + filteredResults.length) % filteredResults.length;
                    updateDropdownHighlight();
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeResultIndex >= 0 && filteredResults[activeResultIndex]) {
                    fillFormFromItem(filteredResults[activeResultIndex]);
                    focusNextField(elItemCode);
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });
    }

    const orderedFields = [
        elItemCode,
        elRegNo,
        elName,
        elSinhala,
        elCode,
        elMfDate,
        elExpDate,
        elBatchNo,
        elVolume,
        elIngred,
        elPrice,
        elTagQty,
    ].filter(Boolean);

    function focusNextField(currentInput) {
        const idx = orderedFields.indexOf(currentInput);
        if (idx === -1) {
            return;
        }
        const next = orderedFields[idx + 1];
        if (next) {
            next.focus();
            if (typeof next.select === 'function' && next.type !== 'date') {
                next.select();
            }
        } else {
            elPrintBtn?.focus();
        }
    }

    orderedFields.forEach((input) => {
        if (input === elItemCode) {
            return;
        }
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (input === elSinhala) {
                    persistSinhalaName();
                }
                focusNextField(input);
            }
        });
    });

    if (elSearchBtn) {
        elSearchBtn.addEventListener('click', () => {
            searchCatalog(elItemCode?.value || '', true);
            elItemCode?.focus();
        });
    }

    if (elSinhala) {
        elSinhala.addEventListener('input', () => {
            updatePreview();
            saveDraft();
            scheduleSinhalaSave();
        });
        elSinhala.addEventListener('change', () => {
            updatePreview();
            saveDraft();
            persistSinhalaName();
        });
    }

    [elRegNo, elName, elCode, elMfDate, elExpDate, elBatchNo, elVolume, elIngred, elPrice, elTagQty].forEach((input) => {
        if (input) {
            input.addEventListener('input', () => {
                updatePreview();
                updateQtyHint();
                saveDraft();
            });
            input.addEventListener('change', () => {
                updatePreview();
                updateQtyHint();
                saveDraft();
            });
        }
    });

    document.querySelectorAll('[data-clear-label-draft]').forEach((btn) => {
        btn.addEventListener('click', clearDraft);
    });

    if (elPrintBtn) {
        elPrintBtn.addEventListener('click', handlePrintLabels);
    }

    document.addEventListener('click', (e) => {
        if (!elDropdown || !elDropdown.classList.contains('is-open')) {
            return;
        }
        const target = e.target;
        if (target !== elItemCode && target !== elSearchBtn && !elSearchBtn?.contains(target) && !elDropdown.contains(target)) {
            closeDropdown();
        }
    });

    if (elLabelSize) {
        let savedSize = DEFAULT_LABEL_SIZE;
        try {
            const stored = localStorage.getItem(LABEL_SIZE_STORAGE_KEY);
            if (stored && LABEL_SIZES[stored]) {
                savedSize = stored;
            }
        } catch (err) {
            // Ignore localStorage access restrictions
        }
        elLabelSize.value = savedSize;
        applyLabelSize(savedSize);

        elLabelSize.addEventListener('change', () => {
            const nextSize = elLabelSize.value;
            applyLabelSize(nextSize);
            try {
                localStorage.setItem(LABEL_SIZE_STORAGE_KEY, nextSize);
            } catch (err) {
                // Ignore localStorage access restrictions
            }
        });
    } else {
        applyLabelSize(DEFAULT_LABEL_SIZE);
    }

    if (elLabelRotation) {
        let savedRotation = DEFAULT_LABEL_ROTATION;
        try {
            const storedRotation = localStorage.getItem(LABEL_ROTATION_STORAGE_KEY);
            if (storedRotation && VALID_ROTATIONS.has(storedRotation)) {
                savedRotation = storedRotation;
            }
        } catch (err) {
            // Ignore localStorage access restrictions
        }
        elLabelRotation.value = savedRotation;
        applyLabelRotation(savedRotation);

        elLabelRotation.addEventListener('change', () => {
            const nextRotation = elLabelRotation.value;
            applyLabelRotation(nextRotation);
            try {
                localStorage.setItem(LABEL_ROTATION_STORAGE_KEY, currentRotation);
            } catch (err) {
                // Ignore localStorage access restrictions
            }
        });
    } else {
        applyLabelRotation(DEFAULT_LABEL_ROTATION);
    }

    restoreDraft();
    updatePreview();
    updateQtyHint();
    loadCatalog();
})();

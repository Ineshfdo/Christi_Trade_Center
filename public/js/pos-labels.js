(() => {
    const app = document.getElementById('labels-app');
    if (!app) {
        return;
    }

    const catalogUrl = app.dataset.catalogUrl || '';
    const sinhalaSaveUrl = app.dataset.sinhalaSaveUrl || '';
    const settingsSaveUrl = app.dataset.settingsSaveUrl || '';
    const settingsResetUrl = app.dataset.settingsResetUrl || '';
    const defaultShopName = (app.dataset.shopName || 'Christi Trade Center').toUpperCase();
    const defaultShopAddress = app.dataset.shopAddress || 'BANDKADA JUNCTION,KATUNERIYA';
    const defaultShopPhone = app.dataset.shopPhone || '031-22 52 606';
    const defaultRegNo = app.dataset.defaultRegNo || '26/3259';
    const factoryRegNo = app.dataset.factoryRegNo || '26/3259';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const elForm = document.getElementById('labels-form');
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
    const elCustomFormFields = document.getElementById('custom-form-fields');
    const elPrice = document.getElementById('label-price');
    const elTagQty = document.getElementById('label-tag-qty');
    const elTagQtyHint = document.getElementById('tag-qty-hint');
    const elLabelSize = document.getElementById('label-size-select');
    const elLabelRotation = document.getElementById('label-rotation-select');
    const elPrinterSummaryLine = document.getElementById('printer-summary-line');

    const elCustomSizeRow = document.getElementById('custom-size-row');
    const elCustomWidth = document.getElementById('custom-size-width');
    const elCustomHeight = document.getElementById('custom-size-height');
    const elCustomCols = document.getElementById('custom-size-cols');
    const elCustomGap = document.getElementById('custom-size-gap');

    const elBtnMoveLeft = document.getElementById('btn-move-left');
    const elBtnMoveRight = document.getElementById('btn-move-right');
    const elInputOffsetX = document.getElementById('input-offset-x');
    const elBtnMoveUp = document.getElementById('btn-move-up');
    const elBtnMoveDown = document.getElementById('btn-move-down');
    const elInputOffsetY = document.getElementById('input-offset-y');
    const elBtnScaleDown = document.getElementById('btn-scale-down');
    const elBtnScaleUp = document.getElementById('btn-scale-up');
    const elInputScale = document.getElementById('input-label-scale');
    const elBtnSaveSettingsPanel = document.getElementById('btn-save-settings-panel');
    const elDbSaveBadge = document.getElementById('db-save-badge');
    const elResetConfirmModal = document.getElementById('reset-confirm-modal');
    const elResetModalTitle = document.getElementById('reset-modal-title');
    const elResetModalMessage = document.getElementById('reset-modal-message');
    const elBtnCloseResetModal = document.getElementById('btn-close-reset-modal');
    const elBtnCancelResetModal = document.getElementById('btn-cancel-reset-modal');
    const elBtnConfirmResetModal = document.getElementById('btn-confirm-reset-modal');

    const elBtnToggleCustomize = document.getElementById('btn-toggle-customize');
    const elBtnCloseCustomize = document.getElementById('btn-close-customize');
    const elCustomizePanel = document.getElementById('customize-panel');
    const elCustomFieldsList = document.getElementById('custom-fields-list');
    const elBtnAddCustomField = document.getElementById('btn-add-custom-field');
    const elBtnResetCustomize = document.getElementById('btn-reset-customize');
    const elBtnResetAllDefaults = document.getElementById('btn-reset-all-defaults');

    const elPrintBtn = document.getElementById('btn-print-labels');
    const elStatusBanner = document.getElementById('status-banner');
    const elPrintSheet = document.getElementById('print-sheet');

    const elPreviewBox = document.getElementById('preview-box');
    const elPreviewStickerFrame = document.getElementById('preview-sticker-frame');
    const elPreviewSticker = document.getElementById('preview-sticker');
    const elPreviewOverflowHint = document.getElementById('preview-overflow-hint');
    const elPreviewName = document.getElementById('preview-name');
    const elPreviewSinhala = document.getElementById('preview-sinhala');
    const elPreviewSpecsTable = document.getElementById('preview-specs-table');
    const elPreviewRowMf = document.getElementById('preview-row-mf');
    const elPreviewRowExp = document.getElementById('preview-row-exp');
    const elPreviewRowBatch = document.getElementById('preview-row-batch');
    const elPreviewRowVolume = document.getElementById('preview-row-volume');
    const elPreviewRowIngred = document.getElementById('preview-row-ingred');
    const elPreviewMf = document.getElementById('preview-mf');
    const elPreviewExp = document.getElementById('preview-exp');
    const elPreviewBatch = document.getElementById('preview-batch');
    const elPreviewVolume = document.getElementById('preview-volume');
    const elPreviewIngred = document.getElementById('preview-ingred');
    const elPreviewCustomNote = document.getElementById('preview-custom-note');
    const elPreviewMrpPill = document.getElementById('preview-mrp-pill');
    const elPreviewMrpLabel = document.getElementById('preview-mrp-label');
    const elPreviewPrice = document.getElementById('preview-price');
    const elPreviewStore = document.getElementById('preview-store');
    const elPreviewStoreName = document.getElementById('preview-store-name');
    const elPreviewStoreAddr = document.getElementById('preview-store-addr');
    const elPreviewStoreMeta = document.getElementById('preview-store-meta');
    const elPreviewStorePhoneWrap = document.getElementById('preview-store-phone-wrap');
    const elPreviewStorePhone = document.getElementById('preview-store-phone');
    const elPreviewRegWrap = document.getElementById('preview-reg-wrap');
    const elPreviewRegLabel = document.getElementById('preview-reg-label');
    const elPreviewReg = document.getElementById('preview-reg');
    const elPreviewBarcodeWrap = document.getElementById('preview-barcode-wrap');
    const elPreviewBarcode = document.getElementById('preview-barcode');
    const elPreviewBarcodeText = document.getElementById('preview-barcode-text');

    const optEls = {
        showName: document.getElementById('opt-show-name'),
        showSinhala: document.getElementById('opt-show-sinhala'),
        showMf: document.getElementById('opt-show-mf'),
        showExp: document.getElementById('opt-show-exp'),
        showBatch: document.getElementById('opt-show-batch'),
        showVolume: document.getElementById('opt-show-volume'),
        showIngred: document.getElementById('opt-show-ingred'),
        showPrice: document.getElementById('opt-show-price'),
        showMrpBorder: document.getElementById('opt-show-mrp-border'),
        showStore: document.getElementById('opt-show-store'),
        showReg: document.getElementById('opt-show-reg'),
        showBarcode: document.getElementById('opt-show-barcode'),
        showBarcodeText: document.getElementById('opt-show-barcode-text'),
        hideEmptySpecs: document.getElementById('opt-hide-empty-specs'),
        showPrintBorder: document.getElementById('opt-show-print-border'),
        storeName: document.getElementById('opt-store-name'),
        storeAddress: document.getElementById('opt-store-address'),
        storePhone: document.getElementById('opt-store-phone'),
        mrpLabel: document.getElementById('opt-mrp-label'),
        regLabel: document.getElementById('opt-reg-label'),
        dateFormat: document.getElementById('opt-date-format'),
        customNote: document.getElementById('opt-custom-note'),
        customNotePos: document.getElementById('opt-custom-note-pos'),
        emptyText: document.getElementById('opt-empty-text'),
        paddingPreset: document.getElementById('opt-padding-preset'),
        scaleName: document.getElementById('opt-scale-name'),
        boldName: document.getElementById('opt-bold-name'),
        uppercaseName: document.getElementById('opt-uppercase-name'),
        alignName: document.getElementById('opt-align-name'),
        scaleSinhala: document.getElementById('opt-scale-sinhala'),
        boldSinhala: document.getElementById('opt-bold-sinhala'),
        scaleSpecs: document.getElementById('opt-scale-specs'),
        boldSpecs: document.getElementById('opt-bold-specs'),
        scalePrice: document.getElementById('opt-scale-price'),
        boldPrice: document.getElementById('opt-bold-price'),
        scaleStore: document.getElementById('opt-scale-store'),
        boldStoreName: document.getElementById('opt-bold-store-name'),
        scaleBarcodeH: document.getElementById('opt-scale-barcode-h'),
        scaleBarcodeW: document.getElementById('opt-scale-barcode-w'),
    };

    const LABEL_SIZE_STORAGE_KEY = 'ctc_xprinter_label_size_v2';
    const LABEL_ROTATION_STORAGE_KEY = 'ctc_xprinter_label_rotation_v1';
    const LABEL_SETTINGS_STORAGE_KEY = 'ctc_xprinter_label_settings_v1';
    const LABEL_DRAFT_STORAGE_KEY = 'ctc_labels_draft_v1';
    const DEFAULT_LABEL_SIZE = '50x50';
    const DEFAULT_LABEL_ROTATION = '0';
    const VALID_ROTATIONS = new Set(['0', '90', '-90', '180']);
    const BASELINE_PREVIEW_PX_PER_MM = 5.7;

    const LABEL_SIZES = {
        '50x50': { widthMm: 50, heightMm: 50, columns: 2, gapMm: 2, pageWidthMm: 102, pageHeightMm: 50 },
        '50x40': { widthMm: 50, heightMm: 40, columns: 1, gapMm: 0, pageWidthMm: 50, pageHeightMm: 40 },
        '60x40': { widthMm: 60, heightMm: 40, columns: 1, gapMm: 0, pageWidthMm: 60, pageHeightMm: 40 },
        '50x30': { widthMm: 50, heightMm: 30, columns: 1, gapMm: 0, pageWidthMm: 50, pageHeightMm: 30 },
        '40x30-2': { widthMm: 40, heightMm: 30, columns: 2, gapMm: 2, pageWidthMm: 82, pageHeightMm: 30 },
        '40x30': { widthMm: 40, heightMm: 30, columns: 1, gapMm: 0, pageWidthMm: 40, pageHeightMm: 30 },
        '38x25-2': { widthMm: 38, heightMm: 25, columns: 2, gapMm: 2, pageWidthMm: 78, pageHeightMm: 25 },
        '50x25-2': { widthMm: 50, heightMm: 25, columns: 2, gapMm: 2, pageWidthMm: 102, pageHeightMm: 25 },
        '70x50': { widthMm: 70, heightMm: 50, columns: 1, gapMm: 0, pageWidthMm: 70, pageHeightMm: 50 },
        '80x50': { widthMm: 80, heightMm: 50, columns: 1, gapMm: 0, pageWidthMm: 80, pageHeightMm: 50 },
        '100x50': { widthMm: 100, heightMm: 50, columns: 1, gapMm: 0, pageWidthMm: 100, pageHeightMm: 50 },
    };

    function createDefaultSettings() {
        return {
            customSize: {
                widthMm: 50,
                heightMm: 50,
                columns: 2,
                gapMm: 2,
            },
            offsetX: 0,
            offsetY: 0,
            scale: 100,
            show: {
                name: true,
                sinhala: true,
                mf: true,
                exp: true,
                batch: true,
                volume: true,
                ingred: true,
                price: true,
                mrpBorder: true,
                store: true,
                reg: true,
                barcode: true,
                barcodeText: false,
            },
            hideEmptySpecs: false,
            showPrintBorder: false,
            customFields: [],
            storeName: defaultShopName,
            storeAddress: defaultShopAddress,
            storePhone: defaultShopPhone,
            mrpLabel: 'උ.සි.මිල / MRP :',
            regLabel: 'ලි.අ / Reg No:',
            dateFormat: 'YYYY-MM-DD',
            customNote: '',
            customNotePos: 'below-specs',
            emptyText: '—',
            paddingPreset: 'default',
            uppercaseName: true,
            nameAlign: 'center',
            bold: {
                name: false,
                sinhala: false,
                specs: false,
                price: true,
                storeName: true,
            },
            elementScale: {
                name: 100,
                sinhala: 100,
                specs: 100,
                price: 100,
                store: 100,
                barcodeHeight: 100,
                barcodeWidth: 92,
            },
        };
    }

    const pageStyleEl = document.createElement('style');
    document.head.appendChild(pageStyleEl);

    let currentSizeKey = DEFAULT_LABEL_SIZE;
    let currentRotation = DEFAULT_LABEL_ROTATION;
    let currentPreviewPxPerMm = BASELINE_PREVIEW_PX_PER_MM;
    let settings = createDefaultSettings();

    let catalog = [];
    let filteredResults = [];
    let activeResultIndex = -1;
    let selectedItem = null;
    let sinhalaSaveTimer = null;
    let pendingResetAction = null;

    function clampNumber(val, min, max, fallback) {
        const num = Number.parseFloat(val);
        if (!Number.isFinite(num)) {
            return fallback;
        }
        return Math.min(max, Math.max(min, num));
    }

    function roundStep(val, step) {
        return Math.round(val / step) * step;
    }

    function getCurrentSizeSpec() {
        if (currentSizeKey === 'custom') {
            const widthMm = clampNumber(settings.customSize.widthMm, 20, 120, 50);
            const heightMm = clampNumber(settings.customSize.heightMm, 15, 150, 50);
            const columns = Math.round(clampNumber(settings.customSize.columns, 1, 4, 2));
            const rawGap = clampNumber(settings.customSize.gapMm, 0, 10, 2);
            const gapMm = columns > 1 ? rawGap : 0;
            const pageWidthMm = Number((columns * widthMm + Math.max(0, columns - 1) * gapMm).toFixed(1));
            return {
                widthMm,
                heightMm,
                columns,
                gapMm,
                pageWidthMm,
                pageHeightMm: heightMm,
            };
        }
        return LABEL_SIZES[currentSizeKey] || LABEL_SIZES[DEFAULT_LABEL_SIZE];
    }

    function setDbBadgeState(state) {
        if (!elDbSaveBadge) {
            return;
        }
        elDbSaveBadge.classList.remove('is-saved', 'is-dirty');
        if (state === 'saved') {
            elDbSaveBadge.textContent = 'Saved in DB';
            elDbSaveBadge.classList.add('is-saved');
        } else if (state === 'dirty') {
            elDbSaveBadge.textContent = 'Unsaved';
            elDbSaveBadge.classList.add('is-dirty');
        } else {
            elDbSaveBadge.textContent = 'Default';
        }
    }

    function persistLocalPrinterState() {
        try {
            localStorage.setItem(LABEL_SIZE_STORAGE_KEY, currentSizeKey);
            localStorage.setItem(LABEL_ROTATION_STORAGE_KEY, currentRotation);
            localStorage.setItem(LABEL_SETTINGS_STORAGE_KEY, JSON.stringify(settings));
        } catch (err) {
            // Ignore localStorage access restrictions
        }
    }

    function saveSettings(markDirty = true) {
        persistLocalPrinterState();
        if (markDirty) {
            setDbBadgeState('dirty');
        }
    }

    function mergeSettings(parsed) {
        const defaults = createDefaultSettings();
        if (!parsed || typeof parsed !== 'object') {
            return defaults;
        }

        if (parsed.customSize && typeof parsed.customSize === 'object') {
            defaults.customSize.widthMm = clampNumber(parsed.customSize.widthMm, 20, 120, 50);
            defaults.customSize.heightMm = clampNumber(parsed.customSize.heightMm, 15, 150, 50);
            defaults.customSize.columns = Math.round(clampNumber(parsed.customSize.columns, 1, 4, 2));
            defaults.customSize.gapMm = clampNumber(parsed.customSize.gapMm, 0, 10, 2);
        }

        defaults.offsetX = Number(clampNumber(parsed.offsetX, -20, 20, 0).toFixed(1));
        defaults.offsetY = Number(clampNumber(parsed.offsetY, -20, 20, 0).toFixed(1));
        defaults.scale = Math.round(clampNumber(parsed.scale, 60, 150, 100));

        if (parsed.show && typeof parsed.show === 'object') {
            Object.keys(defaults.show).forEach((key) => {
                if (typeof parsed.show[key] === 'boolean') {
                    defaults.show[key] = parsed.show[key];
                }
            });
        }

        if (typeof parsed.hideEmptySpecs === 'boolean') defaults.hideEmptySpecs = parsed.hideEmptySpecs;
        if (typeof parsed.showPrintBorder === 'boolean') defaults.showPrintBorder = parsed.showPrintBorder;
        if (typeof parsed.storeName === 'string') defaults.storeName = parsed.storeName;
        if (typeof parsed.storeAddress === 'string') defaults.storeAddress = parsed.storeAddress;
        if (typeof parsed.storePhone === 'string') defaults.storePhone = parsed.storePhone;
        if (typeof parsed.mrpLabel === 'string') defaults.mrpLabel = parsed.mrpLabel;
        if (typeof parsed.regLabel === 'string') defaults.regLabel = parsed.regLabel;
        if (['YYYY-MM-DD', 'DD/MM/YYYY', 'DD-MM-YYYY', 'MM/YYYY', 'YYYY/MM'].includes(parsed.dateFormat)) {
            defaults.dateFormat = parsed.dateFormat;
        }
        if (typeof parsed.customNote === 'string') defaults.customNote = parsed.customNote;
        if (['below-specs', 'below-mrp', 'above-barcode'].includes(parsed.customNotePos)) {
            defaults.customNotePos = parsed.customNotePos;
        }
        if (typeof parsed.emptyText === 'string') defaults.emptyText = parsed.emptyText;
        if (['default', 'tight', 'relaxed'].includes(parsed.paddingPreset)) {
            defaults.paddingPreset = parsed.paddingPreset;
        }
        if (typeof parsed.uppercaseName === 'boolean') defaults.uppercaseName = parsed.uppercaseName;
        if (['center', 'left', 'right'].includes(parsed.nameAlign)) {
            defaults.nameAlign = parsed.nameAlign;
        }

        if (parsed.bold && typeof parsed.bold === 'object') {
            Object.keys(defaults.bold).forEach((key) => {
                if (typeof parsed.bold[key] === 'boolean') {
                    defaults.bold[key] = parsed.bold[key];
                }
            });
        }

        if (parsed.elementScale && typeof parsed.elementScale === 'object') {
            defaults.elementScale.name = Math.round(clampNumber(parsed.elementScale.name, 60, 160, 100));
            defaults.elementScale.sinhala = Math.round(clampNumber(parsed.elementScale.sinhala, 60, 160, 100));
            defaults.elementScale.specs = Math.round(clampNumber(parsed.elementScale.specs, 60, 160, 100));
            defaults.elementScale.price = Math.round(clampNumber(parsed.elementScale.price, 60, 160, 100));
            defaults.elementScale.store = Math.round(clampNumber(parsed.elementScale.store, 60, 160, 100));
            defaults.elementScale.barcodeHeight = Math.round(clampNumber(parsed.elementScale.barcodeHeight, 50, 200, 100));
            defaults.elementScale.barcodeWidth = Math.round(clampNumber(parsed.elementScale.barcodeWidth, 50, 100, 92));
        }

        if (Array.isArray(parsed.customFields)) {
            defaults.customFields = parsed.customFields
                .slice(0, 12)
                .map((field, idx) => sanitizeCustomField(field, idx));
        }

        return defaults;
    }

    function sanitizeCustomField(field, idx = 0) {
        const row = field && typeof field === 'object' ? field : {};
        const rawId = typeof row.id === 'string' ? row.id.trim().slice(0, 40) : '';
        return {
            id: rawId || `cf_${Date.now()}_${idx}`,
            label: typeof row.label === 'string' ? row.label.slice(0, 80) : '',
            value: typeof row.value === 'string' ? row.value.slice(0, 120) : '',
            enabled: typeof row.enabled === 'boolean' ? row.enabled : true,
        };
    }

    function syncCustomFormFields() {
        if (!elCustomFormFields) {
            return;
        }
        while (elCustomFormFields.firstChild) {
            elCustomFormFields.removeChild(elCustomFormFields.firstChild);
        }

        const activeFields = settings.customFields.filter(
            (cf) => cf.enabled && (cf.label || '').trim() !== ''
        );

        elCustomFormFields.classList.toggle('has-items', activeFields.length > 0);
        if (activeFields.length === 0) {
            return;
        }

        activeFields.forEach((cf) => {
            const inputId = `custom-form-input-${cf.id}`;
            const rowEl = document.createElement('div');
            rowEl.className = 'form-row';

            const labelEl = document.createElement('label');
            labelEl.className = 'form-label';
            labelEl.setAttribute('for', inputId);
            const displayLabel = cf.label.trim();
            labelEl.textContent = displayLabel.endsWith(':') ? displayLabel : `${displayLabel} :`;

            const inputEl = document.createElement('input');
            inputEl.id = inputId;
            inputEl.type = 'text';
            inputEl.className = 'input';
            inputEl.maxLength = 120;
            inputEl.value = cf.value || '';
            inputEl.placeholder = displayLabel;

            inputEl.addEventListener('input', () => {
                cf.value = inputEl.value;
                const editorValInput = elCustomFieldsList?.querySelector(`[data-cf-id="${CSS.escape(cf.id)}"] [data-cf-value]`);
                if (editorValInput && editorValInput.value !== cf.value) {
                    editorValInput.value = cf.value;
                }
                saveSettings();
                updatePreview();
            });

            rowEl.appendChild(labelEl);
            rowEl.appendChild(inputEl);
            elCustomFormFields.appendChild(rowEl);
        });
    }

    function renderCustomFieldsEditor() {
        if (!elCustomFieldsList) {
            return;
        }
        while (elCustomFieldsList.firstChild) {
            elCustomFieldsList.removeChild(elCustomFieldsList.firstChild);
        }

        if (elBtnAddCustomField) {
            elBtnAddCustomField.disabled = settings.customFields.length >= 12;
        }

        if (settings.customFields.length === 0) {
            const emptyEl = document.createElement('div');
            emptyEl.className = 'custom-fields-empty';
            emptyEl.textContent = 'No custom fields added. Click "+ Add Field" to add an extra row (e.g. Country or රට / Country).';
            elCustomFieldsList.appendChild(emptyEl);
            return;
        }

        settings.customFields.forEach((cf) => {
            const row = document.createElement('div');
            row.className = 'custom-field-row';
            row.dataset.cfId = cf.id;

            const toggleEl = document.createElement('input');
            toggleEl.type = 'checkbox';
            toggleEl.checked = Boolean(cf.enabled);
            toggleEl.title = 'Show/Hide this field on sticker';
            toggleEl.setAttribute('aria-label', 'Show custom field');
            toggleEl.addEventListener('change', () => {
                cf.enabled = Boolean(toggleEl.checked);
                syncCustomFormFields();
                saveSettings();
                updatePreview();
            });

            const labelInput = document.createElement('input');
            labelInput.type = 'text';
            labelInput.className = 'cust-input';
            labelInput.dataset.cfLabel = '1';
            labelInput.maxLength = 80;
            labelInput.placeholder = 'Field label (e.g. Country)';
            labelInput.value = cf.label || '';
            labelInput.addEventListener('input', () => {
                cf.label = labelInput.value;
                syncCustomFormFields();
                saveSettings();
                updatePreview();
            });

            const valInput = document.createElement('input');
            valInput.type = 'text';
            valInput.className = 'cust-input';
            valInput.dataset.cfValue = '1';
            valInput.maxLength = 120;
            valInput.placeholder = 'Value (e.g. ITALY)';
            valInput.value = cf.value || '';
            valInput.addEventListener('input', () => {
                cf.value = valInput.value;
                const formInput = elCustomFormFields?.querySelector(`#custom-form-input-${CSS.escape(cf.id)}`);
                if (formInput && formInput.value !== cf.value) {
                    formInput.value = cf.value;
                }
                saveSettings();
                updatePreview();
            });

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn-mini-remove';
            removeBtn.title = 'Remove custom field';
            removeBtn.setAttribute('aria-label', 'Remove custom field');
            removeBtn.innerHTML = '&times;';
            removeBtn.addEventListener('click', () => {
                settings.customFields = settings.customFields.filter((item) => item.id !== cf.id);
                renderCustomFieldsEditor();
                syncCustomFormFields();
                saveSettings();
                updatePreview();
            });

            row.appendChild(toggleEl);
            row.appendChild(labelInput);
            row.appendChild(valInput);
            row.appendChild(removeBtn);
            elCustomFieldsList.appendChild(row);
        });
    }

    function loadSettings() {
        try {
            const raw = localStorage.getItem(LABEL_SETTINGS_STORAGE_KEY);
            if (!raw) {
                return createDefaultSettings();
            }
            return mergeSettings(JSON.parse(raw));
        } catch (err) {
            return createDefaultSettings();
        }
    }

    function readSavedDbSettings() {
        const scriptEl = document.getElementById('saved-label-settings-json');
        if (!scriptEl) {
            return null;
        }
        try {
            const parsed = JSON.parse(scriptEl.textContent || 'null');
            if (!parsed || typeof parsed !== 'object') {
                return null;
            }
            return parsed;
        } catch (err) {
            return null;
        }
    }

    function syncControlsFromSettings() {
        if (elCustomWidth) elCustomWidth.value = String(settings.customSize.widthMm);
        if (elCustomHeight) elCustomHeight.value = String(settings.customSize.heightMm);
        if (elCustomCols) elCustomCols.value = String(settings.customSize.columns);
        if (elCustomGap) elCustomGap.value = String(settings.customSize.gapMm);

        if (elInputOffsetX) elInputOffsetX.value = String(settings.offsetX);
        if (elInputOffsetY) elInputOffsetY.value = String(settings.offsetY);
        if (elInputScale) elInputScale.value = String(settings.scale);

        if (optEls.showName) optEls.showName.checked = settings.show.name;
        if (optEls.showSinhala) optEls.showSinhala.checked = settings.show.sinhala;
        if (optEls.showMf) optEls.showMf.checked = settings.show.mf;
        if (optEls.showExp) optEls.showExp.checked = settings.show.exp;
        if (optEls.showBatch) optEls.showBatch.checked = settings.show.batch;
        if (optEls.showVolume) optEls.showVolume.checked = settings.show.volume;
        if (optEls.showIngred) optEls.showIngred.checked = settings.show.ingred;
        if (optEls.showPrice) optEls.showPrice.checked = settings.show.price;
        if (optEls.showMrpBorder) optEls.showMrpBorder.checked = settings.show.mrpBorder;
        if (optEls.showStore) optEls.showStore.checked = settings.show.store;
        if (optEls.showReg) optEls.showReg.checked = settings.show.reg;
        if (optEls.showBarcode) optEls.showBarcode.checked = settings.show.barcode;
        if (optEls.showBarcodeText) optEls.showBarcodeText.checked = settings.show.barcodeText;
        if (optEls.hideEmptySpecs) optEls.hideEmptySpecs.checked = settings.hideEmptySpecs;
        if (optEls.showPrintBorder) optEls.showPrintBorder.checked = settings.showPrintBorder;

        if (optEls.storeName) optEls.storeName.value = settings.storeName;
        if (optEls.storeAddress) optEls.storeAddress.value = settings.storeAddress;
        if (optEls.storePhone) optEls.storePhone.value = settings.storePhone;
        if (optEls.mrpLabel) optEls.mrpLabel.value = settings.mrpLabel;
        if (optEls.regLabel) optEls.regLabel.value = settings.regLabel;
        if (optEls.dateFormat) optEls.dateFormat.value = settings.dateFormat;
        if (optEls.customNote) optEls.customNote.value = settings.customNote;
        if (optEls.customNotePos) optEls.customNotePos.value = settings.customNotePos;
        if (optEls.emptyText) optEls.emptyText.value = settings.emptyText;
        if (optEls.paddingPreset) optEls.paddingPreset.value = settings.paddingPreset;

        if (optEls.scaleName) optEls.scaleName.value = String(settings.elementScale.name);
        if (optEls.boldName) optEls.boldName.checked = settings.bold.name;
        if (optEls.uppercaseName) optEls.uppercaseName.checked = settings.uppercaseName;
        if (optEls.alignName) optEls.alignName.value = settings.nameAlign;

        if (optEls.scaleSinhala) optEls.scaleSinhala.value = String(settings.elementScale.sinhala);
        if (optEls.boldSinhala) optEls.boldSinhala.checked = settings.bold.sinhala;

        if (optEls.scaleSpecs) optEls.scaleSpecs.value = String(settings.elementScale.specs);
        if (optEls.boldSpecs) optEls.boldSpecs.checked = settings.bold.specs;

        if (optEls.scalePrice) optEls.scalePrice.value = String(settings.elementScale.price);
        if (optEls.boldPrice) optEls.boldPrice.checked = settings.bold.price;

        if (optEls.scaleStore) optEls.scaleStore.value = String(settings.elementScale.store);
        if (optEls.boldStoreName) optEls.boldStoreName.checked = settings.bold.storeName;

        if (optEls.scaleBarcodeH) optEls.scaleBarcodeH.value = String(settings.elementScale.barcodeHeight);
        if (optEls.scaleBarcodeW) optEls.scaleBarcodeW.value = String(settings.elementScale.barcodeWidth);

        renderCustomFieldsEditor();
        syncCustomFormFields();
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
        currentSizeKey = sizeKey === 'custom' || LABEL_SIZES[sizeKey] ? sizeKey : DEFAULT_LABEL_SIZE;
        if (elCustomSizeRow) {
            elCustomSizeRow.classList.toggle('is-open', currentSizeKey === 'custom');
        }

        const spec = getCurrentSizeSpec();
        const baseRowH = Math.max(14, spec.pageHeightMm - 2);
        const rowHeightMm = settings.offsetY > 0
            ? Math.min(spec.pageHeightMm - 0.5, Number((baseRowH + settings.offsetY).toFixed(2)))
            : baseRowH;

        document.documentElement.style.setProperty('--print-page-w', `${spec.pageWidthMm}mm`);
        document.documentElement.style.setProperty('--print-cell-h', `${baseRowH}mm`);
        document.documentElement.style.setProperty('--print-row-h', `${rowHeightMm}mm`);
        document.documentElement.style.setProperty('--print-cols', String(spec.columns));
        document.documentElement.style.setProperty('--print-col-w', `${spec.widthMm}mm`);
        document.documentElement.style.setProperty('--print-col-gap', `${spec.gapMm}mm`);

        const isCompact = spec.heightMm <= 32;
        const isMedium = !isCompact && spec.heightMm <= 42;

        if (elPrintSheet) {
            elPrintSheet.classList.toggle('is-compact', isCompact);
            elPrintSheet.classList.toggle('is-medium', isMedium);
        }

        // Preview sticker physical proportions
        currentPreviewPxPerMm = Math.min(360 / spec.widthMm, 285 / spec.heightMm, 6.0);
        const frameW = Math.round(spec.widthMm * currentPreviewPxPerMm);
        const frameH = Math.round(spec.heightMm * currentPreviewPxPerMm);
        const previewFontRatio = currentPreviewPxPerMm / BASELINE_PREVIEW_PX_PER_MM;

        document.documentElement.style.setProperty('--preview-frame-w', `${frameW}px`);
        document.documentElement.style.setProperty('--preview-frame-h', `${frameH}px`);
        document.documentElement.style.setProperty('--preview-font-ratio', previewFontRatio.toFixed(4));

        if (elPreviewStickerFrame) {
            elPreviewStickerFrame.classList.toggle('is-compact', isCompact);
            elPreviewStickerFrame.classList.toggle('is-medium', isMedium);
        }

        // Leave @page size as auto so Chromium does not treat landscape-aspect rolls (e.g. 102x50mm) as rotated Landscape pages.
        pageStyleEl.textContent = '@page { size: auto; margin: 0mm; }';

        applyTransformAndStyles();
        updateQtyHint();
    }

    function applyLabelRotation(rotationValue) {
        const normalized = VALID_ROTATIONS.has(String(rotationValue)) ? String(rotationValue) : DEFAULT_LABEL_ROTATION;
        currentRotation = normalized;
        document.documentElement.style.setProperty('--print-rotate-deg', `${normalized}deg`);

        if (elPrintSheet) {
            elPrintSheet.dataset.rotation = normalized;
        }
        if (elPreviewStickerFrame) {
            elPreviewStickerFrame.dataset.rotation = normalized;
        }
        if (elPreviewBox) {
            elPreviewBox.classList.toggle('is-rotated-90', normalized === '90' || normalized === '-90');
        }
        checkPreviewOverflow();
    }

    function applyTransformAndStyles() {
        const rootStyle = document.documentElement.style;
        const spec = getCurrentSizeSpec();
        const baseRowH = Math.max(14, spec.pageHeightMm - 2);
        const rowHeightMm = settings.offsetY > 0
            ? Math.min(spec.pageHeightMm - 0.5, Number((baseRowH + settings.offsetY).toFixed(2)))
            : baseRowH;

        rootStyle.setProperty('--print-row-h', `${rowHeightMm}mm`);
        rootStyle.setProperty('--print-offset-x', `${settings.offsetX}mm`);
        rootStyle.setProperty('--print-offset-y', `${settings.offsetY}mm`);
        rootStyle.setProperty('--preview-offset-x', `${(settings.offsetX * currentPreviewPxPerMm).toFixed(2)}px`);
        rootStyle.setProperty('--preview-offset-y', `${(settings.offsetY * currentPreviewPxPerMm).toFixed(2)}px`);

        const scaleFactor = settings.scale / 100;
        if (settings.scale < 100) {
            rootStyle.setProperty('--label-box-scale', scaleFactor.toFixed(3));
            rootStyle.setProperty('--label-font-scale', '1');
        } else {
            rootStyle.setProperty('--label-box-scale', '1');
            rootStyle.setProperty('--label-font-scale', scaleFactor.toFixed(3));
        }

        rootStyle.setProperty('--name-weight', settings.bold.name ? '700' : '400');
        rootStyle.setProperty('--name-transform', settings.uppercaseName ? 'uppercase' : 'none');
        rootStyle.setProperty('--name-align', settings.nameAlign);
        rootStyle.setProperty('--sinhala-weight', settings.bold.sinhala ? '700' : '400');
        rootStyle.setProperty('--specs-weight', settings.bold.specs ? '700' : '400');
        rootStyle.setProperty('--price-weight', settings.bold.price ? '600' : '400');
        rootStyle.setProperty('--store-name-weight', settings.bold.storeName ? '600' : '400');

        rootStyle.setProperty('--el-scale-name', (settings.elementScale.name / 100).toFixed(3));
        rootStyle.setProperty('--el-scale-sinhala', (settings.elementScale.sinhala / 100).toFixed(3));
        rootStyle.setProperty('--el-scale-specs', (settings.elementScale.specs / 100).toFixed(3));
        rootStyle.setProperty('--el-scale-price', (settings.elementScale.price / 100).toFixed(3));
        rootStyle.setProperty('--el-scale-store', (settings.elementScale.store / 100).toFixed(3));
        rootStyle.setProperty('--el-scale-barcode-h', (settings.elementScale.barcodeHeight / 100).toFixed(3));
        rootStyle.setProperty('--barcode-width', `${settings.elementScale.barcodeWidth}%`);

        if (elPreviewSticker) {
            elPreviewSticker.classList.toggle('is-pad-tight', settings.paddingPreset === 'tight');
            elPreviewSticker.classList.toggle('is-pad-relaxed', settings.paddingPreset === 'relaxed');
        }
        if (elPreviewStickerFrame) {
            elPreviewStickerFrame.classList.toggle('has-print-border', settings.showPrintBorder);
        }
        if (elPrintSheet) {
            elPrintSheet.classList.toggle('has-print-border', settings.showPrintBorder);
        }
        if (elPreviewMrpPill) {
            elPreviewMrpPill.classList.toggle('no-border', !settings.show.mrpBorder);
        }

        if (elPrinterSummaryLine) {
            const rotLabels = { '0': '0° (Upright)', '90': '90° CW', '-90': '90° CCW', '180': '180°' };
            const rotText = rotLabels[currentRotation] || `${currentRotation}°`;
            elPrinterSummaryLine.textContent =
                `Active: ${spec.widthMm}mm × ${spec.heightMm}mm (${spec.columns}/Row) · ${rotText} · L/R: ${settings.offsetX} mm · U/D: ${settings.offsetY} mm · Size: ${settings.scale}%`;
        }
    }

    function checkPreviewOverflow() {
        if (!elPreviewOverflowHint || !elPreviewSticker || !elPreviewStickerFrame) {
            return;
        }
        requestAnimationFrame(() => {
            const overflowV = elPreviewSticker.scrollHeight > elPreviewSticker.clientHeight + 3;
            const overflowH = elPreviewSticker.scrollWidth > elPreviewSticker.clientWidth + 3;
            elPreviewOverflowHint.classList.toggle('is-visible', overflowV || overflowH);
        });
    }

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

    function formatDisplayDate(isoDate, format) {
        const clean = (isoDate || '').trim();
        if (!clean) {
            return '';
        }
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(clean);
        if (!match) {
            return clean;
        }
        const [, yyyy, mm, dd] = match;
        switch (format) {
            case 'DD/MM/YYYY':
                return `${dd}/${mm}/${yyyy}`;
            case 'DD-MM-YYYY':
                return `${dd}-${mm}-${yyyy}`;
            case 'MM/YYYY':
                return `${mm}/${yyyy}`;
            case 'YYYY/MM':
                return `${yyyy}/${mm}`;
            default:
                return clean;
        }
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
        applyTransformAndStyles();

        const itemCodeVal = (elItemCode?.value || '').trim();
        const codeVal = (elCode?.value || '').trim() || itemCodeVal || '000000';
        const regVal = (elRegNo?.value || '').trim() || defaultRegNo;
        const rawName = (elName?.value || '').trim() || 'SELECT A PRODUCT';
        const nameVal = settings.uppercaseName ? rawName.toUpperCase() : rawName;
        const sinhalaVal = (elSinhala?.value || '').trim();
        const mfVal = formatDisplayDate(elMfDate?.value || '', settings.dateFormat);
        const expVal = formatDisplayDate(elExpDate?.value || '', settings.dateFormat);
        const batchVal = (elBatchNo?.value || '').trim();
        const volumeVal = (elVolume?.value || '').trim().toUpperCase();
        const rawIngred = (elIngred?.value || '').trim();
        const ingredVal = rawIngred
            ? rawIngred.toUpperCase()
            : (settings.hideEmptySpecs ? '' : 'SEE ON PACK');
        const priceVal = elPrice?.value || '0';
        const emptyFallback = settings.emptyText;

        if (elPreviewName) {
            elPreviewName.textContent = nameVal;
            elPreviewName.style.display = settings.show.name ? '' : 'none';
        }
        if (elPreviewSinhala) {
            elPreviewSinhala.textContent = sinhalaVal;
            elPreviewSinhala.style.display = settings.show.sinhala && sinhalaVal !== '' ? '' : 'none';
        }

        const specEntries = [
            { row: elPreviewRowMf, cell: elPreviewMf, val: mfVal, enabled: settings.show.mf },
            { row: elPreviewRowExp, cell: elPreviewExp, val: expVal, enabled: settings.show.exp },
            { row: elPreviewRowBatch, cell: elPreviewBatch, val: batchVal, enabled: settings.show.batch },
            { row: elPreviewRowVolume, cell: elPreviewVolume, val: volumeVal, enabled: settings.show.volume },
            { row: elPreviewRowIngred, cell: elPreviewIngred, val: ingredVal, enabled: settings.show.ingred },
        ];

        let visibleSpecCount = 0;
        specEntries.forEach(({ row, cell, val, enabled }) => {
            const isEmpty = val === '';
            const visible = enabled && (!settings.hideEmptySpecs || !isEmpty);
            if (row) {
                row.style.display = visible ? '' : 'none';
            }
            if (cell) {
                cell.textContent = isEmpty ? emptyFallback : val;
            }
            if (visible) {
                visibleSpecCount++;
            }
        });

        const specsTbody = elPreviewSpecsTable?.querySelector('tbody');
        if (specsTbody) {
            specsTbody.querySelectorAll('tr[data-custom-spec-row]').forEach((node) => node.remove());
            settings.customFields.forEach((cf) => {
                if (!cf.enabled) {
                    return;
                }
                const rawLabel = String(cf.label || '').trim();
                const rawVal = String(cf.value || '').trim();
                const isEmpty = rawVal === '';
                if ((rawLabel === '' && isEmpty) || (settings.hideEmptySpecs && isEmpty)) {
                    return;
                }

                let siPart = rawLabel;
                let enPart = '';
                const slashIdx = rawLabel.indexOf('/');
                if (slashIdx !== -1) {
                    siPart = rawLabel.slice(0, slashIdx).trim();
                    const afterSlash = rawLabel.slice(slashIdx + 1).trim();
                    enPart = afterSlash !== '' ? `/ ${afterSlash}` : '';
                }

                const tr = document.createElement('tr');
                tr.dataset.customSpecRow = '1';

                const tdSi = document.createElement('td');
                tdSi.className = 'sticker-spec-si';
                tdSi.textContent = siPart;

                const tdEn = document.createElement('td');
                tdEn.className = 'sticker-spec-en';
                tdEn.textContent = enPart;

                const tdColon = document.createElement('td');
                tdColon.className = 'sticker-spec-colon';
                tdColon.textContent = ':';

                const tdVal = document.createElement('td');
                tdVal.className = 'sticker-spec-val';
                tdVal.textContent = isEmpty ? emptyFallback : rawVal;

                tr.appendChild(tdSi);
                tr.appendChild(tdEn);
                tr.appendChild(tdColon);
                tr.appendChild(tdVal);
                specsTbody.appendChild(tr);
                visibleSpecCount++;
            });
        }

        if (elPreviewSpecsTable) {
            elPreviewSpecsTable.style.display = visibleSpecCount > 0 ? '' : 'none';
        }

        if (elPreviewCustomNote && elPreviewSticker) {
            const noteText = (settings.customNote || '').trim();
            if (noteText === '') {
                elPreviewCustomNote.textContent = '';
                elPreviewCustomNote.style.display = 'none';
            } else {
                elPreviewCustomNote.textContent = noteText;
                elPreviewCustomNote.style.display = '';
                let anchor = elPreviewMrpPill;
                if (settings.customNotePos === 'below-mrp') {
                    anchor = elPreviewStore;
                } else if (settings.customNotePos === 'above-barcode') {
                    anchor = elPreviewBarcodeWrap;
                }
                if (anchor && anchor.parentNode === elPreviewSticker) {
                    elPreviewSticker.insertBefore(elPreviewCustomNote, anchor);
                }
            }
        }

        if (elPreviewMrpLabel) {
            elPreviewMrpLabel.textContent = settings.mrpLabel;
        }
        if (elPreviewPrice) {
            elPreviewPrice.textContent = formatPlainPrice(priceVal);
        }
        if (elPreviewMrpPill) {
            elPreviewMrpPill.style.display = settings.show.price ? '' : 'none';
        }

        const storeNameText = (settings.storeName || '').trim();
        const storeAddrText = (settings.storeAddress || '').trim();
        const storePhoneText = (settings.storePhone || '').trim();

        if (elPreviewStoreName) {
            elPreviewStoreName.textContent = storeNameText;
            elPreviewStoreName.style.display = settings.show.store && storeNameText !== '' ? '' : 'none';
        }
        if (elPreviewStoreAddr) {
            elPreviewStoreAddr.textContent = storeAddrText;
            elPreviewStoreAddr.style.display = settings.show.store && storeAddrText !== '' ? '' : 'none';
        }
        if (elPreviewStorePhone) {
            elPreviewStorePhone.textContent = storePhoneText;
        }
        const showPhone = settings.show.store && storePhoneText !== '';
        if (elPreviewStorePhoneWrap) {
            elPreviewStorePhoneWrap.style.display = showPhone ? '' : 'none';
        }
        if (elPreviewRegLabel) {
            elPreviewRegLabel.textContent = settings.regLabel;
        }
        if (elPreviewReg) {
            elPreviewReg.textContent = regVal;
        }
        const showReg = settings.show.reg && regVal !== '';
        if (elPreviewRegWrap) {
            elPreviewRegWrap.style.display = showReg ? '' : 'none';
        }
        if (elPreviewStoreMeta) {
            elPreviewStoreMeta.style.display = showPhone || showReg ? '' : 'none';
        }
        if (elPreviewStore) {
            const hasStoreContent =
                (settings.show.store && (storeNameText !== '' || storeAddrText !== '' || storePhoneText !== '')) ||
                showReg;
            elPreviewStore.style.display = hasStoreContent ? '' : 'none';
        }

        if (elPreviewBarcodeWrap) {
            elPreviewBarcodeWrap.style.display = settings.show.barcode ? '' : 'none';
        }
        if (elPreviewBarcodeText) {
            elPreviewBarcodeText.textContent = codeVal;
            elPreviewBarcodeText.style.display = settings.show.barcode && settings.show.barcodeText ? '' : 'none';
        }

        renderBarcodeSvg(elPreviewBarcode, codeVal);
        checkPreviewOverflow();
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
        if (!nameVal && settings.show.name) {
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

                const offsetLayerEl = document.createElement('div');
                offsetLayerEl.className = 'print-offset-layer';

                const clone = elPreviewSticker.cloneNode(true);
                clone.removeAttribute('id');
                clone.style.transform = '';
                clone.querySelectorAll('[id]').forEach((node) => node.removeAttribute('id'));

                offsetLayerEl.appendChild(clone);
                cellEl.appendChild(offsetLayerEl);
                rowEl.appendChild(cellEl);
            }

            elPrintSheet.appendChild(rowEl);
        }

        window.print();
    }

    function updateOffset(axis, nextValue) {
        const clamped = Number(roundStep(clampNumber(nextValue, -20, 20, 0), 0.5).toFixed(1));
        if (axis === 'x') {
            settings.offsetX = clamped;
            if (elInputOffsetX) elInputOffsetX.value = String(clamped);
        } else {
            settings.offsetY = clamped;
            if (elInputOffsetY) elInputOffsetY.value = String(clamped);
        }
        saveSettings();
        applyTransformAndStyles();
        checkPreviewOverflow();
    }

    function updateScale(nextValue) {
        const clamped = Math.round(roundStep(clampNumber(nextValue, 60, 150, 100), 5));
        settings.scale = clamped;
        if (elInputScale) elInputScale.value = String(clamped);
        saveSettings();
        applyTransformAndStyles();
        checkPreviewOverflow();
    }

    function resetCustomFieldsOnly() {
        const defaults = createDefaultSettings();
        defaults.customSize = { ...settings.customSize };
        defaults.offsetX = settings.offsetX;
        defaults.offsetY = settings.offsetY;
        defaults.scale = settings.scale;
        settings = defaults;
        syncControlsFromSettings();
        saveSettings();
        updatePreview();
        showStatus('Custom label fields and typography reset to default.', 'success');
    }

    async function saveSettingsToDb() {
        persistLocalPrinterState();

        if (!settingsSaveUrl) {
            setDbBadgeState('saved');
            showStatus('Label settings saved locally.', 'success');
            return;
        }

        if (elBtnSaveSettingsPanel) {
            elBtnSaveSettingsPanel.disabled = true;
        }

        try {
            const res = await fetch(settingsSaveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    size_key: currentSizeKey,
                    rotation: currentRotation,
                    reg_no: (elRegNo?.value || '').trim() || factoryRegNo,
                    settings,
                }),
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(data.message || `HTTP ${res.status}`);
            }

            setDbBadgeState('saved');
            showStatus(
                data.message || 'Label settings saved to database. Next time you print, these settings will load automatically.',
                'success'
            );
        } catch (err) {
            showStatus(`Could not save label settings to database: ${err.message || 'Network error'}`, 'error');
        } finally {
            if (elBtnSaveSettingsPanel) {
                elBtnSaveSettingsPanel.disabled = false;
            }
        }
    }

    async function resetAllToDefault() {
        settings = createDefaultSettings();
        currentSizeKey = DEFAULT_LABEL_SIZE;
        currentRotation = DEFAULT_LABEL_ROTATION;
        if (elLabelSize) elLabelSize.value = DEFAULT_LABEL_SIZE;
        if (elLabelRotation) elLabelRotation.value = DEFAULT_LABEL_ROTATION;
        if (elRegNo) elRegNo.value = factoryRegNo;
        syncControlsFromSettings();
        persistLocalPrinterState();
        applyLabelSize(DEFAULT_LABEL_SIZE);
        applyLabelRotation(DEFAULT_LABEL_ROTATION);
        updatePreview();
        saveDraft();

        if (settingsResetUrl) {
            try {
                const res = await fetch(settingsResetUrl, {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                setDbBadgeState('default');
                showStatus('Reset to factory default (50×50mm 2/Row, 0°, X: 0mm, Y: 0mm, Size: 100%) and cleared saved DB preset.', 'success');
                return;
            } catch (err) {
                setDbBadgeState('dirty');
                showStatus('Reset on screen, but could not clear saved database preset.', 'error');
                return;
            }
        }

        setDbBadgeState('default');
        showStatus('Reset to default (50×50mm 2/Row, 0°, X: 0mm, Y: 0mm, Size: 100%).', 'success');
    }

    if (elForm) {
        elForm.addEventListener('submit', (e) => e.preventDefault());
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
            const onFieldChange = () => {
                updatePreview();
                updateQtyHint();
                saveDraft();
                if (input === elRegNo) {
                    setDbBadgeState('dirty');
                }
            };
            input.addEventListener('input', onFieldChange);
            input.addEventListener('change', onFieldChange);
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

    // Position & Scale controls
    if (elBtnMoveLeft) {
        elBtnMoveLeft.addEventListener('click', () => updateOffset('x', settings.offsetX - 0.5));
    }
    if (elBtnMoveRight) {
        elBtnMoveRight.addEventListener('click', () => updateOffset('x', settings.offsetX + 0.5));
    }
    if (elInputOffsetX) {
        elInputOffsetX.addEventListener('input', () => {
            const val = Number.parseFloat(elInputOffsetX.value);
            if (Number.isFinite(val)) {
                settings.offsetX = Number(clampNumber(val, -20, 20, 0).toFixed(1));
                saveSettings();
                applyTransformAndStyles();
                checkPreviewOverflow();
            }
        });
        elInputOffsetX.addEventListener('change', () => updateOffset('x', elInputOffsetX.value));
    }

    if (elBtnMoveUp) {
        elBtnMoveUp.addEventListener('click', () => updateOffset('y', settings.offsetY - 0.5));
    }
    if (elBtnMoveDown) {
        elBtnMoveDown.addEventListener('click', () => updateOffset('y', settings.offsetY + 0.5));
    }
    if (elInputOffsetY) {
        elInputOffsetY.addEventListener('input', () => {
            const val = Number.parseFloat(elInputOffsetY.value);
            if (Number.isFinite(val)) {
                settings.offsetY = Number(clampNumber(val, -20, 20, 0).toFixed(1));
                saveSettings();
                applyTransformAndStyles();
                checkPreviewOverflow();
            }
        });
        elInputOffsetY.addEventListener('change', () => updateOffset('y', elInputOffsetY.value));
    }

    if (elBtnScaleDown) {
        elBtnScaleDown.addEventListener('click', () => updateScale(settings.scale - 5));
    }
    if (elBtnScaleUp) {
        elBtnScaleUp.addEventListener('click', () => updateScale(settings.scale + 5));
    }
    if (elInputScale) {
        elInputScale.addEventListener('input', () => {
            const val = Number.parseFloat(elInputScale.value);
            if (Number.isFinite(val)) {
                settings.scale = Math.round(clampNumber(val, 60, 150, 100));
                saveSettings();
                applyTransformAndStyles();
                checkPreviewOverflow();
            }
        });
        elInputScale.addEventListener('change', () => updateScale(elInputScale.value));
    }

    function closeResetConfirmModal() {
        pendingResetAction = null;
        if (elResetConfirmModal) {
            elResetConfirmModal.classList.add('is-hidden');
        }
    }

    function askResetConfirmation(actionFn, options = {}) {
        if (!elResetConfirmModal) {
            actionFn();
            return;
        }
        pendingResetAction = actionFn;
        if (elResetModalTitle) {
            elResetModalTitle.textContent = options.title || 'Confirm Reset to Default';
        }
        if (elResetModalMessage) {
            elResetModalMessage.textContent = options.message
                || 'Are you sure you want to reset all label printer & customization settings to default (50×50mm 2/Row, 0°, X: 0mm, Y: 0mm, Size: 100%) and clear any saved database preset?';
        }
        if (elBtnConfirmResetModal) {
            elBtnConfirmResetModal.textContent = options.confirmLabel || 'Reset Default';
        }
        elResetConfirmModal.classList.remove('is-hidden');
        elBtnCancelResetModal?.focus();
    }

    if (elBtnResetCustomize) {
        elBtnResetCustomize.addEventListener('click', () => {
            askResetConfirmation(resetCustomFieldsOnly, {
                title: 'Confirm Reset Custom Fields',
                message: 'Are you sure you want to reset custom label fields and typography back to default?',
                confirmLabel: 'Reset Custom Fields',
            });
        });
    }
    if (elBtnResetAllDefaults) {
        elBtnResetAllDefaults.addEventListener('click', () => {
            askResetConfirmation(resetAllToDefault, {
                title: 'Confirm Reset All to Default',
                message: 'Are you sure you want to reset all label printer & customization settings back to default (50×50mm 2/Row, 0°, X: 0mm, Y: 0mm, Size: 100%) and clear any saved database preset?',
                confirmLabel: 'Reset All to Default',
            });
        });
    }
    if (elBtnCloseResetModal) {
        elBtnCloseResetModal.addEventListener('click', closeResetConfirmModal);
    }
    if (elBtnCancelResetModal) {
        elBtnCancelResetModal.addEventListener('click', closeResetConfirmModal);
    }
    if (elBtnConfirmResetModal) {
        elBtnConfirmResetModal.addEventListener('click', () => {
            const action = pendingResetAction;
            closeResetConfirmModal();
            if (typeof action === 'function') {
                action();
            }
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && elResetConfirmModal && !elResetConfirmModal.classList.contains('is-hidden')) {
            e.preventDefault();
            closeResetConfirmModal();
        }
    });
    if (elBtnSaveSettingsPanel) {
        elBtnSaveSettingsPanel.addEventListener('click', saveSettingsToDb);
    }
    if (elBtnAddCustomField) {
        elBtnAddCustomField.addEventListener('click', () => {
            if (settings.customFields.length >= 12) {
                return;
            }
            const nextField = {
                id: `cf_${Date.now()}_${Math.random().toString(36).slice(2, 6)}`,
                label: '',
                value: '',
                enabled: true,
            };
            settings.customFields.push(nextField);
            renderCustomFieldsEditor();
            syncCustomFormFields();
            saveSettings();
            updatePreview();
            const newLabelInput = elCustomFieldsList?.querySelector(
                `[data-cf-id="${CSS.escape(nextField.id)}"] [data-cf-label]`
            );
            newLabelInput?.focus();
        });
    }

    function setCustomizePanelOpen(open) {
        if (!elCustomizePanel) {
            return;
        }
        elCustomizePanel.classList.toggle('is-open', open);
        if (elForm) {
            elForm.classList.toggle('is-customizing', open);
        }
        if (elBtnToggleCustomize) {
            elBtnToggleCustomize.classList.toggle('is-active', open);
            elBtnToggleCustomize.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    if (elBtnToggleCustomize && elCustomizePanel) {
        elBtnToggleCustomize.addEventListener('click', () => {
            setCustomizePanelOpen(!elCustomizePanel.classList.contains('is-open'));
        });
    }
    if (elBtnCloseCustomize) {
        elBtnCloseCustomize.addEventListener('click', () => setCustomizePanelOpen(false));
    }

    // Custom Size inputs
    function handleCustomSizeChange(commitClamp = false) {
        const w = clampNumber(elCustomWidth?.value, 20, 120, 50);
        const h = clampNumber(elCustomHeight?.value, 15, 150, 50);
        const cols = Math.round(clampNumber(elCustomCols?.value, 1, 4, 2));
        const gap = clampNumber(elCustomGap?.value, 0, 10, 2);

        settings.customSize = { widthMm: w, heightMm: h, columns: cols, gapMm: gap };
        if (commitClamp) {
            if (elCustomWidth) elCustomWidth.value = String(w);
            if (elCustomHeight) elCustomHeight.value = String(h);
            if (elCustomCols) elCustomCols.value = String(cols);
            if (elCustomGap) elCustomGap.value = String(gap);
        }
        saveSettings();
        if (currentSizeKey === 'custom') {
            applyLabelSize('custom');
        }
    }

    [elCustomWidth, elCustomHeight, elCustomCols, elCustomGap].forEach((input) => {
        if (input) {
            input.addEventListener('input', () => handleCustomSizeChange(false));
            input.addEventListener('change', () => handleCustomSizeChange(true));
        }
    });

    // Customize checkboxes & inputs
    const showCheckboxMap = [
        ['showName', 'name'],
        ['showSinhala', 'sinhala'],
        ['showMf', 'mf'],
        ['showExp', 'exp'],
        ['showBatch', 'batch'],
        ['showVolume', 'volume'],
        ['showIngred', 'ingred'],
        ['showPrice', 'price'],
        ['showMrpBorder', 'mrpBorder'],
        ['showStore', 'store'],
        ['showReg', 'reg'],
        ['showBarcode', 'barcode'],
        ['showBarcodeText', 'barcodeText'],
    ];

    showCheckboxMap.forEach(([elKey, settingKey]) => {
        const el = optEls[elKey];
        if (el) {
            el.addEventListener('change', () => {
                settings.show[settingKey] = Boolean(el.checked);
                saveSettings();
                updatePreview();
            });
        }
    });

    if (optEls.hideEmptySpecs) {
        optEls.hideEmptySpecs.addEventListener('change', () => {
            settings.hideEmptySpecs = Boolean(optEls.hideEmptySpecs.checked);
            saveSettings();
            updatePreview();
        });
    }
    if (optEls.showPrintBorder) {
        optEls.showPrintBorder.addEventListener('change', () => {
            settings.showPrintBorder = Boolean(optEls.showPrintBorder.checked);
            saveSettings();
            updatePreview();
        });
    }

    const textOptionMap = [
        ['storeName', 'storeName'],
        ['storeAddress', 'storeAddress'],
        ['storePhone', 'storePhone'],
        ['mrpLabel', 'mrpLabel'],
        ['regLabel', 'regLabel'],
        ['dateFormat', 'dateFormat'],
        ['customNote', 'customNote'],
        ['customNotePos', 'customNotePos'],
        ['emptyText', 'emptyText'],
        ['paddingPreset', 'paddingPreset'],
        ['alignName', 'nameAlign'],
    ];

    textOptionMap.forEach(([elKey, settingKey]) => {
        const el = optEls[elKey];
        if (el) {
            const eventName = el.tagName === 'SELECT' ? 'change' : 'input';
            el.addEventListener(eventName, () => {
                settings[settingKey] = el.value;
                saveSettings();
                updatePreview();
            });
        }
    });

    if (optEls.uppercaseName) {
        optEls.uppercaseName.addEventListener('change', () => {
            settings.uppercaseName = Boolean(optEls.uppercaseName.checked);
            saveSettings();
            updatePreview();
        });
    }

    const boldMap = [
        ['boldName', 'name'],
        ['boldSinhala', 'sinhala'],
        ['boldSpecs', 'specs'],
        ['boldPrice', 'price'],
        ['boldStoreName', 'storeName'],
    ];

    boldMap.forEach(([elKey, settingKey]) => {
        const el = optEls[elKey];
        if (el) {
            el.addEventListener('change', () => {
                settings.bold[settingKey] = Boolean(el.checked);
                saveSettings();
                updatePreview();
            });
        }
    });

    const elementScaleMap = [
        ['scaleName', 'name', 60, 160, 100],
        ['scaleSinhala', 'sinhala', 60, 160, 100],
        ['scaleSpecs', 'specs', 60, 160, 100],
        ['scalePrice', 'price', 60, 160, 100],
        ['scaleStore', 'store', 60, 160, 100],
        ['scaleBarcodeH', 'barcodeHeight', 50, 200, 100],
        ['scaleBarcodeW', 'barcodeWidth', 50, 100, 92],
    ];

    elementScaleMap.forEach(([elKey, settingKey, min, max, fallback]) => {
        const el = optEls[elKey];
        if (el) {
            el.addEventListener('input', () => {
                const parsed = Number.parseFloat(el.value);
                if (Number.isFinite(parsed)) {
                    settings.elementScale[settingKey] = Math.round(clampNumber(parsed, min, max, fallback));
                    saveSettings();
                    updatePreview();
                }
            });
            el.addEventListener('change', () => {
                const clamped = Math.round(clampNumber(el.value, min, max, fallback));
                settings.elementScale[settingKey] = clamped;
                el.value = String(clamped);
                saveSettings();
                updatePreview();
            });
        }
    });

    // Initialize settings, size, rotation, and draft (DB saved settings take precedence across devices/reloads)
    const savedDbRecord = readSavedDbSettings();
    let initialSize = DEFAULT_LABEL_SIZE;
    let initialRotation = DEFAULT_LABEL_ROTATION;

    if (savedDbRecord) {
        settings = mergeSettings(savedDbRecord.settings);
        if (savedDbRecord.size_key && (savedDbRecord.size_key === 'custom' || LABEL_SIZES[savedDbRecord.size_key])) {
            initialSize = savedDbRecord.size_key;
        }
        if (savedDbRecord.rotation && VALID_ROTATIONS.has(String(savedDbRecord.rotation))) {
            initialRotation = String(savedDbRecord.rotation);
        }
        if (elRegNo && typeof savedDbRecord.reg_no === 'string' && savedDbRecord.reg_no.trim() !== '') {
            elRegNo.value = savedDbRecord.reg_no.trim();
        }
        currentSizeKey = initialSize;
        currentRotation = initialRotation;
        persistLocalPrinterState();
        setDbBadgeState('saved');
    } else {
        settings = loadSettings();
        try {
            const storedSize = localStorage.getItem(LABEL_SIZE_STORAGE_KEY);
            if (storedSize && (storedSize === 'custom' || LABEL_SIZES[storedSize])) {
                initialSize = storedSize;
            }
            const storedRotation = localStorage.getItem(LABEL_ROTATION_STORAGE_KEY);
            if (storedRotation && VALID_ROTATIONS.has(storedRotation)) {
                initialRotation = storedRotation;
            }
        } catch (err) {
            // Ignore localStorage access restrictions
        }
        setDbBadgeState('default');
    }

    syncControlsFromSettings();

    if (elLabelSize) {
        elLabelSize.value = initialSize;
        applyLabelSize(initialSize);

        elLabelSize.addEventListener('change', () => {
            const nextSize = elLabelSize.value;
            applyLabelSize(nextSize);
            saveSettings(true);
        });
    } else {
        applyLabelSize(initialSize);
    }

    if (elLabelRotation) {
        elLabelRotation.value = initialRotation;
        applyLabelRotation(initialRotation);

        elLabelRotation.addEventListener('change', () => {
            const nextRotation = elLabelRotation.value;
            applyLabelRotation(nextRotation);
            saveSettings(true);
        });
    } else {
        applyLabelRotation(initialRotation);
    }

    restoreDraft();
    updatePreview();
    updateQtyHint();
    loadCatalog();
})();

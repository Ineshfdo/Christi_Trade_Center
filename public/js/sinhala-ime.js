(() => {
    if (window.__ctcSinhalaImeLoaded) {
        return;
    }
    window.__ctcSinhalaImeLoaded = true;

    const VOWEL_INDEPENDENT = [
        ['aee', 'ඈ'],
        ['aae', 'ඈ'],
        ['AA', 'ඈ'],
        ['aa', 'ආ'],
        ['ae', 'ඇ'],
        ['ee', 'ඊ'],
        ['ii', 'ඊ'],
        ['uu', 'ඌ'],
        ['ea', 'ඒ'],
        ['ey', 'ඒ'],
        ['oo', 'ඕ'],
        ['oa', 'ඕ'],
        ['ai', 'ඓ'],
        ['au', 'ඖ'],
        ['ou', 'ඖ'],
        ['ru', 'ඍ'],
        ['A', 'ඇ'],
        ['E', 'ඒ'],
        ['I', 'ඊ'],
        ['O', 'ඕ'],
        ['U', 'ඌ'],
        ['a', 'අ'],
        ['e', 'එ'],
        ['i', 'ඉ'],
        ['o', 'ඔ'],
        ['u', 'උ'],
    ];

    const VOWEL_MATRA = [
        ['aee', '\u0DD1'], // ෑ
        ['aae', '\u0DD1'], // ෑ
        ['AA', '\u0DD1'],
        ['aa', '\u0DCF'],  // ා
        ['ae', '\u0DD0'],  // ැ
        ['ee', '\u0DD3'],  // ී
        ['ii', '\u0DD3'],  // ී
        ['uu', '\u0DD6'],  // ූ
        ['ea', '\u0DDA'],  // ේ
        ['ey', '\u0DDA'],  // ේ
        ['oo', '\u0DDD'],  // ෝ
        ['oa', '\u0DDD'],  // ෝ
        ['ai', '\u0DDB'],  // ෛ
        ['au', '\u0DDE'],  // ෞ
        ['ou', '\u0DDE'],  // ෞ
        ['ru', '\u0DD8'],  // ෘ
        ['A', '\u0DD0'],   // ැ
        ['E', '\u0DDA'],   // ේ
        ['I', '\u0DD3'],   // ී
        ['O', '\u0DDD'],   // ෝ
        ['U', '\u0DD6'],   // ූ
        ['a', ''],         // inherent vowel
        ['e', '\u0DD9'],   // ෙ
        ['i', '\u0DD2'],   // ි
        ['o', '\u0DDC'],   // ො
        ['u', '\u0DD4'],   // ු
    ];

    const CONSONANTS = [
        ['nnd', 'ඳ'],
        ['ndh', 'ඳ'],
        ['nng', 'ඟ'],
        ['ksh', 'ක්ෂ'],
        ['Ch', 'ඡ'],
        ['ch', 'ච'],
        ['Sh', 'ෂ'],
        ['sh', 'ශ'],
        ['Th', 'ථ'],
        ['th', 'ත'],
        ['Dh', 'ධ'],
        ['dh', 'ද'],
        ['bh', 'භ'],
        ['ph', 'ඵ'],
        ['kh', 'ඛ'],
        ['gh', 'ඝ'],
        ['jh', 'ඣ'],
        ['nj', 'ඤ'],
        ['ng', 'ඟ'],
        ['nd', 'ඬ'],
        ['mb', 'ඹ'],
        ['gn', 'ඥ'],
        ['k', 'ක'],
        ['g', 'ග'],
        ['c', 'ච'],
        ['j', 'ජ'],
        ['T', 'ඨ'],
        ['t', 'ට'],
        ['D', 'ඪ'],
        ['d', 'ඩ'],
        ['N', 'ණ'],
        ['n', 'න'],
        ['p', 'ප'],
        ['P', 'ඵ'],
        ['b', 'බ'],
        ['B', 'භ'],
        ['m', 'ම'],
        ['y', 'ය'],
        ['r', 'ර'],
        ['L', 'ළ'],
        ['l', 'ල'],
        ['v', 'ව'],
        ['w', 'ව'],
        ['S', 'ෂ'],
        ['s', 'ස'],
        ['h', 'හ'],
        ['f', 'ෆ'],
        ['q', 'ක්ව'],
        ['z', 'ස'],
    ];

    const SPECIALS = [
        ['x', 'ං'],
        ['X', 'ං'],
        ['H', 'ඃ'],
    ];

    function matchPrefix(str, pos, table) {
        for (let i = 0; i < table.length; i++) {
            const key = table[i][0];
            if (str.startsWith(key, pos)) {
                return { key, val: table[i][1], len: key.length };
            }
        }
        return null;
    }

    function transliterateSinglish(input) {
        let out = '';
        let pos = 0;
        const len = input.length;

        while (pos < len) {
            const spec = matchPrefix(input, pos, SPECIALS);
            if (spec) {
                out += spec.val;
                pos += spec.len;
                continue;
            }

            const cons = matchPrefix(input, pos, CONSONANTS);
            if (cons) {
                out += cons.val;
                pos += cons.len;

                // Handle conjunct Rakaransaya (Consonant + r) or Yansaya (Consonant + y) when a vowel follows
                if (pos < len && (input[pos] === 'r' || input[pos] === 'y')) {
                    const nextCons = input[pos] === 'r' ? 'ර' : 'ය';
                    const afterJoiner = pos + 1;
                    if (afterJoiner < len && matchPrefix(input, afterJoiner, VOWEL_MATRA)) {
                        out += '\u0DCA\u200D' + nextCons;
                        pos += 1;
                    }
                }

                const vowel = matchPrefix(input, pos, VOWEL_MATRA);
                if (vowel) {
                    out += vowel.val;
                    pos += vowel.len;
                } else {
                    out += '\u0DCA'; // al-lakuna (්)
                }
                continue;
            }

            const indep = matchPrefix(input, pos, VOWEL_INDEPENDENT);
            if (indep) {
                out += indep.val;
                pos += indep.len;
                continue;
            }

            out += input[pos];
            pos += 1;
        }

        return out;
    }

    const STORAGE_KEY = 'ctc_sinhala_ime_enabled';
    let enabled = false;
    try {
        enabled = localStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {
        enabled = false;
    }
    let lastEditable = null;
    let session = {
        el: null,
        start: 0,
        committedLen: 0,
        latin: '',
    };

    function resetSession() {
        session.el = null;
        session.start = 0;
        session.committedLen = 0;
        session.latin = '';
        updateWidgetPreview();
    }

    function isEligibleInput(el) {
        if (!el || el.readOnly || el.disabled) {
            return false;
        }
        const tag = el.tagName;
        if (tag === 'TEXTAREA') {
            return true;
        }
        if (tag === 'INPUT') {
            const type = (el.type || 'text').toLowerCase();
            return type === 'text' || type === 'search' || type === '';
        }
        return false;
    }

    function spliceInputValue(el, start, deleteLen, replacement) {
        const val = el.value || '';
        const before = val.slice(0, start);
        const after = val.slice(start + deleteLen);
        el.value = before + replacement + after;
        const caret = start + replacement.length;
        if (typeof el.setSelectionRange === 'function') {
            el.setSelectionRange(caret, caret);
        }
        el.dispatchEvent(new Event('input', { bubbles: true }));
    }

    // Permanent clickable Sinhala (F2) toggle button(s) + fallback top-right pill
    const styleEl = document.createElement('style');
    styleEl.textContent = `
        .ctc-si-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            user-select: none;
        }
        .ctc-si-toggle-btn .ctc-si-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #94a3b8;
            flex-shrink: 0;
            transition: background 0.15s ease, box-shadow 0.15s ease;
        }
        .ctc-si-toggle-btn.is-active {
            background: #f0fdf4 !important;
            border-color: #86efac !important;
            color: #15803d !important;
        }
        .ctc-si-toggle-btn.is-active .ctc-si-dot {
            background: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.18);
        }
        .ctc-si-kbd {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 0 5px;
            line-height: 1.45;
        }
        .ctc-si-toggle-btn.is-active .ctc-si-kbd {
            color: #15803d;
            background: #ffffff;
            border-color: #86efac;
        }
        .ctc-si-float-btn {
            position: fixed;
            top: 14px;
            right: 16px;
            z-index: 95;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Nirmala UI", sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            cursor: pointer;
        }
        .ctc-si-panel {
            position: fixed;
            top: 54px;
            right: 16px;
            z-index: 96;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Nirmala UI", sans-serif;
            color: #0f172a;
            display: none;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
        }
        .ctc-si-panel.is-open {
            display: inline-flex;
        }
    `;
    document.head.appendChild(styleEl);

    const hasInlineToggle = document.querySelectorAll('[data-sinhala-ime-toggle]').length > 0;
    if (!hasInlineToggle) {
        const floatBtn = document.createElement('button');
        floatBtn.type = 'button';
        floatBtn.className = 'ctc-si-toggle-btn ctc-si-float-btn';
        floatBtn.setAttribute('data-sinhala-ime-toggle', '');
        floatBtn.setAttribute('aria-pressed', 'false');
        floatBtn.title = 'Sinhala Keyboard ON/OFF (F2)';
        document.body.appendChild(floatBtn);
    }

    // Small live Singlish preview badge shown only while actively composing a word
    const panel = document.createElement('div');
    panel.className = 'ctc-si-panel';
    const previewLabel = document.createElement('span');
    panel.appendChild(previewLabel);
    document.body.appendChild(panel);

    function populateToggleButton(btn) {
        while (btn.firstChild) {
            btn.removeChild(btn.firstChild);
        }
        const dot = document.createElement('span');
        dot.className = 'ctc-si-dot';
        const txt = document.createElement('span');
        txt.textContent = 'සිංහල';
        const kbd = document.createElement('kbd');
        kbd.className = 'ctc-si-kbd';
        kbd.textContent = 'F2';
        btn.appendChild(dot);
        btn.appendChild(txt);
        btn.appendChild(kbd);
    }

    function updateWidgetPreview() {
        if (enabled && session.latin) {
            previewLabel.textContent = `${session.latin} → ${transliterateSinglish(session.latin)}`;
            panel.classList.add('is-open');
        } else {
            panel.classList.remove('is-open');
        }
    }

    function syncToggleButtons() {
        document.querySelectorAll('[data-sinhala-ime-toggle]').forEach((btn) => {
            if (!btn.dataset.siInit) {
                populateToggleButton(btn);
                btn.dataset.siInit = '1';
                btn.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    setEnabled(!enabled);
                });
            }
            btn.classList.toggle('is-active', enabled);
            btn.setAttribute('aria-pressed', enabled ? 'true' : 'false');
        });
    }

    function setEnabled(next) {
        enabled = Boolean(next);
        try {
            localStorage.setItem(STORAGE_KEY, enabled ? '1' : '0');
        } catch (e) {
            // Ignore storage quota / privacy mode errors
        }
        resetSession();
        syncToggleButtons();
        if (isEligibleInput(lastEditable)) {
            lastEditable.focus();
        }
    }

    window.addEventListener('storage', (e) => {
        if (e.key === STORAGE_KEY) {
            enabled = e.newValue === '1';
            resetSession();
            syncToggleButtons();
        }
    });

    document.addEventListener('focusin', (e) => {
        if (isEligibleInput(e.target)) {
            if (session.el !== e.target) {
                resetSession();
            }
            lastEditable = e.target;
        }
    });

    document.addEventListener('click', (e) => {
        if (session.el && e.target === session.el) {
            resetSession();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'F2') {
            e.preventDefault();
            setEnabled(!enabled);
            return;
        }

        if (!enabled) {
            return;
        }

        const el = e.target;
        if (!isEligibleInput(el)) {
            return;
        }
        lastEditable = el;

        if (e.ctrlKey || e.metaKey || e.altKey) {
            return;
        }

        if (e.key === 'Backspace') {
            const selStart = typeof el.selectionStart === 'number' ? el.selectionStart : 0;
            const selEnd = typeof el.selectionEnd === 'number' ? el.selectionEnd : 0;
            if (
                session.el === el &&
                session.latin.length > 0 &&
                selStart === selEnd &&
                selStart === session.start + session.committedLen
            ) {
                e.preventDefault();
                session.latin = session.latin.slice(0, -1);
                const converted = session.latin.length > 0 ? transliterateSinglish(session.latin) : '';
                spliceInputValue(el, session.start, session.committedLen, converted);
                session.committedLen = converted.length;
                updateWidgetPreview();
            } else {
                resetSession();
            }
            return;
        }

        if (/^[a-zA-Z]$/.test(e.key)) {
            e.preventDefault();
            const selStart = typeof el.selectionStart === 'number' ? el.selectionStart : (el.value || '').length;
            const selEnd = typeof el.selectionEnd === 'number' ? el.selectionEnd : selStart;

            if (
                session.el !== el ||
                selStart !== selEnd ||
                selStart !== session.start + session.committedLen
            ) {
                if (selEnd > selStart) {
                    spliceInputValue(el, selStart, selEnd - selStart, '');
                }
                session.el = el;
                session.start = selStart;
                session.committedLen = 0;
                session.latin = '';
            }

            session.latin += e.key;
            const converted = transliterateSinglish(session.latin);
            spliceInputValue(el, session.start, session.committedLen, converted);
            session.committedLen = converted.length;
            updateWidgetPreview();
            return;
        }

        if (e.key.length === 1 || ['Enter', 'Tab', 'Escape', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(e.key)) {
            resetSession();
        }
    }, true);

    syncToggleButtons();
})();

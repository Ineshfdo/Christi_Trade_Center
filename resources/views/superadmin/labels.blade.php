<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Print Labels — {{ $shopName }}</title>
    <style>
        @font-face {
            font-family: 'Lobster';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url('{{ asset('fonts/lobster.woff2') }}') format('woff2');
        }

        @font-face {
            font-family: 'Plus Jakarta Sans';
            font-style: normal;
            font-weight: 400 800;
            font-display: swap;
            src: url('{{ asset('fonts/plus-jakarta-600.woff2') }}') format('woff2');
        }

        @font-face {
            font-family: 'Noto Sans Sinhala';
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url('{{ asset('fonts/noto-sans-sinhala.woff2') }}') format('woff2');
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        :root {
            --bg-canvas: #f6f8fa;
            --bg-surface: #ffffff;
            --bg-muted: #f8fafc;
            --border: #e5e7eb;
            --border-strong: #d1d5db;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent: #15803d;
            --accent-hover: #166534;
            --accent-soft: #f0fdf4;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --shadow-card: 0 8px 28px rgba(15, 23, 42, 0.08);
            --radius: 10px;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            background: var(--bg-canvas);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
            line-height: 1.45;
        }

        .page-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation Bar (matches POS header) */
        .topbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-flag {
            width: 56px;
            height: 36px;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .brand-flag-bar {
            flex: 1;
        }

        .brand-flag-bar.green { background: #009246; }
        .brand-flag-bar.white { background: #ffffff; }
        .brand-flag-bar.red { background: #C8102E; }

        .brand-wordmark {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-christi {
            font-family: 'Lobster', cursive;
            font-size: 28px;
            line-height: 1.05;
            font-weight: 400;
            letter-spacing: 0.025em;
            color: #111827;
        }

        .brand-subname {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            line-height: 1.25;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #2C7A2C;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-pill {
            font-size: 11px;
            font-weight: 600;
            color: var(--accent);
            background: var(--accent-soft);
            border: 1px solid #bbf7d0;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 34px;
            padding: 0 13px;
            border-radius: 7px;
            border: 1px solid var(--border-strong);
            background: var(--bg-surface);
            color: var(--text-primary);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.12s ease, border-color 0.12s ease;
        }

        .btn:hover {
            background: #f1f5f9;
        }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .btn-active {
            background: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }

        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        /* Main Card Container */
        .main-content {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 22px 16px 32px;
        }

        .label-window {
            width: 100%;
            max-width: 760px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .window-header {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .window-title-group {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .window-title-icon {
            color: var(--accent);
            display: inline-flex;
        }

        .win-close-btn {
            width: 36px;
            height: 28px;
            border-radius: 5px;
            background: #e81123;
            border: none;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.12s ease;
            flex-shrink: 0;
        }

        .win-close-btn:hover,
        .win-close-btn:focus-visible {
            background: #c50f1f;
            outline: none;
        }

        .window-body {
            padding: 18px 20px 14px;
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .status-banner {
            display: none;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .status-banner.is-visible {
            display: block;
        }

        .status-banner.is-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .status-banner.is-success {
            background: var(--accent-soft);
            border-color: #bbf7d0;
            color: #166534;
        }

        .status-banner.is-error {
            background: var(--danger-soft);
            border-color: #fecaca;
            color: #991b1b;
        }

        .form-row {
            display: grid;
            grid-template-columns: 98px 1fr;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .form-label {
            text-align: right;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-primary);
            user-select: none;
        }

        .field-inline {
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
        }

        .field-grow {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        .input {
            width: 100%;
            height: 34px;
            padding: 6px 10px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 13px;
            outline: none;
            transition: border-color 0.12s ease, box-shadow 0.12s ease;
        }

        .input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2.5px rgba(21, 128, 61, 0.14);
        }

        .input-short {
            max-width: 240px;
        }

        .input-code-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-icon-search {
            width: 38px;
            height: 34px;
            padding: 0;
            border-radius: 6px;
            border: 1px solid var(--border-strong);
            background: #f8fafc;
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
        }

        .btn-icon-search:hover {
            background: #e2e8f0;
            color: var(--text-primary);
        }

        /* Live Search Dropdown under Item Code */
        .search-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            z-index: 40;
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
            max-height: 260px;
            overflow-y: auto;
        }

        .search-dropdown.is-open {
            display: block;
        }

        .search-item {
            width: 100%;
            text-align: left;
            padding: 8px 11px;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 12.5px;
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .search-item:hover,
        .search-item.is-active {
            background: var(--accent-soft);
        }

        .search-item-main {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .search-item-name {
            font-weight: 600;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-item-meta {
            font-size: 11px;
            color: var(--text-muted);
        }

        .search-item-price {
            font-weight: 700;
            color: var(--accent);
            white-space: nowrap;
        }

        .search-empty {
            padding: 12px;
            font-size: 12px;
            color: var(--text-muted);
            text-align: center;
        }

        /* Lower two-column area: Left Fields + Right Label Preview Box */
        .lower-split {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 16px;
            margin-top: 2px;
            align-items: stretch;
        }

        .lower-fields {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .lower-fields .form-row {
            grid-template-columns: 98px 1fr;
        }

        .preview-panel {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .preview-box {
            flex: 1;
            min-height: 240px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background: #fafafa;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .preview-box.is-rotated-90 {
            min-height: 300px;
        }

        /* Realistic sticker preview matching physical POS label */
        .label-sticker {
            width: 100%;
            max-width: 292px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 10px 12px 9px;
            color: #0f172a;
            font-family: 'Noto Sans Sinhala', 'Iskoola Pota', 'Nirmala UI', Arial, sans-serif;
            font-weight: 400;
            display: flex;
            flex-direction: column;
            gap: 2px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        }

        .sticker-name {
            font-size: 15px;
            font-weight: 400;
            color: #0f172a;
            text-align: center;
            text-transform: uppercase;
            line-height: 1.16;
            letter-spacing: 0.01em;
            word-break: break-word;
        }

        .sticker-sinhala {
            font-size: 13.5px;
            font-weight: 400;
            color: #0f172a;
            text-align: center;
            line-height: 1.22;
            min-height: 17px;
            margin-bottom: 3px;
        }

        .sticker-specs {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.24;
            color: #0f172a;
        }

        .sticker-specs td {
            padding-top: 0.5px;
            padding-bottom: 0.5px;
            vertical-align: baseline;
            font-weight: 400;
        }

        .sticker-spec-si {
            white-space: nowrap;
            padding-right: 3px;
        }

        .sticker-spec-en {
            white-space: nowrap;
            padding-right: 3px;
        }

        .sticker-spec-colon {
            white-space: nowrap;
            padding-right: 5px;
            text-align: center;
        }

        .sticker-spec-val {
            width: 100%;
            font-weight: 400;
            word-break: break-word;
        }

        .sticker-mrp-pill {
            margin: 5px 2px 4px;
            border: 1px solid #0f172a;
            border-radius: 999px;
            padding: 3px 10px 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 13.5px;
            font-weight: 400;
            color: #0f172a;
            line-height: 1.15;
        }

        .sticker-mrp-value {
            font-weight: 600;
        }

        .sticker-store {
            text-align: center;
            color: #0f172a;
            line-height: 1.18;
            margin-bottom: 2px;
        }

        .sticker-store-name {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .sticker-store-addr {
            font-size: 10px;
            font-weight: 400;
            text-transform: uppercase;
        }

        .sticker-store-meta {
            font-size: 9.2px;
            font-weight: 400;
        }

        .sticker-barcode-wrap {
            margin-top: 2px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sticker-barcode-svg {
            width: 92%;
            height: 30px;
            display: block;
            margin: 0 auto;
        }

        .printer-bar {
            font-size: 11.5px;
            color: var(--text-secondary);
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .printer-select {
            height: 28px;
            padding: 2px 8px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 600;
            outline: none;
        }

        /* Window Footer Buttons */
        .window-footer {
            background: #f8fafc;
            border-top: 1px solid var(--border);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .footer-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Hidden Print Sheet for @media print */
        .print-sheet {
            display: none;
        }

        @media (max-width: 680px) {
            .lower-split {
                grid-template-columns: 1fr;
            }
            .form-row,
            .lower-fields .form-row {
                grid-template-columns: 84px 1fr;
            }
            .input-short {
                max-width: none;
            }
        }

        .qty-hint {
            margin-top: 3px;
            font-size: 11px;
            font-weight: 600;
            color: var(--accent);
        }

        /* Print Styles for Xprinter XP-H400B (203 DPI Thermal Transfer Labels) */
        @media print {
            /* Keep size: auto so Chromium does not treat 102x50mm (width > height) as Landscape and auto-rotate 90deg onto Portrait thermal media. */
            @page {
                size: auto;
                margin: 0mm;
            }
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                width: var(--print-page-w, 102mm) !important;
                height: auto !important;
                min-height: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .page-shell {
                display: none !important;
            }
            .print-sheet {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: var(--print-page-w, 102mm) !important;
            }
            .print-sheet .print-row {
                display: grid;
                grid-template-columns: repeat(var(--print-cols, 2), minmax(0, 1fr));
                column-gap: var(--print-col-gap, 2mm);
                align-items: start;
                align-content: start;
                width: var(--print-page-w, 102mm);
                height: var(--print-row-h, 48mm);
                margin: 0;
                padding: 0;
                overflow: hidden;
                break-inside: avoid;
                page-break-inside: avoid;
                break-after: page;
                page-break-after: always;
            }
            .print-sheet .print-row:last-child {
                break-after: auto;
                page-break-after: auto;
            }
            .print-sheet .print-cell {
                position: relative;
                width: 100%;
                height: var(--print-row-h, 48mm);
                overflow: hidden;
            }
            .print-sheet .label-sticker {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                width: 100%;
                height: 100%;
                max-width: none;
                border: none;
                border-radius: 0;
                box-shadow: none;
                padding: 1mm 1.5mm 0.8mm;
                margin: 0;
                gap: 0;
                overflow: hidden;
                color: #000000;
                background: #ffffff;
                font-weight: 400;
                transform-origin: center center;
            }
            .print-sheet[data-rotation="180"] .label-sticker {
                transform: rotate(180deg);
            }
            .print-sheet[data-rotation="90"] .label-sticker,
            .print-sheet[data-rotation="-90"] .label-sticker {
                position: absolute;
                top: 50%;
                left: 50%;
                width: var(--print-row-h, 48mm);
                height: var(--print-col-w, 50mm);
                transform: translate(-50%, -50%) rotate(var(--print-rotate-deg, 0deg));
            }
            .print-sheet .sticker-name {
                font-size: 9.2pt;
                font-weight: 400;
                line-height: 1.12;
                margin-bottom: 0.5px;
            }
            .print-sheet .sticker-sinhala {
                font-size: 8.4pt;
                font-weight: 400;
                line-height: 1.15;
                min-height: 0;
                margin-bottom: 1.5px;
            }
            .print-sheet .sticker-sinhala:empty {
                display: none;
            }
            .print-sheet .sticker-specs {
                width: 100%;
                font-size: 7.3pt;
                font-weight: 400;
                line-height: 1.16;
            }
            .print-sheet .sticker-specs td {
                padding-top: 0.2px;
                padding-bottom: 0.2px;
            }
            .print-sheet .sticker-spec-si,
            .print-sheet .sticker-spec-en,
            .print-sheet .sticker-spec-colon,
            .print-sheet .sticker-spec-val {
                font-weight: 400;
            }
            .print-sheet .sticker-spec-si {
                padding-right: 2px;
            }
            .print-sheet .sticker-spec-en {
                padding-right: 2.5px;
            }
            .print-sheet .sticker-spec-colon {
                padding-right: 3.5px;
            }
            .print-sheet .sticker-mrp-pill {
                margin: 2px 0.4mm 1.5px;
                padding: 1.6px 6px 1.2px;
                border: 1px solid #000000;
                font-size: 8.4pt;
                font-weight: 400;
                line-height: 1.12;
            }
            .print-sheet .sticker-mrp-value {
                font-weight: 600;
            }
            .print-sheet .sticker-store {
                margin-bottom: 1px;
                line-height: 1.12;
            }
            .print-sheet .sticker-store-name {
                font-size: 7.5pt;
                font-weight: 600;
                line-height: 1.12;
            }
            .print-sheet .sticker-store-addr {
                font-size: 6.1pt;
                font-weight: 400;
                line-height: 1.12;
            }
            .print-sheet .sticker-store-meta {
                font-size: 5.5pt;
                font-weight: 400;
                line-height: 1.12;
                white-space: nowrap;
            }
            .print-sheet .sticker-barcode-wrap {
                margin-top: 1px;
            }
            .print-sheet .sticker-barcode-svg {
                width: 92%;
                height: 18px;
                margin: 0 auto;
                shape-rendering: crispEdges;
            }
            .print-sheet.is-medium .label-sticker {
                padding: 0.9mm 1.4mm 0.7mm;
            }
            .print-sheet.is-medium .sticker-name {
                font-size: 7.6pt;
                line-height: 1.1;
            }
            .print-sheet.is-medium .sticker-sinhala {
                font-size: 6.8pt;
                line-height: 1.14;
                margin-bottom: 1px;
            }
            .print-sheet.is-medium .sticker-specs {
                font-size: 6.1pt;
                line-height: 1.12;
            }
            .print-sheet.is-medium .sticker-mrp-pill {
                margin: 1.2px 0.4mm;
                padding: 1.1px 5px 0.7px;
                font-size: 7pt;
            }
            .print-sheet.is-medium .sticker-store-name {
                font-size: 6.4pt;
            }
            .print-sheet.is-medium .sticker-store-addr {
                font-size: 5.1pt;
            }
            .print-sheet.is-medium .sticker-store-meta {
                font-size: 4.7pt;
            }
            .print-sheet.is-medium .sticker-barcode-svg {
                width: 92%;
                height: 14px;
            }
            .print-sheet.is-compact .label-sticker {
                padding: 0.7mm 1.2mm 0.6mm;
            }
            .print-sheet.is-compact .sticker-name {
                font-size: 6.4pt;
                line-height: 1.08;
            }
            .print-sheet.is-compact .sticker-sinhala {
                font-size: 5.8pt;
                line-height: 1.12;
                margin-bottom: 0.5px;
            }
            .print-sheet.is-compact .sticker-specs {
                font-size: 5.1pt;
                line-height: 1.08;
            }
            .print-sheet.is-compact .sticker-mrp-pill {
                margin: 0.8px 0.4mm;
                padding: 0.7px 4px 0.4px;
                font-size: 6pt;
            }
            .print-sheet.is-compact .sticker-store-name {
                font-size: 5.4pt;
            }
            .print-sheet.is-compact .sticker-store-addr {
                font-size: 4.4pt;
            }
            .print-sheet.is-compact .sticker-store-meta {
                font-size: 4.1pt;
            }
            .print-sheet.is-compact .sticker-barcode-svg {
                width: 92%;
                height: 11px;
            }
        }
    </style>
    <script src="{{ asset('js/pos-labels.js') }}?v={{ file_exists(public_path('js/pos-labels.js')) ? filemtime(public_path('js/pos-labels.js')) : '1' }}" defer></script>
    <script src="{{ asset('js/sinhala-ime.js') }}" defer></script>
</head>
<body>
    <div
        id="labels-app"
        class="page-shell"
        data-catalog-url="{{ route('pos.catalog') }}"
        data-sinhala-save-url="{{ route('pos.labels.sinhala-name') }}"
        data-pos-url="{{ route('pos.index') }}"
        data-shop-name="{{ $shopName }}"
    >
        <header class="topbar">
            <div class="brand-wrap">
                <div class="brand-flag" aria-label="{{ $shopName }}">
                    <div class="brand-flag-bar green"></div>
                    <div class="brand-flag-bar white"></div>
                    <div class="brand-flag-bar red"></div>
                </div>
                <h1 class="brand-title">
                    <div class="brand-wordmark">
                        <span class="brand-christi">Christi</span>
                        <span class="brand-subname">Trade Center</span>
                    </div>
                    <span class="brand-pill">Print Labels</span>
                </h1>
            </div>
            <div class="topbar-actions">
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn">Admin Panel</a>
                @endif
                <a href="{{ route('pos.index') }}" class="btn btn-primary">Back to POS</a>
                <button type="button" class="btn ctc-si-toggle-btn" data-sinhala-ime-toggle title="Sinhala Keyboard ON/OFF (F2)" aria-pressed="false"></button>
            </div>
        </header>

        <main class="main-content">
            <form id="labels-form" class="label-window" autocomplete="off">
                <div class="window-header">
                    <div class="window-title-group">
                        <span class="window-title-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 9V2h12v7"></path>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                        </span>
                        <span>Print Labels</span>
                    </div>
                    <a href="{{ route('pos.index') }}" class="win-close-btn" data-clear-label-draft title="Close" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                            <path d="M2 2l8 8M10 2l-8 8"/>
                        </svg>
                    </a>
                </div>

                <div class="window-body">
                    <div id="status-banner" class="status-banner" role="status" aria-live="polite"></div>

                    <div class="form-row">
                        <label class="form-label" for="label-item-code">Item Code :</label>
                        <div class="field-inline">
                            <div class="field-grow">
                                <input
                                    id="label-item-code"
                                    type="text"
                                    class="input"
                                    placeholder="Type item code or product name to search..."
                                    aria-autocomplete="list"
                                    aria-controls="item-search-dropdown"
                                >
                                <div id="item-search-dropdown" class="search-dropdown" role="listbox"></div>
                            </div>
                            <button type="button" id="btn-search-item" class="btn-icon-search" title="Search product catalog" aria-label="Search product catalog">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="label-reg-no">Reg No :</label>
                        <div>
                            <input id="label-reg-no" type="text" class="input input-short" value="{{ $defaultRegNo }}" placeholder="26/3259">
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="label-name">Name :</label>
                        <div>
                            <input id="label-name" type="text" class="input" placeholder="Product name">
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="label-sinhala">Sinhala :</label>
                        <div>
                            <input id="label-sinhala" type="text" class="input" placeholder="සිංහල නම (optional)">
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label" for="label-code">Code :</label>
                        <div>
                            <input id="label-code" type="text" class="input input-short" placeholder="Barcode / SKU">
                        </div>
                    </div>

                    <div class="lower-split">
                        <div class="lower-fields">
                            <div class="form-row">
                                <label class="form-label" for="label-mf-date">MF Date :</label>
                                <input id="label-mf-date" type="date" max="9999-12-31" class="input">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-exp-date">EXP Date :</label>
                                <input id="label-exp-date" type="date" max="9999-12-31" class="input">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-batch-no">Batch No :</label>
                                <input id="label-batch-no" type="text" class="input" placeholder="Batch #">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-volume">Volume :</label>
                                <input id="label-volume" type="text" class="input" placeholder="e.g. 250G">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-ingred">Ingred :</label>
                                <input id="label-ingred" type="text" class="input" value="SEE ON PACK" placeholder="SEE ON PACK">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-price">Price :</label>
                                <input id="label-price" type="number" step="0.01" min="0" class="input" placeholder="0.00">
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="label-tag-qty">Tag Qty :</label>
                                <div>
                                    <input id="label-tag-qty" type="number" step="1" min="1" max="500" value="1" class="input">
                                    <div id="tag-qty-hint" class="qty-hint">Qty 1 = 2 labels (1 row)</div>
                                </div>
                            </div>
                        </div>

                        <div class="preview-panel">
                            <div class="preview-box" id="preview-box" aria-label="Label Preview">
                                <div class="label-sticker" id="preview-sticker">
                                    <div class="sticker-name" id="preview-name">SELECT A PRODUCT</div>
                                    <div class="sticker-sinhala" id="preview-sinhala"></div>
                                    <table class="sticker-specs">
                                        <tbody>
                                            <tr>
                                                <td class="sticker-spec-si">නිෂ්.දිනය</td>
                                                <td class="sticker-spec-en">/ MFD</td>
                                                <td class="sticker-spec-colon">:</td>
                                                <td class="sticker-spec-val" id="preview-mf">—</td>
                                            </tr>
                                            <tr>
                                                <td class="sticker-spec-si">කා.ඉ.දිනය</td>
                                                <td class="sticker-spec-en">/ EXP</td>
                                                <td class="sticker-spec-colon">:</td>
                                                <td class="sticker-spec-val" id="preview-exp">—</td>
                                            </tr>
                                            <tr>
                                                <td class="sticker-spec-si">කා.අංකය</td>
                                                <td class="sticker-spec-en">/ B.No</td>
                                                <td class="sticker-spec-colon">:</td>
                                                <td class="sticker-spec-val" id="preview-batch">—</td>
                                            </tr>
                                            <tr>
                                                <td class="sticker-spec-si">ප්‍රමාණය</td>
                                                <td class="sticker-spec-en">/ VOL</td>
                                                <td class="sticker-spec-colon">:</td>
                                                <td class="sticker-spec-val" id="preview-volume">—</td>
                                            </tr>
                                            <tr>
                                                <td class="sticker-spec-si">අඩංගු දෑ</td>
                                                <td class="sticker-spec-en">/ Ingred</td>
                                                <td class="sticker-spec-colon">:</td>
                                                <td class="sticker-spec-val" id="preview-ingred">SEE ON PACK</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="sticker-mrp-pill">
                                        <span>උ.සි.මිල / MRP : <span id="preview-price" class="sticker-mrp-value">0.00</span></span>
                                    </div>
                                    <div class="sticker-store">
                                        <div class="sticker-store-name">{{ strtoupper($shopName) }}</div>
                                        <div class="sticker-store-addr">{{ $shopAddress }}</div>
                                        <div class="sticker-store-meta">දුර TP : {{ $shopPhone }} &nbsp; ලි.අ / Reg No: <span id="preview-reg">{{ $defaultRegNo }}</span></div>
                                    </div>
                                    <div class="sticker-barcode-wrap">
                                        <svg id="preview-barcode" class="sticker-barcode-svg" viewBox="0 0 220 30" preserveAspectRatio="none" aria-hidden="true"></svg>
                                    </div>
                                </div>
                            </div>
                            <div class="printer-bar">
                                <span><strong>Label Printer:</strong> Xprinter XP-H400B (203 DPI)</span>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <label>
                                        Size:
                                        <select id="label-size-select" class="printer-select" aria-label="Label sticker size">
                                            <option value="50x50">50mm &times; 50mm (2 Labels / Row)</option>
                                            <option value="50x40">50mm &times; 40mm (1 Label / Row)</option>
                                            <option value="60x40">60mm &times; 40mm (1 Label / Row)</option>
                                            <option value="50x30">50mm &times; 30mm (1 Label / Row)</option>
                                        </select>
                                    </label>
                                    <label>
                                        Rotate:
                                        <select id="label-rotation-select" class="printer-select" aria-label="Label rotation angle">
                                            <option value="0">0&deg; (Upright)</option>
                                            <option value="90">90&deg; CW</option>
                                            <option value="-90">90&deg; CCW</option>
                                            <option value="180">180&deg;</option>
                                        </select>
                                    </label>
                                </div>
                                <div id="print-settings-hint" style="width: 100%; font-size: 10.5px; color: var(--text-muted);">
                                    Print settings: Layout: <strong>Portrait</strong> &middot; Paper size: <strong>102&times;50mm</strong> (or 100&times;50mm) &middot; Margins: <strong>None</strong> &middot; Scale: <strong>100%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="window-footer">
                    <a href="{{ route('pos.index') }}" class="btn" data-clear-label-draft>CLOSE</a>
                    <div class="footer-right">
                        <button type="button" id="btn-print-labels" class="btn btn-primary">PRINT</button>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <div id="print-sheet" class="print-sheet" aria-hidden="true"></div>
</body>
</html>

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

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .brand-link:hover {
            opacity: 0.85;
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
            max-width: 900px;
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: max-width 0.16s ease;
        }

        .label-window.is-customizing {
            max-width: 1440px;
        }

        .workspace-split {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }

        .label-window.is-customizing .workspace-split {
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
        }

        .workspace-main {
            display: flex;
            flex-direction: column;
            gap: 11px;
            min-width: 0;
        }

        .label-window.is-customizing .lower-split {
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 12px;
        }

        .label-window.is-customizing .lower-fields .form-row {
            grid-template-columns: 82px 1fr;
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
            min-height: 290px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background: #fafafa;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            overflow: auto;
        }

        .preview-box.is-rotated-90 {
            min-height: 310px;
        }

        .preview-sticker-frame {
            position: relative;
            width: var(--preview-frame-w, 285px);
            height: var(--preview-frame-h, 285px);
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            flex-shrink: 0;
            transition: width 0.14s ease, height 0.14s ease;
        }

        .preview-sticker-frame.has-print-border {
            border: 1.5px solid #0f172a;
        }

        .preview-offset-layer {
            position: relative;
            width: 100%;
            height: 100%;
            transform: translate(var(--preview-offset-x, 0px), var(--preview-offset-y, 0px));
        }

        /* Realistic sticker preview matching physical POS label */
        .label-sticker {
            width: 100%;
            height: 100%;
            background: transparent;
            padding: 10px 12px 9px;
            color: #0f172a;
            font-family: 'Noto Sans Sinhala', 'Iskoola Pota', 'Nirmala UI', Arial, sans-serif;
            font-weight: 400;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 2px;
            transform-origin: center center;
            transform: rotate(var(--print-rotate-deg, 0deg)) scale(var(--label-box-scale, 1));
        }

        .preview-sticker-frame[data-rotation="90"] .label-sticker,
        .preview-sticker-frame[data-rotation="-90"] .label-sticker {
            position: absolute;
            top: 50%;
            left: 50%;
            width: var(--preview-frame-h, 285px);
            height: var(--preview-frame-w, 285px);
            transform: translate(-50%, -50%) rotate(var(--print-rotate-deg, 0deg)) scale(var(--label-box-scale, 1));
        }

        .label-sticker.is-pad-tight {
            padding: 6px 8px 5px;
        }

        .label-sticker.is-pad-relaxed {
            padding: 14px 16px 12px;
        }

        .sticker-name {
            font-size: calc(15px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-name, 1));
            font-weight: var(--name-weight, 400);
            color: #0f172a;
            text-align: var(--name-align, center);
            text-transform: var(--name-transform, uppercase);
            line-height: 1.16;
            letter-spacing: 0.01em;
            word-break: break-word;
        }

        .sticker-sinhala {
            font-size: calc(13.5px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
            font-weight: var(--sinhala-weight, 400);
            color: #0f172a;
            text-align: center;
            line-height: 1.22;
            min-height: 0;
            margin-bottom: 2px;
        }

        .sticker-sinhala:empty {
            display: none;
        }

        .sticker-specs {
            width: 100%;
            border-collapse: collapse;
            font-size: calc(12px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
            font-weight: var(--specs-weight, 400);
            line-height: 1.22;
            color: #0f172a;
        }

        .sticker-specs td {
            padding-top: 0.5px;
            padding-bottom: 0.5px;
            vertical-align: baseline;
            font-weight: var(--specs-weight, 400);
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
            font-weight: var(--specs-weight, 400);
            word-break: break-word;
        }

        .sticker-custom-note {
            text-align: center;
            font-size: calc(11px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
            font-weight: 500;
            line-height: 1.18;
            color: #0f172a;
            word-break: break-word;
        }

        .sticker-mrp-pill {
            margin: 3px 2px 3px;
            border: 1px solid #0f172a;
            border-radius: 999px;
            padding: 3px 10px 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: calc(13.5px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-price, 1));
            font-weight: 400;
            color: #0f172a;
            line-height: 1.15;
        }

        .sticker-mrp-pill.no-border {
            border-color: transparent;
            padding-top: 1px;
            padding-bottom: 1px;
        }

        .sticker-mrp-value {
            font-weight: var(--price-weight, 600);
        }

        .sticker-store {
            text-align: center;
            color: #0f172a;
            line-height: 1.16;
            margin-bottom: 2px;
        }

        .sticker-store-name {
            font-size: calc(12px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            font-weight: var(--store-name-weight, 600);
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .sticker-store-addr {
            font-size: calc(10px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            font-weight: 400;
            text-transform: uppercase;
        }

        .sticker-store-meta {
            font-size: calc(9.2px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            font-weight: 400;
        }

        .sticker-barcode-wrap {
            margin-top: 1px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sticker-barcode-svg {
            width: var(--barcode-width, 92%);
            height: calc(30px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
            display: block;
            margin: 0 auto;
        }

        .sticker-barcode-text {
            margin-top: 1px;
            font-size: calc(9px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #0f172a;
            text-align: center;
            line-height: 1.1;
        }

        .preview-sticker-frame.is-medium .sticker-name {
            font-size: calc(12.5px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-name, 1));
        }
        .preview-sticker-frame.is-medium .sticker-sinhala {
            font-size: calc(11.2px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
        }
        .preview-sticker-frame.is-medium .sticker-specs {
            font-size: calc(10px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
        }
        .preview-sticker-frame.is-medium .sticker-mrp-pill {
            font-size: calc(11.2px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-price, 1));
            padding: 2px 8px 1.5px;
        }
        .preview-sticker-frame.is-medium .sticker-store-name {
            font-size: calc(10.2px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-medium .sticker-store-addr {
            font-size: calc(8.4px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-medium .sticker-store-meta {
            font-size: calc(7.8px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-medium .sticker-barcode-svg {
            height: calc(22px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
        }

        .preview-sticker-frame.is-compact .label-sticker {
            padding: 5px 8px 4px;
            gap: 1px;
        }
        .preview-sticker-frame.is-compact .sticker-name {
            font-size: calc(10.5px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-name, 1));
            line-height: 1.08;
        }
        .preview-sticker-frame.is-compact .sticker-sinhala {
            font-size: calc(9.5px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
            margin-bottom: 0;
        }
        .preview-sticker-frame.is-compact .sticker-specs {
            font-size: calc(8.4px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
            line-height: 1.08;
        }
        .preview-sticker-frame.is-compact .sticker-mrp-pill {
            font-size: calc(9.6px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-price, 1));
            padding: 1.5px 6px 1px;
            margin: 1.5px 1px;
        }
        .preview-sticker-frame.is-compact .sticker-store-name {
            font-size: calc(8.6px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-compact .sticker-store-addr {
            font-size: calc(7.1px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-compact .sticker-store-meta {
            font-size: calc(6.6px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-store, 1));
        }
        .preview-sticker-frame.is-compact .sticker-barcode-svg {
            height: calc(16px * var(--preview-font-ratio, 1) * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
        }

        .preview-overflow-hint {
            display: none;
            font-size: 11px;
            font-weight: 600;
            color: #b45309;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 3px 8px;
        }

        .preview-overflow-hint.is-visible {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .printer-bar {
            font-size: 11.5px;
            color: var(--text-secondary);
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 11px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .printer-bar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .printer-bar-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .printer-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .printer-select {
            width: 100%;
            height: 30px;
            padding: 2px 8px;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12px;
            font-weight: 600;
            outline: none;
        }

        .printer-summary-line {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-primary);
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 5px 9px;
        }

        .printer-size-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 10px;
        }

        @media (max-width: 520px) {
            .printer-size-grid {
                grid-template-columns: 1fr;
            }
        }

        .btn-mini {
            height: 26px;
            padding: 0 9px;
            border-radius: 6px;
            border: 1px solid var(--border-strong);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: background 0.12s ease, border-color 0.12s ease;
        }

        .btn-mini:hover {
            background: #f1f5f9;
        }

        .btn-mini-customize {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .btn-mini-customize:hover {
            background: #e2e8f0;
        }

        .btn-mini-customize.is-active {
            background: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }

        .btn-mini-save {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn-mini-save:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .btn-mini-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .save-badge {
            display: inline-flex;
            align-items: center;
            padding: 1px 7px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            border: 1px solid var(--border-strong);
            background: #ffffff;
            color: var(--text-muted);
        }

        .save-badge.is-saved {
            background: var(--accent-soft);
            border-color: #86efac;
            color: var(--accent-hover);
        }

        .save-badge.is-dirty {
            background: #fef3c7;
            border-color: #fcd34d;
            color: #92400e;
        }

        .custom-size-bar {
            display: none;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 7px 9px;
            background: #ffffff;
            border: 1px dashed var(--border-strong);
            border-radius: 6px;
            font-size: 11px;
        }

        .custom-size-bar.is-open {
            display: flex;
        }

        .custom-size-field {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .mini-num-input {
            width: 52px;
            height: 26px;
            padding: 2px 5px;
            border: 1px solid var(--border-strong);
            border-radius: 5px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 600;
            text-align: center;
            outline: none;
        }

        .mini-num-input:focus {
            border-color: var(--accent);
        }

        .nudge-controls-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
        }

        .nudge-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .nudge-label {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--text-secondary);
            user-select: none;
            white-space: nowrap;
        }

        .nudge-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3px;
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            padding: 2px 4px;
        }

        @media (max-width: 520px) {
            .nudge-controls-row {
                grid-template-columns: 1fr;
            }
        }

        .nudge-btn {
            width: 22px;
            height: 22px;
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background: #f8fafc;
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .nudge-btn:hover {
            background: var(--accent-soft);
            border-color: #86efac;
            color: var(--accent-hover);
        }

        .nudge-input {
            width: 44px;
            height: 22px;
            border: none;
            background: transparent;
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            outline: none;
            padding: 0;
            -moz-appearance: textfield;
        }

        .nudge-input::-webkit-outer-spin-button,
        .nudge-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .nudge-unit {
            font-size: 10px;
            color: var(--text-muted);
            padding-right: 2px;
            user-select: none;
        }

        /* Collapsible Label Customizer Panel (sits on Right side in Left-Right split) */
        .customize-panel {
            display: none;
            min-width: 0;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background: #f8fafc;
            padding: 12px 14px;
            flex-direction: column;
            gap: 11px;
        }

        .customize-panel.is-open {
            display: flex;
        }

        .customize-panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
        }

        .customize-panel-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .customize-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .customize-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 10px 11px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .customize-card.is-full {
            grid-column: 1 / -1;
        }

        .customize-card-title {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .customize-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .btn-mini-add {
            background: var(--accent-soft);
            border-color: #86efac;
            color: var(--accent-hover);
            font-weight: 700;
        }

        .btn-mini-add:hover {
            background: #dcfce7;
            border-color: #4ade80;
        }

        .custom-fields-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .custom-fields-empty {
            font-size: 11px;
            color: var(--text-muted);
        }

        .custom-field-row {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) minmax(0, 1.15fr) auto;
            gap: 6px;
            align-items: center;
        }

        .custom-field-row input[type="checkbox"] {
            accent-color: var(--accent);
            margin: 0;
            cursor: pointer;
        }

        .btn-mini-remove {
            width: 28px;
            height: 28px;
            padding: 0;
            border: 1px solid #fecaca;
            border-radius: 5px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-mini-remove:hover {
            background: #fee2e2;
            border-color: #f87171;
        }

        .custom-form-fields {
            display: none;
            flex-direction: column;
            gap: 9px;
        }

        .custom-form-fields.has-items {
            display: flex;
        }

        .check-chip-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .check-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border: 1px solid var(--border-strong);
            border-radius: 999px;
            background: #ffffff;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-primary);
            cursor: pointer;
            user-select: none;
        }

        .check-chip input {
            accent-color: var(--accent);
            margin: 0;
        }

        .cust-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .cust-field {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .cust-field.is-full {
            grid-column: 1 / -1;
        }

        .cust-field-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .cust-input,
        .cust-select {
            width: 100%;
            height: 30px;
            padding: 4px 8px;
            border: 1px solid var(--border-strong);
            border-radius: 5px;
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12px;
            outline: none;
        }

        .cust-input:focus,
        .cust-select:focus {
            border-color: var(--accent);
        }

        .typo-rows {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .typo-row {
            display: grid;
            grid-template-columns: 88px minmax(0, 1fr);
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            padding-bottom: 6px;
            border-bottom: 1px solid #f1f5f9;
        }

        .typo-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .typo-name {
            font-weight: 600;
            color: var(--text-primary);
            min-width: 0;
        }

        .typo-controls {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
            min-width: 0;
        }

        .typo-controls .mini-num-input {
            width: 46px;
            -moz-appearance: textfield;
        }

        .typo-controls .mini-num-input::-webkit-outer-spin-button,
        .typo-controls .mini-num-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .typo-inline-check {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            color: var(--text-secondary);
            cursor: pointer;
            user-select: none;
        }

        .typo-inline-check input {
            accent-color: var(--accent);
            margin: 0;
        }

        .customize-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            font-size: 11px;
            color: var(--text-muted);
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

        /* Confirmation Modal (matches POS dialog style) */
        .btn-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 80;
        }

        .modal-backdrop.is-hidden {
            display: none;
        }

        .modal-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }

        .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 11px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .modal-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .modal-body {
            padding: 16px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--text-primary);
        }

        .modal-footer {
            background: #f8fafc;
            border-top: 1px solid var(--border);
            padding: 11px 16px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        @media (max-width: 1160px) {
            .label-window.is-customizing .workspace-split {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 740px) {
            .lower-split,
            .label-window.is-customizing .lower-split {
                grid-template-columns: 1fr;
            }
            .customize-grid,
            .cust-form-grid {
                grid-template-columns: 1fr;
            }
            .form-row,
            .lower-fields .form-row,
            .label-window.is-customizing .lower-fields .form-row {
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
            .page-shell,
            .modal-backdrop {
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
                height: var(--print-cell-h, 48mm);
                overflow: visible;
            }
            .print-sheet .print-offset-layer {
                position: relative;
                width: 100%;
                height: 100%;
                transform: translate(var(--print-offset-x, 0mm), var(--print-offset-y, 0mm));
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
                background: transparent;
                font-weight: 400;
                transform-origin: center center;
                transform: scale(var(--label-box-scale, 1));
            }
            .print-sheet.has-print-border .label-sticker {
                border: 0.35mm solid #000000;
                border-radius: 1.5mm;
            }
            .print-sheet .label-sticker.is-pad-tight {
                padding: 0.5mm 0.9mm 0.4mm;
            }
            .print-sheet .label-sticker.is-pad-relaxed {
                padding: 1.8mm 2.2mm 1.4mm;
            }
            .print-sheet[data-rotation="180"] .label-sticker {
                transform: rotate(180deg) scale(var(--label-box-scale, 1));
            }
            .print-sheet[data-rotation="90"] .label-sticker,
            .print-sheet[data-rotation="-90"] .label-sticker {
                position: absolute;
                top: 50%;
                left: 50%;
                width: var(--print-cell-h, 48mm);
                height: var(--print-col-w, 50mm);
                transform: translate(-50%, -50%) rotate(var(--print-rotate-deg, 0deg)) scale(var(--label-box-scale, 1));
            }
            .print-sheet .sticker-name {
                font-size: calc(9.2pt * var(--label-font-scale, 1) * var(--el-scale-name, 1));
                font-weight: var(--name-weight, 400);
                line-height: 1.12;
                margin-bottom: 0.5px;
                text-align: var(--name-align, center);
                text-transform: var(--name-transform, uppercase);
            }
            .print-sheet .sticker-sinhala {
                font-size: calc(8.4pt * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
                font-weight: var(--sinhala-weight, 400);
                line-height: 1.15;
                min-height: 0;
                margin-bottom: 1.5px;
            }
            .print-sheet .sticker-sinhala:empty {
                display: none;
            }
            .print-sheet .sticker-specs {
                width: 100%;
                font-size: calc(7.3pt * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
                font-weight: var(--specs-weight, 400);
                line-height: 1.16;
            }
            .print-sheet .sticker-specs td {
                padding-top: 0.2px;
                padding-bottom: 0.2px;
                font-weight: var(--specs-weight, 400);
            }
            .print-sheet .sticker-spec-si,
            .print-sheet .sticker-spec-en,
            .print-sheet .sticker-spec-colon,
            .print-sheet .sticker-spec-val {
                font-weight: var(--specs-weight, 400);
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
            .print-sheet .sticker-custom-note {
                font-size: calc(6.8pt * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
                line-height: 1.12;
                color: #000000;
            }
            .print-sheet .sticker-mrp-pill {
                margin: 2px 0.4mm 1.5px;
                padding: 1.6px 6px 1.2px;
                border: 1px solid #000000;
                font-size: calc(8.4pt * var(--label-font-scale, 1) * var(--el-scale-price, 1));
                font-weight: 400;
                line-height: 1.12;
            }
            .print-sheet .sticker-mrp-pill.no-border {
                border-color: transparent;
                padding-top: 0.6px;
                padding-bottom: 0.6px;
            }
            .print-sheet .sticker-mrp-value {
                font-weight: var(--price-weight, 600);
            }
            .print-sheet .sticker-store {
                margin-bottom: 1px;
                line-height: 1.12;
            }
            .print-sheet .sticker-store-name {
                font-size: calc(7.5pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
                font-weight: var(--store-name-weight, 600);
                line-height: 1.12;
            }
            .print-sheet .sticker-store-addr {
                font-size: calc(6.1pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
                font-weight: 400;
                line-height: 1.12;
            }
            .print-sheet .sticker-store-meta {
                font-size: calc(5.5pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
                font-weight: 400;
                line-height: 1.12;
                white-space: nowrap;
            }
            .print-sheet .sticker-barcode-wrap {
                margin-top: 1px;
            }
            .print-sheet .sticker-barcode-svg {
                width: var(--barcode-width, 92%);
                height: calc(18px * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
                margin: 0 auto;
                shape-rendering: crispEdges;
            }
            .print-sheet .sticker-barcode-text {
                font-size: calc(5.5pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
                color: #000000;
            }
            .print-sheet.is-medium .label-sticker {
                padding: 0.9mm 1.4mm 0.7mm;
            }
            .print-sheet.is-medium .sticker-name {
                font-size: calc(7.6pt * var(--label-font-scale, 1) * var(--el-scale-name, 1));
                line-height: 1.1;
            }
            .print-sheet.is-medium .sticker-sinhala {
                font-size: calc(6.8pt * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
                line-height: 1.14;
                margin-bottom: 1px;
            }
            .print-sheet.is-medium .sticker-specs {
                font-size: calc(6.1pt * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
                line-height: 1.12;
            }
            .print-sheet.is-medium .sticker-mrp-pill {
                margin: 1.2px 0.4mm;
                padding: 1.1px 5px 0.7px;
                font-size: calc(7pt * var(--label-font-scale, 1) * var(--el-scale-price, 1));
            }
            .print-sheet.is-medium .sticker-store-name {
                font-size: calc(6.4pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-medium .sticker-store-addr {
                font-size: calc(5.1pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-medium .sticker-store-meta {
                font-size: calc(4.7pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-medium .sticker-barcode-svg {
                width: var(--barcode-width, 92%);
                height: calc(14px * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
            }
            .print-sheet.is-compact .label-sticker {
                padding: 0.7mm 1.2mm 0.6mm;
            }
            .print-sheet.is-compact .sticker-name {
                font-size: calc(6.4pt * var(--label-font-scale, 1) * var(--el-scale-name, 1));
                line-height: 1.08;
            }
            .print-sheet.is-compact .sticker-sinhala {
                font-size: calc(5.8pt * var(--label-font-scale, 1) * var(--el-scale-sinhala, 1));
                line-height: 1.12;
                margin-bottom: 0.5px;
            }
            .print-sheet.is-compact .sticker-specs {
                font-size: calc(5.1pt * var(--label-font-scale, 1) * var(--el-scale-specs, 1));
                line-height: 1.08;
            }
            .print-sheet.is-compact .sticker-mrp-pill {
                margin: 0.8px 0.4mm;
                padding: 0.7px 4px 0.4px;
                font-size: calc(6pt * var(--label-font-scale, 1) * var(--el-scale-price, 1));
            }
            .print-sheet.is-compact .sticker-store-name {
                font-size: calc(5.4pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-compact .sticker-store-addr {
                font-size: calc(4.4pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-compact .sticker-store-meta {
                font-size: calc(4.1pt * var(--label-font-scale, 1) * var(--el-scale-store, 1));
            }
            .print-sheet.is-compact .sticker-barcode-svg {
                width: var(--barcode-width, 92%);
                height: calc(11px * var(--label-font-scale, 1) * var(--el-scale-barcode-h, 1));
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
        data-settings-save-url="{{ route('pos.labels.settings.save') }}"
        data-settings-reset-url="{{ route('pos.labels.settings.reset') }}"
        data-pos-url="{{ route('pos.index') }}"
        data-shop-name="{{ $shopName }}"
        data-shop-address="{{ $shopAddress }}"
        data-shop-phone="{{ $shopPhone }}"
        data-default-reg-no="{{ $defaultRegNo }}"
        data-factory-reg-no="26/3259"
    >
        <header class="topbar">
            <div class="brand-wrap">
                <a href="{{ route('pos.index') }}" class="brand-link" title="Go to POS" aria-label="{{ $shopName }} — Go to POS">
                    <span class="brand-flag" aria-hidden="true">
                        <span class="brand-flag-bar green"></span>
                        <span class="brand-flag-bar white"></span>
                        <span class="brand-flag-bar red"></span>
                    </span>
                    <span class="brand-wordmark">
                        <span class="brand-christi">Christi</span>
                        <span class="brand-subname">Trade Center</span>
                    </span>
                </a>
                <h1 class="brand-title">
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

                    <div class="workspace-split" id="workspace-split">
                        <div class="workspace-main">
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

                            <div id="custom-form-fields" class="custom-form-fields"></div>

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
                                <div class="preview-sticker-frame" id="preview-sticker-frame" data-rotation="0">
                                    <div class="preview-offset-layer" id="preview-offset-layer">
                                        <div class="label-sticker" id="preview-sticker">
                                            <div class="sticker-name" id="preview-name">SELECT A PRODUCT</div>
                                            <div class="sticker-sinhala" id="preview-sinhala"></div>
                                            <table class="sticker-specs" id="preview-specs-table">
                                                <tbody>
                                                    <tr id="preview-row-mf">
                                                        <td class="sticker-spec-si">නිෂ්.දිනය</td>
                                                        <td class="sticker-spec-en">/ MFD</td>
                                                        <td class="sticker-spec-colon">:</td>
                                                        <td class="sticker-spec-val" id="preview-mf">—</td>
                                                    </tr>
                                                    <tr id="preview-row-exp">
                                                        <td class="sticker-spec-si">කා.ඉ.දිනය</td>
                                                        <td class="sticker-spec-en">/ EXP</td>
                                                        <td class="sticker-spec-colon">:</td>
                                                        <td class="sticker-spec-val" id="preview-exp">—</td>
                                                    </tr>
                                                    <tr id="preview-row-batch">
                                                        <td class="sticker-spec-si">කා.අංකය</td>
                                                        <td class="sticker-spec-en">/ B.No</td>
                                                        <td class="sticker-spec-colon">:</td>
                                                        <td class="sticker-spec-val" id="preview-batch">—</td>
                                                    </tr>
                                                    <tr id="preview-row-volume">
                                                        <td class="sticker-spec-si">ප්‍රමාණය</td>
                                                        <td class="sticker-spec-en">/ VOL</td>
                                                        <td class="sticker-spec-colon">:</td>
                                                        <td class="sticker-spec-val" id="preview-volume">—</td>
                                                    </tr>
                                                    <tr id="preview-row-ingred">
                                                        <td class="sticker-spec-si">අඩංගු දෑ</td>
                                                        <td class="sticker-spec-en">/ Ingred</td>
                                                        <td class="sticker-spec-colon">:</td>
                                                        <td class="sticker-spec-val" id="preview-ingred">SEE ON PACK</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="sticker-custom-note" id="preview-custom-note" style="display: none;"></div>
                                            <div class="sticker-mrp-pill" id="preview-mrp-pill">
                                                <span><span id="preview-mrp-label">උ.සි.මිල / MRP :</span> <span id="preview-price" class="sticker-mrp-value">0.00</span></span>
                                            </div>
                                            <div class="sticker-store" id="preview-store">
                                                <div class="sticker-store-name" id="preview-store-name">{{ strtoupper($shopName) }}</div>
                                                <div class="sticker-store-addr" id="preview-store-addr">{{ $shopAddress }}</div>
                                                <div class="sticker-store-meta" id="preview-store-meta"><span id="preview-store-phone-wrap">දුර TP : <span id="preview-store-phone">{{ $shopPhone }}</span></span><span id="preview-reg-wrap"> &nbsp; <span id="preview-reg-label">ලි.අ / Reg No:</span> <span id="preview-reg">{{ $defaultRegNo }}</span></span></div>
                                            </div>
                                            <div class="sticker-barcode-wrap" id="preview-barcode-wrap">
                                                <svg id="preview-barcode" class="sticker-barcode-svg" viewBox="0 0 220 30" preserveAspectRatio="none" aria-hidden="true"></svg>
                                                <div class="sticker-barcode-text" id="preview-barcode-text" style="display: none;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="preview-overflow-hint" id="preview-overflow-hint">Content exceeds sticker bounds — reduce Size or adjust offset.</div>
                            </div>
                            <div class="printer-bar">
                                <div class="printer-bar-top">
                                    <span style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                        <span><strong>Label Printer:</strong> Xprinter XP-H400B (203 DPI)</span>
                                        <span id="db-save-badge" class="save-badge">Default</span>
                                    </span>
                                    <div class="printer-bar-actions">
                                        <button type="button" id="btn-toggle-customize" class="btn-mini btn-mini-customize" aria-expanded="false" aria-controls="customize-panel">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                                <line x1="17" y1="16" x2="23" y2="16"></line>
                                            </svg>
                                            <span>Customize</span>
                                        </button>
                                    </div>
                                </div>

                                <div id="printer-summary-line" class="printer-summary-line">
                                    Active: 50mm &times; 50mm (2/Row) &middot; 0&deg; (Upright) &middot; X: 0 mm &middot; Y: 0 mm &middot; 100%
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>

                    <div id="customize-panel" class="customize-panel" aria-label="Customize Label Printing Options">
                        <div class="customize-panel-head">
                            <span class="customize-panel-title">Customize Label Printing</span>
                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                <button type="button" id="btn-save-settings-panel" class="btn-mini btn-mini-save">Save Settings</button>
                                <button type="button" id="btn-reset-customize" class="btn-mini">Reset Custom Fields</button>
                                <button type="button" id="btn-reset-all-defaults" class="btn-mini" title="Restore factory defaults including 50×50 size, 0°, position and all custom options">Reset All to Default</button>
                                <button type="button" id="btn-close-customize" class="btn-mini" title="Hide Customize panel">Hide</button>
                            </div>
                        </div>

                        <div class="customize-grid">
                            <div class="customize-card is-full">
                                <div class="customize-card-title">Label Size, Rotation &amp; Alignment</div>

                                <div class="printer-size-grid">
                                    <label class="cust-field">
                                        <span class="cust-field-label">Label Size</span>
                                        <select id="label-size-select" class="printer-select" aria-label="Label sticker size">
                                            <option value="50x50">50mm &times; 50mm (2 Labels / Row) [Default]</option>
                                            <option value="50x40">50mm &times; 40mm (1 Label / Row)</option>
                                            <option value="60x40">60mm &times; 40mm (1 Label / Row)</option>
                                            <option value="50x30">50mm &times; 30mm (1 Label / Row)</option>
                                            <option value="40x30-2">40mm &times; 30mm (2 Labels / Row)</option>
                                            <option value="40x30">40mm &times; 30mm (1 Label / Row)</option>
                                            <option value="38x25-2">38mm &times; 25mm (2 Labels / Row)</option>
                                            <option value="50x25-2">50mm &times; 25mm (2 Labels / Row)</option>
                                            <option value="70x50">70mm &times; 50mm (1 Label / Row)</option>
                                            <option value="80x50">80mm &times; 50mm (1 Label / Row)</option>
                                            <option value="100x50">100mm &times; 50mm (1 Label / Row)</option>
                                            <option value="custom">Custom Size (W &times; H mm)...</option>
                                        </select>
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Rotate</span>
                                        <select id="label-rotation-select" class="printer-select" aria-label="Label rotation angle">
                                            <option value="0">0&deg; (Upright)</option>
                                            <option value="90">90&deg; CW</option>
                                            <option value="-90">90&deg; CCW</option>
                                            <option value="180">180&deg;</option>
                                        </select>
                                    </label>
                                </div>

                                <div id="custom-size-row" class="custom-size-bar">
                                    <label class="custom-size-field">
                                        Width:
                                        <input id="custom-size-width" type="number" min="20" max="120" step="1" value="50" class="mini-num-input">
                                        <span>mm</span>
                                    </label>
                                    <label class="custom-size-field">
                                        Height:
                                        <input id="custom-size-height" type="number" min="15" max="150" step="1" value="50" class="mini-num-input">
                                        <span>mm</span>
                                    </label>
                                    <label class="custom-size-field">
                                        Labels / Row:
                                        <select id="custom-size-cols" class="printer-select" style="width: auto; height: 26px;">
                                            <option value="1">1 / Row</option>
                                            <option value="2" selected>2 / Row</option>
                                            <option value="3">3 / Row</option>
                                            <option value="4">4 / Row</option>
                                        </select>
                                    </label>
                                    <label class="custom-size-field">
                                        Gap:
                                        <input id="custom-size-gap" type="number" min="0" max="10" step="0.5" value="2" class="mini-num-input">
                                        <span>mm</span>
                                    </label>
                                </div>

                                <div class="nudge-controls-row" aria-label="Position and content size adjustments">
                                    <div class="nudge-item" title="Move label Left or Right (Default: 0 mm)">
                                        <span class="nudge-label">Move Left / Right</span>
                                        <div class="nudge-group">
                                            <button type="button" id="btn-move-left" class="nudge-btn" title="Move Left (-0.5 mm)" aria-label="Move Left">&#9664;</button>
                                            <input id="input-offset-x" type="number" min="-20" max="20" step="0.5" value="0" class="nudge-input" aria-label="Horizontal offset in mm">
                                            <span class="nudge-unit">mm</span>
                                            <button type="button" id="btn-move-right" class="nudge-btn" title="Move Right (+0.5 mm)" aria-label="Move Right">&#9654;</button>
                                        </div>
                                    </div>

                                    <div class="nudge-item" title="Move label Up or Down (Default: 0 mm)">
                                        <span class="nudge-label">Move Up / Down</span>
                                        <div class="nudge-group">
                                            <button type="button" id="btn-move-up" class="nudge-btn" title="Move Up (-0.5 mm)" aria-label="Move Up">&#9650;</button>
                                            <input id="input-offset-y" type="number" min="-20" max="20" step="0.5" value="0" class="nudge-input" aria-label="Vertical offset in mm">
                                            <span class="nudge-unit">mm</span>
                                            <button type="button" id="btn-move-down" class="nudge-btn" title="Move Down (+0.5 mm)" aria-label="Move Down">&#9660;</button>
                                        </div>
                                    </div>

                                    <div class="nudge-item" title="Increase or decrease label content size (Default: 100%)">
                                        <span class="nudge-label">Content Size</span>
                                        <div class="nudge-group">
                                            <button type="button" id="btn-scale-down" class="nudge-btn" title="Decrease Size (-5%)" aria-label="Decrease Size">&minus;</button>
                                            <input id="input-label-scale" type="number" min="60" max="150" step="5" value="100" class="nudge-input" aria-label="Content size percentage">
                                            <span class="nudge-unit">%</span>
                                            <button type="button" id="btn-scale-up" class="nudge-btn" title="Increase Size (+5%)" aria-label="Increase Size">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="customize-card is-full">
                                <div class="customize-card-title">Visible Label Elements &amp; Print Options</div>
                                <div class="check-chip-grid">
                                    <label class="check-chip"><input type="checkbox" id="opt-show-name" checked> Product Name</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-sinhala" checked> Sinhala Name</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-mf" checked> MFD</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-exp" checked> EXP</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-batch" checked> Batch No</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-volume" checked> Volume</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-ingred" checked> Ingred</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-price" checked> MRP Price</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-mrp-border" checked> MRP Box Border</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-store" checked> Store Info</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-reg" checked> Reg No</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-barcode" checked> Barcode</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-barcode-text"> Barcode Code Text</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-hide-empty-specs"> Hide Empty Rows</label>
                                    <label class="check-chip"><input type="checkbox" id="opt-show-print-border"> Print Sticker Border</label>
                                </div>
                            </div>

                            <div class="customize-card is-full">
                                <div class="customize-card-head">
                                    <span class="customize-card-title">Custom Label Fields</span>
                                    <button type="button" id="btn-add-custom-field" class="btn-mini btn-mini-add">+ Add Field</button>
                                </div>
                                <div id="custom-fields-list" class="custom-fields-list"></div>
                            </div>

                            <div class="customize-card">
                                <div class="customize-card-title">Store, Labels &amp; Custom Text</div>
                                <div class="cust-form-grid">
                                    <label class="cust-field is-full">
                                        <span class="cust-field-label">Store Name</span>
                                        <input type="text" id="opt-store-name" class="cust-input" value="{{ strtoupper($shopName) }}" placeholder="CHRISTI TRADE CENTER">
                                    </label>
                                    <label class="cust-field is-full">
                                        <span class="cust-field-label">Store Address</span>
                                        <input type="text" id="opt-store-address" class="cust-input" value="{{ $shopAddress }}" placeholder="BANDKADA JUNCTION,KATUNERIYA">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Store Phone (TP)</span>
                                        <input type="text" id="opt-store-phone" class="cust-input" value="{{ $shopPhone }}" placeholder="031-22 52 606">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">MRP Label Prefix</span>
                                        <input type="text" id="opt-mrp-label" class="cust-input" value="උ.සි.මිල / MRP :" placeholder="උ.සි.මිල / MRP :">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Reg No Prefix</span>
                                        <input type="text" id="opt-reg-label" class="cust-input" value="ලි.අ / Reg No:" placeholder="ලි.අ / Reg No:">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Date Format</span>
                                        <select id="opt-date-format" class="cust-select">
                                            <option value="YYYY-MM-DD">YYYY-MM-DD</option>
                                            <option value="DD/MM/YYYY">DD/MM/YYYY</option>
                                            <option value="DD-MM-YYYY">DD-MM-YYYY</option>
                                            <option value="MM/YYYY">MM/YYYY</option>
                                            <option value="YYYY/MM">YYYY/MM</option>
                                        </select>
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Custom Note</span>
                                        <input type="text" id="opt-custom-note" class="cust-input" value="" placeholder="e.g. Store in cool dry place">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Note Position</span>
                                        <select id="opt-custom-note-pos" class="cust-select">
                                            <option value="below-specs">Below Specs</option>
                                            <option value="below-mrp">Below MRP Price</option>
                                            <option value="above-barcode">Above Barcode</option>
                                        </select>
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Empty Field Text</span>
                                        <input type="text" id="opt-empty-text" class="cust-input" value="—" placeholder="—">
                                    </label>
                                    <label class="cust-field">
                                        <span class="cust-field-label">Inner Padding</span>
                                        <select id="opt-padding-preset" class="cust-select">
                                            <option value="default">Normal</option>
                                            <option value="tight">Tight (Compact)</option>
                                            <option value="relaxed">Spacious</option>
                                        </select>
                                    </label>
                                </div>
                            </div>

                            <div class="customize-card">
                                <div class="customize-card-title">Element Sizes &amp; Typography</div>
                                <div class="typo-rows">
                                    <div class="typo-row">
                                        <span class="typo-name">Product Name</span>
                                        <div class="typo-controls">
                                            <input type="number" id="opt-scale-name" class="mini-num-input" min="60" max="160" step="5" value="100" aria-label="Product name size percentage"><span>%</span>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-bold-name"> Bold</label>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-uppercase-name" checked> CAPS</label>
                                            <select id="opt-align-name" class="printer-select" style="height: 26px;" aria-label="Product name alignment">
                                                <option value="center">Center</option>
                                                <option value="left">Left</option>
                                                <option value="right">Right</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="typo-row">
                                        <span class="typo-name">Sinhala Name</span>
                                        <div class="typo-controls">
                                            <input type="number" id="opt-scale-sinhala" class="mini-num-input" min="60" max="160" step="5" value="100" aria-label="Sinhala name size percentage"><span>%</span>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-bold-sinhala"> Bold</label>
                                        </div>
                                    </div>
                                    <div class="typo-row">
                                        <span class="typo-name">Specs Text</span>
                                        <div class="typo-controls">
                                            <input type="number" id="opt-scale-specs" class="mini-num-input" min="60" max="160" step="5" value="100" aria-label="Specs size percentage"><span>%</span>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-bold-specs"> Bold</label>
                                        </div>
                                    </div>
                                    <div class="typo-row">
                                        <span class="typo-name">MRP Price</span>
                                        <div class="typo-controls">
                                            <input type="number" id="opt-scale-price" class="mini-num-input" min="60" max="160" step="5" value="100" aria-label="MRP price size percentage"><span>%</span>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-bold-price" checked> Bold Price</label>
                                        </div>
                                    </div>
                                    <div class="typo-row">
                                        <span class="typo-name">Store Footer</span>
                                        <div class="typo-controls">
                                            <input type="number" id="opt-scale-store" class="mini-num-input" min="60" max="160" step="5" value="100" aria-label="Store info size percentage"><span>%</span>
                                            <label class="typo-inline-check"><input type="checkbox" id="opt-bold-store-name" checked> Bold Name</label>
                                        </div>
                                    </div>
                                    <div class="typo-row">
                                        <span class="typo-name">Barcode Size</span>
                                        <div class="typo-controls">
                                            <span>H:</span><input type="number" id="opt-scale-barcode-h" class="mini-num-input" min="50" max="200" step="10" value="100" aria-label="Barcode height percentage"><span>%</span>
                                            <span>W:</span><input type="number" id="opt-scale-barcode-w" class="mini-num-input" min="50" max="100" step="2" value="92" aria-label="Barcode width percentage"><span>%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="customize-footer">
                            <span>Click <strong>Save Settings</strong> to store these label settings in the database so you never need to customize again when printing later. Default preset: 50&times;50mm (2/Row), 0&deg;, X:0mm, Y:0mm, 100%.</span>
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

    <div id="reset-confirm-modal" class="modal-backdrop is-hidden" role="dialog" aria-modal="true" aria-labelledby="reset-modal-title">
        <div class="modal-card">
            <div class="modal-header">
                <span class="modal-title" id="reset-modal-title">Confirm Reset to Default</span>
                <button type="button" class="win-close-btn" id="btn-close-reset-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div id="reset-modal-message">
                    Are you sure you want to reset all label printer &amp; customization settings to default (50&times;50mm 2/Row, 0&deg;, X: 0mm, Y: 0mm, Size: 100%) and clear any saved database preset?
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" id="btn-cancel-reset-modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="btn-confirm-reset-modal">Reset Default</button>
            </div>
        </div>
    </div>

    <div id="print-sheet" class="print-sheet" aria-hidden="true"></div>
    <script id="saved-label-settings-json" type="application/json">@json($savedLabelSettings ?? null)</script>
</body>
</html>

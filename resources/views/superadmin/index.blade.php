<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Superadmin POS | {{ $shopName }}</title>
    <style>
        :root {
            color-scheme: light;
            --bg-root: #f6f8fa;
            --bg-panel: #ffffff;
            --bg-card: #ffffff;
            --bg-elevated: #f8fafc;
            --border-subtle: #e5e7eb;
            --border-strong: #d1d5db;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --accent-green: #15803d;
            --accent-green-hover: #166534;
            --accent-green-dim: #f0fdf4;
            --accent-green-border: #bbf7d0;
            --accent-amber: #b45309;
            --accent-amber-dim: #fffbeb;
            --accent-red: #dc2626;
            --accent-red-dim: #fef2f2;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-root);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.4;
            -webkit-font-smoothing: antialiased;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
            color: inherit;
        }

        .hidden {
            display: none !important;
        }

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

        .pos-shell {
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar */
        .pos-topbar {
            background: var(--bg-panel);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            flex-shrink: 0;
        }

        .pos-topbar-inner {
            max-width: 1360px;
            width: 100%;
            margin: 0 auto;
            padding: 9px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        @media (max-width: 680px) {
            .pos-shell {
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }
            .pos-topbar-inner {
                flex-wrap: wrap;
            }
        }

        .brand-group {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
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
            font-size: 14px;
            font-weight: 800;
            letter-spacing: -0.015em;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .pos-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 3px 9px;
            border-radius: 9999px;
            background: var(--accent-green-dim);
            border: 1px solid var(--accent-green-border);
            color: var(--accent-green);
        }

        .brand-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .kpi-strip {
            display: inline-flex;
            align-items: stretch;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            height: 30px;
        }

        .kpi-pill {
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffffff;
        }

        .kpi-pill+.kpi-pill {
            border-left: 1px solid #e2e8f0;
        }

        .kpi-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 600;
        }

        .kpi-value {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
            line-height: 1;
        }

        .kpi-value.green {
            color: var(--accent-green);
        }

        .kpi-value.amber {
            color: var(--accent-amber);
        }

        .topbar-divider {
            width: 1px;
            height: 20px;
            background: var(--border-subtle);
        }

        @media (max-width: 680px) {
            .topbar-divider {
                display: none;
            }
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-actions .btn {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--border-subtle);
            background: var(--bg-card);
            color: var(--text-primary);
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
        }

        .btn:hover:not(:disabled) {
            background: #f8fafc;
            border-color: var(--border-strong);
        }

        .btn:disabled {
            background: #f1f5f9;
            border-color: #e5e7eb;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--accent-green);
            border-color: var(--accent-green);
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 1px 2px rgba(21, 128, 61, 0.2);
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--accent-green-hover);
            border-color: var(--accent-green-hover);
        }

        .btn-primary:disabled {
            background: #e2e8f0;
            border-color: #cbd5e1;
            color: #94a3b8;
            box-shadow: none;
        }

        .btn-blue {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 1px 2px rgba(2, 132, 199, 0.22);
        }

        .btn-blue:hover:not(:disabled) {
            background: #0369a1;
            border-color: #0369a1;
        }

        .topbar-actions .btn-info-icon {
            width: 30px;
            height: 30px;
            padding: 0;
            border-radius: 8px;
            color: #475569;
        }

        .topbar-actions .btn-info-icon:hover {
            color: #0284c7;
            border-color: #bae6fd;
            background: #f0f9ff;
        }

        .btn-amber {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .btn-amber:hover:not(:disabled) {
            background: #fef3c7;
            border-color: #fcd34d;
        }

        .btn-danger {
            background: #ffffff;
            border-color: var(--border-subtle);
            color: #dc2626;
        }

        .btn-danger:hover:not(:disabled) {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .btn-solid-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .btn-solid-danger:hover:not(:disabled) {
            background: #b91c1c;
        }

        .count-chip {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid var(--border-subtle);
            font-size: 11px;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 9999px;
        }

        /* Main POS Stacked Layout: Search Top, Register Up Directly Below */
        .pos-workspace {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 16px;
            max-width: 1360px;
            width: 100%;
            margin: 0 auto;
            min-height: 0;
            overflow: hidden;
        }

        /* Top Search & Results Pane */
        .catalog-pane {
            background: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            flex-shrink: 0;
        }

        .catalog-controls {
            padding: 12px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .search-row {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            align-items: center;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 180px;
        }

        .search-input {
            width: 100%;
            height: 38px;
            background: #ffffff;
            border: 1.5px solid #93c5fd;
            border-radius: 6px;
            padding: 8px 12px 8px 42px;
            font-size: 13px;
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .search-input:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.16);
        }

        .search-icon-wrap {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #e2e8f0;
            color: var(--text-muted);
            pointer-events: none;
        }

        .btn-search-green {
            width: 38px;
            height: 38px;
            border-radius: 7px;
            border: 1px solid var(--accent-green);
            background: var(--accent-green);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 1px 2px rgba(21, 128, 61, 0.2);
            transition: background 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
        }

        .btn-search-green:hover {
            background: var(--accent-green-hover);
            border-color: var(--accent-green-hover);
        }

        .btn-search-green:active {
            transform: scale(0.97);
        }

        @keyframes feedbackPop {
            from {
                opacity: 0;
                transform: translateX(6px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .search-feedback {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            max-width: 380px;
            padding: 0 12px 0 7px;
            border-radius: 8px;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
            white-space: nowrap;
            overflow: hidden;
            flex-shrink: 1;
            animation: feedbackPop 0.16s ease-out;
        }

        .search-feedback-icon {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #dcfce7;
            color: #15803d;
        }

        .search-feedback.is-qty .search-feedback-icon {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .search-feedback.is-warn .search-feedback-icon {
            background: #fef3c7;
            color: #b45309;
        }

        .search-feedback-tag {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #15803d;
            flex-shrink: 0;
        }

        .search-feedback.is-qty .search-feedback-tag {
            color: #1d4ed8;
        }

        .search-feedback.is-warn .search-feedback-tag {
            color: #b45309;
        }

        .search-feedback-name {
            color: #0f172a;
            font-weight: 600;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-width: 0;
        }

        .search-feedback-qty {
            padding: 2px 7px;
            border-radius: 5px;
            background: #0f172a;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            flex-shrink: 0;
        }

        .kbd-hint {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 6px;
            padding: 1px 7px;
            pointer-events: none;
        }

        .shortcut-kbd {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            color: var(--text-secondary);
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: 5px;
            padding: 1px 5px;
        }

        .filter-select {
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            padding: 9px 10px;
            font-size: 12px;
            color: var(--text-primary);
            outline: none;
            max-width: 180px;
        }

        .stock-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 10px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            font-size: 12px;
            color: var(--text-primary);
            cursor: pointer;
            user-select: none;
        }

        .catalog-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: var(--text-secondary);
        }

        .product-grid-wrap {
            max-height: 300px;
            overflow-y: auto;
            padding: 10px 14px;
            border-top: 1px solid var(--border-subtle);
        }

        .product-grid {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .product-row {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 9px;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            cursor: pointer;
            text-align: left;
            transition: border-color 0.14s ease, background 0.14s ease, box-shadow 0.14s ease;
        }

        .product-row:hover:not(:disabled) {
            border-color: var(--border-strong);
            background: #f8fafc;
        }

        .product-row.in-cart {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .product-row.is-active,
        .product-row.in-cart.is-active {
            border: 1.5px solid #64748b;
            background: #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }

        .product-row:disabled {
            opacity: 0.48;
            cursor: not-allowed;
        }

        .row-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .row-title-line {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .row-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .row-sub {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .row-right {
            display: grid;
            grid-template-columns: 68px 104px 72px;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .row-price {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
            font-variant-numeric: tabular-nums;
            text-align: right;
            white-space: nowrap;
        }

        .row-cart-qty {
            width: 72px;
            height: 26px;
            border-radius: 7px;
            background: #0f172a;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .row-add-tag {
            width: 72px;
            height: 26px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 7px;
            background: #f8fafc;
            color: #334155;
            border: 1px solid var(--border-strong);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
        }

        .product-row:hover:not(:disabled) .row-add-tag,
        .product-row.is-active .row-add-tag {
            background: #ffffff;
            color: #0f172a;
            border-color: #64748b;
        }

        .stock-pill {
            width: 68px;
            height: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 600;
            border-radius: 6px;
            white-space: nowrap;
        }

        .stock-ok {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .stock-low {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .stock-out {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Register / Billing Pane */
        .register-pane {
            background: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.02);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            flex: 1;
            min-height: 0;
        }

        .register-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .register-header {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .register-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .register-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            justify-content: flex-end;
            min-width: 220px;
        }

        .customer-inline-input {
            width: 100%;
            max-width: 240px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: 9px;
            padding: 7px 11px;
            font-size: 12px;
            color: var(--text-primary);
            outline: none;
            transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .customer-inline-input:focus {
            background: #ffffff;
            border-color: var(--accent-green);
            box-shadow: 0 0 0 3px rgba(21, 128, 61, 0.1);
        }

        .field-input {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12px;
            color: var(--text-primary);
            outline: none;
        }

        .field-input:focus {
            border-color: var(--accent-green);
        }

        .bill-items-wrap {
            flex: 1;
            overflow-y: auto;
            padding: 10px 14px;
            min-height: 0;
            scrollbar-gutter: stable;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .bill-items-wrap::-webkit-scrollbar {
            width: 8px;
        }

        .bill-items-wrap::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 9999px;
        }

        .bill-items-wrap::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
            border: 2px solid #f8fafc;
        }

        .bill-items-wrap::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .empty-bill {
            height: 100%;
            min-height: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--text-muted);
            gap: 6px;
            padding: 20px;
        }

        .bill-columns-header {
            background: #f8fafc;
            border-bottom: 1px solid var(--border-subtle);
            padding: 7px 32px 7px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            flex-shrink: 0;
        }

        .bill-col-cols {
            display: grid;
            grid-template-columns: 94px 128px 96px 28px;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .bill-col-qty,
        .bill-col-price {
            text-align: center;
        }

        .bill-col-sub {
            text-align: right;
        }

        .bill-item {
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: 9px;
            padding: 9px 12px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .bill-item:hover {
            border-color: var(--border-strong);
            background: #ffffff;
        }

        .bill-item.is-selected {
            border: 1.5px solid #64748b;
            background: #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }

        .bill-item.is-selected:hover {
            border-color: #475569;
            background: #e2e8f0;
        }

        .bill-item-info {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            outline: none;
            border-radius: 6px;
            padding: 2px 4px;
            margin: -2px -4px;
        }

        .bill-item-info:hover .bill-item-name {
            color: #334155;
        }

        .bill-item-name {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .bill-item-stock {
            flex-shrink: 0;
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .bill-item-controls {
            display: grid;
            grid-template-columns: 94px 128px 96px 28px;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .bill-columns-header {
                display: none;
            }

            .bill-item {
                flex-wrap: wrap;
                gap: 6px;
            }

            .bill-item-controls {
                display: flex;
                width: 100%;
                justify-content: space-between;
            }
        }

        .bill-item-remove {
            width: 28px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: 1px solid transparent;
            color: var(--text-muted);
            font-size: 16px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            border-radius: 6px;
            transition: color 0.12s ease, background 0.12s ease, border-color 0.12s ease;
        }

        .bill-item-remove:hover {
            color: #dc2626;
            background: var(--accent-red-dim);
            border-color: #fecaca;
        }

        .qty-stepper {
            width: 94px;
            height: 26px;
            display: grid;
            grid-template-columns: 26px 1fr 26px;
            align-items: stretch;
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: 7px;
            overflow: hidden;
        }

        .qty-btn {
            width: 100%;
            height: 100%;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 13px;
            line-height: 1;
            cursor: pointer;
        }

        .qty-btn:hover {
            background: #f1f5f9;
        }

        .qty-val {
            width: 100%;
            height: 100%;
            padding: 0;
            text-align: center;
            background: transparent;
            border: none;
            border-left: 1px solid var(--border-subtle);
            border-right: 1px solid var(--border-subtle);
            font-size: 12.5px;
            font-weight: 600;
            outline: none;
            font-variant-numeric: tabular-nums;
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .qty-val::-webkit-outer-spin-button,
        .qty-val::-webkit-inner-spin-button {
            -webkit-appearance: none;
            display: none;
            margin: 0;
        }

        .unit-price-btn {
            width: 100%;
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            white-space: nowrap;
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .unit-price-btn:hover {
            border-color: var(--accent-amber);
            color: #b45309;
        }

        .line-total {
            width: 100%;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            font-variant-numeric: tabular-nums;
            text-align: right;
            white-space: nowrap;
        }

        /* Checkout Footer */
        .checkout-panel {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            border-top: 1px solid var(--border-subtle);
            background: #ffffff;
            padding: 14px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .checkout-left {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .checkout-counts {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #f8fafc;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 8px 14px;
            font-variant-numeric: tabular-nums;
        }

        .checkout-stat-row {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1px;
            line-height: 1.2;
        }

        .checkout-stat-row + .checkout-stat-row {
            padding-left: 14px;
            border-left: 1px solid var(--border-subtle);
        }

        .checkout-stat-row span {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .checkout-stat-row strong {
            font-size: 16px;
            color: var(--text-primary);
            font-weight: 700;
        }

        .checkout-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .checkout-controls .btn {
            height: 40px;
            padding: 0 16px;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: 10px;
        }

        .checkout-right-group {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: auto;
            flex-wrap: wrap;
        }

        .checkout-mid {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            padding-right: 20px;
            border-right: 1px solid var(--border-subtle);
            font-variant-numeric: tabular-nums;
            line-height: 1.25;
        }

        .checkout-mid-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .checkout-mid strong {
            font-size: 16px;
            color: #334155;
            font-weight: 700;
        }

        .amount-due-wrap {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .amount-due-text {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            line-height: 1.15;
        }

        .grand-total-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
        }

        .grand-total-val {
            font-size: 31px;
            font-weight: 800;
            color: var(--text-primary);
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
        }

        .btn-register-print {
            width: 84px;
            height: 84px;
            border-radius: 14px;
            background: #38bdf8;
            border: 1px solid #0ea5e9;
            color: #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(14, 165, 233, 0.25);
            transition: background 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
            flex-shrink: 0;
        }

        .btn-register-print:hover:not(:disabled) {
            background: #0ea5e9;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.35);
            transform: translateY(-1px);
        }

        .btn-register-print:active:not(:disabled) {
            transform: scale(0.97);
        }

        .btn-register-print:disabled {
            background: #e2e8f0;
            border-color: #cbd5e1;
            color: #94a3b8;
            box-shadow: none;
            cursor: not-allowed;
        }

        .btn-register-print.is-loading {
            opacity: 0.7;
            cursor: wait;
        }

        .pay-methods {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
            height: 40px;
        }

        .pay-btn {
            height: 100%;
            padding: 0 16px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            transition: background 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .pay-btn:hover:not(.active) {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.55);
        }

        .pay-btn.active {
            background: #ffffff;
            color: var(--accent-green);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        }

        @media (max-width: 720px) {
            .checkout-panel {
                padding: 12px 14px;
                gap: 12px;
            }

            .checkout-right-group {
                width: 100%;
                justify-content: space-between;
            }
        }

        .cash-box {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 8px 10px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .cash-input-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .cash-input-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cash-input {
            width: 118px;
            background: var(--bg-elevated);
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 14px;
            font-weight: 800;
            text-align: right;
            font-variant-numeric: tabular-nums;
            outline: none;
        }

        .cash-input:focus {
            border-color: var(--accent-green);
        }

        .cash-breakdown {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-top: 10px;
            border-top: 1px solid var(--border-subtle);
            font-size: 12px;
        }

        .cash-breakdown-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-secondary);
            font-variant-numeric: tabular-nums;
        }

        .change-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            font-weight: 800;
            padding-top: 3px;
        }

        .change-val.ok {
            color: var(--accent-green);
        }

        .change-val.short {
            color: var(--accent-red);
        }

        /* Classic Cash Payment Modal (Bill Total / Cash Paid / Balance) */
        .cash-modal-card {
            max-width: 520px;
            border-radius: 14px;
        }

        .cash-dialog-head {
            padding: 12px 18px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cash-dialog-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .cash-close-dot {
            width: 16px;
            height: 16px;
            border-radius: 9999px;
            border: none;
            background: #ef4444;
            color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.12s ease, background 0.12s ease, color 0.12s ease;
        }

        .cash-close-dot:hover,
        .cash-close-dot:focus-visible {
            background: #dc2626;
            color: #ffffff;
            transform: scale(1.1);
            outline: none;
        }

        .cash-dialog-grid {
            display: grid;
            grid-template-columns: 130px 1fr;
            gap: 15px 17px;
            align-items: center;
            padding: 10px 4px;
        }

        .cash-dialog-label {
            font-size: 15.5px;
            font-weight: 600;
            color: var(--text-secondary);
            text-align: right;
        }

        .cash-dialog-label.strong {
            font-weight: 800;
            color: var(--text-primary);
        }

        .cash-readonly-box {
            width: 100%;
            background: #f8fafc;
            border: 1px solid var(--border-strong);
            border-radius: 7px;
            padding: 11px 15px;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .cash-readonly-box.short {
            color: var(--accent-red);
            border-color: #fca5a5;
            background: #fef2f2;
        }

        .cash-dialog-input {
            width: 100%;
            background: #ffffff;
            border: 1.5px solid #93c5fd;
            border-radius: 7px;
            padding: 11px 15px;
            font-size: 22px;
            font-weight: 900;
            color: var(--text-primary);
            text-align: right;
            font-variant-numeric: tabular-nums;
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
        }

        .cash-dialog-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.22);
        }

        .cash-dialog-input::-webkit-outer-spin-button,
        .cash-dialog-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .cash-dialog-input[type="number"] {
            -moz-appearance: textfield;
        }

        .cash-dialog-footer {
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .cash-dialog-footer .btn {
            border-radius: 8px;
            font-size: 13px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 10px 18px;
        }

        /* Modals */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 50;
        }

        #receipt-modal {
            z-index: 70;
        }

        .modal-card {
            background: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
        }

        .modal-card.wide {
            max-width: 920px;
        }

        .modal-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .win-close-btn {
            width: 36px;
            height: 28px;
            border-radius: 5px;
            border: none;
            background: #e81123;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.12s ease;
            flex-shrink: 0;
        }

        .win-close-btn:hover,
        .win-close-btn:focus-visible {
            background: #c50f1f;
            outline: none;
        }

        .modal-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .modal-body {
            padding: 16px 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .modal-footer {
            padding: 12px 18px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        /* Thermal Receipt Preview */
@include('superadmin._receipt-styles')

        /* History Modal (Simple, clean single-line table & summary strip) */
        .history-summary {
            flex-shrink: 0;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            background: #f8fafc;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
        }

        .history-stat {
            padding: 10px 12px;
            border-right: 1px solid var(--border-subtle);
            min-width: 0;
        }

        .history-stat:last-child {
            border-right: none;
        }

        .history-stat .kpi-label {
            font-size: 10.5px;
            color: var(--text-muted);
            margin-bottom: 3px;
        }

        .history-stat .kpi-value {
            font-size: 14.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .history-daily-strip {
            flex-shrink: 0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .history-daily-days {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }

        .history-all-days-chip {
            margin-left: auto;
            flex-shrink: 0;
        }

        .history-day-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 32px;
            padding: 0 13px;
            border-radius: 999px;
            border: 1px solid var(--border-strong);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.005em;
            white-space: nowrap;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .history-day-chip:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .history-day-chip.is-active {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
        }

        .history-day-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .history-day-dot.is-sent {
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16);
        }

        .history-day-dot.is-pending {
            background: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.18);
        }

        .history-day-chip.is-active .history-day-dot.is-sent {
            background: #4ade80;
            box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.24);
        }

        .history-day-chip.is-active .history-day-dot.is-pending {
            background: #fbbf24;
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.26);
        }

        .history-filters {
            flex-shrink: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .table-wrap {
            flex: 1;
            min-height: 180px;
            overflow: auto;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            background: #ffffff;
        }

        table.pos-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        table.pos-table th,
        table.pos-table td {
            padding: 9px 12px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            white-space: nowrap;
        }

        table.pos-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8fafc;
            color: #64748b;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-subtle);
        }

        table.pos-table tbody tr:last-child td {
            border-bottom: none;
        }

        table.pos-table tbody tr:hover {
            background: #f8fafc;
        }

        table.pos-table td.is-num,
        table.pos-table th.is-num {
            text-align: right;
        }

        table.pos-table td.is-center,
        table.pos-table th.is-center {
            text-align: center;
        }

        @media (max-width: 720px) {
            .history-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .history-stat {
                border-bottom: 1px solid var(--border-subtle);
            }
        }

        .status-pill {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 9999px;
        }

        .status-paid {
            background: var(--accent-green-dim);
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-voided {
            background: var(--accent-red-dim);
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .email-sent {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .email-pending {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Toast */
        .toast-wrap {
            position: fixed;
            bottom: 18px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 80;
            display: flex;
            flex-direction: column;
            gap: 6px;
            pointer-events: none;
        }

        .toast {
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            background: #ffffff;
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        }

        .toast.success {
            border-color: #10b981;
            color: #047857;
            background: #ecfdf5;
        }

        .toast.error {
            border-color: #ef4444;
            color: #b91c1c;
            background: #fef2f2;
        }

        .toast.warn {
            border-color: #f59e0b;
            color: #b45309;
            background: #fffbeb;
        }

        /* Print Styles for EPSON TM-T81III (M352A · 80mm Roll / 72mm Printable) Bills Only */
        @page {
            size: 80mm auto;
            margin: 0mm;
        }

        @media print {
            html,
            body {
                width: 80mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
            }

            .pos-shell,
            .toast-wrap,
            .ctc-si-panel,
            .modal-backdrop:not(#receipt-modal),
            #receipt-modal .modal-header,
            #receipt-modal .modal-footer {
                display: none !important;
            }

            #receipt-modal {
                position: static !important;
                display: block !important;
                background: #ffffff !important;
                backdrop-filter: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            #receipt-modal .modal-card {
                border: none !important;
                box-shadow: none !important;
                background: #ffffff !important;
                width: 80mm !important;
                max-width: 80mm !important;
                max-height: none !important;
                border-radius: 0 !important;
            }

            #receipt-modal .modal-body {
                padding: 0 !important;
                overflow: visible !important;
            }
        }
    </style>
</head>

<body>
    <div id="pos-app" class="pos-shell" data-catalog-url="{{ route('pos.catalog') }}"
        data-generate-code-url="{{ route('pos.products.generate-code') }}"
        data-store-product-url="{{ route('pos.products.store') }}"
        data-update-price-base-url="{{ url('/pos/products') }}"
        data-bills-url="{{ route('pos.bills.index') }}"
        data-store-bill-url="{{ route('pos.bills.store') }}"
        data-email-daily-url="{{ route('pos.bills.email-daily') }}"
        data-void-base-url="{{ url('/pos/bills') }}" data-shop-name="{{ $shopName }}"
        data-shop-address="{{ $shopAddress }}" data-shop-phone="{{ $shopPhone }}"
        data-cashier-name="{{ auth()->user()->name }}">

        <header class="pos-topbar">
            <div class="pos-topbar-inner">
                <div class="brand-group">
                    <div class="brand-flag" aria-label="{{ $shopName }}">
                        <div class="brand-flag-bar green"></div>
                        <div class="brand-flag-bar white"></div>
                        <div class="brand-flag-bar red"></div>
                    </div>
                    <div class="brand-title">
                        <div class="brand-wordmark">
                            <span class="brand-christi">Christi</span>
                            <span class="brand-subname">Trade Center</span>
                        </div>
                    </div>
                </div>

                <div class="topbar-right">
                    <div class="topbar-actions">
                        @if (auth()->user()?->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn">Admin Panel</a>
                        @endif
                        <button type="button" class="btn btn-primary" id="btn-open-new-product">
                            <span>Add New Product</span>
                        </button>
                        <a href="{{ route('pos.labels') }}" class="btn btn-blue">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <path d="M6 9V2h12v7"></path>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span>Print Labels</span>
                        </a>
                        <div class="topbar-divider" aria-hidden="true"></div>
                        <div class="kpi-strip">
                            <div class="kpi-pill">
                                <span class="kpi-label">Sales</span>
                                <span class="kpi-value" id="kpi-revenue">Rs.
                                    {{ number_format($summary['today_revenue'], 2) }}</span>
                            </div>
                            <div class="kpi-pill">
                                <span class="kpi-label">Bills</span>
                                <span class="kpi-value" id="kpi-bills">{{ $summary['today_bills'] }}</span>
                            </div>
                        </div>
                        <button type="button" class="btn" id="btn-open-history" title="Bills (F9)">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2">
                                </path>
                                <rect x="9" y="3" width="6" height="4" rx="1"></rect>
                                <path d="M9 12h6M9 16h4"></path>
                            </svg>
                            <span>Bills</span>
                        </button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span>Sign Out</span>
                            </button>
                        </form>
                        <a href="{{ route('pos.information') }}" class="btn btn-info-icon" title="POS Information" aria-label="POS Information">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9.5"></circle>
                                <circle cx="12" cy="8" r="1.2" fill="currentColor" stroke="none"></circle>
                                <line x1="12" y1="11.5" x2="12" y2="16.5"></line>
                            </svg>
                        </a>
                        <button type="button" class="btn ctc-si-toggle-btn" data-sinhala-ime-toggle title="Sinhala Keyboard ON/OFF (F2)" aria-pressed="false"></button>
                    </div>
                </div>
            </div>
        </header>

        <main class="pos-workspace">
            <!-- Left: Catalog & Scanner -->
            <section class="catalog-pane" aria-label="Product Catalog">
                <div class="catalog-controls">
                    <div class="search-row">
                        <div class="search-box">
                            <span class="search-icon-wrap" aria-hidden="true">
                                <svg width="15" height="15" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </span>
                            <input type="text" id="pos-search" class="search-input" placeholder="Search..."
                                autocomplete="off" autofocus>
                        </div>
                        <button type="button" id="btn-pos-search" class="btn-search-green" title="Search products" aria-label="Search products">
                            <svg width="17" height="17" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7.5"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </button>
                        <div id="pos-search-feedback" class="search-feedback hidden" role="status" aria-live="polite"></div>
                    </div>
                </div>

                <div class="product-grid-wrap hidden" id="product-results-wrap">
                    <div class="product-grid" id="pos-product-grid"></div>
                </div>
            </section>

            <!-- Current Bill / Register -->
            <aside class="register-pane" aria-label="Billing Register">
                <div class="register-header">
                    <div class="register-title">
                        <span>Current Bill</span>
                        <span class="count-chip" id="bill-item-count">0 items</span>
                    </div>
                    <div class="register-header-right">
                        <input type="text" id="bill-customer-name" class="customer-inline-input"
                            placeholder="Customer name" maxlength="120" aria-label="Customer name">
                        <span class="brand-sub" id="register-live-time" style="white-space:nowrap;"></span>
                    </div>
                </div>

                <div class="register-body">
                    <div class="bill-columns-header" aria-hidden="true">
                        <span>Product Name</span>
                        <div class="bill-col-cols">
                            <span class="bill-col-qty">Quantity</span>
                            <span class="bill-col-price">Unit Price</span>
                            <span class="bill-col-sub">Subtotal</span>
                            <span></span>
                        </div>
                    </div>
                    <div class="bill-items-wrap" id="bill-items-container">
                        <div class="empty-bill">
                            <strong>No items in current bill</strong>
                            <span>Search or scan a product code above to start billing.</span>
                        </div>
                    </div>

                    <div class="checkout-panel">
                        <div class="checkout-left">
                            <div class="checkout-counts">
                                <div class="checkout-stat-row">
                                    <span>Items</span>
                                    <strong id="summary-line-items">0</strong>
                                </div>
                                <div class="checkout-stat-row">
                                    <span>Total Qty</span>
                                    <strong id="summary-total-qty">0</strong>
                                </div>
                            </div>

                            <div class="checkout-controls">
                                <div class="pay-methods" role="group" aria-label="Payment method">
                                    <button type="button" class="pay-btn active" data-method="cash">Cash</button>
                                    <button type="button" class="pay-btn" data-method="card">Card</button>
                                    <button type="button" class="pay-btn"
                                        data-method="bank_transfer">Transfer</button>
                                </div>
                                <button type="button" class="btn btn-danger" id="btn-clear-bill"
                                    disabled>Clear</button>
                            </div>
                        </div>

                        <div class="checkout-right-group">
                            <div class="checkout-mid">
                                <span class="checkout-mid-label">Sub Total</span>
                                <strong id="summary-subtotal">Rs. 0.00</strong>
                            </div>

                            <div class="amount-due-wrap">
                                <div class="amount-due-text">
                                    <span class="grand-total-label">Amount Due</span>
                                    <span class="grand-total-val" id="summary-total">Rs. 0.00</span>
                                </div>

                                <button type="button" class="btn-register-print" id="btn-complete-bill" disabled
                                    title="Print Bill" aria-label="Print Bill">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <rect x="13" y="2.5" width="7.5" height="4" rx="1"
                                            fill="#e0f2fe" stroke="#0f172a" stroke-width="1.5" />
                                        <path d="M16.75 6.5V9" stroke="#0f172a" stroke-width="1.6" />
                                        <path d="M7.5 3.5h5v6.5h-5z" fill="#ffffff" stroke="#0f172a"
                                            stroke-width="1.5" stroke-linejoin="round" />
                                        <path d="M4.5 10h15l1.5 6.5H3L4.5 10Z" fill="#1e293b" stroke="#0f172a"
                                            stroke-width="1.5" stroke-linejoin="round" />
                                        <rect x="3" y="16.5" width="18" height="4.5" rx="1"
                                            fill="#0f172a" />
                                        <circle cx="12" cy="18.75" r="0.9" fill="#f8fafc" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </main>
    </div>

    <!-- Cash Payment & Balance Modal -->
    <div class="modal-backdrop hidden" id="cash-modal" data-static-backdrop="true">
        <div class="modal-card cash-modal-card">
            <div class="cash-dialog-head">
                <span class="cash-dialog-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803d"
                        stroke-width="2" aria-hidden="true">
                        <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                        <circle cx="12" cy="12" r="2.5"></circle>
                    </svg>
                    <span>Cash Payment</span>
                </span>
                <button type="button" class="win-close-btn" data-close-modal="cash-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="cash-dialog-grid">
                    <span class="cash-dialog-label">Bill Total :</span>
                    <div class="cash-readonly-box" id="cash-full-amount">0.00</div>

                    <label class="cash-dialog-label strong" for="input-cash-tendered">Cash Paid :</label>
                    <input type="number" id="input-cash-tendered" class="cash-dialog-input" min="0"
                        step="0.01" placeholder="0.00">

                    <span class="cash-dialog-label">Balance :</span>
                    <div class="cash-readonly-box" id="summary-change">0.00</div>
                </div>
            </div>
            <div class="cash-dialog-footer">
                <button type="button" class="btn" data-close-modal="cash-modal">CLOSE</button>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn" id="btn-save-cash-bill">SAVE</button>
                    <button type="button" class="btn btn-primary" id="btn-confirm-cash-bill">SAVE &amp;
                        PRINT</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add New Product Modal -->
    <div class="modal-backdrop hidden" id="new-product-modal" data-static-backdrop="true">
        <div class="modal-card">
            <div class="modal-header">
                <span class="modal-title">Add New Product</span>
                <button type="button" class="win-close-btn" data-close-modal="new-product-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <form id="new-product-form">
                <div class="modal-body">
                    <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label" for="new-product-department">Department</label>
                            <select id="new-product-department" name="department_target" class="field-input"
                                required>
                                <option value="product">Foods</option>
                                <option value="perfume">Perfumes</option>
                                <option value="toy">Toys</option>
                                <option value="cosmetic">Cosmetics</option>
                                @foreach ($customSections as $section)
                                    <option value="custom:{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="new-product-code">Item Code</label>
                            <div style="display:flex;gap:6px;">
                                <input type="text" id="new-product-code" name="product_code" class="field-input"
                                    placeholder="e.g. FD-1731" required maxlength="50">
                                <button type="button" class="btn" id="btn-generate-code">Generate Code</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="new-product-name">Product Name</label>
                        <input type="text" id="new-product-name" name="name" class="field-input"
                            placeholder="e.g. Lindt Milk Chocolate 100g" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="new-product-sinhala">Sinhala Name (optional &mdash; for labels only)</label>
                        <input type="text" id="new-product-sinhala" name="sinhala_name" class="field-input"
                            placeholder="Auto-generated if left empty" maxlength="255">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label" for="new-product-category">Category</label>
                            <input type="text" id="new-product-category" name="category" class="field-input"
                                placeholder="General" maxlength="120">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="new-product-brand">Brand (optional)</label>
                            <input type="text" id="new-product-brand" name="brand" class="field-input"
                                placeholder="e.g. Lindt" maxlength="120">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label" for="new-product-size">Size / Weight (optional)</label>
                            <input type="text" id="new-product-size" name="size_weight" class="field-input"
                                placeholder="e.g. 100g" maxlength="80">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="new-product-origin">Origin (optional)</label>
                            <input type="text" id="new-product-origin" name="origin" class="field-input"
                                placeholder="e.g. Italy" maxlength="80">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label" for="new-product-cost">Cost Price (Rs.)</label>
                            <input type="number" id="new-product-cost" name="cost_price" class="field-input"
                                min="0" step="0.01" value="0">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="new-product-price">Selling Price (Rs.)</label>
                            <input type="number" id="new-product-price" name="selling_price" class="field-input"
                                min="0" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="new-product-qty">Stock Qty</label>
                            <input type="number" id="new-product-qty" name="quantity" class="field-input"
                                min="0" step="1" value="1" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="new-product-image">Product Image (optional)</label>
                        <input type="file" id="new-product-image" name="image_1" class="field-input"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="new-product-modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-new-product">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stock Price Update Modal -->
    <div class="modal-backdrop hidden" id="price-edit-modal" data-static-backdrop="true">
        <div class="modal-card">
            <div class="modal-header">
                <span class="modal-title">Update Stock Price</span>
                <button type="button" class="win-close-btn" data-close-modal="price-edit-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <form id="price-edit-form">
                <div class="modal-body">
                    <div style="font-size:13px;font-weight:700;" id="price-edit-item-label"></div>
                    <div style="font-size:12px;color:#64748b;" id="price-edit-catalog-hint"></div>
                    <div class="form-group">
                        <label class="form-label" for="price-edit-input">New Selling Price (Rs.)</label>
                        <input type="number" id="price-edit-input" class="field-input" min="0"
                            step="0.01" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="price-edit-modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btn-apply-price-submit">Update Stock
                        Price</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Receipt Modal (Screen + Print) -->
    <div class="modal-backdrop hidden" id="receipt-modal" data-static-backdrop="true">
        <div class="modal-card">
            <div class="modal-header">
                <span class="modal-title" id="receipt-modal-title">Bill Receipt <span style="font-size:11px;font-weight:600;color:#64748b;">&middot; EPSON TM-T81III (80mm)</span></span>
                <button type="button" class="win-close-btn" data-close-modal="receipt-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="thermal-paper" id="receipt-paper"></div>
            </div>
            <div class="modal-footer">
                <a href="#" target="_blank" rel="noopener" class="btn" id="btn-open-receipt-page">Open
                    Full Receipt</a>
                <button type="button" class="btn btn-amber" id="btn-print-receipt">Print Receipt</button>
                <button type="button" class="btn btn-primary" data-close-modal="receipt-modal">New Sale</button>
            </div>
        </div>
    </div>

    <!-- Bills & Sales Report Modal -->
    <div class="modal-backdrop hidden" id="history-modal" data-static-backdrop="true">
        <div class="modal-card wide">
            <div class="modal-header">
                <span class="modal-title">Bills &amp; Sales History</span>
                <button type="button" class="win-close-btn" data-close-modal="history-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="history-summary" id="history-summary-cards"></div>
                <div id="history-daily-strip" class="history-daily-strip"></div>
                <div class="history-filters">
                    <input type="text" id="history-search" class="field-input" style="flex:1;min-width:180px;"
                        placeholder="Search bill # or customer...">
                    <select id="history-status" class="filter-select" style="display:none;">
                        <option value="">All Statuses</option>
                    </select>
                    <input type="date" id="history-date" class="filter-select">
                    <button type="button" class="btn" id="btn-history-filter">Filter</button>
                    <button type="button" class="btn btn-primary" id="btn-email-daily-report" disabled title="Active Monday–Saturday after 9:00 PM, Sunday after 2:00 PM">Email Day Sales</button>
                </div>
                <div class="table-wrap">
                    <table class="pos-table">
                        <thead>
                            <tr>
                                <th>Bill #</th>
                                <th>Date / Time</th>
                                <th>Customer</th>
                                <th class="is-center">Items</th>
                                <th>Payment</th>
                                <th class="is-num">Total</th>
                                <th class="is-num">Receipt</th>
                            </tr>
                        </thead>
                        <tbody id="history-table-body">
                            <tr>
                                <td colspan="7" style="text-align:center;color:#64748b;">Loading bills...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Create / Price Change Confirmation Modal -->
    <div class="modal-backdrop hidden" id="pos-action-confirm-modal" data-static-backdrop="true" style="z-index:80;">
        <div class="modal-card" style="max-width:440px;">
            <div class="modal-header">
                <span class="modal-title" id="pos-confirm-modal-title">Confirm Action</span>
                <button type="button" class="win-close-btn" id="btn-pos-confirm-close" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="gap:10px;">
                <div id="pos-confirm-modal-message" style="font-size:13.5px;color:#0f172a;line-height:1.5;"></div>
                <div id="pos-confirm-modal-details" style="font-size:12.5px;color:#475569;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:10px 12px;display:grid;gap:4px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" id="btn-pos-confirm-cancel">Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-pos-confirm-accept">Confirm</button>
            </div>
        </div>
    </div>

    <!-- Remove Bill Item Confirmation Modal -->
    <div class="modal-backdrop hidden" id="remove-item-modal" data-static-backdrop="true">
        <div class="modal-card" style="max-width:420px;">
            <div class="modal-header">
                <span class="modal-title" id="remove-modal-title">Remove Product</span>
                <button type="button" class="win-close-btn" data-close-modal="remove-item-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div id="remove-modal-message" style="font-size:13.5px;color:#0f172a;line-height:1.5;">
                    Are you sure you want to remove <strong id="remove-item-name">this product</strong> from the current bill?
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-close-modal="remove-item-modal">Cancel</button>
                <button type="button" class="btn btn-solid-danger" id="btn-confirm-remove-item">Remove Product</button>
            </div>
        </div>
    </div>

    <!-- Void Bill Confirmation Modal -->
    <div class="modal-backdrop hidden" id="void-modal" data-static-backdrop="true">
        <div class="modal-card">
            <div class="modal-header">
                <span class="modal-title">Void POS Bill</span>
                <button type="button" class="win-close-btn" data-close-modal="void-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <form id="void-bill-form">
                <div class="modal-body">
                    <div style="font-size:13px;">
                        Voiding bill <strong id="void-bill-number-label"></strong>? This marks the bill as voided in
                        sales history.
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="void-reason-input">Reason (optional)</label>
                        <input type="text" id="void-reason-input" class="field-input"
                            placeholder="e.g. Customer returned items / Wrong entry" maxlength="500">
                    </div>
                    <label class="stock-toggle">
                        <input type="checkbox" id="void-restore-stock" checked>
                        <span>Restore item quantities back to inventory stock</span>
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-close-modal="void-modal">Cancel</button>
                    <button type="submit" class="btn btn-solid-danger">Confirm Void</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Product List Modal (opened via Search Icon) -->
    <div class="modal-backdrop hidden" id="catalog-modal" data-static-backdrop="true">
        <div class="modal-card wide" style="max-height:88vh;">
            <div class="modal-header">
                <span class="modal-title">Product List <span id="catalog-modal-count" style="font-size:11.5px;font-weight:600;color:#64748b;"></span></span>
                <button type="button" class="win-close-btn" data-close-modal="catalog-modal" title="Close" aria-label="Close">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                        <path d="M2 2l8 8M10 2l-8 8"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="padding:12px 16px;">
                <input type="text" id="catalog-modal-search" class="field-input" placeholder="Filter product list..." autocomplete="off">
                <div class="product-grid" id="catalog-modal-grid" style="max-height:58vh;overflow-y:auto;padding-right:2px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" data-close-modal="catalog-modal">Close</button>
            </div>
        </div>
    </div>

    <div class="toast-wrap" id="pos-toasts" aria-live="polite"></div>

    <script
        src="{{ asset('js/pos.js') }}?v={{ file_exists(public_path('js/pos.js')) ? filemtime(public_path('js/pos.js')) : '1' }}">
    </script>
    <script
        src="{{ asset('js/sinhala-ime.js') }}?v={{ file_exists(public_path('js/sinhala-ime.js')) ? filemtime(public_path('js/sinhala-ime.js')) : '1' }}"
        defer>
    </script>
</body>

</html>

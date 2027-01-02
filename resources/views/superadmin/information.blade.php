<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Information — {{ $shopName }}</title>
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
            --shadow-card: 0 8px 28px rgba(15, 23, 42, 0.06);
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
            line-height: 1.5;
        }

        .page-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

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
            text-decoration: none;
            cursor: pointer;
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

        .main-content {
            flex: 1;
            max-width: 880px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 16px 36px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header {
            background: var(--bg-muted);
            border-bottom: 1px solid var(--border);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-title {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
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

        .card-body {
            padding: 18px;
        }

        .catalog-summary-line {
            margin: 0 0 14px;
            font-size: 13.5px;
            color: var(--text-primary);
        }

        .catalog-summary-line strong {
            color: var(--accent);
        }

        .dept-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
        }

        .dept-tile {
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-muted);
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .dept-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .dept-count {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .shortcut-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 10px;
        }

        .shortcut-item {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .shortcut-desc {
            font-size: 12.5px;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .kbd-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        .kbd-key {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 24px;
            padding: 0 7px;
            border-radius: 5px;
            border: 1px solid var(--border-strong);
            background: var(--bg-muted);
            color: var(--text-primary);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11.5px;
            font-weight: 600;
        }

        .info-list {
            margin: 0;
            padding-left: 18px;
            color: var(--text-secondary);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
    </style>
</head>
<body>
    <div class="page-shell">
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
                    <span class="brand-pill">Information</span>
                </h1>
            </div>
            <div class="topbar-actions">
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn">Admin Panel</a>
                @endif
                <a href="{{ route('pos.labels') }}" class="btn">Print Labels</a>
                <a href="{{ route('pos.index') }}" class="btn btn-primary">Back to POS</a>
            </div>
        </header>

        <main class="main-content">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Catalog Status &amp; Indexed Stock</h2>
                    <a href="{{ route('pos.index') }}" class="win-close-btn" title="Close" aria-label="Close">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="square" aria-hidden="true">
                            <path d="M2 2l8 8M10 2l-8 8"/>
                        </svg>
                    </a>
                </div>
                <div class="card-body">
                    <p class="catalog-summary-line">
                        <strong>{{ number_format($totalProducts) }} products indexed</strong> — type or scan a code to search in the POS terminal.
                    </p>
                    <div class="dept-grid">
                        @foreach ($departmentCounts as $dept)
                            <div class="dept-tile">
                                <span class="dept-name">{{ $dept['label'] }}</span>
                                <span class="dept-count">{{ number_format($dept['count']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">POS Keyboard Shortcuts</h2>
                </div>
                <div class="card-body">
                    <div class="shortcut-list">
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Focus search bar</span>
                            <span class="kbd-group"><kbd class="kbd-key">/</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Navigate product search or current bill</span>
                            <span class="kbd-group"><kbd class="kbd-key">&uarr;</kbd><kbd class="kbd-key">&darr;</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Add selected product to bill</span>
                            <span class="kbd-group"><kbd class="kbd-key">Enter</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Sinhala Keyboard ON / OFF</span>
                            <span class="kbd-group"><kbd class="kbd-key">F2</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Update selected product price in bill</span>
                            <span class="kbd-group"><kbd class="kbd-key">F4</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Remove selected product from bill</span>
                            <span class="kbd-group"><kbd class="kbd-key">Delete</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Open Bills</span>
                            <span class="kbd-group"><kbd class="kbd-key">F9</kbd></span>
                        </div>
                        <div class="shortcut-item">
                            <span class="shortcut-desc">Clear product search results</span>
                            <span class="kbd-group"><kbd class="kbd-key">Esc</kbd></span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Sinhala Keyboard (F2)</h2>
                </div>
                <div class="card-body">
                    <ul class="info-list">
                        <li>Press <kbd class="kbd-key">F2</kbd> to turn Sinhala typing ON or OFF.</li>
                        <li>Works in <strong>POS Search</strong>, <strong>Add New Product</strong>, <strong>Print Labels</strong>, and <strong>Admin Panel</strong>.</li>
                    </ul>
                </div>
            </section>

            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Printers Profile</h2>
                </div>
                <div class="card-body">
                    <ul class="info-list">
                        <li><strong>Bills Printer:</strong> EPSON TM-T81III (Model M352A) &mdash; 80mm Thermal Roll (72mm Printable Width, Auto-Cut) &middot; Used for <strong>Bills Only</strong>.</li>
                        <li><strong>Label Printer:</strong> Xprinter XP-H400B &mdash; Thermal Transfer Label Printer (203 DPI &middot; 50&times;50mm 2-Across / 50&times;40mm / 60&times;40mm / 50&times;30mm) &middot; Used for <strong>Print Labels Only</strong>.</li>
                    </ul>
                </div>
            </section>
        </main>
    </div>
</body>
</html>

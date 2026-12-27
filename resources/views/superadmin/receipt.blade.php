<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <title>Receipt {{ $bill->bill_number }} | {{ $shopName }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background: #f8fafc;
            color: #111827;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        .toolbar {
            display: flex;
            gap: 10px;
            font-family: ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
        .btn {
            padding: 9px 16px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-print {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .paper {
            width: 100%;
            max-width: 80mm;
            background: #ffffff;
            padding: 16px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 12px;
            line-height: 1.45;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            position: relative;
        }
        .center { text-align: center; }
        .meta-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 11px;
            margin-bottom: 4px;
        }
        .shop {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 1px;
        }
        .subline {
            font-size: 11px;
            line-height: 1.35;
        }
        .cashier-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 8px;
            margin-top: 8px;
            font-size: 11px;
        }
        .invoice-col {
            text-align: right;
            line-height: 1.3;
        }
        .divider {
            border-top: 1px dashed #4b5563;
            margin: 6px 0;
        }
        .col-label {
            font-size: 11.5px;
            margin-bottom: 2px;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: 0.55fr 1fr 0.65fr 1fr 1.05fr;
            gap: 4px;
            align-items: baseline;
            text-align: right;
            font-size: 11.5px;
            font-variant-numeric: tabular-nums;
        }
        .grid-4 > :first-child { text-align: left; }
        .item { margin-bottom: 4px; }
        .item-name {
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.01em;
            word-break: break-word;
        }
        .totals-split {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            font-size: 11.5px;
            font-variant-numeric: tabular-nums;
        }
        .totals-grid {
            display: grid;
            grid-template-columns: auto auto;
            gap: 2px 6px;
            text-align: right;
        }
        .totals-grid .lbl { text-align: right; }
        .net-row {
            font-weight: 900;
            font-size: 12.5px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 11.5px;
            letter-spacing: 0.02em;
        }
        .void-stamp {
            margin: 8px 0;
            padding: 4px;
            text-align: center;
            border: 2px solid #dc2626;
            color: #dc2626;
            font-weight: 900;
            letter-spacing: 0.1em;
        }
        @page {
            size: 80mm auto;
            margin: 0mm;
        }
        @media print {
            html, body {
                width: 80mm;
                background: #ffffff;
                color: #000000;
                padding: 0;
                margin: 0;
            }
            .toolbar {
                display: none !important;
            }
            .paper {
                box-shadow: none;
                border: none;
                border-radius: 0;
                width: 72mm;
                max-width: 72mm;
                padding: 2mm 2.5mm 5mm;
                margin: 0 auto;
                font-size: 11px;
                line-height: 1.38;
                color: #000000;
            }
            .paper * {
                color: #000000 !important;
            }
            .divider {
                border-top-color: #000000;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="btn btn-print" id="btn-print-page">Print Receipt</button>
        <a href="{{ route('superadmin.index') }}" class="btn">Back to POS</a>
    </div>

    @php
        $localTime = $bill->created_at?->copy()->timezone('Asia/Colombo');
        $changeNum = (float) $bill->change_due;
        $changeText = abs($changeNum) < 0.005 ? '0.0' : number_format($changeNum, 2, '.', '');
        $payLabel = $bill->payment_method === 'cash' ? 'Cash Pay' : ($bill->paymentMethodLabel() . ' Pay');
        $paidAmount = $bill->amount_tendered !== null ? (float) $bill->amount_tendered : (float) $bill->total_amount;
    @endphp

    <div class="paper">
        <div class="meta-top">
            <span>[ Original ]</span>
            <span>{{ $localTime?->format('Y-m-d') }}&nbsp;&nbsp;{{ $localTime?->format('H:i:s') }}</span>
        </div>

        <div class="center">
            <div class="shop">{{ $shopName }}</div>
            <div class="subline">{{ $shopAddress }}</div>
            <div class="subline">Tel : {{ $shopPhone }}</div>
        </div>

        @if ($bill->isVoided())
            <div class="void-stamp">VOIDED BILL</div>
        @endif

        <div class="cashier-row">
            <span>Cashier :{{ $bill->cashier?->name ?? 'System Admin' }}</span>
            <div class="invoice-col">
                <div>Invoice No :</div>
                <div>{{ $bill->bill_number }}</div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="col-label">Item Name</div>
        <div class="grid-4">
            <span></span>
            <span>Selling</span>
            <span>Qty</span>
            <span>Retail</span>
            <span>Total</span>
        </div>

        <div class="divider"></div>

        @foreach (array_values($bill->items ?? []) as $index => $item)
            @php
                $selling = (float) ($item['unit_price'] ?? 0);
                $retail = (float) ($item['catalog_price'] ?? $selling);
                $qty = (float) ($item['quantity'] ?? 0);
                $lineTotal = (float) ($item['line_total'] ?? ($selling * $qty));
            @endphp
            <div class="item">
                <div class="item-name">{{ $index + 1 }}. {{ strtoupper((string) ($item['name'] ?? '')) }}</div>
                <div class="grid-4">
                    <span></span>
                    <span>{{ number_format($selling, 2, '.', '') }}</span>
                    <span>{{ number_format($qty, 1, '.', '') }}</span>
                    <span>{{ number_format($retail, 2, '.', '') }}</span>
                    <span>{{ number_format($lineTotal, 2, '.', '') }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="totals-split">
            <div>Discount :{{ number_format((float) $bill->discount_amount, 2, '.', '') }}</div>
            <div class="totals-grid">
                <span class="lbl">Gross Val :</span><span>{{ number_format((float) $bill->subtotal, 2, '.', '') }}</span>
                <span class="lbl net-row">Net Value :</span><span class="net-row">{{ number_format((float) $bill->total_amount, 2, '.', '') }}</span>
                <span class="lbl">{{ $payLabel }} :</span><span>{{ number_format($paidAmount, 2, '.', '') }}</span>
                <span class="lbl">Change :</span><span>{{ $changeText }}</span>
            </div>
        </div>

        <div class="footer">THANK YOU COME AGAIN.. !</div>
    </div>

    <script src="{{ asset('js/superadmin-receipt.js') }}?v={{ file_exists(public_path('js/superadmin-receipt.js')) ? filemtime(public_path('js/superadmin-receipt.js')) : '1' }}"></script>
</body>
</html>

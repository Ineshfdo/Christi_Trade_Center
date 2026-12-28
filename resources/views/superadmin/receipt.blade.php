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
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        .toolbar {
            display: flex;
            gap: 10px;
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
@include('superadmin._receipt-styles')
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
        $items = array_values($bill->items ?? []);
        $totalQty = 0.0;
        $itemSavings = 0.0;
        foreach ($items as $it) {
            $q = (float) ($it['quantity'] ?? 0);
            $s = (float) ($it['unit_price'] ?? 0);
            $r = (float) ($it['catalog_price'] ?? $s);
            $totalQty += $q;
            if ($r > $s) {
                $itemSavings += ($r - $s) * $q;
            }
        }
        $discountAmt = (float) $bill->discount_amount;
        $serviceCharge = (float) ($bill->service_charge ?? 0);
        $totalSavings = $itemSavings + $discountAmt;
        $changeNum = (float) $bill->change_due;
        $changeText = abs($changeNum) < 0.005 ? '0.00' : number_format($changeNum, 2, '.', ',');
        $payMethodLabel = $bill->paymentMethodLabel();
        $payLabel = $bill->payment_method === 'cash' ? 'Cash Paid' : ($payMethodLabel . ' Paid');
        $paidAmount = $bill->amount_tendered !== null ? (float) $bill->amount_tendered : (float) $bill->total_amount;
        $qtyFormat = fn (float $q) => abs($q - round($q)) < 0.001 ? (string) (int) round($q) : number_format($q, 2, '.', '');
    @endphp

    <div class="thermal-paper">
        <div class="thermal-header">
            <div class="thermal-crest-row">
                <span class="thermal-crest-tag">Imported</span>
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
                    <clipPath id="ctc-flag-clip">
                        <rect x="33.2" y="22.7" width="33.6" height="17.6" rx="2.8" />
                    </clipPath>
                    <g clip-path="url(#ctc-flag-clip)">
                        <rect x="33" y="22.5" width="11.3" height="18" class="ctc-flag-green" />
                        <rect x="44.3" y="22.5" width="11.4" height="18" class="ctc-flag-white" />
                        <rect x="55.7" y="22.5" width="11.3" height="18" class="ctc-flag-red" />
                    </g>
                    <text x="49.2" y="60.5" text-anchor="middle" font-family="Georgia, 'Times New Roman', serif" font-style="italic" font-weight="700" font-size="18.5" class="ctc-crest-script">Christi</text>
                    <text x="50" y="73.5" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-weight="800" font-size="6" class="ctc-crest-sub">TRADE CENTER</text>
                </svg>
                <span class="thermal-crest-tag">Retail</span>
            </div>
            <div class="thermal-shop">{{ $shopName }}</div>
            <div class="thermal-tagline">Imported Foods &bull; Perfumes &bull; Essentials</div>
            <div class="thermal-address">{{ preg_replace('/,(?!\s)/', ', ', (string) $shopAddress) }}</div>
            <div class="thermal-tel">Tel : {{ preg_replace('/\s*\/\s*/', '  |  ', (string) $shopPhone) }}</div>
        </div>

        @if ($bill->isVoided())
            <div class="thermal-void-stamp">VOIDED BILL</div>
        @endif

        <div class="thermal-rule-solid"></div>

        <div class="thermal-meta-grid">
            <span class="thermal-meta-strong">Bill : {{ $bill->bill_number }}</span>
            <span class="thermal-meta-right">{{ $localTime?->format('Y-m-d  H:i:s') }}</span>
            <span>Cashier : {{ $bill->cashier?->name ?? 'System Admin' }}</span>
            <span class="thermal-meta-right">Pay : {{ $payMethodLabel }}</span>
        </div>
        @if (! empty($bill->customer_name) && strtolower(trim((string) $bill->customer_name)) !== 'walk-in customer')
            <div class="thermal-customer-line">Customer : {{ $bill->customer_name }}@if (! empty($bill->customer_phone)) ({{ $bill->customer_phone }})@endif</div>
        @endif

        <div class="thermal-table-head">
            <div class="thermal-col-label">Item Name</div>
            <div class="thermal-grid-4">
                <span></span>
                <span>Qty</span>
                <span>Price</span>
                <span>Amount</span>
            </div>
        </div>

        @foreach ($items as $item)
            @php
                $selling = (float) ($item['unit_price'] ?? 0);
                $qty = (float) ($item['quantity'] ?? 0);
                $lineTotal = (float) ($item['line_total'] ?? ($selling * $qty));
            @endphp
            <div class="thermal-item">
                <div class="thermal-item-name">{{ strtoupper((string) ($item['name'] ?? '')) }}</div>
                <div class="thermal-grid-4">
                    <span></span>
                    <span>{{ $qtyFormat($qty) }}</span>
                    <span>{{ number_format($selling, 2, '.', ',') }}</span>
                    <span class="thermal-item-total">{{ number_format($lineTotal, 2, '.', ',') }}</span>
                </div>
            </div>
        @endforeach

        <div class="thermal-rule-solid"></div>

        <div class="thermal-summary-top">
            <span>Items: {{ count($items) }}</span>
            <span>Total Qty: {{ $qtyFormat($totalQty) }}</span>
        </div>

        <div class="thermal-totals-list">
            <div class="thermal-total-row">
                <span>Subtotal</span>
                <span class="thermal-total-val">{{ number_format((float) $bill->subtotal, 2, '.', ',') }}</span>
            </div>
            @if ($discountAmt > 0.004)
                <div class="thermal-total-row">
                    <span>Discount</span>
                    <span class="thermal-total-val">-{{ number_format($discountAmt, 2, '.', ',') }}</span>
                </div>
            @endif
            @if ($serviceCharge > 0.004)
                <div class="thermal-total-row">
                    <span>Service Charge</span>
                    <span class="thermal-total-val">{{ number_format($serviceCharge, 2, '.', ',') }}</span>
                </div>
            @endif
        </div>

        <div class="thermal-net-box">
            <span>NET TOTAL</span>
            <span class="thermal-total-val">Rs. {{ number_format((float) $bill->total_amount, 2, '.', ',') }}</span>
        </div>

        <div class="thermal-payment-box">
            <div class="thermal-total-row">
                <span>{{ $payLabel }}</span>
                <span class="thermal-total-val">{{ number_format($paidAmount, 2, '.', ',') }}</span>
            </div>
            <div class="thermal-total-row">
                <span>Change</span>
                <span class="thermal-total-val">{{ $changeText }}</span>
            </div>
        </div>

        @if ($totalSavings > 0.004)
            <div class="thermal-savings-box">
                Your Total Savings : Rs. {{ number_format($totalSavings, 2, '.', ',') }}
            </div>
        @endif

        <div class="thermal-footer">
            <div class="thermal-footer-thanks">Thank You For Shopping With Us!</div>
            <div class="thermal-footer-sub">Christi Trade Center &bull; Authentic Imported Goods</div>
            <div class="thermal-footer-note">Please Come Again</div>
        </div>
    </div>

    <script src="{{ asset('js/superadmin-receipt.js') }}?v={{ file_exists(public_path('js/superadmin-receipt.js')) ? filemtime(public_path('js/superadmin-receipt.js')) : '1' }}"></script>
</body>
</html>

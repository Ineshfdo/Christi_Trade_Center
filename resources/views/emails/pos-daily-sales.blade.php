<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Daily POS Sales Report</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#0f172a;">
    <div style="max-width:700px;margin:24px auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="background:#0f172a;color:#ffffff;padding:18px 24px;">
            <div style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#94a3b8;font-weight:700;">
                {{ $report['shop_name'] ?? 'Christi Trade Center' }} &middot; POS End-of-Day Sales
            </div>
            <h1 style="margin:6px 0 0;font-size:20px;font-weight:800;">
                Daily Sales Report — {{ $report['date_label'] ?? $report['report_date'] }}
            </h1>
        </div>

        <div style="padding:20px 24px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:20px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                <tr>
                    <td style="padding:12px 14px;border-right:1px solid #e2e8f0;">
                        <div style="font-size:11px;text-transform:uppercase;color:#64748b;font-weight:700;">Total Sales</div>
                        <div style="font-size:18px;font-weight:800;color:#15803d;">Rs. {{ number_format((float) ($report['total_sales'] ?? 0), 2) }}</div>
                    </td>
                    <td style="padding:12px 14px;border-right:1px solid #e2e8f0;">
                        <div style="font-size:11px;text-transform:uppercase;color:#64748b;font-weight:700;">Total Bills</div>
                        <div style="font-size:18px;font-weight:800;color:#0f172a;">{{ (int) ($report['bills_count'] ?? 0) }}</div>
                    </td>
                    <td style="padding:12px 14px;border-right:1px solid #e2e8f0;">
                        <div style="font-size:11px;text-transform:uppercase;color:#64748b;font-weight:700;">Total Items</div>
                        <div style="font-size:18px;font-weight:800;color:#0f172a;">{{ (int) ($report['items_count'] ?? 0) }}</div>
                    </td>
                    <td style="padding:12px 14px;">
                        <div style="font-size:11px;text-transform:uppercase;color:#64748b;font-weight:700;">Cash / Card / Transfer</div>
                        <div style="font-size:12px;font-weight:700;color:#334155;">
                            Rs. {{ number_format((float) ($report['by_method']['cash'] ?? 0), 0) }} /
                            Rs. {{ number_format((float) ($report['by_method']['card'] ?? 0), 0) }} /
                            Rs. {{ number_format((float) ($report['by_method']['bank_transfer'] ?? 0), 0) }}
                        </div>
                    </td>
                </tr>
            </table>

            <h2 style="margin:0 0 12px;font-size:15px;font-weight:800;color:#0f172a;">
                All Sales (One by One)
            </h2>

            @forelse ($report['bills'] ?? [] as $idx => $bill)
                <div style="border:1px solid #e2e8f0;border-radius:10px;margin-bottom:14px;overflow:hidden;">
                    <div style="background:#f8fafc;padding:10px 14px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;">
                        <div style="font-size:13px;font-weight:700;color:#0f172a;">
                            #{{ $idx + 1 }} &middot; {{ $bill['bill_number'] }}
                            <span style="font-weight:500;color:#64748b;font-size:12px;">({{ $bill['time'] }})</span>
                        </div>
                        <div style="font-size:14px;font-weight:800;color:#15803d;">
                            Rs. {{ number_format((float) $bill['total_amount'], 2) }}
                        </div>
                    </div>
                    <div style="padding:10px 14px;font-size:12px;color:#475569;">
                        <strong>Customer:</strong> {{ $bill['customer_name'] }}
                        &nbsp;|&nbsp;
                        <strong>Payment:</strong> {{ $bill['payment_method_label'] }}
                        &nbsp;|&nbsp;
                        <strong>Cashier:</strong> {{ $bill['cashier_name'] }}
                    </div>
                    <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:12px;border-top:1px solid #f1f5f9;">
                        <thead>
                            <tr style="background:#ffffff;color:#64748b;text-align:left;border-bottom:1px solid #e2e8f0;">
                                <th style="padding:6px 14px;">Item</th>
                                <th style="padding:6px 10px;text-align:right;">Qty</th>
                                <th style="padding:6px 10px;text-align:right;">Price</th>
                                <th style="padding:6px 14px;text-align:right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bill['items'] as $line)
                                <tr style="border-bottom:1px solid #f1f5f9;">
                                    <td style="padding:6px 14px;color:#0f172a;">
                                        {{ $line['name'] ?? 'Item' }}
                                        @if (!empty($line['product_code']))
                                            <span style="color:#64748b;font-size:11px;">[{{ $line['product_code'] }}]</span>
                                        @endif
                                    </td>
                                    <td style="padding:6px 10px;text-align:right;">{{ (int) ($line['quantity'] ?? 1) }}</td>
                                    <td style="padding:6px 10px;text-align:right;">Rs. {{ number_format((float) ($line['unit_price'] ?? 0), 2) }}</td>
                                    <td style="padding:6px 14px;text-align:right;font-weight:700;">Rs. {{ number_format((float) ($line['line_total'] ?? 0), 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p style="color:#64748b;font-size:13px;">No sales recorded for this date.</p>
            @endforelse
        </div>

        <div style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:12px 24px;font-size:11.5px;color:#64748b;">
            Sent automatically at {{ $report['generated_at'] ?? now()->format('d M Y, h:i A') }}. Daily POS bills remain locked in POS history.
        </div>
    </div>
</body>
</html>

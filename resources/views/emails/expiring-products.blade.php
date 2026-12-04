<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Expiry Alert</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f8fafc; color:#1f2937; padding:24px; margin:0;">
    <div style="max-width:680px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; overflow:hidden;">
        <div style="background:#C8102E; color:#ffffff; padding:20px 24px;">
            <h1 style="margin:0; font-size:20px;">Product Expiry Alert — Christi Trade Center</h1>
            <p style="margin:6px 0 0; font-size:13px; opacity:0.95;">
                The following {{ $expiringProducts->count() }} product(s) are expired or expiring within {{ $alertDays }} days.
            </p>
        </div>

        <div style="padding:20px 24px;">
            <table style="width:100%; border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#f3f4f6; text-align:left; border-bottom:1px solid #e5e7eb;">
                        <th style="padding:10px 8px;">Product</th>
                        <th style="padding:10px 8px;">Section</th>
                        <th style="padding:10px 8px;">Code</th>
                        <th style="padding:10px 8px;">Mfg Date</th>
                        <th style="padding:10px 8px;">Expire Date</th>
                        <th style="padding:10px 8px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expiringProducts as $item)
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:10px 8px; font-weight:bold; color:#111827;">{{ $item['name'] }}</td>
                            <td style="padding:10px 8px; color:#4b5563;">{{ $item['section_label'] }}</td>
                            <td style="padding:10px 8px; font-family:monospace; color:#4b5563;">{{ $item['product_code'] }}</td>
                            <td style="padding:10px 8px; color:#4b5563;">
                                {{ $item['manufacture_date'] ? $item['manufacture_date']->format('Y-m-d') : '—' }}
                            </td>
                            <td style="padding:10px 8px; font-weight:bold; color:#C8102E;">
                                {{ $item['expire_date']->format('Y-m-d') }}
                            </td>
                            <td style="padding:10px 8px;">
                                @if ($item['days_remaining'] < 0)
                                    <span style="color:#C8102E; font-weight:bold;">
                                        Expired {{ abs($item['days_remaining']) }}d ago
                                    </span>
                                @elseif ($item['days_remaining'] === 0)
                                    <span style="color:#C8102E; font-weight:bold;">Expires today</span>
                                @else
                                    <span style="color:#b45309; font-weight:bold;">
                                        {{ $item['days_remaining'] }} day(s) left
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="margin:20px 0 0; font-size:12px; color:#6b7280;">
                Review these items in the <a href="{{ url('/admin') }}" style="color:#2C7A2C; font-weight:bold;">Admin Dashboard</a>.
            </p>
        </div>
    </div>
</body>
</html>

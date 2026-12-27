<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $details['action_label'] ?? 'Stock Updated' }} — {{ $details['name'] ?? 'Product' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f7f6;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;background-color:#f5f7f6;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e5e7eb;">
                    <!-- Header -->
                    <tr>
                        <td style="padding:22px 28px 16px;border-bottom:1px solid #f3f4f6;">
                            <div style="font-size:11px;font-weight:bold;letter-spacing:1.2px;text-transform:uppercase;color:#15803d;">
                                Christi Trade Center &middot; POS Stock Notification
                            </div>
                            <h1 style="margin:6px 0 4px;font-size:21px;color:#111827;">
                                {{ $details['action_label'] ?? 'Stock Updated' }}
                            </h1>
                            <p style="margin:0;font-size:13px;color:#6b7280;">
                                Updated by <strong style="color:#111827;">{{ $details['updated_by'] ?? 'Cashier' }}</strong>
                                on {{ $details['updated_at'] ?? now()->format('d M Y, h:i A') }}
                            </p>
                        </td>
                    </tr>

                    <!-- Product Summary + Image -->
                    <tr>
                        <td style="padding:20px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;">
                                <tr>
                                    @if (! empty($imageAbsolutePath) && is_file($imageAbsolutePath) && isset($message))
                                        <td width="136" valign="top" style="padding:14px 0 14px 14px;">
                                            <img src="{{ $message->embed($imageAbsolutePath) }}"
                                                alt="{{ $details['name'] ?? 'Product' }}"
                                                width="120"
                                                style="display:block;width:120px;height:120px;object-fit:contain;background:#ffffff;border:1px solid #e5e7eb;border-radius:10px;padding:4px;" />
                                        </td>
                                    @endif
                                    <td valign="top" style="padding:14px 16px;">
                                        <div style="font-size:11px;font-weight:bold;color:#15803d;text-transform:uppercase;letter-spacing:0.6px;">
                                            {{ $details['department'] ?? 'Catalog' }}
                                            @if (! empty($details['product_code']))
                                                &middot; {{ $details['product_code'] }}
                                            @endif
                                        </div>
                                        <div style="margin:4px 0 10px;font-size:17px;font-weight:bold;color:#111827;">
                                            {{ $details['name'] ?? '' }}
                                        </div>

                                        <table role="presentation" width="100%" cellpadding="4" cellspacing="0" style="font-size:13px;color:#374151;">
                                            @if (isset($details['old_selling_price']) && $details['old_selling_price'] !== null)
                                                <tr>
                                                    <td width="44%" style="color:#6b7280;">Previous Price</td>
                                                    <td style="color:#6b7280;text-decoration:line-through;">
                                                        Rs. {{ number_format((float) $details['old_selling_price'], 2) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            <tr>
                                                <td width="44%" style="color:#6b7280;"><strong>Selling Price</strong></td>
                                                <td style="color:#15803d;font-weight:bold;font-size:15px;">
                                                    Rs. {{ number_format((float) ($details['selling_price'] ?? 0), 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color:#6b7280;">Cost Price</td>
                                                <td style="color:#111827;">Rs. {{ number_format((float) ($details['cost_price'] ?? 0), 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#6b7280;">Stock Quantity</td>
                                                <td style="color:#111827;font-weight:bold;">{{ (int) ($details['quantity'] ?? 0) }} unit(s)</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Additional Product Details -->
                    <tr>
                        <td style="padding:0 28px 20px;">
                            <table role="presentation" width="100%" cellpadding="7" cellspacing="0" style="border-collapse:collapse;font-size:13px;border:1px solid #f3f4f6;border-radius:10px;">
                                <tr style="border-bottom:1px solid #f3f4f6;">
                                    <td width="35%" style="color:#6b7280;background:#f9fafb;"><strong>Item Code</strong></td>
                                    <td style="color:#111827;">{{ $details['product_code'] ?: '—' }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f3f4f6;">
                                    <td style="color:#6b7280;background:#f9fafb;"><strong>Department</strong></td>
                                    <td style="color:#111827;">{{ $details['department'] ?: '—' }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f3f4f6;">
                                    <td style="color:#6b7280;background:#f9fafb;"><strong>Category</strong></td>
                                    <td style="color:#111827;">{{ $details['category'] ?: '—' }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f3f4f6;">
                                    <td style="color:#6b7280;background:#f9fafb;"><strong>Brand</strong></td>
                                    <td style="color:#111827;">{{ $details['brand'] ?: '—' }}</td>
                                </tr>
                                <tr style="border-bottom:1px solid #f3f4f6;">
                                    <td style="color:#6b7280;background:#f9fafb;"><strong>Size / Weight</strong></td>
                                    <td style="color:#111827;">{{ $details['size_weight'] ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;background:#f9fafb;"><strong>Origin</strong></td>
                                    <td style="color:#111827;">{{ $details['origin'] ?: '—' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:14px 28px;background:#f9fafb;border-top:1px solid #f3f4f6;font-size:12px;color:#6b7280;text-align:center;">
                            Christi Trade Center &middot; Bandkada Junction, Katuneriya, Wennappuwa
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

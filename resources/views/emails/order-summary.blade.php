<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Summary — {{ $order->order_number }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f7f6;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;background-color:#f5f7f6;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e5e7eb;">
                    <!-- Italian Tricolour Top Bar -->
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="33.33%" height="4" style="background:#009246;"></td>
                                    <td width="33.34%" height="4" style="background:#ffffff;"></td>
                                    <td width="33.33%" height="4" style="background:#C8102E;"></td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td style="padding:24px 28px 16px;border-bottom:1px solid #f3f4f6;">
                            <div style="font-size:11px;font-weight:bold;letter-spacing:1.2px;text-transform:uppercase;color:#2C7A2C;">
                                Christi Trade Center · New Order
                            </div>
                            <h1 style="margin:6px 0 4px;font-size:22px;color:#111827;">
                                Order {{ $order->order_number }}
                            </h1>
                            <p style="margin:0;font-size:13px;color:#6b7280;">
                                Placed on {{ $order->created_at?->format('d M Y, h:i A') }} &middot; Status: <strong style="color:#2C7A2C;text-transform:uppercase;">{{ $order->status }}</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Customer Details -->
                    <tr>
                        <td style="padding:20px 28px;">
                            <h2 style="margin:0 0 10px;font-size:13px;text-transform:uppercase;letter-spacing:0.8px;color:#6b7280;">
                                Customer &amp; Delivery Details
                            </h2>
                            <table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="background:#f9fafb;border-radius:10px;border:1px solid #f3f4f6;font-size:13px;">
                                <tr>
                                    <td width="35%" style="color:#6b7280;"><strong>Name</strong></td>
                                    <td style="color:#111827;">{{ $order->customer_name }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;"><strong>Phone</strong></td>
                                    <td style="color:#111827;">{{ $order->customer_phone }}</td>
                                </tr>
                                @if ($order->customer_email)
                                    <tr>
                                        <td style="color:#6b7280;"><strong>Email</strong></td>
                                        <td style="color:#111827;">{{ $order->customer_email }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td style="color:#6b7280;"><strong>Address</strong></td>
                                    <td style="color:#111827;">
                                        {{ $order->shipping_address }}{{ $order->city ? ', ' . $order->city : '' }}
                                        @if ($order->google_maps_url)
                                            <br><a href="{{ $order->google_maps_url }}" style="color:#2C7A2C;font-weight:bold;text-decoration:none;">View on Google Maps &rarr;</a>
                                        @endif
                                    </td>
                                </tr>
                                @if ($order->notes)
                                    <tr>
                                        <td style="color:#6b7280;"><strong>Notes</strong></td>
                                        <td style="color:#111827;">{{ $order->notes }}</td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    <!-- Ordered Items -->
                    <tr>
                        <td style="padding:0 28px 20px;">
                            <h2 style="margin:0 0 10px;font-size:13px;text-transform:uppercase;letter-spacing:0.8px;color:#6b7280;">
                                Order Items
                            </h2>
                            <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:13px;">
                                <thead>
                                    <tr style="border-bottom:2px solid #e5e7eb;color:#6b7280;text-align:left;">
                                        <th style="padding:8px 4px;">Item</th>
                                        <th style="padding:8px 4px;text-align:center;">Qty</th>
                                        <th style="padding:8px 4px;text-align:right;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items ?? [] as $item)
                                        <tr style="border-bottom:1px solid #f3f4f6;">
                                            <td style="padding:10px 4px;color:#111827;">
                                                <strong>{{ $item['name'] }}</strong>
                                                @if (!empty($item['gift_box']['items']))
                                                    <div style="margin-top:4px;font-size:12px;color:#6b7280;">
                                                        @foreach ($item['gift_box']['items'] as $bItem)
                                                            &bull; {{ $bItem['name'] }} &times; {{ $bItem['quantity'] }}<br>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="padding:10px 4px;text-align:center;color:#374151;">{{ $item['quantity'] }}</td>
                                            <td style="padding:10px 4px;text-align:right;font-weight:bold;color:#111827;">
                                                Rs. {{ number_format((float) $item['price'] * (int) $item['quantity'], 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    @if ((float) ($order->delivery_fee ?? 0) > 0)
                                        <tr style="border-bottom:1px solid #f3f4f6;">
                                            <td colspan="2" style="padding:10px 4px;font-size:13px;color:#6b7280;">
                                                Delivery Fee @if ($order->delivery_distance_km !== null) ({{ number_format((float) $order->delivery_distance_km, 2) }} km) @endif
                                            </td>
                                            <td style="padding:10px 4px;text-align:right;font-size:13px;font-weight:bold;color:#111827;">
                                                Rs. {{ number_format((float) $order->delivery_fee, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" style="padding:14px 4px 4px;font-size:15px;font-weight:bold;color:#111827;">
                                            Total Amount
                                        </td>
                                        <td style="padding:14px 4px 4px;text-align:right;font-size:17px;font-weight:bold;color:#2C7A2C;">
                                            Rs. {{ number_format((float) $order->total_amount, 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:16px 28px;background:#f9fafb;border-top:1px solid #f3f4f6;font-size:12px;color:#6b7280;text-align:center;">
                            Bank transfer receipt is attached to this email.<br>
                            Christi Trade Center &middot; Bandkada Junction, Katuneriya, Wennappuwa
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

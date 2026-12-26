<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222831; font-size: 12px; }
        .header { background: #101b2d; color: #fff; padding: 24px; }
        .brand { font-size: 24px; font-weight: bold; }
        .brand span { color: #ff6b35; }
        .meta { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th { background: #f4f6f8; text-align: left; padding: 10px; }
        td { border-bottom: 1px solid #e5e7eb; padding: 10px; }
        .right { text-align: right; }
        .summary { width: 280px; margin-left: auto; margin-top: 20px; }
        .summary td { border: none; padding: 6px; }
        .total { background: #101b2d; color: #fff; font-size: 15px; font-weight: bold; }
        .footer { margin-top: 40px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="border:0"><div class="brand">KRUNAL<span>SHOES</span></div><div>STEP UP YOUR STYLE</div></td>
                <td class="right" style="border:0"><strong>TAX INVOICE</strong><br>{{ $order->order_number }}<br>{{ $order->created_at->format('d M Y') }}</td>
            </tr>
        </table>
    </div>
    <table>
        <tr>
            <td style="border:0"><strong>Bill to</strong><br>{{ $order->customer_name }}<br>{{ $order->email }}<br>{{ $order->phone }}</td>
            <td class="right" style="border:0"><strong>Ship to</strong><br>{{ $order->shipping_address }}</td>
        </tr>
    </table>
    <table>
        <thead><tr><th>Item</th><th>Size / Color</th><th class="right">Qty</th><th class="right">Unit Price</th><th class="right">Amount</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}<br><small>{{ $item->sku }}</small></td>
                    <td>{{ $item->size ?? '-' }} / {{ $item->color ?? '-' }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">₹{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table class="summary">
        <tr><td>Subtotal</td><td class="right">₹{{ number_format($order->subtotal, 2) }}</td></tr>
        <tr><td>Discount</td><td class="right">- ₹{{ number_format($order->discount, 2) }}</td></tr>
        <tr><td>GST (18%)</td><td class="right">₹{{ number_format($order->gst, 2) }}</td></tr>
        <tr><td>Delivery</td><td class="right">₹{{ number_format($order->delivery_charge, 2) }}</td></tr>
        <tr class="total"><td>Grand Total</td><td class="right">₹{{ number_format($order->grand_total, 2) }}</td></tr>
    </table>
    <div class="footer">Thank you for shopping with Krunal Shoes.</div>
</body>
</html>

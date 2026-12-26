<div style="font-family:Arial,sans-serif;color:#222831">
    <h2 style="color:#101b2d">Thank you for your order</h2>
    <p>Your invoice for order <strong>{{ $order->order_number }}</strong> is attached.</p>
    <p>Order total: <strong>₹{{ number_format($order->grand_total, 2) }}</strong></p>
    <p style="color:#64748b">KRUNAL SHOES — STEP UP YOUR STYLE.</p>
</div>

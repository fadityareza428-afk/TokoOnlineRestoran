<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:Inter,system-ui,Arial,sans-serif;padding:24px;background:#f8fafc}
        .card{background:#fff;padding:16px;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);margin-bottom:12px}
        .muted{color:#6b7280;font-size:13px}
        .flex{display:flex;gap:12px;align-items:center}
        .right{margin-left:auto}
    </style>
</head>
<body>
    <h1>Orders</h1>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <p class="muted">No orders yet.</p>
    @else
        @foreach($orders as $order)
            <div class="card">
                <div class="flex">
                    <div>
                        <div><strong>Order #{{ $order->id }}</strong></div>
                        <div class="muted">Placed: {{ $order->created_at }}</div>
                        @if($order->reference_code)
                            <div style="margin-top:4px">
                                <span style="background:#dbeafe;color:#1e40af;padding:2px 10px;border-radius:6px;font-size:12px;font-weight:700;letter-spacing:.05em">{{ $order->reference_code }}</span>
                            </div>
                            <div style="margin-top:6px">
                                <img src="https://barcode.tec-it.com/barcode.ashx?data={{ urlencode($order->reference_code) }}&code=Code128&translate-esc=true&dpi=72&imagetype=png" alt="{{ $order->reference_code }}" style="height:32px;width:auto">
                            </div>
                        @endif
                    </div>
                    <div class="right"><strong>{{ number_format($order->total, 0, ',', '.') }} IDR</strong></div>
                </div>

                <div style="margin-top:12px">
                    <ul>
                        @foreach($order->items as $item)
                            <li>{{ $item->quantity }} × {{ $item->name }} — {{ number_format($item->price * $item->quantity, 0, ',', '.') }} IDR</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex" style="margin-top:14px">
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button danger">Hapus Pesanan</button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif

</body>
</html>

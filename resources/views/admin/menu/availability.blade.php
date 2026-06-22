<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ketersediaan Menu — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{font-family:Inter,system-ui,Arial,sans-serif;background:#f8fafc;color:#111827;padding:24px;max-width:900px;margin:0 auto}
        .header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap}
        .header h1{margin:0;font-size:1.5rem}
        .header .muted{color:#6b7280;margin:4px 0 0 0;font-size:14px}
        .nav-links{display:flex;gap:10px}
        .nav-links a{padding:8px 16px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;transition:all .15s}
        .nav-links a:not(.active){background:#e5e7eb;color:#374151}
        .nav-links a.active{background:#2563eb;color:#fff}
        .nav-links a:hover:not(.active){background:#d1d5db}
        .flash{padding:14px 18px;border-radius:14px;background:#def7ec;color:#0f766e;margin-bottom:18px;font-weight:600}
        .item{display:flex;align-items:center;justify-content:space-between;gap:16px;background:#fff;padding:16px 20px;border-radius:16px;box-shadow:0 4px 12px rgba(15,23,42,.06);margin-bottom:10px;transition:all .15s}
        .item:hover{box-shadow:0 6px 20px rgba(15,23,42,.1)}
        .item-info{flex:1;min-width:0}
        .item-name{font-weight:600;font-size:15px;margin-bottom:2px}
        .item-price{font-size:13px;color:#6b7280}
        .item-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;margin-left:10px}
        .item-badge.available{background:#def7ec;color:#0f766e}
        .item-badge.unavailable{background:#fee2e2;color:#dc2626}
        .toggle-form{margin:0}
        .toggle-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border:none;border-radius:12px;font-weight:700;font-size:14px;cursor:pointer;transition:all .15s;font-family:inherit;min-width:140px;justify-content:center}
        .toggle-btn.available{background:#fef3c7;color:#b45309}
        .toggle-btn.available:hover{background:#fde68a}
        .toggle-btn.unavailable{background:#def7ec;color:#0f766e}
        .toggle-btn.unavailable:hover{background:#bbf7d0}
        .empty{text-align:center;padding:48px 24px;color:#6b7280;background:#fff;border-radius:16px}
        .group-label{font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:.05em;color:#6b7280;margin:24px 0 12px 0}
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Atur Ketersediaan Menu</h1>
            <p class="muted">Klik tombol untuk mengubah status tersedia/habis.</p>
        </div>
        <div class="nav-links">
            <a href="{{ route('admin.menu.index') }}">Kelola Menu</a>
            <a href="{{ route('admin.orders.index') }}">Pesanan</a>
            <a href="{{ route('admin.menu.availability') }}" class="active">Ketersediaan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    @php
        $available = $items->where('is_available', true);
        $unavailable = $items->where('is_available', false);
    @endphp

    @if($available->isNotEmpty())
        <div class="group-label">Tersedia ({{ $available->count() }})</div>
        @foreach($available as $item)
            <div class="item">
                <div class="item-info">
                    <div class="item-name">
                        {{ $item->name }}
                        <span class="item-badge available">Tersedia</span>
                    </div>
                    <div class="item-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <form action="{{ route('admin.menu.toggle', $item) }}" method="POST" class="toggle-form">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="toggle-btn available" title="Tandai habis">
                        <span>●</span> Tandai Habis
                    </button>
                </form>
            </div>
        @endforeach
    @endif

    @if($unavailable->isNotEmpty())
        <div class="group-label">Habis ({{ $unavailable->count() }})</div>
        @foreach($unavailable as $item)
            <div class="item" style="opacity:.75">
                <div class="item-info">
                    <div class="item-name">
                        {{ $item->name }}
                        <span class="item-badge unavailable">Habis</span>
                    </div>
                    <div class="item-price">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <form action="{{ route('admin.menu.toggle', $item) }}" method="POST" class="toggle-form">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="toggle-btn unavailable" title="Tandai tersedia">
                        <span>●</span> Tandai Tersedia
                    </button>
                </form>
            </div>
        @endforeach
    @endif

    @if($items->isEmpty())
        <div class="empty">Belum ada menu yang ditambahkan.</div>
    @endif
</body>
</html>

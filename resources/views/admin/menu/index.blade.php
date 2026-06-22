<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Management — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:Inter,system-ui,Arial,sans-serif;background:#f8fafc;color:#111827;padding:24px}
        .card{background:#fff;padding:20px;border-radius:18px;box-shadow:0 12px 30px rgba(15,23,42,.08);margin-bottom:18px}
        .grid{display:grid;gap:16px}
        .flex{display:flex;gap:12px;align-items:center}
        .right{margin-left:auto}
        .button{border:none;padding:12px 16px;border-radius:12px;font-weight:700;cursor:pointer}
        .button.primary{background:#2563eb;color:#fff}
        .button.danger{background:#ef4444;color:#fff}
        .button.secondary{background:#e5e7eb;color:#111827}
        input,textarea{width:100%;padding:12px;border:1px solid #d1d5db;border-radius:12px;font-size:1rem}
        label{display:block;margin-bottom:8px;font-weight:600}
        .muted{color:#6b7280}
        .table{width:100%;border-collapse:collapse}
        .table th,.table td{padding:12px 10px;text-align:left;border-bottom:1px solid #e5e7eb}
        .actions{display:flex;gap:10px}
        .flash{padding:14px 18px;border-radius:14px;background:#def7ec;color:#0f766e;margin-bottom:18px}
    </style>
</head>
<body>
    <div class="flex" style="align-items:flex-end">
        <div>
            <h1 style="margin:0 0 8px">Menu Management</h1>
            <p class="muted" style="margin:0">Tambah, sunting, atau hapus daftar makanan untuk warung.</p>
        </div>
        <a href="{{ route('admin.menu.availability') }}" class="button secondary">Atur Ketersediaan</a>
        <a href="/admin/orders" class="button secondary">Lihat Pesanan</a>
    </div>

    @if(session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2 style="margin-top:0">{{ $editing ? 'Sunting Menu' : 'Tambah Menu Baru' }}</h2>
        <form action="{{ $editing ? route('admin.menu.update', $editing) : route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="grid">
            @csrf
            @if($editing)
                @method('PUT')
            @endif
            <div>
                <label for="name">Nama Menu</label>
                <input id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required>
            </div>
            <div>
                <label for="price">Harga (IDR)</label>
                <input id="price" name="price" type="number" min="0" value="{{ old('price', $editing->price ?? '') }}" required>
            </div>
            <div>
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $editing->description ?? '') }}</textarea>
            </div>
            <div>
                <label for="image">Upload Foto {{ $editing && $editing->image ? '(kosongkan jika tidak ganti)' : '(wajib)' }} (max 2MB)</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" {{ $editing && $editing->image ? '' : 'required' }}>
                @if($editing && $editing->image)
                    <div style="margin-top:8px">
                        <img src="{{ $editing->imageSrc() }}" alt="{{ $editing->name }}" style="height:80px;width:auto;border-radius:8px;object-fit:cover">
                        <span style="font-size:13px;color:#6b7280;display:block;margin-top:4px">Foto saat ini</span>
                    </div>
                @endif
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                <input type="hidden" name="is_available" value="0">
                <input id="is_available" name="is_available" type="checkbox" value="1" {{ old('is_available', $editing->is_available ?? true) ? 'checked' : '' }} style="width:auto">
                <label for="is_available" style="margin:0;font-weight:400">Tersedia</label>
            </div>
            <div class="flex">
                <button type="submit" class="button primary">{{ $editing ? 'Perbarui Menu' : 'Tambahkan Menu' }}</button>
                @if($editing)
                    <a href="{{ route('admin.menu.index') }}" class="button secondary">Batal</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card">
        <div class="flex" style="margin-bottom:14px">
            <h2 style="margin:0">Daftar Menu</h2>
            <span class="muted right">{{ $items->count() }} item</span>
        </div>

        @if($items->isEmpty())
            <p class="muted">Belum ada menu yang tersimpan.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th class="muted">Deskripsi</th>
                        <th>Status</th>
                        <th class="right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="muted">{{ Str::limit($item->description, 70) }}</td>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:13px;font-weight:600;{{ $item->is_available ? 'background:#def7ec;color:#0f766e' : 'background:#fee2e2;color:#dc2626' }}">
                                    {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                                </span>
                            </td>
                            <td class="actions right">
                                <form action="{{ route('admin.menu.toggle', $item) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="button secondary" style="{{ $item->is_available ? '' : 'background:#fef3c7;color:#b45309' }}">
                                        {{ $item->is_available ? 'Tandai Habis' : 'Tandai Tersedia' }}
                                    </button>
                                </form>
                                <a href="{{ route('admin.menu.edit', $item) }}" class="button secondary">Edit</a>
                                <form action="{{ route('admin.menu.destroy', $item) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</body>
</html>

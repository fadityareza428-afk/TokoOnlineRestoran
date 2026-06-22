<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menuItem->name }} | Warung Makan Mba Neni</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',system-ui,sans-serif;background:#fff8f6;color:#2b160f;min-height:100vh;display:flex;flex-direction:column}
        header{position:fixed;top:0;left:0;right:0;z-index:50;background:rgba(255,248,246,.9);backdrop-filter:blur(12px);border-bottom:1px solid rgba(68,42,34,.1)}
        nav{display:flex;justify-content:space-between;align-items:center;padding:0 16px;max-width:1280px;margin:0 auto;height:64px}
        .logo{display:flex;align-items:center;gap:10px;text-decoration:none;color:#442a22}
        .logo span{font-family:'Playfair Display',serif;font-size:24px;font-weight:700}
        nav a{text-decoration:none;font-size:14px;font-weight:600;letter-spacing:.05em;color:#442a22;transition:color .2s}
        nav a:hover{color:#77574d}
        main{flex:1;margin-top:64px}
        .hero{background:#442a22;color:#fff;padding:48px 16px;text-align:center}
        .hero h1{font-family:'Playfair Display',serif;font-size:32px;margin-bottom:8px}
        .hero p{opacity:.8;font-size:18px;max-width:600px;margin:0 auto}
        .container{max-width:900px;margin:0 auto;padding:32px 16px}
        .detail{background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 12px 30px rgba(15,23,42,.08);border:1px solid rgba(212,195,190,.2)}
        .detail img{width:100%;height:360px;object-fit:cover;display:block}
        .detail .body{padding:32px}
        .detail .header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:12px}
        .detail .name{font-family:'Playfair Display',serif;font-size:28px;color:#442a22}
        .detail .price{font-size:24px;font-weight:700;color:#1b6d24;white-space:nowrap}
        .badge{display:inline-block;padding:4px 14px;border-radius:20px;font-size:13px;font-weight:700;margin-bottom:20px}
        .badge.available{background:#def7ec;color:#0f766e}
        .badge.unavailable{background:#fee2e2;color:#dc2626}
        .detail .desc{font-size:16px;line-height:1.7;color:#504441;margin-bottom:24px}
        .actions{display:flex;gap:12px;flex-wrap:wrap}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 28px;border-radius:9999px;font-weight:700;font-size:14px;letter-spacing:.05em;text-decoration:none;border:none;cursor:pointer;transition:all .2s;font-family:inherit}
        .btn-primary{background:#442a22;color:#fff}
        .btn-primary:hover{box-shadow:0 8px 20px rgba(68,42,34,.3);transform:translateY(-1px)}
        .btn-primary:active{transform:scale(.97)}
        .btn-outline{background:transparent;border:2px solid #442a22;color:#442a22}
        .btn-outline:hover{background:#442a22;color:#fff}
        .btn-disabled{background:#d4c3be;color:#fff;cursor:not-allowed}
        .back-link{display:inline-flex;align-items:center;gap:6px;color:#504441;text-decoration:none;font-size:14px;margin-bottom:24px;transition:color .2s}
        .back-link:hover{color:#442a22}
        footer{background:#ffdbd0;color:#442a22;padding:24px 16px;text-align:center;font-size:14px;opacity:.6;margin-top:auto}
        @media(max-width:640px){
            .detail .header{flex-direction:column}
            .detail .name{font-size:22px}
            .detail .price{font-size:20px}
            .detail img{height:240px}
            .detail .body{padding:20px}
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="/warung-makan-mba-neni" class="logo">
                <span class="material-symbols-outlined">restaurant</span>
                <span>Mba Neni</span>
            </a>
            <div style="display:flex;gap:20px">
                <a href="/order">Order</a>
                <a href="/booking">Booking</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Detail Menu</h1>
            <p>{{ $menuItem->name }}</p>
        </section>

        <div class="container">
            <a href="javascript:history.back()" class="back-link">
                <span class="material-symbols-outlined" style="font-size:18px">arrow_back</span>
                Kembali
            </a>

            <div class="detail">
                @php $img = $menuItem->imageSrc(); @endphp
                @if($img)
                    <img src="{{ $img }}" alt="{{ $menuItem->name }}">
                @else
                    <div style="height:360px;background:#ffe9e2;display:flex;align-items:center;justify-content:center;color:#504441">
                        <span class="material-symbols-outlined" style="font-size:64px">restaurant</span>
                    </div>
                @endif

                <div class="body">
                    <div class="header">
                        <h1 class="name">{{ $menuItem->name }}</h1>
                        <div class="price">Rp {{ number_format($menuItem->price,0,',','.') }}</div>
                    </div>

                    <div class="badge {{ $menuItem->is_available ? 'available' : 'unavailable' }}">
                        {{ $menuItem->is_available ? 'Tersedia' : 'Habis' }}
                    </div>

                    <div class="desc">{{ $menuItem->description }}</div>

                    <div class="actions">
                        @if($menuItem->is_available)
                            <button class="btn btn-primary add-to-cart"
                                data-id="{{ $menuItem->id }}"
                                data-name="{{ $menuItem->name }}"
                                data-price="{{ $menuItem->price }}">
                                <span class="material-symbols-outlined" style="font-size:18px">shopping_cart</span>
                                Add to Cart
                            </button>
                        @else
                            <button class="btn btn-disabled" disabled>
                                <span class="material-symbols-outlined" style="font-size:18px">block</span>
                                Habis
                            </button>
                        @endif
                        <a href="/order" class="btn btn-outline">
                            <span class="material-symbols-outlined" style="font-size:18px">menu_book</span>
                            Lihat Semua Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        &copy; 2024 Warung Makan Mba Neni. All rights reserved.
    </footer>

    <!-- Toast -->
    <div id="site-toast" style="position:fixed;bottom:24px;left:50%;z-index:50;display:none;transform:translateX(-50%)">
        <div style="border-radius:9999px;background:#fff;padding:12px 20px;box-shadow:0 8px 24px rgba(0,0,0,.12);display:flex;align-items:center;gap:12px;border:1px solid rgba(212,195,190,.3);min-width:280px">
            <div id="site-toast-text" style="flex:1;color:#2b160f;font-size:14px"></div>
            <button id="site-toast-close" style="background:none;border:none;cursor:pointer;color:#504441;font-size:16px">
                <span class="material-symbols-outlined" style="font-size:16px">close</span>
            </button>
        </div>
    </div>

    <script>
        const cartKey = 'warung_makan_cart';

        function loadCart() {
            try { const s = localStorage.getItem(cartKey); return s ? JSON.parse(s) : []; } catch { return []; }
        }

        function saveCart(cart) {
            try { localStorage.setItem(cartKey, JSON.stringify(cart)); } catch {}
        }

        function getCartTotal(cart) {
            return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        }

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        // Toast
        const siteToast = document.getElementById('site-toast');
        const siteToastText = document.getElementById('site-toast-text');
        document.getElementById('site-toast-close').addEventListener('click', () => {
            siteToast.style.display = 'none';
        });

        function showToast(text, timeout = 3000) {
            siteToastText.textContent = text;
            siteToast.style.display = 'block';
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => { siteToast.style.display = 'none'; }, timeout);
        }

        // Add to cart
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const price = Number(this.dataset.price);
                if (!id || !name || !price) return;

                let cart = loadCart();
                const existing = cart.find(i => i.id === id);
                if (existing) {
                    existing.quantity += 1;
                } else {
                    cart.push({ id, name, price, quantity: 1 });
                }
                saveCart(cart);
                showToast('"' + name + '" ditambahkan ke keranjang.', 3000);
            });
        });
    </script>
</body>
</html>

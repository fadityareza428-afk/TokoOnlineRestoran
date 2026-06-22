<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Makanan | Warung Makan Mba Neni</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/order.css', 'resources/js/order.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-background text-on-background font-body-md">
    <!-- TopAppBar -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-md border-b border-primary/10 shadow-sm">
        <nav class="flex justify-between items-center px-4 md:px-16 w-full max-w-7xl mx-auto h-16">
            <a href="/warung-makan-mba-neni" class="flex items-center gap-3">
                <span class="material-symbols-outlined text-primary">restaurant</span>
                <span class="font-headline-sm text-headline-sm font-bold text-primary">Mba Neni</span>
            </a>
            <div class="flex items-center gap-4">
                <button id="cart-toggle" class="relative inline-flex items-center justify-center text-primary hover:bg-primary-container/10 p-2 rounded-full transition-all">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    <span id="cart-count" class="absolute -top-2 -right-2 inline-flex h-6 min-w-[1.5rem] items-center justify-center rounded-full bg-secondary text-on-secondary text-[11px] font-bold">0</span>
                </button>
            </div>
        </nav>
    </header>

    <main class="pt-16">
        <!-- Header Section -->
        <section class="bg-primary text-on-primary py-12">
            <div class="max-w-7xl mx-auto px-4 md:px-16 text-center">
                <h1 class="font-display-lg text-display-lg mb-3">Pesan Makanan</h1>
                <p class="text-on-primary/80 text-lg max-w-xl mx-auto">Pilih menu favorit Anda dan pesan sekarang untuk dine-in, takeaway, atau delivery.</p>
            </div>
        </section>

        <!-- Menu Grid -->
        <section class="py-12 bg-surface">
            <div class="max-w-7xl mx-auto px-4 md:px-16">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10">
                    <div>
                        <h2 class="font-headline-md text-headline-md text-primary mb-2">Menu Kami</h2>
                        <p class="text-on-surface-variant">Klik "Add to Cart" untuk menambahkan item ke pesanan Anda.</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <button id="order-now-btn" class="bg-primary text-on-primary px-8 py-3 rounded-full font-label-bold text-label-bold hover:shadow-lg active:scale-95 transition-all flex items-center gap-2">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            Pesan Sekarang
                        </button>
                    </div>
                </div>

                <div id="menu-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $menuItems = \App\Models\MenuItem::orderBy('name')->get();
                    @endphp

                    @foreach($menuItems as $item)
                    <div class="group bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant/20 hover:shadow-xl hover:-translate-y-2 transition-all duration-300 {{ !$item->is_available ? 'opacity-60' : '' }}">
                        <div class="relative h-48 overflow-hidden">
                            @php $img = $item->imageSrc(); @endphp
                            @if($img)
                                <img alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="{{ $img }}"/>
                            @else
                                <div class="w-full h-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-4xl">restaurant</span>
                                </div>
                            @endif
                            @if(!$item->is_available)
                                <div class="absolute top-3 right-3 bg-error text-on-error text-xs font-bold px-3 py-1 rounded-full">Habis</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-2">
                                <a href="/menu/{{ $item->id }}" class="font-headline-sm text-headline-sm text-primary hover:underline">{{ $item->name }}</a>
                                <span class="text-secondary font-bold whitespace-nowrap ml-2">Rp {{ number_format($item->price,0,',','.') }}</span>
                            </div>
                            <div class="desc-container">
                                <p class="text-label-sm text-on-surface-variant mb-5 desc-text">{{ $item->description }}</p>
                                <button class="desc-toggle text-xs text-primary font-semibold mb-5 hidden" type="button">more</button>
                            </div>
                            <button data-id="{{ $item->id }}" data-name="{{ $item->name }}" data-price="{{ $item->price }}" class="add-to-cart w-full py-3 rounded-lg border font-label-bold transition-all {{ $item->is_available ? 'border-primary text-primary hover:bg-primary hover:text-on-primary cursor-pointer' : 'border-outline-variant text-on-surface-variant cursor-not-allowed' }}" {{ !$item->is_available ? 'disabled' : '' }}>{{ $item->is_available ? 'Add to Cart' : 'Habis' }}</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Location Section -->
        <section class="py-12 bg-surface-container-low">
            <div class="max-w-7xl mx-auto px-4 md:px-16">
                <div class="flex flex-col lg:flex-row gap-8 items-center">
                    <div class="w-full lg:w-1/2">
                        <h2 class="font-headline-md text-headline-md text-primary mb-6">Lokasi Kami</h2>
                        <div class="space-y-4 mb-6">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-secondary">location_on</span>
                                <div>
                                    <div class="font-label-bold text-primary">Address</div>
                                    <p class="text-on-surface-variant text-sm">Pakembaran, Bancarkembar, Kec. Purwokerto Utara, Kabupaten Banyumas, Jawa Tengah 53121</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-secondary">schedule</span>
                                <div>
                                    <div class="font-label-bold text-primary">Opening Hours</div>
                                    <p class="text-on-surface-variant text-sm">Open 24 Hours, 7 Days a Week</p>
                                </div>
                            </div>
                        </div>
                        <a href="https://www.google.com/maps/place/Warung+Makan+Mba+Neni/@-7.4088448,109.2386816,14z/data=!4m6!3m5!1s0x2e655fc39aaf7b49:0x41838457cd506e5e!8m2!3d-7.4084519!4d109.238324!16s%2Fg%2F11c6f6fyc_" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-primary text-on-primary px-6 py-3 rounded-full font-label-bold hover:shadow-lg transition-all">
                            <span class="material-symbols-outlined">directions</span>
                            Get Google Maps Directions
                        </a>
                    </div>
                    <div class="w-full lg:w-1/2">
                        <div class="aspect-video rounded-2xl overflow-hidden shadow border border-outline-variant/30">
                            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15822.436821488314!2d109.2386816!3d-7.4088448!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e655fc39aaf7b49%3A0x41838457cd506e5e!2sWarung%20Makan%20Mba%20Neni!5e0!3m2!1sid!2sid!4v1" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Cart Drawer -->
    <div id="cart-drawer" class="fixed right-4 bottom-4 z-50 hidden w-80 max-h-[80vh] rounded-3xl border border-outline-variant bg-surface p-4 shadow-2xl text-on-surface flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-headline-sm text-headline-sm">Keranjang Anda</h3>
            <button id="cart-close" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="overflow-y-auto mb-4 flex-1">
            <ul id="cart-items" class="space-y-3"></ul>
        </div>
        <div class="cart-footer border-t border-outline-variant/50 pt-4 flex-shrink-0">
            <div class="flex items-center justify-between mb-3">
                <span class="font-label-bold">Total</span>
                <span id="cart-total" class="font-headline-sm font-bold">Rp 0</span>
            </div>
            <div class="grid grid-cols-1 gap-2">
                <button id="cart-checkout" class="w-full rounded-full bg-primary text-on-primary py-3 font-label-bold hover:bg-primary/90 transition-all">Checkout</button>
                <a id="cart-whatsapp" href="#" data-whatsapp-phone="{{ env('WHATSAPP_NUMBER', '6285798032270') }}" class="w-full inline-flex items-center justify-center rounded-full border border-outline-variant text-on-surface py-3 font-label-bold hover:bg-surface-container-high transition-all">
                    <span class="material-symbols-outlined text-sm mr-2">chat</span> WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div id="checkout-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/80 p-6">
        <div class="w-full max-w-lg rounded-3xl bg-background p-6 shadow-2xl border border-outline-variant">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-headline-sm text-headline-sm">Konfirmasi Checkout</h3>
                <button id="checkout-cancel" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div id="checkout-summary" class="space-y-4 max-h-[50vh] overflow-y-auto pb-4"></div>
            <div class="flex items-center justify-between mt-4 pt-4 border-t border-outline-variant/50">
                <span class="font-label-bold">Total Bayar</span>
                <span id="checkout-total" class="font-headline-sm font-bold">Rp 0</span>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button id="checkout-confirm" class="w-full rounded-full bg-primary text-on-primary py-3 font-label-bold hover:bg-primary/90 transition-all">Bayar</button>
                <button id="checkout-close" class="w-full rounded-full border border-outline-variant text-on-surface py-3 font-label-bold hover:bg-surface-container-high transition-all">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Order Confirmation Modal -->
    <div id="order-confirmation-modal" class="fixed inset-0 z-60 hidden items-center justify-center bg-surface/90 p-6">
        <div class="w-full max-w-lg rounded-3xl bg-background p-6 shadow-2xl border border-outline-variant">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-headline-sm text-headline-sm">Pesanan Berhasil</h3>
                <button id="order-confirmation-close" class="text-on-surface-variant hover:text-on-surface">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="mb-4">
                <div class="text-label-sm text-on-surface-variant">Order ID</div>
                <div id="order-confirmation-id" class="font-headline-sm font-bold">#-</div>
            </div>
            <div class="mb-4 text-center">
                <div class="text-label-sm text-on-surface-variant mb-1">Kode Referensi</div>
                <div id="order-ref-code" class="font-headline-sm font-bold text-secondary text-2xl tracking-widest">-</div>
                <div id="order-barcode-container" class="mt-3 hidden">
                    <img id="order-barcode-img" src="" alt="Barcode" class="mx-auto h-16 w-auto">
                </div>
            </div>
            <div id="order-confirmation-items" class="space-y-3 max-h-[50vh] overflow-y-auto mb-4"></div>
            <div class="flex items-center justify-between mt-4 pt-4 border-t border-outline-variant/50">
                <span class="font-label-bold">Total</span>
                <span id="order-confirmation-total" class="font-headline-sm font-bold">Rp 0</span>
            </div>
            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <button id="order-confirmation-copy" class="w-full rounded-full bg-primary text-on-primary py-3 font-label-bold hover:bg-primary/90 transition-all">Salin ID</button>
                <button id="order-confirmation-close-2" class="w-full rounded-full border border-outline-variant text-on-surface py-3 font-label-bold hover:bg-surface-container-high transition-all">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Remove Confirm Modal -->
    <div id="remove-confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-surface/90 p-6">
        <div class="w-full max-w-sm rounded-3xl bg-background p-6 shadow-2xl border border-outline-variant text-on-surface">
            <div class="mb-4">
                <h3 class="font-headline-sm text-headline-sm mb-2">Hapus item?</h3>
                <p class="text-label-sm text-on-surface-variant">Apakah Anda yakin ingin menghapus produk ini dari keranjang?</p>
            </div>
            <div class="flex gap-3">
                <button id="confirm-remove" class="flex-1 rounded-full bg-primary text-on-primary py-3 font-label-bold hover:bg-primary/90 transition-all">Ya, Hapus</button>
                <button id="cancel-remove" class="flex-1 rounded-full border border-outline-variant text-on-surface py-3 font-label-bold hover:bg-surface-container-high transition-all">Batal</button>
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="site-toast" class="fixed bottom-6 left-1/2 z-50 hidden transform -translate-x-1/2">
        <div class="rounded-full bg-surface p-3 shadow-lg flex items-center gap-4 border border-outline-variant/30">
            <div id="site-toast-text" class="text-on-surface"></div>
            <button id="site-toast-action" class="ml-2 px-3 py-1 rounded-full bg-primary text-on-primary text-sm hidden"></button>
            <button id="site-toast-close" class="ml-2 text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    </div>
</body>
</html>

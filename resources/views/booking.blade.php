<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking | Warung Makan Mba Neni</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/booking.css', 'resources/js/booking.js'])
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
                <a href="/order" class="text-primary hover:text-primary/80 font-label-bold text-label-bold transition-colors">Order</a>
            </div>
        </nav>
    </header>

    <main class="pt-16">
        <!-- Header -->
        <section class="bg-primary text-on-primary py-16">
            <div class="max-w-7xl mx-auto px-4 md:px-16 text-center">
                <h1 class="font-display-lg text-display-lg mb-3">Reservasi Meja</h1>
                <p class="text-on-primary/80 text-lg max-w-xl mx-auto">Pesan meja untuk dine-in bersama keluarga, teman, atau rekan kerja.</p>
            </div>
        </section>

        <!-- Booking Form -->
        <section class="py-16 bg-surface">
            <div class="max-w-3xl mx-auto px-4 md:px-16">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/20 p-8 md:p-12">
                    <form id="booking-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-label-bold text-label-bold text-primary mb-2">Nama Lengkap</label>
                                <input type="text" id="name" name="name" required placeholder="Masukkan nama Anda" class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                            </div>
                            <div>
                                <label for="phone" class="block font-label-bold text-label-bold text-primary mb-2">Nomor WhatsApp</label>
                                <input type="tel" id="phone" name="phone" required placeholder="08xxx" class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                            </div>
                            <div>
                                <label for="date" class="block font-label-bold text-label-bold text-primary mb-2">Tanggal</label>
                                <input type="date" id="date" name="date" required class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                            </div>
                            <div>
                                <label for="time" class="block font-label-bold text-label-bold text-primary mb-2">Jam</label>
                                <input type="time" id="time" name="time" required class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="guests" class="block font-label-bold text-label-bold text-primary mb-2">Jumlah Tamu</label>
                                <select id="guests" name="guests" required class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                                    <option value="">Pilih jumlah</option>
                                    @for($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}">{{ $i }} {{ $i > 1 ? 'orang' : 'orang' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label for="table" class="block font-label-bold text-label-bold text-primary mb-2">Tipe Meja</label>
                                <select id="table" name="table" class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all">
                                    <option value="">Pilih (opsional)</option>
                                    <option value="indoor">Indoor</option>
                                    <option value="outdoor">Outdoor</option>
                                    <option value="vip">VIP</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="notes" class="block font-label-bold text-label-bold text-primary mb-2">Catatan Tambahan</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Misal: ada alergi makanan, permintaan khusus, dll." class="w-full px-4 py-3 rounded-xl border border-outline-variant bg-surface text-on-surface placeholder-on-surface-variant focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition-all resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-on-primary py-4 rounded-full font-label-bold text-label-bold hover:shadow-lg active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">event_seat</span>
                            Pesan Meja via WhatsApp
                        </button>
                    </form>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                    <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/20">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-2">schedule</span>
                        <div class="font-label-bold text-primary">Open 24 Jam</div>
                        <div class="text-sm text-on-surface-variant">Setiap hari</div>
                    </div>
                    <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/20">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-2">group</span>
                        <div class="font-label-bold text-primary">Kapasitas</div>
                        <div class="text-sm text-on-surface-variant">40+ orang</div>
                    </div>
                    <div class="p-6 bg-surface-container-lowest rounded-xl border border-outline-variant/20">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-2">call</span>
                        <div class="font-label-bold text-primary">Konfirmasi Cepat</div>
                        <div class="text-sm text-on-surface-variant">Via WhatsApp</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location -->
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

    <!-- Footer -->
    <footer class="bg-primary-container text-on-primary-container py-8 px-4 md:px-16 text-center border-t border-primary/20">
        <p class="text-sm opacity-60">&copy; 2024 Warung Makan Mba Neni. All rights reserved.</p>
    </footer>

    <!-- Toast -->
    <div id="site-toast" class="fixed bottom-6 left-1/2 z-50 hidden transform -translate-x-1/2">
        <div class="rounded-full bg-surface p-3 shadow-lg flex items-center gap-4 border border-outline-variant/30">
            <div id="site-toast-text" class="text-on-surface"></div>
            <button id="site-toast-close" class="ml-2 text-on-surface-variant">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>
    </div>
</body>
</html>

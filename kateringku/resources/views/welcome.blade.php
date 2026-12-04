<x-app-layout>
    @php
        $allMenus = $makananMenus->concat($minumanMenus);
        $fallbackImg = asset('images/menu-fallback.svg');
    @endphp

    <!-- Bar Sapaan Personal Khusus Customer yang Sedang Login -->
    @role('customer')
        <div class="bg-white/90 border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
                        <i class="bi bi-person-check text-base"></i>
                    </span>
                    <div class="text-sm">
                        <span class="text-stone-600">Selamat datang kembali,</span>
                        <span class="font-bold text-stone-900">{{ Auth::user()->name }}</span>
                        @if (($activeOrdersCount ?? 0) > 0 && isset($latestActiveOrder))
                            <span class="block sm:inline sm:ml-2 text-xs text-orange-700 font-medium">
                                &bull; {{ $activeOrdersCount }} pesanan aktif ({{ $latestActiveOrder->order_code }})
                            </span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('customer.orders.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold {{ ($activeOrdersCount ?? 0) > 0 ? 'bg-orange-50 border border-orange-200 text-orange-700 hover:bg-orange-100' : 'border border-stone-300 bg-white text-stone-700 hover:border-orange-600 hover:text-orange-600' }} active:scale-[0.97] transition-all duration-200">
                        <i class="bi bi-receipt"></i>
                        <span>Pesanan Saya</span>
                        @if (($activeOrdersCount ?? 0) > 0)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-orange-600 text-white tabular-nums">{{ $activeOrdersCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    @endrole

    <!-- Hero Section Asimetris (Split Editorial) -->
    <section class="relative overflow-hidden bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Kolom Kiri: Editorial Copy & Dual CTA -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex flex-wrap items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200/80 text-xs font-semibold text-orange-800">
                        <i class="bi bi-calendar2-check text-orange-600"></i>
                        <span>Pemesanan Minimal H-3 &bull; Gratis Ongkir 1&ndash;2 KM</span>
                    </div>

                    <h1 class="font-serif-editorial text-4xl sm:text-5xl lg:text-[3.4rem] font-bold tracking-tight text-stone-900 leading-[1.12]">
                        Sajian Katering <span class="italic font-semibold text-orange-600">Nusantara</span> yang Hangat, Rapi, &amp; Tepat Waktu.
                    </h1>

                    <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-2xl">
                        Diracik segar di dapur higienis untuk acara kantor, syukuran keluarga, hingga jamuan spesial. Pilih Paket Tumpeng atau Nasi Kotak &amp; Minuman dengan ongkir transparan dan pembayaran digital instan.
                    </p>

                    <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-2">
                        <a href="{{ url('/catalog') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm shadow-orange-600/20 active:scale-[0.97] transition-all duration-200">
                            <i class="bi bi-grid"></i>
                            <span>Jelajahi Katalog Menu</span>
                        </a>

                        @guest
                            <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 active:scale-[0.97] transition-all duration-200">
                                <i class="bi bi-person-plus"></i>
                                <span>Daftar Pelanggan</span>
                            </a>
                        @else
                            @role('customer')
                                <a href="{{ route('customer.orders.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 active:scale-[0.97] transition-all duration-200">
                                    <i class="bi bi-cart-plus"></i>
                                    <span>Pesan Sekarang</span>
                                </a>
                            @endrole
                        @endguest
                    </div>

                    <!-- Ringkasan Angka Editorial -->
                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-stone-200/80 max-w-lg">
                        <div>
                            <div class="font-serif-editorial text-xl sm:text-2xl font-bold text-stone-900 tabular-nums">H-3</div>
                            <div class="text-xs text-stone-500">Jadwal pesan</div>
                        </div>
                        <div>
                            <div class="font-serif-editorial text-xl sm:text-2xl font-bold text-emerald-700 tabular-nums">Rp 0</div>
                            <div class="text-xs text-stone-500">Ongkir 1&ndash;2 km</div>
                        </div>
                        <div>
                            <div class="font-serif-editorial text-xl sm:text-2xl font-bold text-stone-900 tabular-nums">100%</div>
                            <div class="text-xs text-stone-500">Bahan segar</div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Komposisi Visual Berlapis dari public/images/ -->
                <div class="lg:col-span-5 relative pb-8 sm:pb-10">
                    <div class="relative rounded-3xl overflow-hidden border border-stone-200/80 shadow-xl shadow-stone-900/10 bg-[#FAF8F5] aspect-[4/3]">
                        <img
                            src="{{ asset('images/tampilan1.jpg') }}"
                            alt="Sajian Katering Nusantara KateringKu"
                            onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                            class="w-full h-full object-cover"
                        >

                        <!-- Floating Glass Card: Info Higienis & Ketepatan Waktu -->
                        <div class="absolute top-4 right-4 backdrop-blur-md bg-white/90 border border-white/60 rounded-2xl px-3.5 py-2.5 shadow-sm flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 inline-flex items-center justify-center shrink-0">
                                <i class="bi bi-shield-check"></i>
                            </span>
                            <div class="text-xs">
                                <div class="font-bold text-stone-900">Higienis &amp; Tepat Waktu</div>
                                <div class="text-stone-600">Dimasak di hari acara</div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Foto Pendamping Tumpang Tindih Artistik -->
                    <div class="hidden sm:block absolute -bottom-2 -left-4 w-48 rounded-2xl overflow-hidden border-4 border-white shadow-lg bg-white">
                        <div class="aspect-[4/3] overflow-hidden">
                            <img
                                src="{{ asset('images/tamsub1.jpg') }}"
                                alt="Paket Tumpeng Spesial"
                                onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                class="w-full h-full object-cover"
                            >
                        </div>
                        <div class="px-3 py-2 bg-white flex items-center justify-between text-xs">
                            <span class="font-bold text-stone-900">Tumpeng 1&ndash;3</span>
                            <span class="text-orange-600 font-semibold">Min. 1</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Grid Keunggulan & Transparansi Ongkir -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div
            x-data="scrollReveal(0)"
            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
            class="reveal-item transition-all duration-700 ease-out mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4"
        >
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-orange-600">Keunggulan Layanan</span>
                <h2 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 mt-1">
                    Standar Sajian &amp; Transparansi Pengiriman
                </h2>
            </div>
            <p class="text-sm text-stone-600 max-w-md">
                Setiap rincian harga porsi, jarak kirim, hingga batas konfirmasi tercatat jelas tanpa biaya tersembunyi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6">
            <!-- Bento 1: Visual Nasi Kotak -->
            <div
                x-data="scrollReveal(60)"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="reveal-item transition-all duration-700 ease-out md:col-span-5 group bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5"
            >
                <div class="aspect-[16/10] overflow-hidden relative bg-stone-100">
                    <img
                        src="{{ asset('images/naskot.jpg') }}"
                        alt="Kemasan Nasi Kotak Rapi"
                        onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                    <span class="absolute top-3 left-3 backdrop-blur-md bg-white/90 border border-stone-200/70 px-3 py-1 rounded-full text-xs font-semibold text-stone-800">
                        <i class="bi bi-box-seam text-orange-600 mr-1"></i> Min. 10 Porsi
                    </span>
                </div>
                <div class="p-5 sm:p-6 space-y-2">
                    <h3 class="font-serif-editorial text-lg font-bold text-stone-900">Nasi Kotak &amp; Minuman Rapi</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Kemasan rapat anti-tumpah untuk rapat kantor, seminar, dan acara komunitas dengan minimal order 10 porsi, sedangkan Tumpeng bisa dipesan mulai 1 paket.
                    </p>
                </div>
            </div>

            <!-- Bento 2: Transparansi Tarif Ongkir -->
            <div
                x-data="scrollReveal(120)"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="reveal-item transition-all duration-700 ease-out md:col-span-7 bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-7 shadow-sm flex flex-col justify-between gap-5 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5"
            >
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i class="bi bi-truck"></i>
                            <span>Tarif Ongkir Transparan</span>
                        </span>
                        <h3 class="font-serif-editorial text-xl sm:text-2xl font-bold text-stone-900 mt-3">
                            Gratis Ongkir 1&ndash;2 KM atau Ambil di Dapur
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                        <i class="bi bi-geo-alt text-2xl"></i>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-4">
                        <div class="text-xs font-semibold text-stone-500">Jarak 1&ndash;2 KM</div>
                        <div class="font-serif-editorial text-xl font-bold text-emerald-700 mt-1 tabular-nums">Gratis</div>
                        <div class="text-xs text-stone-500 mt-0.5">Tanpa biaya kirim</div>
                    </div>
                    <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-4">
                        <div class="text-xs font-semibold text-stone-500">Jarak 3 KM</div>
                        <div class="font-serif-editorial text-xl font-bold text-stone-900 mt-1 tabular-nums">Rp 7.000</div>
                        <div class="text-xs text-stone-500 mt-0.5">+Rp 2.000/km (maks 40 km)</div>
                    </div>
                    <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-4">
                        <div class="text-xs font-semibold text-stone-500">Ambil di Tempat</div>
                        <div class="font-serif-editorial text-xl font-bold text-emerald-700 mt-1 tabular-nums">Rp 0</div>
                        <div class="text-xs text-stone-500 mt-0.5">Langsung di dapur kami</div>
                    </div>
                </div>
            </div>

            <!-- Bento 3: 3 Langkah Pemesanan -->
            <div
                x-data="scrollReveal(180)"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="reveal-item transition-all duration-700 ease-out md:col-span-7 bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-7 shadow-sm space-y-5 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5"
            >
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                        <i class="bi bi-lightning-charge"></i>
                        <span>3 Langkah Praktis</span>
                    </span>
                    <h3 class="font-serif-editorial text-xl sm:text-2xl font-bold text-stone-900 mt-3">
                        Cara Pesan Cepat &amp; Terpantau
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-stone-900 text-white font-bold text-sm inline-flex items-center justify-center tabular-nums">1</div>
                        <h4 class="font-bold text-sm text-stone-900">Pilih Menu Favorit</h4>
                        <p class="text-xs text-stone-600 leading-relaxed">Tambahkan beberapa menu sekaligus sesuai minimal porsi masing-masing.</p>
                    </div>
                    <div class="space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-orange-600 text-white font-bold text-sm inline-flex items-center justify-center tabular-nums">2</div>
                        <h4 class="font-bold text-sm text-stone-900">Atur H-3 &amp; Kirim</h4>
                        <p class="text-xs text-stone-600 leading-relaxed">Pilih tanggal minimal H-3 acara dan metode antar Delivery atau Pickup.</p>
                    </div>
                    <div class="space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-emerald-700 text-white font-bold text-sm inline-flex items-center justify-center tabular-nums">3</div>
                        <h4 class="font-bold text-sm text-stone-900">Bayar &amp; Cetak Struk</h4>
                        <p class="text-xs text-stone-600 leading-relaxed">Bayar via QRIS atau Transfer Bank dalam 10 menit dan cetak struk pesanan.</p>
                    </div>
                </div>
            </div>

            <!-- Bento 4: Visual Dapur Higienis -->
            <div
                x-data="scrollReveal(240)"
                :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                class="reveal-item transition-all duration-700 ease-out md:col-span-5 group bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5"
            >
                <div class="aspect-[16/10] overflow-hidden relative bg-stone-100">
                    <img
                        src="{{ asset('images/dapur.jpg') }}"
                        alt="Suasana Dapur Higienis KateringKu"
                        onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                    <span class="absolute top-3 left-3 backdrop-blur-md bg-white/90 border border-stone-200/70 px-3 py-1 rounded-full text-xs font-semibold text-stone-800">
                        <i class="bi bi-check2-circle text-emerald-700 mr-1"></i> Dapur Bersih
                    </span>
                </div>
                <div class="p-5 sm:p-6 space-y-2">
                    <h3 class="font-serif-editorial text-lg font-bold text-stone-900">Dimasak Segar Sesuai Jadwal</h3>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Pemesanan minimal H-3 memastikan bahan baku segar dipilih tepat waktu dan dimasak dengan standar kebersihan terjaga.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Etalase Menu Pilihan (Tab Filter Alpine.js + Quick Preview Modal) -->
    <section
        x-data="{
            activeTab: 'semua',
            previewOpen: false,
            previewMenu: { name: '', category: '', description: '', price: 0, min_order: 1, image: '', order_url: '' },
            openPreview(el) {
                this.previewMenu = {
                    name: el.dataset.name || '',
                    category: el.dataset.category || '',
                    description: el.dataset.description || '',
                    price: Number(el.dataset.price || 0),
                    min_order: Number(el.dataset.minOrder || 1),
                    image: el.dataset.image || '{{ $fallbackImg }}',
                    order_url: el.dataset.orderUrl || '#'
                };
                this.previewOpen = true;
            }
        }"
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16"
    >
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-orange-600">Etalase Sajian</span>
                <h2 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 mt-1">
                    Menu Pilihan Hari Ini
                </h2>
            </div>

            <!-- Tab Filter Kategori Halus -->
            <div class="inline-flex p-1 rounded-2xl bg-white border border-stone-200/80 shadow-sm self-start md:self-auto">
                <button
                    type="button"
                    @click="activeTab = 'semua'"
                    class="min-h-[40px] px-4 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-[0.97]"
                    :class="activeTab === 'semua' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                >
                    Semua ({{ $allMenus->count() }})
                </button>
                <button
                    type="button"
                    @click="activeTab = 'makanan'"
                    class="min-h-[40px] px-4 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-[0.97]"
                    :class="activeTab === 'makanan' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                >
                    Makanan ({{ $makananMenus->count() }})
                </button>
                <button
                    type="button"
                    @click="activeTab = 'minuman'"
                    class="min-h-[40px] px-4 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-[0.97]"
                    :class="activeTab === 'minuman' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                >
                    Minuman ({{ $minumanMenus->count() }})
                </button>
            </div>
        </div>

        @if ($allMenus->isEmpty())
            <div class="bg-white border border-stone-200/80 rounded-2xl p-10 text-center shadow-sm">
                <i class="bi bi-inbox text-4xl text-stone-400"></i>
                <h3 class="mt-3 text-base font-bold text-stone-900">Belum ada menu aktif</h3>
                <p class="mt-1 text-sm text-stone-500">Menu katering akan tampil di sini setelah diaktifkan oleh admin.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($allMenus as $idx => $menu)
                    @php
                        $menuPhoto = $menu->image ?: $fallbackImg;
                        $descText = $menu->description ?: 'Hidangan katering berkualitas dengan bahan segar pilihan.';
                    @endphp
                    <article
                        x-show="activeTab === 'semua' || activeTab === '{{ $menu->category }}'"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="group bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5 hover:border-orange-300/80 transition-all duration-300 flex flex-col"
                    >
                        <div class="aspect-[4/3] bg-stone-100 relative overflow-hidden">
                            <img
                                src="{{ $menuPhoto }}"
                                alt="{{ $menu->name }}"
                                onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                            <span class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-md bg-white/90 border border-stone-200/70 shadow-sm {{ $menu->category === 'makanan' ? 'text-orange-700' : 'text-sky-700' }}">
                                {{ ucfirst($menu->category) }}
                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div>
                                <h3 class="font-serif-editorial text-lg font-bold text-stone-900 group-hover:text-orange-600 transition-colors">{{ $menu->name }}</h3>
                                <p class="mt-1.5 text-sm text-stone-600 line-clamp-2 leading-relaxed">
                                    {{ $descText }}
                                </p>
                            </div>

                            <div class="space-y-3 pt-3 border-t border-stone-100">
                                <div class="flex items-center justify-between text-xs text-stone-600">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FAF8F5] border border-stone-200/70 text-stone-700 font-medium">
                                        <i class="bi bi-box-seam text-orange-600"></i>
                                        <span>Min. {{ $menu->min_order }} porsi</span>
                                    </span>

                                    <button
                                        type="button"
                                        data-name="{{ $menu->name }}"
                                        data-category="{{ ucfirst($menu->category) }}"
                                        data-description="{{ $descText }}"
                                        data-price="{{ (float) $menu->price }}"
                                        data-min-order="{{ $menu->min_order }}"
                                        data-image="{{ $menuPhoto }}"
                                        data-order-url="{{ route('catalog.order', $menu) }}"
                                        @click="openPreview($el)"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-stone-600 hover:text-orange-600 transition-colors"
                                    >
                                        <i class="bi bi-eye"></i>
                                        <span>Detail</span>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-[11px] uppercase tracking-wider text-stone-500">Harga / Porsi</span>
                                        <span class="font-serif-editorial text-xl font-bold text-stone-900 tabular-nums">
                                            Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('catalog.order', $menu) }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-[0.97] text-white shadow-sm transition-all duration-200">
                                        <i class="bi bi-cart-plus"></i>
                                        <span>Pesan</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ url('/catalog') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 active:scale-[0.97] shadow-sm transition-all duration-200">
                    <span>Lihat Semua Katalog &amp; Pencarian</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif

        <!-- Quick Preview Modal (Detail Singkat Menu) -->
        <div
            x-show="previewOpen"
            x-transition.opacity
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-xs p-4"
            @keydown.escape.window="previewOpen = false"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="previewOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.outside="previewOpen = false"
                class="w-full max-w-lg bg-white border border-stone-200 rounded-2xl shadow-xl overflow-hidden"
            >
                <div class="aspect-[16/10] bg-stone-100 relative overflow-hidden">
                    <img
                        :src="previewMenu.image"
                        :alt="previewMenu.name"
                        onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                        class="w-full h-full object-cover"
                    >
                    <button type="button" @click="previewOpen = false" class="absolute top-3 right-3 min-w-[40px] min-h-[40px] rounded-xl backdrop-blur-md bg-white/90 text-stone-800 hover:bg-white inline-flex items-center justify-center shadow-sm transition active:scale-[0.97]">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <span class="absolute top-3 left-3 backdrop-blur-md bg-white/90 px-3 py-1 rounded-full text-xs font-semibold text-orange-700" x-text="previewMenu.category"></span>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="font-serif-editorial text-xl font-bold text-stone-900" x-text="previewMenu.name"></h3>
                        <p class="mt-2 text-sm text-stone-600 leading-relaxed" x-text="previewMenu.description"></p>
                    </div>

                    <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-3.5 flex items-center justify-between text-sm">
                        <span class="inline-flex items-center gap-1.5 text-stone-700 font-medium">
                            <i class="bi bi-box-seam text-orange-600"></i>
                            <span x-text="'Minimal order ' + previewMenu.min_order + ' porsi'"></span>
                        </span>
                        <span class="font-serif-editorial text-lg font-bold text-orange-700 tabular-nums" x-text="'Rp ' + Number(previewMenu.price).toLocaleString('id-ID')"></span>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-2">
                        <button type="button" @click="previewOpen = false" class="min-h-[44px] px-4 py-2.5 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-50 active:scale-[0.97] transition-all">
                            Tutup
                        </button>
                        <a :href="previewMenu.order_url" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm active:scale-[0.97] transition-all">
                            <i class="bi bi-cart-plus"></i>
                            <span>Pesan Menu Ini</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>

<x-app-layout>
    @php
        $allMenus = $makananMenus->concat($minumanMenus);
    @endphp

    <!-- Hero Section Editorial Modern -->
    <section class="bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200/80 text-xs font-semibold uppercase tracking-wider text-orange-700">
                        <i class="bi bi-award"></i>
                        <span>Dapur Katering Harian &amp; Acara</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-stone-900 leading-[1.15]">
                        Hidangan Katering Hangat, Rapi, dan Tepat Waktu untuk Acara Anda.
                    </h1>

                    <p class="text-base sm:text-lg text-stone-600 leading-relaxed max-w-2xl">
                        Pesan praktis nasi kotak, minuman segar, hingga paket tumpeng spesial. Gratis ongkir untuk jarak 1&ndash;2 km, mulai Rp 7.000 di 3 km (+Rp 2.000/km maks 40 km), atau ambil langsung di dapur kami.
                    </p>

                    <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-1">
                        <a href="{{ url('/catalog') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                            <i class="bi bi-grid"></i>
                            <span>Jelajahi Katalog Menu</span>
                        </a>

                        @guest
                            <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 transition-all duration-200 active:scale-95">
                                <i class="bi bi-person-plus"></i>
                                <span>Daftar Pelanggan</span>
                            </a>
                        @else
                            @role('customer')
                                <a href="{{ url('/customer/dashboard') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 transition-all duration-200 active:scale-95">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Dashboard Saya</span>
                                </a>
                            @endrole
                        @endguest
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#FAF8F5] border border-stone-200/80 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between border-b border-stone-200/80 pb-3.5">
                            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-stone-700">
                                <i class="bi bi-info-circle text-orange-600"></i>
                                <span>Info Pemesanan &amp; Ongkir</span>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i class="bi bi-check-circle"></i>
                                <span>Gratis 1&ndash;2 km</span>
                            </span>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 py-1">
                                <span class="font-medium text-stone-700">Nasi Kotak &amp; Minuman</span>
                                <span class="font-semibold text-stone-900 tabular-nums shrink-0">Min. 10 porsi</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-1 border-t border-stone-200/60">
                                <span class="font-medium text-stone-700">Paket Tumpeng (Varian 1&ndash;3)</span>
                                <span class="font-semibold text-stone-900 tabular-nums shrink-0">Min. 1 paket</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-1 border-t border-stone-200/60">
                                <span class="font-medium text-stone-700">Ongkir 1&ndash;2 km / Pickup</span>
                                <span class="font-semibold text-emerald-700 tabular-nums shrink-0">Gratis (Rp 0)</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-1 border-t border-stone-200/60">
                                <span class="font-medium text-stone-700">Ongkir 3&ndash;40 km</span>
                                <span class="font-semibold text-stone-900 tabular-nums shrink-0">Rp 7.000 + Rp 2.000/km</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Grid Keunggulan Layanan -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 space-y-3 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-orange-50 text-orange-600">
                    <i class="bi bi-truck text-xl"></i>
                </div>
                <h2 class="text-base font-bold text-stone-900">Gratis Ongkir 1&ndash;2 km &amp; Pickup</h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Gratis biaya antar untuk jarak 1&ndash;2 km. Jarak 3 km mulai Rp 7.000 (+Rp 2.000/km hingga 40 km), atau ambil langsung di dapur tanpa biaya kirim.
                </p>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 space-y-3 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-orange-50 text-orange-600">
                    <i class="bi bi-clock-history text-xl"></i>
                </div>
                <h2 class="text-base font-bold text-stone-900">Proses Cepat &amp; Terpantau</h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Konfirmasi pembayaran praktis dalam batas waktu 10 menit dan pantau progres pesanan dari validasi hingga siap kirim.
                </p>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 space-y-3 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700">
                    <i class="bi bi-patch-check text-xl"></i>
                </div>
                <h2 class="text-base font-bold text-stone-900">Kualitas Segar &amp; Higienis</h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Dimasak harian dengan bahan pilihan untuk kebutuhan rapat kantor, syukuran keluarga, hingga acara besar.
                </p>
            </div>
        </div>
    </section>

    <!-- Showcase Menu Aktif dengan Filter Tab Interaktif -->
    <section x-data="{ activeTab: 'semua' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-stone-200/80 pb-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-orange-600">Pilihan Hidangan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-stone-900 mt-1">Menu Katering Pilihan</h2>
            </div>

            <!-- Filter Tab Kategori Interaktif -->
            <div class="inline-flex items-center gap-1.5 p-1.5 rounded-2xl bg-white border border-stone-200/80 shadow-sm self-start sm:self-auto">
                <button type="button"
                        @click="activeTab = 'semua'"
                        :class="activeTab === 'semua' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100'"
                        class="min-h-[40px] px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-95">
                    Semua
                </button>
                <button type="button"
                        @click="activeTab = 'makanan'"
                        :class="activeTab === 'makanan' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100'"
                        class="min-h-[40px] px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-95">
                    Makanan
                </button>
                <button type="button"
                        @click="activeTab = 'minuman'"
                        :class="activeTab === 'minuman' ? 'bg-orange-600 text-white shadow-sm' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100'"
                        class="min-h-[40px] px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 active:scale-95">
                    Minuman
                </button>
            </div>
        </div>

        @if ($allMenus->isEmpty())
            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-10 text-center space-y-2">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-stone-100 text-stone-400">
                    <i class="bi bi-journal-x text-2xl"></i>
                </div>
                <p class="text-sm font-medium text-stone-600">Belum ada menu aktif yang tersedia saat ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($allMenus as $menu)
                    <div x-show="activeTab === 'semua' || activeTab === '{{ $menu->category }}'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="group bg-white border border-stone-200/80 shadow-sm rounded-2xl overflow-hidden flex flex-col transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                        <div class="relative h-52 overflow-hidden bg-stone-100">
                            @if ($menu->image)
                                <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-stone-400">
                                    <i class="bi {{ $menu->category === 'minuman' ? 'bi-cup-straw' : 'bi-image' }} text-4xl"></i>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-stone-800 border border-stone-200/80 shadow-sm uppercase">
                                <i class="bi {{ $menu->category === 'minuman' ? 'bi-cup-straw text-orange-600' : 'bi-egg-fried text-orange-600' }}"></i>
                                <span>{{ $menu->category }}</span>
                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-bold text-stone-900">{{ $menu->name }}</h3>
                                    <span class="text-xs font-medium text-stone-500 tabular-nums shrink-0">
                                        Min. {{ $menu->min_order }} porsi
                                    </span>
                                </div>
                                <p class="text-sm text-stone-600 line-clamp-2 leading-relaxed">{{ $menu->description }}</p>
                            </div>

                            <div class="pt-4 border-t border-stone-100 flex items-center justify-between gap-3">
                                <span class="text-base font-bold text-stone-900 tabular-nums">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                                @guest
                                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                                        <i class="bi bi-cart-plus"></i>
                                        <span>Pesan Sekarang</span>
                                    </a>
                                @endguest
                                @role('customer')
                                    <a href="{{ route('customer.orders.create') }}?menu_id={{ $menu->id }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                                        <i class="bi bi-cart-plus"></i>
                                        <span>Pesan Sekarang</span>
                                    </a>
                                @endrole
                                {{-- admin/owner: tidak ada tombol Pesan --}}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>

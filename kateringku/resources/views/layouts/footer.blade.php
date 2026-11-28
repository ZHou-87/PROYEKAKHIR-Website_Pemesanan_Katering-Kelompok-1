<footer class="print:hidden bg-white border-t border-stone-200/80 mt-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Kolom 1: Tentang KateringKu -->
            <div class="space-y-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-stone-900">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-600 text-white shadow-sm">
                        <i class="bi bi-shop-window text-lg"></i>
                    </span>
                    <span class="text-lg font-bold tracking-tight">{{ config('app.name', 'KateringKu') }}</span>
                </a>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Layanan katering harian dan acara dengan sajian Nasi Kotak, Paket Tumpeng, dan Minuman segar yang higienis serta tepat waktu.
                </p>
                <div class="inline-flex items-center gap-2 text-xs font-medium text-stone-700 bg-stone-100 border border-stone-200/80 px-3 py-2 rounded-xl">
                    <i class="bi bi-clock text-orange-600"></i>
                    <span>Setiap Hari, 07.00 &ndash; 20.00 WIB</span>
                </div>
            </div>

            <!-- Kolom 2: Navigasi sesuai role -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-900">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    @guest
                        <li>
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/catalog') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Katalog Menu</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Daftar</span>
                            </a>
                        </li>
                    @endguest

                    @role('customer')
                        <li>
                            <a href="{{ url('/customer/dashboard') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Dashboard Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/catalog') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Katalog Menu</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/customer/orders') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Riwayat Pesanan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Profil</span>
                            </a>
                        </li>
                    @endrole

                    @role('admin')
                        <li>
                            <a href="{{ url('/admin/dashboard') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Dashboard Admin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/menus') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Kelola Menu</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/admin/orders') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Kelola Pesanan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/admin/customers') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Data Customer</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Profil</span>
                            </a>
                        </li>
                    @endrole

                    @role('owner')
                        <li>
                            <a href="{{ url('/owner/dashboard') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Dashboard Owner</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/menus') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Kelola Menu</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/admin/orders') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Kelola Pesanan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/owner/reports') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Laporan Pemasukan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/owner/users') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Kelola User</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 text-stone-600 hover:text-orange-600 transition-colors duration-200">
                                <i class="bi bi-chevron-right text-xs"></i>
                                <span>Profil</span>
                            </a>
                        </li>
                    @endrole
                </ul>
                <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-3.5 text-xs text-stone-600 space-y-1.5 leading-relaxed">
                    <p class="font-semibold text-stone-800 flex items-center gap-1.5">
                        <i class="bi bi-truck text-orange-600"></i>
                        <span>Tarif Pengiriman</span>
                    </p>
                    <p>Gratis ongkir 1&ndash;2 km, mulai Rp 7.000 untuk 3 km + Rp 2.000/km hingga 40 km, atau ambil di dapur.</p>
                </div>
            </div>

            <!-- Kolom 3: Alamat Dapur & Kontak -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-900">Alamat Dapur &amp; Kontak</h3>
                <ul class="space-y-3 text-sm text-stone-600">
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-geo-alt text-orange-600 mt-0.5 shrink-0"></i>
                        <span class="leading-relaxed">Jl. Kuliner Nusantara No. 18, Kebayoran Baru, Jakarta Selatan 12160 (Patokan Pengiriman &amp; Lokasi Pickup)</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="bi bi-telephone text-orange-600 shrink-0"></i>
                        <span class="tabular-nums">(021) 720-4589 / 0812-8800-4589</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="bi bi-envelope text-orange-600 shrink-0"></i>
                        <span>layanan@kateringku.id</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Hubungi & Sosial Media -->
            <div class="space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-900">Hubungi &amp; Sosial Media</h3>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Konsultasikan kebutuhan acara, porsi khusus, atau jadwal pengantaran langsung bersama tim kami.
                </p>
                <div class="flex flex-col gap-2.5">
                    <a href="https://wa.me/6281288004589" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                        <i class="bi bi-whatsapp text-base"></i>
                        <span>Chat WhatsApp</span>
                    </a>
                    <a href="https://instagram.com/kateringku.id" target="_blank" rel="noopener noreferrer" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 transition-all duration-200 active:scale-95">
                        <i class="bi bi-instagram text-base"></i>
                        <span>@kateringku.id</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-500">
            <p>&copy; {{ date('Y') }} KateringKu. Seluruh hak cipta dilindungi.</p>
            <p class="text-stone-400">Dapur Katering Harian &amp; Acara</p>
        </div>
    </div>
</footer>

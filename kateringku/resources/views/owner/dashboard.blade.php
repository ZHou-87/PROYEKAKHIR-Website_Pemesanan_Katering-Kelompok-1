<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-stone-900">Dashboard Owner</h2>
                <p class="text-sm text-stone-500">Ringkasan kinerja bisnis KateringKu secara keseluruhan.</p>
            </div>
            <a href="{{ route('owner.reports.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                <i class="bi bi-bar-chart-line"></i>
                <span>Buka Laporan Pemasukan</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Kartu KPI Bisnis -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Omzet (Selesai)</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1 tabular-nums">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-cash-stack text-xl"></i>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Transaksi Selesai</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1 tabular-nums">{{ $completedOrdersCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i class="bi bi-check2-all text-xl"></i>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Menu</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1 tabular-nums">{{ $totalMenusCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-journal-text text-xl"></i>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Jumlah Pelanggan</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1 tabular-nums">{{ $totalCustomersCount }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-people text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Tautan Cepat Manajemen -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="{{ route('owner.reports.index') }}" class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-5 hover:border-orange-600 transition-all duration-200 hover:-translate-y-1 hover:shadow-md flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-bar-chart-line text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Laporan Pemasukan &amp; PDF</h3>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">Filter tanggal transaksi selesai dan cetak laporan A4.</p>
                </div>
            </a>

            <a href="{{ url('/menus') }}" class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-5 hover:border-orange-600 transition-all duration-200 hover:-translate-y-1 hover:shadow-md flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-journal-text text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Kelola Menu</h3>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">Atur daftar makanan, tumpeng, minuman, dan status aktif.</p>
                </div>
            </a>

            <a href="{{ url('/owner/users') }}" class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-5 hover:border-orange-600 transition-all duration-200 hover:-translate-y-1 hover:shadow-md flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i class="bi bi-person-gear text-lg"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-stone-900">Kelola User</h3>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">Kelola akun admin dan pelanggan terdaftar.</p>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>

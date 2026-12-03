<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-stone-900">Dashboard Admin</h2>
                <p class="text-sm text-stone-500">Ringkasan operasional pesanan dan ketersediaan menu harian.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ url('/admin/orders') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                    <i class="bi bi-bag-check"></i>
                    <span>Kelola Pesanan</span>
                </a>
                <a href="{{ url('/menus') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-stone-300 text-stone-800 hover:border-orange-600 hover:text-orange-600 transition-all duration-200 active:scale-95">
                    <i class="bi bi-journal-text"></i>
                    <span>Kelola Menu</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8" x-data="cancelOrderModal()">
        <!-- Kartu KPI Operasional -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Butuh Validasi Bayar</p>
                    <p class="text-3xl font-bold text-stone-900 mt-1 tabular-nums">{{ $waitingValidationCount }}</p>
                    <p class="text-xs text-stone-500 mt-1">Status: waiting_validation</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-receipt text-2xl"></i>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Sedang Diproses</p>
                    <p class="text-3xl font-bold text-stone-900 mt-1 tabular-nums">{{ $processedCount }}</p>
                    <p class="text-xs text-stone-500 mt-1">Status: processed</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-box-seam text-2xl"></i>
                </div>
            </div>

            <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl p-6 flex items-center justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Menu Aktif</p>
                    <p class="text-3xl font-bold text-stone-900 mt-1 tabular-nums">{{ $activeMenusCount }}</p>
                    <p class="text-xs text-stone-500 mt-1">Tampil di katalog pelanggan</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <i class="bi bi-grid text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Antrian Pesanan Operasional -->
        <div class="bg-white border border-stone-200/80 shadow-sm rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200/80 flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900">Antrian Validasi &amp; Produksi Terbaru</h3>
                <a href="{{ url('/admin/orders') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-orange-600 hover:text-orange-700 transition-colors duration-200">
                    <span>Buka Semua Pesanan</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if ($recentOrders->isEmpty())
                <div class="p-10 text-center space-y-2">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-stone-100 text-stone-400">
                        <i class="bi bi-inbox text-2xl"></i>
                    </div>
                    <p class="text-sm text-stone-500">Tidak ada pesanan yang menunggu validasi atau sedang diproses saat ini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-[#FAF8F5] text-stone-600 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5 text-left font-semibold">Kode</th>
                                <th class="px-6 py-3.5 text-left font-semibold">Pelanggan</th>
                                <th class="px-6 py-3.5 text-left font-semibold">Tanggal Acara</th>
                                <th class="px-6 py-3.5 text-right font-semibold">Total</th>
                                <th class="px-6 py-3.5 text-left font-semibold">Status</th>
                                <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80 bg-white">
                            @foreach ($recentOrders as $order)
                                <tr class="hover:bg-stone-50/80 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-stone-900 whitespace-nowrap">{{ $order->order_code }}</td>
                                    <td class="px-6 py-4 text-stone-700 whitespace-nowrap">{{ $order->user?->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-stone-600 whitespace-nowrap tabular-nums">{{ $order->event_date?->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-stone-900 whitespace-nowrap tabular-nums">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border border-stone-200 bg-stone-100 text-stone-800">
                                            <i class="bi {{ $order->order_status === 'processed' ? 'bi-fire text-orange-600' : 'bi-credit-card text-sky-700' }}"></i>
                                            <span>{{ $order->order_status }}</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        @if (in_array($order->order_status, ['waiting_validation', 'processed'], true))
                                            <div class="inline-flex items-center gap-2">
                                                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="completed">
                                                    <button type="submit" class="min-h-[36px] inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-700 hover:bg-emerald-800 active:scale-95 text-white transition-all duration-200">
                                                        <i class="bi bi-bag-check"></i>
                                                        <span>Tandai Selesai</span>
                                                    </button>
                                                </form>
                                                <button
                                                    type="button"
                                                    data-action="{{ route('admin.orders.update-status', $order) }}"
                                                    data-code="{{ $order->order_code }}"
                                                    data-customer="{{ $order->user?->name ?? '-' }}"
                                                    @click="openCancelModal($el)"
                                                    class="min-h-[36px] inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200"
                                                >
                                                    <i class="bi bi-x-circle"></i>
                                                    <span>Batalkan</span>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @include('orders._cancel-modal')
    </div>
</x-app-layout>

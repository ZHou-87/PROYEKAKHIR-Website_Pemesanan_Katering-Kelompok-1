<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Pembayaran Pesanan {{ $order->order_code }}</h1>
                <p class="text-sm text-stone-600 mt-0.5">Selesaikan konfirmasi pembayaran sebelum batas waktu 10 menit berakhir.</p>
            </div>

            <!-- Countdown Timer di Pojok Kanan Atas -->
            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl border shadow-sm self-start sm:self-auto {{ $order->order_status === 'pending' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-stone-100 border-stone-200 text-stone-700' }}">
                <i class="bi bi-stopwatch text-xl text-orange-600"></i>
                <div class="text-right">
                    <span class="block text-[10px] uppercase tracking-wider font-semibold">Sisa Waktu</span>
                    <span
                        id="payment-countdown"
                        data-expired-at="{{ $order->payment_expired_at?->toIso8601String() }}"
                        data-status="{{ $order->order_status }}"
                        class="text-lg font-bold tabular-nums"
                    >
                        {{ $order->order_status === 'pending' ? '10:00' : '00:00' }}
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        $bankDetails = [
            'transfer_bca' => ['bank' => 'Bank BCA', 'number' => '8290-4412-90', 'holder' => 'KateringKu Indonesia'],
            'transfer_mandiri' => ['bank' => 'Bank Mandiri', 'number' => '142-00-1982736-4', 'holder' => 'KateringKu Indonesia'],
            'transfer_bri' => ['bank' => 'Bank BRI', 'number' => '0028-01-004921-50-3', 'holder' => 'KateringKu Indonesia'],
        ];
        $selectedBank = $bankDetails[$order->payment_method] ?? null;
    @endphp

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-4xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 pb-4">
                    <div>
                        <div class="text-xs text-stone-500">Kode Pesanan</div>
                        <div class="text-lg font-bold text-stone-900">{{ $order->order_code }}</div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                        @if ($order->order_status === 'pending') bg-amber-100 text-amber-800
                        @elseif ($order->order_status === 'waiting_validation') bg-sky-100 text-sky-800
                        @elseif ($order->order_status === 'processed') bg-indigo-100 text-indigo-800
                        @elseif ($order->order_status === 'completed') bg-emerald-100 text-emerald-800
                        @else bg-red-100 text-red-800 @endif">
                        Status: {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                    </span>
                </div>

                <!-- Kotak Instruksi Pembayaran Otomatis (QRIS / Rekening Bank) -->
                @if ($order->payment_method === 'qris')
                    <div class="rounded-2xl border border-orange-200/80 bg-orange-50/40 p-5 sm:p-6 flex flex-col items-center text-center space-y-3">
                        <div class="inline-flex items-center gap-2 text-sm font-bold text-stone-900">
                            <i class="bi bi-qr-code-scan text-orange-600 text-lg"></i>
                            <span>Scan QRIS untuk Membayar</span>
                        </div>

                        <div class="p-4 bg-white border border-stone-200 rounded-2xl shadow-sm">
                            <svg class="w-44 h-44 text-stone-900" viewBox="0 0 100 100" fill="currentColor" aria-label="QR Code Pembayaran KateringKu">
                                <rect x="4" y="4" width="28" height="28" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                <rect x="11" y="11" width="14" height="14" rx="1"/>
                                <rect x="68" y="4" width="28" height="28" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                <rect x="75" y="11" width="14" height="14" rx="1"/>
                                <rect x="4" y="68" width="28" height="28" rx="3" fill="none" stroke="currentColor" stroke-width="5"/>
                                <rect x="11" y="75" width="14" height="14" rx="1"/>
                                <rect x="40" y="6" width="6" height="6"/><rect x="52" y="6" width="6" height="6"/>
                                <rect x="46" y="14" width="6" height="6"/><rect x="40" y="22" width="6" height="6"/><rect x="54" y="22" width="6" height="6"/>
                                <rect x="6" y="40" width="6" height="6"/><rect x="18" y="40" width="6" height="6"/><rect x="30" y="40" width="6" height="6"/>
                                <rect x="42" y="38" width="16" height="16" rx="2"/>
                                <rect x="46" y="42" width="8" height="8" fill="white"/>
                                <rect x="64" y="40" width="6" height="6"/><rect x="76" y="40" width="6" height="6"/><rect x="88" y="40" width="6" height="6"/>
                                <rect x="12" y="50" width="6" height="6"/><rect x="24" y="52" width="6" height="6"/>
                                <rect x="68" y="52" width="6" height="6"/><rect x="82" y="50" width="6" height="6"/>
                                <rect x="40" y="64" width="6" height="6"/><rect x="52" y="64" width="6" height="6"/><rect x="64" y="64" width="6" height="6"/>
                                <rect x="46" y="74" width="6" height="6"/><rect x="58" y="74" width="6" height="6"/><rect x="74" y="74" width="10" height="10"/>
                                <rect x="40" y="86" width="8" height="8"/><rect x="56" y="86" width="6" height="6"/><rect x="68" y="88" width="6" height="6"/><rect x="86" y="86" width="8" height="8"/>
                            </svg>
                        </div>

                        <div class="space-y-1">
                            <p class="text-sm font-bold text-stone-900">KateringKu Official</p>
                            <p class="text-xs text-stone-500">Total Nominal Pembayaran:</p>
                            <p class="text-xl font-bold text-orange-700 tabular-nums">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @elseif ($selectedBank)
                    <div class="rounded-2xl border border-orange-200/80 bg-orange-50/40 p-5 sm:p-6 space-y-3" x-data="{ copied: false }">
                        <div class="flex items-center gap-2 text-sm font-bold text-stone-900">
                            <i class="bi bi-bank text-orange-600 text-lg"></i>
                            <span>Instruksi Transfer {{ $selectedBank['bank'] }}</span>
                        </div>

                        <div class="bg-white border border-stone-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <span class="block text-xs text-stone-500">Nomor Rekening Tujuan</span>
                                <span class="text-lg font-bold text-stone-900 tabular-nums tracking-wide">{{ $selectedBank['number'] }}</span>
                                <span class="block text-xs text-stone-600 mt-0.5">a.n. <strong>{{ $selectedBank['holder'] }}</strong></span>
                            </div>

                            <button
                                type="button"
                                @click="navigator.clipboard.writeText('{{ $selectedBank['number'] }}'); copied = true; setTimeout(() => copied = false, 2500)"
                                class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-stone-300 bg-white text-stone-800 hover:border-orange-600 hover:text-orange-700 active:scale-95 transition-all duration-200"
                            >
                                <i class="bi" :class="copied ? 'bi-check2 text-emerald-600' : 'bi-clipboard'"></i>
                                <span x-text="copied ? 'Nomor Rekening Tersalin!' : 'Salin No. Rekening'"></span>
                            </button>
                        </div>

                        <div class="flex items-center justify-between text-xs text-stone-600 pt-1">
                            <span>Nominal Transfer:</span>
                            <span class="text-base font-bold text-orange-700 tabular-nums">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif

                <!-- Rincian Item -->
                <div>
                    <h2 class="text-sm font-bold text-stone-900 mb-2">Rincian Menu</h2>
                    <div class="divide-y divide-stone-100 border border-stone-200 rounded-xl overflow-hidden">
                        @foreach ($order->items as $item)
                            <div class="px-4 py-3 flex items-center justify-between gap-3 text-sm bg-white">
                                <div>
                                    <div class="font-semibold text-stone-900">{{ $item->menu?->name ?? 'Menu' }}</div>
                                    <div class="text-xs text-stone-500 tabular-nums">{{ $item->quantity }} porsi &times; Rp {{ number_format((float) $item->price_per_portion, 0, ',', '.') }}</div>
                                </div>
                                <div class="font-bold text-stone-900 tabular-nums shrink-0">
                                    Rp {{ number_format((float) $item->price_per_portion * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Rincian Ongkir & Total -->
                <div class="bg-stone-50 border border-stone-200 rounded-xl p-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-3 text-stone-600">
                        <span>Metode Pengiriman</span>
                        <span class="font-medium text-stone-900 text-right">
                            {{ $order->delivery_method === 'pickup' ? 'Ambil di Tempat (Dapur KateringKu)' : 'Delivery (' . number_format((float) $order->distance_km, 1) . ' km)' }}
                        </span>
                    </div>
                    <div class="flex justify-between gap-3 text-stone-600">
                        <span>Ongkos Kirim</span>
                        @if ((float) $order->delivery_fee === 0.0)
                            <span class="font-semibold text-emerald-700">Gratis</span>
                        @else
                            <span class="font-semibold text-stone-900 tabular-nums">Rp {{ number_format((float) $order->delivery_fee, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between gap-3 text-stone-600">
                        <span>Metode Pembayaran</span>
                        <span class="font-medium text-stone-900 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between gap-3 pt-2.5 border-t border-stone-200 text-base font-bold text-stone-900">
                        <span>Total Tagihan</span>
                        <span class="font-serif-editorial text-xl text-orange-700 tabular-nums">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                @if ($order->order_status === 'pending')
                    <div id="payment-actions" class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-2">
                        <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold border border-red-300 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200">
                                <i class="bi bi-x-circle"></i>
                                <span>Batalkan</span>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('customer.orders.confirm-payment', $order) }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" id="btn-pay" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200">
                                <i class="bi bi-check2-circle"></i>
                                <span>Bayar</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex justify-end gap-2.5">
                        @if (in_array($order->order_status, ['waiting_validation', 'processed', 'completed'], true))
                            <a href="{{ route('customer.orders.show', $order) }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700 active:scale-95 transition-all duration-200">
                                <i class="bi bi-printer"></i>
                                <span>Lihat &amp; Cetak Struk</span>
                            </a>
                        @endif
                        <a href="{{ route('customer.orders.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold bg-stone-900 text-white hover:bg-stone-800 active:scale-95 transition-all duration-200">
                            <i class="bi bi-receipt"></i>
                            <span>Riwayat Pesanan</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (() => {
                const timerEl = document.getElementById('payment-countdown');
                if (!timerEl || timerEl.dataset.status !== 'pending') return;

                const expiredAt = new Date(timerEl.dataset.expiredAt).getTime();
                const payBtn = document.getElementById('btn-pay');

                function tick() {
                    const diffMs = expiredAt - Date.now();
                    if (diffMs <= 0) {
                        timerEl.textContent = '00:00';
                        if (payBtn) {
                            payBtn.disabled = true;
                            payBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        }
                        return;
                    }

                    const totalSeconds = Math.floor(diffMs / 1000);
                    const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
                    const seconds = String(totalSeconds % 60).padStart(2, '0');
                    timerEl.textContent = `${minutes}:${seconds}`;
                }

                tick();
                setInterval(tick, 1000);
            })();
        </script>
    @endpush
</x-app-layout>

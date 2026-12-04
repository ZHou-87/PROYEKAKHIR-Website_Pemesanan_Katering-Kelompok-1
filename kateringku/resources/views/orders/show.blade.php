<x-app-layout>
    <x-slot name="header">
        <div class="print:hidden flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Detail Pesanan {{ $order->order_code }}</h1>
                <p class="text-sm text-stone-600 mt-0.5">Informasi lengkap pesanan dan struk pembayaran KateringKu.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                @if (in_array($order->order_status, ['waiting_validation', 'processed', 'completed'], true))
                    <button
                        type="button"
                        onclick="window.print()"
                        class="min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200"
                    >
                        <i class="bi bi-printer"></i>
                        <span>Cetak Struk</span>
                    </button>
                @endif
                <a href="{{ route('customer.orders.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-medium border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 active:scale-95 transition-all duration-200">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $statusLabel = match ($order->order_status) {
            'waiting_validation' => 'Menunggu Validasi Admin',
            'processed' => 'Sedang Diproses',
            'completed' => 'Pesanan Selesai',
            'pending' => 'Menunggu Pembayaran',
            default => 'Dibatalkan',
        };
        $subtotalItems = $order->items->sum(fn ($item) => (float) $item->price_per_portion * $item->quantity);
    @endphp

    <div class="bg-[#FAF8F5] print:bg-white min-h-screen print:min-h-0">
        <div class="max-w-3xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 print:p-0 print:max-w-full">
            <div class="bg-white border border-stone-200/80 print:border-0 rounded-2xl print:rounded-none p-6 sm:p-8 print:p-4 shadow-sm print:shadow-none space-y-6">
                <!-- Header Struk -->
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 border-b border-stone-200 pb-5">
                    <div>
                        <div class="flex items-center gap-2 text-stone-900">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-600 text-white print:border print:border-stone-800 print:text-stone-900 print:bg-white">
                                <i class="bi bi-shop-window"></i>
                            </span>
                            <span class="text-xl font-bold tracking-tight">KateringKu</span>
                        </div>
                        <p class="text-xs text-stone-500 mt-1">Jl. Kuliner Nusantara No. 18, Jakarta Selatan</p>
                    </div>

                    <div class="sm:text-right space-y-1">
                        <div class="text-xs text-stone-500 uppercase tracking-wider">Struk Pesanan</div>
                        <div class="text-base font-bold text-stone-900">{{ $order->order_code }}</div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                            @if ($order->order_status === 'pending') bg-amber-100 text-amber-800
                            @elseif ($order->order_status === 'waiting_validation') bg-sky-100 text-sky-800
                            @elseif ($order->order_status === 'processed') bg-indigo-100 text-indigo-800
                            @elseif ($order->order_status === 'completed') bg-emerald-100 text-emerald-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                <!-- Informasi Pemesanan & Pengiriman -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="space-y-1.5">
                        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Informasi Pesanan</div>
                        <div>Tanggal Pemesanan: <span class="font-medium text-stone-900">{{ $order->created_at?->format('d M Y, H:i') }}</span></div>
                        <div>Tanggal Acara: <span class="font-semibold text-stone-900">{{ $order->event_date?->format('d M Y') }}</span></div>
                        <div>Metode Pembayaran: <span class="font-medium text-stone-900 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span></div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Pengiriman</div>
                        <div>
                            Metode:
                            <span class="font-semibold text-stone-900">
                                {{ $order->delivery_method === 'pickup' ? 'Ambil di Tempat (Dapur KateringKu)' : 'Delivery (' . number_format((float) $order->distance_km, 1) . ' km)' }}
                            </span>
                        </div>
                        @if ($order->delivery_method === 'delivery')
                            <div>Alamat: <span class="text-stone-800">{{ $order->delivery_address }}</span></div>
                        @endif
                        <div>Telepon: <span class="tabular-nums text-stone-800">{{ $order->phone }}</span></div>
                    </div>
                </div>

                <!-- Rincian Menu -->
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Rincian Menu &amp; Porsi</div>
                    <div class="border border-stone-200 rounded-xl overflow-hidden">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-stone-600 text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-2.5 text-left font-semibold">Menu</th>
                                    <th class="px-4 py-2.5 text-center font-semibold">Porsi</th>
                                    <th class="px-4 py-2.5 text-right font-semibold">Harga</th>
                                    <th class="px-4 py-2.5 text-right font-semibold">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 bg-white">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="px-4 py-2.5 font-medium text-stone-900">{{ $item->menu?->name ?? 'Menu' }}</td>
                                        <td class="px-4 py-2.5 text-center tabular-nums">{{ $item->quantity }}</td>
                                        <td class="px-4 py-2.5 text-right tabular-nums">Rp {{ number_format((float) $item->price_per_portion, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2.5 text-right font-semibold tabular-nums">Rp {{ number_format((float) $item->price_per_portion * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ringkasan Pembayaran -->
                <div class="bg-stone-50 print:bg-white border border-stone-200 rounded-xl p-4 space-y-2 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal Menu</span>
                        <span class="font-medium text-stone-900 tabular-nums">Rp {{ number_format($subtotalItems, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Ongkos Kirim</span>
                        @if ((float) $order->delivery_fee === 0.0)
                            <span class="font-semibold text-emerald-700">Gratis</span>
                        @else
                            <span class="font-medium text-stone-900 tabular-nums">Rp {{ number_format((float) $order->delivery_fee, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between pt-2 border-t border-stone-200 text-base font-bold text-stone-900">
                        <span>Total Bayar</span>
                        <span class="text-orange-700 tabular-nums">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-1 text-xs text-stone-500">
                        <span>Kondisi Pesanan Terkini</span>
                        <span class="font-semibold text-stone-800">{{ $statusLabel }}</span>
                    </div>
                </div>

                @if ($order->order_status === 'cancelled' && filled($order->cancel_reason))
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3.5 text-sm">
                        <div class="font-semibold flex items-center gap-1.5">
                            <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                            <span>Alasan Pembatalan dari Admin:</span>
                        </div>
                        <p class="mt-1 text-rose-700">{{ $order->cancel_reason }}</p>
                    </div>
                @endif

                @if ($order->notes)
                    <div class="text-xs text-stone-600 border-t border-stone-100 pt-3">
                        <span class="font-semibold">Catatan:</span> {{ $order->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

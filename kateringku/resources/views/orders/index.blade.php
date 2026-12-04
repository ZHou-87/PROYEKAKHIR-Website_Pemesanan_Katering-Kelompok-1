<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Riwayat Pesanan Saya</h1>
                <p class="text-sm text-stone-600 mt-0.5">Pantau status pembayaran dan progres pesanan katering Anda.</p>
            </div>
            <a href="{{ route('customer.orders.create') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200 self-start sm:self-auto">
                <i class="bi bi-plus-lg"></i>
                <span>Buat Pesanan Baru</span>
            </a>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-5">
            @forelse ($orders as $order)
                <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 pb-3">
                        <div>
                            <span class="font-bold text-stone-900">{{ $order->order_code }}</span>
                            <span class="text-xs text-stone-500 block sm:inline sm:ml-2">Acara: {{ $order->event_date?->format('d M Y') }}</span>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                            @if ($order->order_status === 'pending') bg-amber-100 text-amber-800
                            @elseif ($order->order_status === 'waiting_validation') bg-sky-100 text-sky-800
                            @elseif ($order->order_status === 'processed') bg-indigo-100 text-indigo-800
                            @elseif ($order->order_status === 'completed') bg-emerald-100 text-emerald-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Daftar Menu</div>
                            <ul class="space-y-1.5 text-stone-700">
                                @foreach ($order->items as $item)
                                    <li class="flex justify-between gap-2">
                                        <span>{{ $item->menu?->name ?? 'Menu' }} &times; {{ $item->quantity }}</span>
                                        <span class="tabular-nums font-medium">Rp {{ number_format((float) $item->price_per_portion * $item->quantity, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="space-y-1.5 text-stone-700">
                            <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Pengiriman &amp; Total</div>
                            <div class="flex items-center gap-1.5">
                                <i class="bi {{ $order->delivery_method === 'pickup' ? 'bi-shop' : 'bi-truck' }} text-orange-600"></i>
                                <span class="font-medium">{{ ucfirst($order->delivery_method) }}</span>
                                @if ($order->delivery_method === 'delivery')
                                    <span class="text-xs text-stone-500">({{ number_format((float) $order->distance_km, 1) }} km)</span>
                                @endif
                            </div>
                            <div>
                                Ongkir:
                                @if ((float) $order->delivery_fee === 0.0)
                                    <span class="font-semibold text-emerald-700">Gratis</span>
                                @else
                                    <span class="tabular-nums font-medium">Rp {{ number_format((float) $order->delivery_fee, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <div class="text-base font-bold text-stone-900 pt-1">
                                Total: <span class="text-orange-700 tabular-nums">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span>
                            </div>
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

                    <div class="flex flex-col sm:flex-row sm:justify-end gap-2.5 pt-3 border-t border-stone-100">
                        @if (in_array($order->order_status, ['waiting_validation', 'processed', 'completed'], true))
                            <a href="{{ route('customer.orders.show', $order) }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-stone-300 bg-white text-stone-800 hover:border-orange-600 hover:text-orange-700 active:scale-95 transition-all duration-200">
                                <i class="bi bi-printer"></i>
                                <span>Detail &amp; Cetak Struk</span>
                            </a>
                        @endif

                        @if ($order->order_status === 'pending')
                            <a href="{{ route('customer.orders.pay', $order) }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200">
                                <i class="bi bi-check2-circle"></i>
                                <span>Halaman Pembayaran</span>
                            </a>
                        @endif

                        @if (in_array($order->order_status, ['pending', 'waiting_validation'], true))
                            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan {{ $order->order_code }}?')">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200">
                                    <i class="bi bi-x-circle"></i>
                                    <span>Batalkan</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white border border-stone-200/80 rounded-2xl p-10 text-center shadow-sm">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 mb-3">
                        <i class="bi bi-receipt text-3xl"></i>
                    </div>
                    <h2 class="text-base font-bold text-stone-900">Belum ada pesanan</h2>
                    <p class="mt-1 text-sm text-stone-500">Mulai pilih menu dari katalog untuk membuat pesanan katering.</p>
                </div>
            @endforelse

            <div>
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

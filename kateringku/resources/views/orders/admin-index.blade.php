<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Validasi &amp; Kelola Pesanan</h1>
            <p class="text-sm text-stone-600 mt-0.5">Verifikasi pembayaran customer dan perbarui status pengerjaan pesanan.</p>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen" x-data="cancelOrderModal()">
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Status -->
            <form method="GET" action="{{ route('admin.orders.index') }}" class="bg-white border border-stone-200/80 rounded-2xl p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center gap-3">
                <label for="status" class="text-xs font-semibold uppercase tracking-wide text-stone-600">Filter Status:</label>
                <select id="status" name="status" class="min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600">
                    <option value="">Semua Status</option>
                    @foreach ($allowedStatuses as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 sm:flex-none min-h-[44px] px-5 py-2 rounded-xl text-sm font-semibold bg-stone-900 text-white hover:bg-stone-800 active:scale-95 transition-all duration-200">Terapkan</button>
                    @if ($status)
                        <a href="{{ route('admin.orders.index') }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200">Reset</a>
                    @endif
                </div>
            </form>

            <!-- Daftar Pesanan -->
            <div class="space-y-4">
                @forelse ($orders as $order)
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stone-100 pb-3">
                            <div>
                                <span class="font-bold text-stone-900">{{ $order->order_code }}</span>
                                <span class="text-xs text-stone-500 block sm:inline sm:ml-2">Customer: {{ $order->user?->name }} ({{ $order->phone }})</span>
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

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-stone-700">
                            <div>
                                <div class="text-xs font-semibold uppercase text-stone-500 mb-1.5">Menu Dipesan</div>
                                <ul class="space-y-1">
                                    @foreach ($order->items as $item)
                                        <li>{{ $item->menu?->name ?? 'Menu' }} &times; {{ $item->quantity }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <div>
                                <div class="text-xs font-semibold uppercase text-stone-500 mb-1.5">Pengiriman</div>
                                <div>Acara: {{ $order->event_date?->format('d M Y') }}</div>
                                <div>Metode: {{ ucfirst($order->delivery_method) }} ({{ number_format((float) $order->distance_km, 1) }} km)</div>
                                <div class="text-xs text-stone-500 mt-0.5">{{ $order->delivery_address }}</div>
                            </div>

                            <div>
                                <div class="text-xs font-semibold uppercase text-stone-500 mb-1.5">Pembayaran</div>
                                <div>Metode: <span class="uppercase font-medium">{{ str_replace('_', ' ', $order->payment_method) }}</span></div>
                                <div>
                                    Ongkir:
                                    @if ((float) $order->delivery_fee === 0.0)
                                        <span class="font-semibold text-emerald-700">Gratis</span>
                                    @else
                                        <span class="tabular-nums">Rp {{ number_format((float) $order->delivery_fee, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                <div class="font-bold text-stone-900 mt-0.5">Total: <span class="tabular-nums text-orange-700">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</span></div>
                            </div>
                        </div>

                        @if ($order->order_status === 'cancelled' && filled($order->cancel_reason))
                            <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-3.5 text-sm">
                                <div class="font-semibold flex items-center gap-1.5">
                                    <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                                    <span>Alasan Pembatalan:</span>
                                </div>
                                <p class="mt-1 text-rose-700">{{ $order->cancel_reason }}</p>
                            </div>
                        @endif

                        <!-- Aksi Validasi 1 Tahap -->
                        @if (in_array($order->order_status, ['waiting_validation', 'processed'], true))
                            <div class="flex flex-col sm:flex-row sm:justify-end gap-2.5 pt-3 border-t border-stone-100">
                                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="order_status" value="completed">
                                    <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-xl text-xs font-semibold bg-emerald-700 hover:bg-emerald-800 active:scale-95 text-white shadow-sm transition-all duration-200">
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
                                    class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200"
                                >
                                    <i class="bi bi-x-circle"></i>
                                    <span>Batalkan</span>
                                </button>
                            </div>
                        @elseif ($order->order_status === 'pending')
                            <div class="flex flex-col sm:flex-row sm:justify-end gap-2.5 pt-3 border-t border-stone-100">
                                <button
                                    type="button"
                                    data-action="{{ route('admin.orders.update-status', $order) }}"
                                    data-code="{{ $order->order_code }}"
                                    data-customer="{{ $order->user?->name ?? '-' }}"
                                    @click="openCancelModal($el)"
                                    class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200"
                                >
                                    <i class="bi bi-x-circle"></i>
                                    <span>Batalkan</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-10 text-center text-stone-500 shadow-sm">
                        Tidak ada pesanan yang cocok dengan filter.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        </div>

        @include('orders._cancel-modal')
    </div>
</x-app-layout>

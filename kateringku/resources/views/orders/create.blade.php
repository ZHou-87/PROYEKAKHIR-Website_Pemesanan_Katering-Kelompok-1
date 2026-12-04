<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-orange-600">Checkout Pesanan</span>
                <h1 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Buat Pesanan Katering</h1>
                <p class="text-sm text-stone-600 mt-0.5">Pilih menu, atur jumlah porsi, dan lengkapi detail pengiriman acara Anda.</p>
            </div>
            <a href="{{ route('catalog.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 active:scale-[0.97] transition-all duration-200 self-start sm:self-auto">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 shadow-sm">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill text-red-600"></i>
                        <span>Periksa kembali isian pesanan Anda:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('customer.orders.store') }}"
                x-data="checkoutForm()"
                class="grid grid-cols-1 lg:grid-cols-12 gap-6"
            >
                @csrf

                <!-- Kolom Kiri: Item Menu, Pengiriman, & Pembayaran -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- 1. Item Pesanan (Alpine.js x-for + Dropdown Bebas) -->
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex items-start gap-3 pb-3 border-b border-stone-100">
                            <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 inline-flex items-center justify-center shrink-0">
                                <i class="bi bi-basket2 text-lg"></i>
                            </span>
                            <div>
                                <h2 class="font-serif-editorial text-lg font-bold text-stone-900">1. Menu yang Dipesan</h2>
                                <p class="text-xs text-stone-500 mt-0.5">Pilih menu dan atur jumlah porsi sesuai minimal order masing-masing.</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(item, index) in orderItems" :key="index">
                                <div class="rounded-2xl border border-stone-200/80 bg-[#FAF8F5]/80 p-3.5 sm:p-4 space-y-3 transition-all duration-200">
                                    <div class="flex items-start gap-2">
                                        <div class="flex-1">
                                            <select
                                                :name="'items[' + index + '][menu_id]'"
                                                x-model="item.menu_id"
                                                x-init="$nextTick(() => { $el.value = item.menu_id })"
                                                @change="handleMenuChange(index)"
                                                required
                                                class="w-full min-h-[44px] px-3.5 py-2 text-sm font-medium border border-stone-300 rounded-xl bg-white focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                                            >
                                                <option value="">-- Pilih Menu Makanan / Minuman --</option>
                                                <template x-for="menu in menus" :key="menu.id">
                                                    <option
                                                        :value="String(menu.id)"
                                                        :selected="String(menu.id) === String(item.menu_id)"
                                                        :disabled="isMenuSelectedElsewhere(menu.id, index)"
                                                        x-text="menu.name + ' (' + capitalize(menu.category) + ') — ' + formatRupiah(menu.price)"
                                                    ></option>
                                                </template>
                                            </select>

                                            <p
                                                class="text-xs text-stone-500 mt-1.5 flex items-center gap-1"
                                                x-show="getMenu(item.menu_id)"
                                                x-text="getMenu(item.menu_id) ? ('Min. order ' + getMenu(item.menu_id).min_order + ' porsi • ' + formatRupiah(getMenu(item.menu_id).price) + '/porsi') : ''"
                                            ></p>
                                        </div>

                                        <button
                                            type="button"
                                            x-show="orderItems.length > 1"
                                            @click="removeItem(index)"
                                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-red-200 bg-white text-red-600 hover:bg-red-50 active:scale-[0.97] transition-all duration-200"
                                            title="Hapus baris menu"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                        <div class="inline-flex items-center rounded-xl border border-stone-300 bg-white overflow-hidden shadow-xs">
                                            <button
                                                type="button"
                                                @click="decrementQty(index)"
                                                :disabled="item.quantity <= getMinOrder(item.menu_id)"
                                                class="min-h-[44px] min-w-[44px] flex items-center justify-center text-stone-700 hover:bg-stone-100 active:scale-[0.97] disabled:opacity-40 disabled:cursor-not-allowed font-bold text-base transition"
                                            >&minus;</button>

                                            <input
                                                type="number"
                                                :name="'items[' + index + '][quantity]'"
                                                x-model.number="item.quantity"
                                                :min="getMinOrder(item.menu_id)"
                                                required
                                                class="w-16 min-h-[44px] text-center text-sm font-bold border-x border-stone-200 tabular-nums focus:outline-none"
                                            >

                                            <button
                                                type="button"
                                                @click="incrementQty(index)"
                                                class="min-h-[44px] min-w-[44px] flex items-center justify-center text-stone-700 hover:bg-stone-100 active:scale-[0.97] font-bold text-base transition"
                                            >+</button>
                                        </div>

                                        <div class="text-right">
                                            <span class="block text-[11px] uppercase tracking-wider text-stone-500">Subtotal</span>
                                            <span class="font-serif-editorial text-base font-bold text-stone-900 tabular-nums" x-text="formatRupiah(getRowSubtotal(item))"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="pt-1">
                            <button
                                type="button"
                                x-show="orderItems.length < menus.length"
                                @click="addItem()"
                                class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-orange-300 bg-orange-50 text-orange-700 hover:bg-orange-100 active:scale-[0.97] transition-all duration-200"
                            >
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Menu Lain</span>
                            </button>
                        </div>

                        @if ($menus->isEmpty())
                            <div class="rounded-xl bg-stone-50 border border-stone-200 p-4 text-sm text-stone-600 text-center">
                                Belum ada menu aktif yang tersedia untuk dipesan.
                            </div>
                        @endif
                    </div>

                    <!-- 2. Detail Acara & Pengiriman -->
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-start gap-3 pb-3 border-b border-stone-100">
                            <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 inline-flex items-center justify-center shrink-0">
                                <i class="bi bi-truck text-lg"></i>
                            </span>
                            <div>
                                <h2 class="font-serif-editorial text-lg font-bold text-stone-900">2. Jadwal Acara &amp; Pengiriman</h2>
                                <p class="text-xs text-stone-500 mt-0.5">Pemesanan dilakukan minimal H-3 sebelum tanggal acara.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="event_date" class="block text-sm font-semibold text-stone-800 mb-1.5">Tanggal Acara <span class="text-red-600">*</span></label>
                                <input
                                    type="date"
                                    id="event_date"
                                    name="event_date"
                                    min="{{ now()->addDays(3)->format('Y-m-d') }}"
                                    value="{{ old('event_date', now()->addDays(3)->format('Y-m-d')) }}"
                                    required
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                                >
                                <p class="mt-1.5 text-xs font-medium text-amber-700 flex items-center gap-1">
                                    <i class="bi bi-info-circle"></i>
                                    <span>Catatan: Pemesanan katering wajib dilakukan minimal H-3 sebelum tanggal acara.</span>
                                </p>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-stone-800 mb-1.5">Nomor Telepon / WhatsApp <span class="text-red-600">*</span></label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="081234567890"
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                                >
                            </div>
                        </div>

                        <!-- Kartu Pilihan Visual Interaktif: Metode Pengiriman -->
                        <div>
                            <span class="block text-sm font-semibold text-stone-800 mb-2">Metode Pengiriman <span class="text-red-600">*</span></span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label
                                    class="cursor-pointer rounded-2xl border p-4 flex items-start justify-between gap-3 transition-all duration-200 min-h-[44px] active:scale-[0.99]"
                                    :class="deliveryMethod === 'delivery' ? 'border-orange-600 bg-orange-50/40 ring-2 ring-orange-600/15' : 'border-stone-200 hover:border-stone-300 bg-white'"
                                >
                                    <input type="radio" name="delivery_method" value="delivery" x-model="deliveryMethod" class="sr-only">
                                    <div class="flex items-start gap-3">
                                        <span class="w-9 h-9 rounded-xl inline-flex items-center justify-center shrink-0" :class="deliveryMethod === 'delivery' ? 'bg-orange-600 text-white' : 'bg-stone-100 text-stone-600'">
                                            <i class="bi bi-truck"></i>
                                        </span>
                                        <div>
                                            <div class="font-bold text-sm text-stone-900">Delivery (Kurir)</div>
                                            <div class="text-xs text-stone-500 mt-0.5">Gratis 1&ndash;2 km, 3 km Rp 7.000 (+Rp 2.000/km).</div>
                                        </div>
                                    </div>
                                    <i class="bi text-lg shrink-0" :class="deliveryMethod === 'delivery' ? 'bi-check-circle-fill text-orange-600' : 'bi-circle text-stone-300'"></i>
                                </label>

                                <label
                                    class="cursor-pointer rounded-2xl border p-4 flex items-start justify-between gap-3 transition-all duration-200 min-h-[44px] active:scale-[0.99]"
                                    :class="deliveryMethod === 'pickup' ? 'border-orange-600 bg-orange-50/40 ring-2 ring-orange-600/15' : 'border-stone-200 hover:border-stone-300 bg-white'"
                                >
                                    <input type="radio" name="delivery_method" value="pickup" x-model="deliveryMethod" class="sr-only">
                                    <div class="flex items-start gap-3">
                                        <span class="w-9 h-9 rounded-xl inline-flex items-center justify-center shrink-0" :class="deliveryMethod === 'pickup' ? 'bg-orange-600 text-white' : 'bg-stone-100 text-stone-600'">
                                            <i class="bi bi-shop"></i>
                                        </span>
                                        <div>
                                            <div class="font-bold text-sm text-stone-900">Ambil di Tempat</div>
                                            <div class="text-xs text-stone-500 mt-0.5">Ambil langsung di dapur KateringKu (Gratis).</div>
                                        </div>
                                    </div>
                                    <i class="bi text-lg shrink-0" :class="deliveryMethod === 'pickup' ? 'bi-check-circle-fill text-orange-600' : 'bi-circle text-stone-300'"></i>
                                </label>
                            </div>
                        </div>

                        <div x-show="deliveryMethod === 'delivery'" x-transition class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="distance_km" class="block text-sm font-semibold text-stone-800">Jarak Pengiriman (km, Maks. 40 km)</label>
                                    <span
                                        x-show="deliveryMethod === 'delivery' && Number(distanceKm) > 0 && Number(distanceKm) <= 2"
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200"
                                    >
                                        <i class="bi bi-patch-check-fill"></i> Gratis Ongkir
                                    </span>
                                </div>
                                <input
                                    type="number"
                                    id="distance_km"
                                    name="distance_km"
                                    step="0.1"
                                    :min="deliveryMethod === 'delivery' ? 0.1 : 0"
                                    max="40"
                                    x-model.number="distanceKm"
                                    :required="deliveryMethod === 'delivery'"
                                    :disabled="deliveryMethod !== 'delivery'"
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl tabular-nums focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                                >
                                <p class="mt-1 text-xs text-stone-500">Jarak 1&ndash;2 km gratis ongkir. Jarak &gt; 2 km: Rp 7.000 (3 km) + Rp 2.000 per km berikutnya (maks 40 km).</p>
                            </div>

                            <div>
                                <label for="delivery_address" class="block text-sm font-semibold text-stone-800 mb-1.5">Alamat Lengkap Pengiriman <span class="text-red-600">*</span></label>
                                <textarea
                                    id="delivery_address"
                                    name="delivery_address"
                                    rows="2"
                                    :required="deliveryMethod === 'delivery'"
                                    placeholder="Masukkan alamat lengkap tujuan pengiriman..."
                                    class="w-full px-3.5 py-2.5 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                                >{{ old('delivery_address') }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-semibold text-stone-800 mb-1.5">Catatan Tambahan (Opsional)</label>
                            <input
                                type="text"
                                id="notes"
                                name="notes"
                                value="{{ old('notes') }}"
                                placeholder="Contoh: Sambal dipisah, antar jam 10.00 WIB"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                            >
                        </div>
                    </div>

                    <!-- 3. Kartu Pilihan Visual Interaktif: Metode Pembayaran Digital -->
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex items-start gap-3 pb-3 border-b border-stone-100">
                            <span class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 inline-flex items-center justify-center shrink-0">
                                <i class="bi bi-wallet2 text-lg"></i>
                            </span>
                            <div>
                                <h2 class="font-serif-editorial text-lg font-bold text-stone-900">3. Metode Pembayaran Digital</h2>
                                <p class="text-xs text-stone-500 mt-0.5">Pilih metode pembayaran digital yang paling nyaman untuk Anda.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <template x-for="method in paymentOptions" :key="method.value">
                                <label
                                    class="cursor-pointer rounded-2xl border p-4 flex items-center justify-between gap-3 transition-all duration-200 min-h-[44px] active:scale-[0.99]"
                                    :class="paymentMethod === method.value ? 'border-orange-600 bg-orange-50/40 ring-2 ring-orange-600/15' : 'border-stone-200 hover:border-stone-300 bg-white'"
                                >
                                    <input type="radio" name="payment_method" :value="method.value" x-model="paymentMethod" class="sr-only">
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl inline-flex items-center justify-center shrink-0" :class="paymentMethod === method.value ? 'bg-orange-600 text-white' : 'bg-stone-100 text-stone-600'">
                                            <i class="bi" :class="method.icon"></i>
                                        </span>
                                        <div>
                                            <div class="font-bold text-sm text-stone-900" x-text="method.label"></div>
                                            <div class="text-xs text-stone-500" x-text="method.desc"></div>
                                        </div>
                                    </div>
                                    <i class="bi text-lg shrink-0" :class="paymentMethod === method.value ? 'bi-check-circle-fill text-orange-600' : 'bi-circle text-stone-300'"></i>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Kartu Struk Ringkasan Biaya (Sticky) -->
                <div class="lg:col-span-4">
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm lg:sticky lg:top-24 space-y-4">
                        <div class="flex items-center justify-between border-b border-stone-200/80 pb-3">
                            <h2 class="font-serif-editorial text-lg font-bold text-stone-900">Ringkasan Pesanan</h2>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F5] border border-stone-200 text-stone-700">
                                <i class="bi bi-receipt text-orange-600"></i> Struk Awal
                            </span>
                        </div>

                        <ul class="space-y-2.5 text-sm text-stone-700 border-b border-dashed border-stone-300 pb-4">
                            <template x-for="(item, idx) in selectedSummaryItems()" :key="idx">
                                <li class="flex items-center justify-between gap-2">
                                    <span x-text="item.name + ' (' + item.quantity + 'x)'"></span>
                                    <span class="tabular-nums font-semibold text-stone-900 shrink-0" x-text="formatRupiah(item.subtotal)"></span>
                                </li>
                            </template>
                            <li x-show="selectedSummaryItems().length === 0" class="text-stone-400">
                                Belum ada menu dipilih.
                            </li>
                        </ul>

                        <div class="space-y-2.5 text-sm">
                            <div class="flex items-center justify-between text-stone-600">
                                <span>Subtotal Menu</span>
                                <span class="font-semibold text-stone-900 tabular-nums" x-text="formatRupiah(subtotalItems())"></span>
                            </div>

                            <div class="flex items-center justify-between text-stone-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="bi text-orange-600" :class="deliveryMethod === 'pickup' ? 'bi-shop' : 'bi-truck'"></i>
                                    <span x-text="deliveryMethod === 'pickup' ? 'Ambil di Tempat' : 'Ongkos Kirim'"></span>
                                </span>
                                <span
                                    class="font-semibold tabular-nums"
                                    :class="deliveryFee() === 0 ? 'text-emerald-700' : 'text-stone-900'"
                                    x-text="deliveryFee() === 0 ? 'Gratis' : formatRupiah(deliveryFee())"
                                ></span>
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-stone-200 text-base font-bold text-stone-900">
                                <span>Total Bayar</span>
                                <span class="font-serif-editorial text-2xl text-orange-700 tabular-nums" x-text="formatRupiah(grandTotal())"></span>
                            </div>
                        </div>

                        <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-[0.97] text-white shadow-sm shadow-orange-600/20 transition-all duration-200">
                            <i class="bi bi-bag-check"></i>
                            <span>Buat Pesanan &amp; Lanjut Bayar</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <div
            id="checkout-bootstrap"
            class="hidden"
            data-menus="{{ json_encode($menus) }}"
            data-old-items="{{ json_encode(old('items')) }}"
            data-selected-menu-id="{{ json_encode($selectedMenuId) }}"
            data-delivery-method="{{ old('delivery_method', 'delivery') }}"
            data-distance-km="{{ (float) old('distance_km', 2) }}"
            data-payment-method="{{ old('payment_method', 'qris') }}"
        ></div>
        <script>
            function checkoutForm() {
                const bootstrap = document.getElementById('checkout-bootstrap');
                const MENUS = JSON.parse(bootstrap?.dataset.menus || '[]');
                const OLD_ITEMS = JSON.parse(bootstrap?.dataset.oldItems || 'null');
                const SELECTED_MENU_ID = JSON.parse(bootstrap?.dataset.selectedMenuId || 'null');
                const INITIAL_DELIVERY_METHOD = bootstrap?.dataset.deliveryMethod || 'delivery';
                const INITIAL_DISTANCE_KM = Number(bootstrap?.dataset.distanceKm || 2);
                const INITIAL_PAYMENT_METHOD = bootstrap?.dataset.paymentMethod || 'qris';

                let initialItems = [];
                if (Array.isArray(OLD_ITEMS) && OLD_ITEMS.length > 0) {
                    initialItems = OLD_ITEMS.map((item) => ({
                        menu_id: item.menu_id ? String(item.menu_id) : '',
                        quantity: Math.max(1, Number(item.quantity || 1)),
                    }));
                } else if (SELECTED_MENU_ID) {
                    const selected = MENUS.find((m) => Number(m.id) === Number(SELECTED_MENU_ID));
                    initialItems = selected
                        ? [{ menu_id: String(selected.id), quantity: Number(selected.min_order || 1) }]
                        : [{ menu_id: '', quantity: 1 }];
                } else {
                    initialItems = [{ menu_id: '', quantity: 1 }];
                }

                return {
                    menus: MENUS,
                    orderItems: initialItems,
                    deliveryMethod: INITIAL_DELIVERY_METHOD,
                    distanceKm: INITIAL_DISTANCE_KM,
                    paymentMethod: INITIAL_PAYMENT_METHOD,
                    paymentOptions: [
                        { value: 'qris', label: 'QRIS', desc: 'Scan cepat semua e-wallet & m-banking', icon: 'bi-qr-code-scan' },
                        { value: 'transfer_bca', label: 'Transfer Bank BCA', desc: 'Rekening BCA a.n. KateringKu Indonesia', icon: 'bi-bank' },
                        { value: 'transfer_mandiri', label: 'Transfer Bank Mandiri', desc: 'Rekening Mandiri a.n. KateringKu Indonesia', icon: 'bi-bank' },
                        { value: 'transfer_bri', label: 'Transfer Bank BRI', desc: 'Rekening BRI a.n. KateringKu Indonesia', icon: 'bi-bank' },
                    ],

                    capitalize(text) {
                        if (!text) return '';
                        return text.charAt(0).toUpperCase() + text.slice(1);
                    },

                    formatRupiah(angka) {
                        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
                    },

                    getMenu(menuId) {
                        if (!menuId) return null;
                        return this.menus.find((m) => Number(m.id) === Number(menuId)) || null;
                    },

                    getMinOrder(menuId) {
                        const menu = this.getMenu(menuId);
                        return menu ? Number(menu.min_order || 1) : 1;
                    },

                    isMenuSelectedElsewhere(menuId, currentIndex) {
                        return this.orderItems.some(
                            (row, idx) => idx !== currentIndex && String(row.menu_id) === String(menuId)
                        );
                    },

                    handleMenuChange(index) {
                        const menu = this.getMenu(this.orderItems[index].menu_id);
                        this.orderItems[index].quantity = menu ? Number(menu.min_order || 1) : 1;
                    },

                    incrementQty(index) {
                        const current = Number(this.orderItems[index].quantity || 0);
                        this.orderItems[index].quantity = current + 1;
                    },

                    decrementQty(index) {
                        const minOrder = this.getMinOrder(this.orderItems[index].menu_id);
                        const current = Number(this.orderItems[index].quantity || minOrder);
                        if (current > minOrder) {
                            this.orderItems[index].quantity = current - 1;
                        }
                    },

                    addItem() {
                        if (this.orderItems.length >= this.menus.length) return;
                        this.orderItems.push({ menu_id: '', quantity: 1 });
                    },

                    removeItem(index) {
                        if (this.orderItems.length <= 1) return;
                        this.orderItems.splice(index, 1);
                    },

                    getRowSubtotal(item) {
                        const menu = this.getMenu(item.menu_id);
                        if (!menu) return 0;
                        return Number(menu.price) * Math.max(0, Number(item.quantity || 0));
                    },

                    selectedSummaryItems() {
                        return this.orderItems
                            .map((item) => {
                                const menu = this.getMenu(item.menu_id);
                                if (!menu) return null;
                                const qty = Math.max(0, Number(item.quantity || 0));
                                return {
                                    name: menu.name,
                                    quantity: qty,
                                    subtotal: Number(menu.price) * qty,
                                };
                            })
                            .filter(Boolean);
                    },

                    subtotalItems() {
                        return this.orderItems.reduce((sum, item) => sum + this.getRowSubtotal(item), 0);
                    },

                    deliveryFee() {
                        if (this.deliveryMethod === 'pickup') return 0;
                        const km = Number(this.distanceKm || 0);
                        if (km <= 0 || km <= 2) return 0;
                        const billedKm = Math.ceil(Math.min(km, 40));
                        return 7000 + ((billedKm - 3) * 2000);
                    },

                    grandTotal() {
                        return this.subtotalItems() + this.deliveryFee();
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>

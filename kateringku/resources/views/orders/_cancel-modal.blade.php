<!-- Modal Konfirmasi Pembatalan Pesanan oleh Admin/Owner -->
<div
    x-show="isOpen"
    x-transition.opacity
    style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-xs p-4"
    @keydown.escape.window="closeModal()"
    role="dialog"
    aria-modal="true"
>
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="closeModal()"
        class="w-full max-w-lg bg-white border border-stone-200 rounded-2xl shadow-xl overflow-hidden"
    >
        <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between gap-3 bg-rose-50/70">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 inline-flex items-center justify-center shrink-0">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </span>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-stone-900">Batalkan Pesanan</h3>
                    <p class="text-xs text-stone-600">
                        <span class="font-semibold" x-text="orderCode"></span> &bull; <span x-text="customerName"></span>
                    </p>
                </div>
            </div>
            <button type="button" @click="closeModal()" class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center rounded-xl text-stone-500 hover:bg-stone-200/60 hover:text-stone-800 transition">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" :action="actionUrl" class="p-5 space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="order_status" value="cancelled">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Pilihan Alasan Cepat</p>
                <div class="flex flex-col gap-2">
                    <template x-for="preset in presets" :key="preset">
                        <button
                            type="button"
                            @click="reason = preset"
                            class="w-full text-left px-3.5 py-2.5 min-h-[44px] rounded-xl text-xs font-medium border transition-all duration-150"
                            :class="reason === preset ? 'border-rose-500 bg-rose-50 text-rose-800' : 'border-stone-200 bg-stone-50 text-stone-700 hover:bg-stone-100'"
                            x-text="preset"
                        ></button>
                    </template>
                </div>
            </div>

            <div>
                <label for="cancel_reason_input" class="block text-sm font-semibold text-stone-800 mb-1.5">
                    Alasan Pembatalan <span class="text-rose-600">*</span>
                </label>
                <textarea
                    id="cancel_reason_input"
                    name="cancel_reason"
                    x-model="reason"
                    rows="3"
                    required
                    minlength="5"
                    maxlength="500"
                    placeholder="Tuliskan alasan pembatalan untuk customer..."
                    class="w-full px-3.5 py-2.5 text-sm border border-stone-300 rounded-xl focus:ring-rose-600 focus:border-rose-600"
                ></textarea>
                <p class="mt-1 text-xs text-stone-500">Minimal 5 karakter, maksimal 500 karakter.</p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-2 border-t border-stone-100">
                <button
                    type="button"
                    @click="closeModal()"
                    class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200"
                >
                    <span>Tutup</span>
                </button>
                <button
                    type="submit"
                    class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-5 py-2 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 active:scale-95 text-white shadow-sm transition-all duration-200"
                >
                    <i class="bi bi-x-circle"></i>
                    <span>Konfirmasi Batalkan Pesanan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        function cancelOrderModal() {
            return {
                isOpen: false,
                actionUrl: '',
                orderCode: '',
                customerName: '',
                reason: '',
                presets: [
                    'Dana pembayaran tidak ditemukan / tidak valid',
                    'Kuota produksi dapur penuh pada tanggal acara',
                    'Alamat pengiriman di luar jangkauan',
                ],
                openCancelModal(el) {
                    this.actionUrl = el.dataset.action || '';
                    this.orderCode = el.dataset.code || '';
                    this.customerName = el.dataset.customer || '-';
                    this.reason = '';
                    this.isOpen = true;
                },
                closeModal() {
                    this.isOpen = false;
                },
            };
        }
    </script>
@endpush

<x-guest-layout>
    <div class="mb-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-envelope-check text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Verifikasi Email</h1>
                <p class="text-xs text-stone-500">Konfirmasi alamat email untuk mengaktifkan akun Anda.</p>
            </div>
        </div>
    </div>

    <div class="mb-4 text-sm text-stone-600 leading-relaxed">
        Terima kasih telah mendaftar. Silakan verifikasi alamat email Anda melalui tautan yang dikirimkan ke email Anda.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-sm font-medium text-emerald-700">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                <i class="bi bi-envelope"></i>
                <span>Kirim Ulang Verifikasi</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700 hover:bg-stone-50 transition-all duration-200 active:scale-95">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</x-guest-layout>

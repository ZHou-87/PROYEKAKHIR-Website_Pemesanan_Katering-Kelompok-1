<x-guest-layout>
    <div class="mb-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-key text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Lupa Password</h1>
                <p class="text-xs text-stone-500">Verifikasi email terdaftar untuk langsung mengatur ulang password.</p>
            </div>
        </div>
    </div>

    <div class="mb-4 rounded-xl bg-[#FAF8F5] border border-stone-200/80 px-4 py-3 text-xs text-stone-600 leading-relaxed">
        Masukkan alamat email akun Anda yang terdaftar. Sistem akan membuat token reset resmi dan mengarahkan Anda langsung ke halaman pembuatan password baru.
    </div>

    <!-- Session Status -->
    @if (session('status') && ! session('success'))
        <x-auth-session-status class="mb-4 text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2.5 text-sm" :status="session('status')" />
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-stone-700">Email Terdaftar</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="nama@email.com"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <button type="submit" class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
            <i class="bi bi-key"></i>
            <span>Lanjutkan Reset Password</span>
        </button>

        <p class="pt-3 text-center text-xs text-stone-600 border-t border-stone-200/80">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="inline-flex items-center py-1 font-semibold text-orange-600 hover:text-orange-700 hover:underline">
                Kembali ke Login
            </a>
        </p>
    </form>
</x-guest-layout>

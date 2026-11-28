<x-guest-layout>
    <div class="mb-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-shield-lock text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Konfirmasi Password</h1>
                <p class="text-xs text-stone-500">Area aman. Masukkan password Anda sebelum melanjutkan.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-semibold text-stone-700">Password</label>
            <div class="relative mt-1.5">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password Anda"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                <button type="button"
                        @click="showPassword = ! showPassword"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'">
                    <i class="bi text-base" :class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <button type="submit" class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
            <i class="bi bi-check-lg"></i>
            <span>Konfirmasi</span>
        </button>
    </form>
</x-guest-layout>

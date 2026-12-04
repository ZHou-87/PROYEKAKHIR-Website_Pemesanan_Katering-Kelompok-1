<section>
    <header class="flex items-start gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
            <i class="bi bi-key text-lg"></i>
        </span>
        <div>
            <h2 class="text-lg font-bold text-stone-900">
                Ubah Password
            </h2>
            <p class="mt-0.5 text-sm text-stone-600">
                Pastikan akun Anda menggunakan password yang kuat dan tidak dibagikan ke pihak lain.
            </p>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div x-data="{ showCurrent: false }">
            <label for="update_password_current_password" class="block text-sm font-semibold text-stone-700">Password Saat Ini</label>
            <div class="relative mt-1.5">
                <input id="update_password_current_password"
                       name="current_password"
                       :type="showCurrent ? 'text' : 'password'"
                       required
                       autocomplete="current-password"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 bg-stone-50/50 focus:bg-white pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all" />
                <button type="button"
                        @click="showCurrent = ! showCurrent"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showCurrent ? 'Sembunyikan password saat ini' : 'Lihat password saat ini'">
                    <i class="bi text-base" :class="showCurrent ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div x-data="{ showNew: false }">
            <label for="update_password_password" class="block text-sm font-semibold text-stone-700">Password Baru</label>
            <div class="relative mt-1.5">
                <input id="update_password_password"
                       name="password"
                       :type="showNew ? 'text' : 'password'"
                       required
                       autocomplete="new-password"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                <button type="button"
                        @click="showNew = ! showNew"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showNew ? 'Sembunyikan password baru' : 'Lihat password baru'">
                    <i class="bi text-base" :class="showNew ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div x-data="{ showConfirm: false }">
            <label for="update_password_password_confirmation" class="block text-sm font-semibold text-stone-700">Konfirmasi Password Baru</label>
            <div class="relative mt-1.5">
                <input id="update_password_password_confirmation"
                       name="password_confirmation"
                       :type="showConfirm ? 'text' : 'password'"
                       required
                       autocomplete="new-password"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                <button type="button"
                        @click="showConfirm = ! showConfirm"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'">
                    <i class="bi text-base" :class="showConfirm ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
                <i class="bi bi-key"></i>
                <span>Perbarui Password</span>
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700">
                    <i class="bi bi-check-circle"></i>
                    <span>Password diperbarui.</span>
                </p>
            @endif
        </div>
    </form>
</section>

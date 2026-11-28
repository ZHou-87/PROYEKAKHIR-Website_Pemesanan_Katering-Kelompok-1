<x-guest-layout>
    <div class="mb-5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-key text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Atur Ulang Password</h1>
                <p class="text-xs text-stone-500">Buat password baru yang aman untuk akun Anda.</p>
            </div>
        </div>
    </div>

    @if (session('status') && ! session('success'))
        <x-auth-session-status class="mb-4 text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2.5 text-sm" :status="session('status')" />
    @endif

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-stone-700">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   required
                   @if (! $request->email) autofocus @endif
                   autocomplete="username"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-semibold text-stone-700">Password Baru</label>
            <div class="relative mt-1.5">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       @if ($request->email) autofocus @endif
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                <button type="button"
                        @click="showPassword = ! showPassword"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showPassword ? 'Sembunyikan password baru' : 'Lihat password baru'">
                    <i class="bi text-base" :class="showPassword ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password -->
        <div x-data="{ showPasswordConfirm: false }">
            <label for="password_confirmation" class="block text-sm font-semibold text-stone-700">Konfirmasi Password Baru</label>
            <div class="relative mt-1.5">
                <input id="password_confirmation"
                       :type="showPasswordConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Ulangi password baru"
                       class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-12 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                <button type="button"
                        @click="showPasswordConfirm = ! showPasswordConfirm"
                        class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                        :aria-label="showPasswordConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'">
                    <i class="bi text-base" :class="showPasswordConfirm ? 'bi-eye-slash' : 'bi-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button type="submit" class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
            <i class="bi bi-key"></i>
            <span>Simpan Password Baru</span>
        </button>
    </form>
</x-guest-layout>

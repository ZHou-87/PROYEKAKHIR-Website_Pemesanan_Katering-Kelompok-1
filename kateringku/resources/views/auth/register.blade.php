<x-guest-layout>
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-person-plus text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Daftar Akun Baru</h1>
                <p class="text-xs text-stone-500">Buat akun customer untuk mulai memesan paket katering.</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-stone-700">Nama Lengkap</label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name"
                   placeholder="Masukkan nama lengkap"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-stone-700">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-semibold text-stone-700">Password</label>
            <div class="relative mt-1.5">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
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

        <!-- Confirm Password -->
        <div x-data="{ showPasswordConfirm: false }">
            <label for="password_confirmation" class="block text-sm font-semibold text-stone-700">Konfirmasi Password</label>
            <div class="relative mt-1.5">
                <input id="password_confirmation"
                       :type="showPasswordConfirm ? 'text' : 'password'"
                       name="password_confirmation"
                       required
                       autocomplete="new-password"
                       placeholder="Ulangi password"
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
            <i class="bi bi-person-plus"></i>
            <span>Daftar Sekarang</span>
        </button>

        <p class="pt-3 text-center text-xs text-stone-600 border-t border-stone-200/80">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="inline-flex items-center py-1 font-semibold text-orange-600 hover:text-orange-700 hover:underline">
                Masuk di sini
            </a>
        </p>
    </form>
</x-guest-layout>

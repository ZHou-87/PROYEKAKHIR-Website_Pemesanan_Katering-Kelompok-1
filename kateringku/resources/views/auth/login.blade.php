<x-guest-layout>
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80">
                <i class="bi bi-box-arrow-in-right text-lg"></i>
            </span>
            <div>
                <h1 class="text-lg font-bold text-stone-900">Masuk ke KateringKu</h1>
                <p class="text-xs text-stone-500">Gunakan akun Anda untuk memesan atau mengelola katering.</p>
            </div>
        </div>
    </div>

    <!-- Session Status -->
    @if (session('status') && ! session('success'))
        <x-auth-session-status class="mb-4 text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2.5 text-sm" :status="session('status')" />
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-stone-700">Email</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@email.com"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between gap-2">
                <label for="password" class="block text-sm font-semibold text-stone-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="inline-flex items-center py-1 text-xs font-semibold text-orange-600 hover:text-orange-700 hover:underline">
                        Lupa password?
                    </a>
                @endif
            </div>
            <div class="relative mt-1.5">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password"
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

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="min-h-[44px] inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-stone-300 text-orange-600 shadow-sm focus:ring-orange-600">
                <span class="ms-2.5 text-sm text-stone-600">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="min-h-[44px] w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Masuk</span>
        </button>

        @if (Route::has('register'))
            <p class="pt-3 text-center text-xs text-stone-600 border-t border-stone-200/80">
                Belum punya akun?
                <a href="{{ route('register') }}" class="inline-flex items-center py-1 font-semibold text-orange-600 hover:text-orange-700 hover:underline">
                    Daftar sebagai Customer
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>

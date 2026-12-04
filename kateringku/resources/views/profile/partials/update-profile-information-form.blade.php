@php
    $roleLabel = $user->getRoleNames()->map(fn (string $role) => ucfirst($role))->implode(', ');
@endphp

<section>
    <header class="flex items-start gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
            <i class="bi bi-person-badge text-lg"></i>
        </span>
        <div>
            <h2 class="text-lg font-bold text-stone-900">
                Informasi Profil
            </h2>
            <p class="mt-0.5 text-sm text-stone-600">
                Anda hanya dapat memperbarui nama lengkap. Email dan role bersifat read-only.
            </p>
        </div>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-sm font-semibold text-stone-700">Nama Lengkap</label>
            <input id="name"
                   name="name"
                   type="text"
                   value="{{ old('name', $user->name) }}"
                   required
                   autofocus
                   autocomplete="name"
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 bg-stone-50/50 focus:bg-white text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="flex items-center gap-1.5 text-sm font-semibold text-stone-700">
                <i class="bi bi-lock text-stone-400"></i>
                <span>Email (Read-Only)</span>
            </label>
            <input id="email"
                   type="email"
                   value="{{ $user->email }}"
                   readonly
                   disabled
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-200 bg-stone-100 text-sm text-stone-600 shadow-sm cursor-not-allowed" />
            <p class="mt-1 text-xs text-stone-500">Email tidak dapat diubah untuk menjaga konsistensi autentikasi.</p>
        </div>

        <div>
            <label for="role" class="flex items-center gap-1.5 text-sm font-semibold text-stone-700">
                <i class="bi bi-lock text-stone-400"></i>
                <span>Role Akun (Read-Only)</span>
            </label>
            <input id="role"
                   type="text"
                   value="{{ $roleLabel !== '' ? $roleLabel : 'Customer' }}"
                   readonly
                   disabled
                   class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-200 bg-stone-100 text-sm text-stone-600 shadow-sm cursor-not-allowed" />
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
            <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
                <i class="bi bi-check-lg"></i>
                <span>Simpan Nama</span>
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2500)"
                   class="inline-flex items-center gap-1 text-sm font-semibold text-emerald-700">
                    <i class="bi bi-check-circle"></i>
                    <span>Tersimpan.</span>
                </p>
            @endif
        </div>
    </form>
</section>

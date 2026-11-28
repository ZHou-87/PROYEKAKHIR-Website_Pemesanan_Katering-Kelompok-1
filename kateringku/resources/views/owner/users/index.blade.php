<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
                    <i class="bi bi-person-gear text-xl"></i>
                </span>
                <div>
                    <h1 class="font-bold text-xl text-stone-900 leading-tight">
                        Manajemen User
                    </h1>
                    <p class="text-xs text-stone-500">Tambah akun baru, atur role pengguna, atau hapus akun secara aman.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200 tabular-nums">
                <i class="bi bi-people"></i>
                <span>{{ $users->total() }} Pengguna</span>
            </span>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Tambah Akun Baru -->
            <div class="bg-white border border-stone-200/80 rounded-2xl shadow-sm p-5 sm:p-6">
                <div class="flex items-center gap-3 mb-5">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
                        <i class="bi bi-person-plus"></i>
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-stone-900">Tambah Akun Baru</h2>
                        <p class="text-xs text-stone-500">Buat akun baru untuk admin, customer, atau owner tambahan.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('owner.users.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-start">
                    @csrf

                    <div>
                        <label for="new_name" class="block text-xs font-semibold text-stone-700">Nama Lengkap</label>
                        <input id="new_name"
                               name="name"
                               type="text"
                               value="{{ old('name') }}"
                               required
                               placeholder="Nama user"
                               class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <label for="new_email" class="block text-xs font-semibold text-stone-700">Email</label>
                        <input id="new_email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="user@kateringku.com"
                               class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <label for="new_role" class="block text-xs font-semibold text-stone-700">Role</label>
                        <select id="new_role"
                                name="role"
                                required
                                class="mt-1.5 min-h-[44px] block w-full rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors">
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption }}" @selected(old('role', 'admin') === $roleOption)>
                                    {{ ucfirst($roleOption) }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1" />
                    </div>

                    <div x-data="{ showPwd: false }">
                        <label for="new_password" class="block text-xs font-semibold text-stone-700">Password</label>
                        <div class="relative mt-1.5">
                            <input id="new_password"
                                   name="password"
                                   :type="showPwd ? 'text' : 'password'"
                                   required
                                   placeholder="Minimal 8 karakter"
                                   class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-11 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                            <button type="button"
                                    @click="showPwd = ! showPwd"
                                    class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                                    :aria-label="showPwd ? 'Sembunyikan password' : 'Lihat password'">
                                <i class="bi text-base" :class="showPwd ? 'bi-eye-slash' : 'bi-eye'"></i>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div x-data="{ showConfirm: false }">
                        <label for="new_password_confirmation" class="block text-xs font-semibold text-stone-700">Konfirmasi Password</label>
                        <div class="relative mt-1.5">
                            <input id="new_password_confirmation"
                                   name="password_confirmation"
                                   :type="showConfirm ? 'text' : 'password'"
                                   required
                                   placeholder="Ulangi password"
                                   class="min-h-[44px] block w-full rounded-xl border-stone-300 pe-11 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                            <button type="button"
                                    @click="showConfirm = ! showConfirm"
                                    class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-stone-500 hover:text-stone-800 focus:outline-none"
                                    :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password'">
                                <i class="bi text-base" :class="showConfirm ? 'bi-eye-slash' : 'bi-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="md:col-span-2 lg:col-span-5 flex justify-end pt-1">
                        <button type="submit" class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:ring-offset-2 transition-all duration-200 active:scale-95">
                            <i class="bi bi-person-plus"></i>
                            <span>Tambah User</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Filter & Daftar User -->
            <div class="bg-white border border-stone-200/80 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-stone-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-stone-900">Daftar Pengguna</h2>
                        <p class="text-xs text-stone-500">Anda tidak dapat mengubah role atau menghapus akun Anda sendiri.</p>
                    </div>

                    <form method="GET" action="{{ route('owner.users.index') }}" class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5 w-full lg:w-auto">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau email..."
                               class="w-full sm:w-56 min-h-[44px] rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />

                        <select name="role"
                                aria-label="Filter berdasarkan role"
                                class="w-full sm:w-40 min-h-[44px] rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors">
                            <option value="">Semua Role</option>
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption }}" @selected($roleFilter === $roleOption)>
                                    {{ ucfirst($roleOption) }}
                                </option>
                            @endforeach
                        </select>

                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 sm:flex-initial min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white text-sm font-semibold rounded-xl transition-all duration-200 active:scale-95">
                                <i class="bi bi-search"></i>
                                <span>Filter</span>
                            </button>

                            @if ($search !== '' || $roleFilter !== '')
                                <a href="{{ route('owner.users.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1 px-3.5 py-2 border border-stone-300 text-stone-700 hover:bg-stone-50 text-sm font-semibold rounded-xl transition-all duration-200 active:scale-95">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    <span>Reset</span>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Tampilan Kartu Mobile (HP Android 360px-430px) -->
                <div class="md:hidden divide-y divide-stone-200/80">
                    @forelse ($users as $targetUser)
                        @php
                            $currentRole = $targetUser->roles->first()?->name ?? '-';
                            $badgeClass = match ($currentRole) {
                                'owner' => 'bg-orange-50 text-orange-700 border-orange-200',
                                'admin' => 'bg-amber-50 text-amber-800 border-amber-200',
                                default => 'bg-stone-100 text-stone-700 border-stone-200',
                            };
                        @endphp
                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-stone-900 break-words">{{ $targetUser->name }}</span>
                                        @if (auth()->id() === $targetUser->id)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Akun Anda
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-0.5 text-xs text-stone-500 break-all">{{ $targetUser->email }}</div>
                                </div>

                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold border shrink-0 {{ $badgeClass }}">
                                    <i class="bi bi-shield-check"></i>
                                    <span>{{ ucfirst($currentRole) }}</span>
                                </span>
                            </div>

                            <div class="flex items-center gap-1.5 text-xs text-stone-500 tabular-nums">
                                <i class="bi bi-calendar3"></i>
                                <span>Terdaftar {{ $targetUser->created_at?->format('d M Y') }}</span>
                            </div>

                            @if (auth()->user()->can('update', $targetUser) || auth()->user()->can('delete', $targetUser))
                                <div class="pt-2 border-t border-stone-100 space-y-2">
                                    @can('update', $targetUser)
                                        <form method="POST" action="{{ route('owner.users.update-role', $targetUser) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('patch')
                                            <select name="role" aria-label="Pilih role untuk {{ $targetUser->name }}" class="flex-1 min-h-[44px] rounded-xl border-stone-300 text-xs font-medium text-stone-800 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                                                @foreach ($roles as $roleOption)
                                                    <option value="{{ $roleOption }}" @selected($currentRole === $roleOption)>
                                                        {{ ucfirst($roleOption) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95 shrink-0">
                                                <i class="bi bi-shield-check"></i>
                                                <span>Ubah Role</span>
                                            </button>
                                        </form>
                                    @endcan

                                    @can('delete', $targetUser)
                                        <form method="POST" action="{{ route('owner.users.destroy', $targetUser) }}" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                                                <i class="bi bi-trash"></i>
                                                <span>Hapus Akun</span>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            @else
                                <div class="pt-2 border-t border-stone-100">
                                    <span class="inline-flex items-center gap-1.5 text-xs text-stone-500">
                                        <i class="bi bi-shield-lock"></i>
                                        <span>Akun sendiri dilindungi dari perubahan role &amp; penghapusan.</span>
                                    </span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-stone-100 text-stone-400 mb-2">
                                <i class="bi bi-people text-xl"></i>
                            </div>
                            <p>Tidak ada data pengguna yang sesuai.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tabel Desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-[#FAF8F5] text-stone-600">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Pengguna</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Role Saat Ini</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Terdaftar</th>
                                <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80 bg-white">
                            @forelse ($users as $targetUser)
                                @php
                                    $currentRole = $targetUser->roles->first()?->name ?? '-';
                                    $badgeClass = match ($currentRole) {
                                        'owner' => 'bg-orange-50 text-orange-700 border-orange-200',
                                        'admin' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-stone-100 text-stone-700 border-stone-200',
                                    };
                                @endphp
                                <tr class="hover:bg-stone-50/80 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-stone-900">
                                            {{ $targetUser->name }}
                                            @if (auth()->id() === $targetUser->id)
                                                <span class="ms-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Akun Anda
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-stone-500">{{ $targetUser->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                            <i class="bi bi-shield-check"></i>
                                            <span>{{ ucfirst($currentRole) }}</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-stone-500 whitespace-nowrap tabular-nums">
                                        {{ $targetUser->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            @can('update', $targetUser)
                                                <form method="POST" action="{{ route('owner.users.update-role', $targetUser) }}" class="inline-flex items-center gap-1.5">
                                                    @csrf
                                                    @method('patch')
                                                    <select name="role" aria-label="Pilih role untuk {{ $targetUser->name }}" class="min-h-[44px] rounded-xl border-stone-300 text-xs text-stone-800 py-2 ps-2.5 pe-8 shadow-sm focus:border-orange-600 focus:ring-orange-600">
                                                        @foreach ($roles as $roleOption)
                                                            <option value="{{ $roleOption }}" @selected($currentRole === $roleOption)>
                                                                {{ ucfirst($roleOption) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit" class="min-h-[44px] inline-flex items-center gap-1.5 px-3.5 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                                                        <i class="bi bi-shield-check"></i>
                                                        <span>Ubah Role</span>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-xs text-stone-400 italic">
                                                    <i class="bi bi-shield-lock"></i>
                                                    <span>Dilindungi</span>
                                                </span>
                                            @endcan

                                            @can('delete', $targetUser)
                                                <form method="POST" action="{{ route('owner.users.destroy', $targetUser) }}" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="min-h-[44px] inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                                                        <i class="bi bi-trash"></i>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-sm text-stone-500">
                                        Tidak ada data pengguna yang sesuai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-5 sm:px-6 py-4 border-t border-stone-200/80 bg-[#FAF8F5]">
                        {{ $users->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

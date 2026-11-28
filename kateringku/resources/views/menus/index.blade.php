<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Kelola Menu Katering</h1>
                <p class="text-sm text-stone-600 mt-0.5">Tambah, ubah, atau hapus daftar menu makanan dan minuman.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                {{-- Tombol Klien REST API disembunyikan agar user tidak bingung dengan fitur ganda
                <a href="{{ route('menus.api-client') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-medium border border-stone-300 bg-white text-stone-700 hover:bg-stone-50 transition">
                    <i class="bi bi-braces"></i>
                    <span>Klien REST API</span>
                </a>
                --}}
                <a href="{{ route('menus.create') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Menu</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filter & Pencarian -->
            <form method="GET" action="{{ route('menus.index') }}" class="bg-white border border-stone-200/80 rounded-2xl p-4 sm:p-5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-6">
                        <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Cari Menu</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama menu..."
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Kategori</label>
                        <select id="category" name="category" class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600">
                            <option value="">Semua Kategori</option>
                            <option value="makanan" @selected($category === 'makanan')>Makanan</option>
                            <option value="minuman" @selected($category === 'minuman')>Minuman</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3 flex gap-2">
                        <button type="submit" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-stone-900 hover:bg-stone-800 active:scale-95 text-white transition-all duration-200">
                            <i class="bi bi-search"></i>
                            <span>Cari</span>
                        </button>
                        @if ($search !== '' || $category)
                            <a href="{{ route('menus.index') }}" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Tampilan Kartu Mobile (HP Android) -->
            <div class="grid grid-cols-1 gap-4 md:hidden">
                @forelse ($menus as $menu)
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-sm space-y-3">
                        <div class="flex items-start gap-3">
                            @if ($menu->image)
                                <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-16 h-16 rounded-xl object-cover border border-stone-200 shrink-0">
                            @else
                                <div class="w-16 h-16 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 shrink-0">
                                    <i class="bi bi-image text-xl"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <h2 class="font-bold text-stone-900 truncate">{{ $menu->name }}</h2>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold shrink-0 {{ $menu->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                        {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-stone-600">
                                    <span class="px-2 py-0.5 rounded-full font-medium {{ $menu->category === 'makanan' ? 'bg-orange-100 text-orange-800' : 'bg-sky-100 text-sky-800' }}">
                                        {{ ucfirst($menu->category) }}
                                    </span>
                                    <span class="tabular-nums font-bold text-stone-900">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</span>
                                    <span>&bull; Min. {{ $menu->min_order }} porsi</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-stone-100">
                            <a href="{{ route('menus.edit', $menu) }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200">
                                    <i class="bi bi-trash"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-stone-200/80 rounded-2xl p-8 text-center text-stone-500 shadow-sm">
                        Belum ada data menu. Klik "Tambah Menu" untuk memulai.
                    </div>
                @endforelse
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden md:block bg-white border border-stone-200/80 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-stone-600 uppercase text-xs font-semibold">
                            <tr>
                                <th class="px-5 py-3.5 text-left">Menu</th>
                                <th class="px-5 py-3.5 text-left">Kategori</th>
                                <th class="px-5 py-3.5 text-right">Harga</th>
                                <th class="px-5 py-3.5 text-center">Min. Order</th>
                                <th class="px-5 py-3.5 text-center">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse ($menus as $menu)
                                <tr class="hover:bg-stone-50/80 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($menu->image)
                                                <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                            @else
                                                <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 shrink-0">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-stone-900">{{ $menu->name }}</div>
                                                <div class="text-xs text-stone-500">{{ $menu->order_items_count }} kali dipesan</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $menu->category === 'makanan' ? 'bg-orange-100 text-orange-800' : 'bg-sky-100 text-sky-800' }}">
                                            {{ ucfirst($menu->category) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-semibold text-stone-900 tabular-nums">
                                        Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center tabular-nums text-stone-700">
                                        {{ $menu->min_order }} porsi
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if ($menu->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-stone-200 text-stone-700">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('menus.edit', $menu) }}" class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 active:scale-95 transition-all duration-200">
                                                    <i class="bi bi-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-stone-500">
                                        Belum ada data menu. Klik "Tambah Menu" untuk memulai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $menus->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

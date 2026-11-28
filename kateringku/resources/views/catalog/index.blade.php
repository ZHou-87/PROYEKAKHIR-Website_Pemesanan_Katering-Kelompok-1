<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Katalog Menu KateringKu</h1>
                <p class="text-sm text-stone-600 mt-0.5">Hidangan segar pilihan untuk acara keluarga, kantor, dan syukuran Anda.</p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200 self-start sm:self-auto">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login untuk Memesan</span>
                </a>
            @endguest
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filter & Pencarian -->
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white border border-stone-200/80 rounded-2xl p-4 sm:p-5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-5">
                        <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Cari Menu</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari nasi kotak, tumpeng, minuman..."
                                class="w-full min-h-[44px] pl-10 pr-3 py-2 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600"
                            >
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Kategori</label>
                        <select id="category" name="category" class="w-full min-h-[44px] py-2 px-3 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600">
                            <option value="">Semua Kategori</option>
                            <option value="makanan" @selected($category === 'makanan')>Makanan</option>
                            <option value="minuman" @selected($category === 'minuman')>Minuman</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="sort" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Urutkan</label>
                        <select id="sort" name="sort" class="w-full min-h-[44px] py-2 px-3 text-sm border border-stone-300 rounded-xl focus:ring-orange-600 focus:border-orange-600">
                            <option value="name" @selected($sort === 'name')>Nama (A-Z)</option>
                            <option value="price" @selected($sort === 'price')>Harga</option>
                            <option value="min_order" @selected($sort === 'min_order')>Min. Order</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-stone-900 hover:bg-stone-800 active:scale-95 text-white transition-all duration-200">
                            <i class="bi bi-funnel"></i>
                            <span>Filter</span>
                        </button>
                        @if ($search !== '' || $category)
                            <a href="{{ route('catalog.index') }}" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-95 transition-all duration-200" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Grid Kartu Menu -->
            @if ($menus->isEmpty())
                <div class="bg-white border border-stone-200/80 rounded-2xl p-10 text-center shadow-sm">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 mb-3">
                        <i class="bi bi-inbox text-3xl"></i>
                    </div>
                    <h2 class="text-base font-bold text-stone-900">Menu tidak ditemukan</h2>
                    <p class="mt-1 text-sm text-stone-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @foreach ($menus as $menu)
                        <article class="group bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-md hover:border-orange-300/80 transition-all duration-200 flex flex-col">
                            <div class="aspect-[16/10] bg-stone-100 relative overflow-hidden">
                                @if ($menu->image)
                                    <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-stone-400 group-hover:scale-105 transition-transform duration-300">
                                        <i class="bi bi-image text-3xl"></i>
                                        <span class="text-xs mt-1">Foto belum tersedia</span>
                                    </div>
                                @endif

                                <span class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold shadow-sm {{ $menu->category === 'makanan' ? 'bg-orange-100/95 text-orange-800 border border-orange-200' : 'bg-sky-100/95 text-sky-800 border border-sky-200' }}">
                                    {{ ucfirst($menu->category) }}
                                </span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <h2 class="text-base font-bold text-stone-900 group-hover:text-orange-700 transition-colors">{{ $menu->name }}</h2>
                                    <p class="mt-1.5 text-sm text-stone-600 line-clamp-2 leading-relaxed">
                                        {{ $menu->description ?: 'Hidangan katering berkualitas dengan bahan segar pilihan.' }}
                                    </p>
                                </div>

                                <div class="space-y-3 pt-3 border-t border-stone-100">
                                    <div class="flex items-center justify-between text-xs text-stone-600">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 font-medium">
                                            <i class="bi bi-box-seam text-orange-600"></i>
                                            <span>Min. order {{ $menu->min_order }} porsi</span>
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-[11px] uppercase tracking-wider text-stone-500">Harga / Porsi</span>
                                            <span class="text-lg font-bold text-stone-900 tabular-nums">
                                                Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        @guest
                                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200">
                                                <i class="bi bi-cart-plus"></i>
                                                <span>Pesan</span>
                                            </a>
                                        @endguest
                                        @role('customer')
                                            <a href="{{ route('catalog.order', $menu) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-95 text-white shadow-sm transition-all duration-200">
                                                <i class="bi bi-cart-plus"></i>
                                                <span>Pesan</span>
                                            </a>
                                        @endrole
                                        {{-- admin/owner: tidak ada tombol Pesan --}}
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $menus->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

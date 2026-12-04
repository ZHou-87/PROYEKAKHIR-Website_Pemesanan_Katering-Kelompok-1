<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-orange-600">Galeri Sajian</span>
                <h1 class="font-serif-editorial text-2xl sm:text-3xl font-bold text-stone-900 tracking-tight">Katalog Menu KateringKu</h1>
                <p class="text-sm text-stone-600 mt-0.5">Pilih hidangan makanan dan minuman segar sesuai kebutuhan acara Anda.</p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-[0.97] text-white shadow-sm transition-all duration-200 self-start sm:self-auto">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login untuk Memesan</span>
                </a>
            @endguest
        </div>
    </x-slot>

    @php
        $fallbackImg = asset('images/menu-fallback.svg');
    @endphp

    <div
        x-data="{
            previewOpen: false,
            previewMenu: { name: '', category: '', description: '', price: 0, min_order: 1, image: '', order_url: '' },
            openPreview(el) {
                this.previewMenu = {
                    name: el.dataset.name || '',
                    category: el.dataset.category || '',
                    description: el.dataset.description || '',
                    price: Number(el.dataset.price || 0),
                    min_order: Number(el.dataset.minOrder || 1),
                    image: el.dataset.image || '{{ $fallbackImg }}',
                    order_url: el.dataset.orderUrl || '#'
                };
                this.previewOpen = true;
            }
        }"
        class="bg-[#FAF8F5] min-h-screen"
    >
        <div class="max-w-7xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filter & Pencarian -->
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-white border border-stone-200/80 rounded-2xl p-4 sm:p-5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-5">
                        <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Cari Menu (Awal Kata)</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                id="search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Contoh: Nasi, Tumpeng, Es..."
                                class="w-full min-h-[44px] pl-10 pr-3.5 py-2 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all"
                            >
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="category" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Kategori</label>
                        <select id="category" name="category" class="w-full min-h-[44px] py-2 px-3.5 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all">
                            <option value="">Semua Kategori</option>
                            <option value="makanan" @selected($category === 'makanan')>Makanan</option>
                            <option value="minuman" @selected($category === 'minuman')>Minuman</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="sort" class="block text-xs font-semibold uppercase tracking-wide text-stone-600 mb-1.5">Urutkan</label>
                        <select id="sort" name="sort" class="w-full min-h-[44px] py-2 px-3.5 text-sm border border-stone-300 bg-stone-50/50 focus:bg-white rounded-xl focus:border-orange-600 focus:ring-4 focus:ring-orange-600/10 transition-all">
                            <option value="name" @selected($sort === 'name')>Nama (A-Z)</option>
                            <option value="price" @selected($sort === 'price')>Harga</option>
                            <option value="min_order" @selected($sort === 'min_order')>Min. Order</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-stone-900 hover:bg-stone-800 active:scale-[0.97] text-white transition-all duration-200">
                            <i class="bi bi-funnel"></i>
                            <span>Filter</span>
                        </button>
                        @if ($search !== '' || $category)
                            <a href="{{ route('catalog.index') }}" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-100 active:scale-[0.97] transition-all duration-200" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Bar Tab Cepat Kategori -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('catalog.index', array_filter(['search' => $search, 'sort' => $sort])) }}"
                   class="min-h-[40px] inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 active:scale-[0.97] {{ !$category ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-stone-200/80 text-stone-600 hover:text-stone-900' }}">
                    Semua Menu
                </a>
                <a href="{{ route('catalog.index', array_filter(['category' => 'makanan', 'search' => $search, 'sort' => $sort])) }}"
                   class="min-h-[40px] inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 active:scale-[0.97] {{ $category === 'makanan' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-stone-200/80 text-stone-600 hover:text-stone-900' }}">
                    Makanan
                </a>
                <a href="{{ route('catalog.index', array_filter(['category' => 'minuman', 'search' => $search, 'sort' => $sort])) }}"
                   class="min-h-[40px] inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 active:scale-[0.97] {{ $category === 'minuman' ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-stone-200/80 text-stone-600 hover:text-stone-900' }}">
                    Minuman
                </a>
            </div>

            <!-- Grid Kartu Galeri Menu -->
            @if ($menus->isEmpty())
                <div class="bg-white border border-stone-200/80 rounded-2xl p-10 text-center shadow-sm">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 mb-3">
                        <i class="bi bi-inbox text-3xl"></i>
                    </div>
                    <h2 class="font-serif-editorial text-lg font-bold text-stone-900">Menu tidak ditemukan</h2>
                    <p class="mt-1 text-sm text-stone-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @foreach ($menus as $idx => $menu)
                        @php
                            $menuPhoto = $menu->image ?: $fallbackImg;
                            $descText = $menu->description ?: 'Hidangan katering berkualitas dengan bahan segar pilihan.';
                        @endphp
                        <article
                            x-data="scrollReveal({{ ($idx % 3) * 70 }})"
                            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                            class="reveal-item group bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1.5 hover:shadow-xl hover:shadow-stone-900/5 hover:border-orange-300/80 transition-all duration-300 flex flex-col"
                        >
                            <div class="aspect-[4/3] bg-stone-100 relative overflow-hidden">
                                <img
                                    src="{{ $menuPhoto }}"
                                    alt="{{ $menu->name }}"
                                    onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >

                                <span class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-md bg-white/90 border border-stone-200/70 shadow-sm {{ $menu->category === 'makanan' ? 'text-orange-700' : 'text-sky-700' }}">
                                    {{ ucfirst($menu->category) }}
                                </span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <h2 class="font-serif-editorial text-lg font-bold text-stone-900 group-hover:text-orange-600 transition-colors">{{ $menu->name }}</h2>
                                    <p class="mt-1.5 text-sm text-stone-600 line-clamp-2 leading-relaxed">
                                        {{ $descText }}
                                    </p>
                                </div>

                                <div class="space-y-3 pt-3 border-t border-stone-100">
                                    <div class="flex items-center justify-between text-xs text-stone-600">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FAF8F5] border border-stone-200/70 text-stone-700 font-medium">
                                            <i class="bi bi-box-seam text-orange-600"></i>
                                            <span>Min. order {{ $menu->min_order }} porsi</span>
                                        </span>

                                        <button
                                            type="button"
                                            data-name="{{ $menu->name }}"
                                            data-category="{{ ucfirst($menu->category) }}"
                                            data-description="{{ $descText }}"
                                            data-price="{{ (float) $menu->price }}"
                                            data-min-order="{{ $menu->min_order }}"
                                            data-image="{{ $menuPhoto }}"
                                            data-order-url="{{ route('catalog.order', $menu) }}"
                                            @click="openPreview($el)"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-stone-600 hover:text-orange-600 transition-colors"
                                        >
                                            <i class="bi bi-eye"></i>
                                            <span>Detail</span>
                                        </button>
                                    </div>

                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <span class="block text-[11px] uppercase tracking-wider text-stone-500">Harga / Porsi</span>
                                            <span class="font-serif-editorial text-xl font-bold text-stone-900 tabular-nums">
                                                Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <a href="{{ route('catalog.order', $menu) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 min-h-[44px] rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 active:scale-[0.97] text-white shadow-sm transition-all duration-200">
                                            <i class="bi bi-cart-plus"></i>
                                            <span>Pesan</span>
                                        </a>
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

        <!-- Quick Preview Modal (Detail Singkat Menu) -->
        <div
            x-show="previewOpen"
            x-transition.opacity
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-xs p-4"
            @keydown.escape.window="previewOpen = false"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="previewOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.outside="previewOpen = false"
                class="w-full max-w-lg bg-white border border-stone-200 rounded-2xl shadow-xl overflow-hidden"
            >
                <div class="aspect-[16/10] bg-stone-100 relative overflow-hidden">
                    <img
                        :src="previewMenu.image"
                        :alt="previewMenu.name"
                        onerror="this.onerror=null; this.src='{{ $fallbackImg }}';"
                        class="w-full h-full object-cover"
                    >
                    <button type="button" @click="previewOpen = false" class="absolute top-3 right-3 min-w-[40px] min-h-[40px] rounded-xl backdrop-blur-md bg-white/90 text-stone-800 hover:bg-white inline-flex items-center justify-center shadow-sm transition active:scale-[0.97]">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <span class="absolute top-3 left-3 backdrop-blur-md bg-white/90 px-3 py-1 rounded-full text-xs font-semibold text-orange-700" x-text="previewMenu.category"></span>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <div>
                        <h3 class="font-serif-editorial text-xl font-bold text-stone-900" x-text="previewMenu.name"></h3>
                        <p class="mt-2 text-sm text-stone-600 leading-relaxed" x-text="previewMenu.description"></p>
                    </div>

                    <div class="rounded-xl bg-[#FAF8F5] border border-stone-200/80 p-3.5 flex items-center justify-between text-sm">
                        <span class="inline-flex items-center gap-1.5 text-stone-700 font-medium">
                            <i class="bi bi-box-seam text-orange-600"></i>
                            <span x-text="'Minimal order ' + previewMenu.min_order + ' porsi'"></span>
                        </span>
                        <span class="font-serif-editorial text-lg font-bold text-orange-700 tabular-nums" x-text="'Rp ' + Number(previewMenu.price).toLocaleString('id-ID')"></span>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-2">
                        <button type="button" @click="previewOpen = false" class="min-h-[44px] px-4 py-2.5 rounded-xl text-sm font-medium border border-stone-300 text-stone-700 hover:bg-stone-50 active:scale-[0.97] transition-all">
                            Tutup
                        </button>
                        <a :href="previewMenu.order_url" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm active:scale-[0.97] transition-all">
                            <i class="bi bi-cart-plus"></i>
                            <span>Pesan Menu Ini</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

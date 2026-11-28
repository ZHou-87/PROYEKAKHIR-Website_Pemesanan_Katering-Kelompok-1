<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
                    <i class="bi bi-people text-xl"></i>
                </span>
                <div>
                    <h1 class="font-bold text-xl text-stone-900 leading-tight">
                        Daftar Customer
                    </h1>
                    <p class="text-xs text-stone-500">Daftar akun customer terdaftar (tampilan read-only untuk Admin).</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200 tabular-nums">
                <i class="bi bi-person-check"></i>
                <span>{{ $customers->total() }} Customer</span>
            </span>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-stone-200/80 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-stone-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-stone-900">Pelanggan Terdaftar</h2>
                        <p class="text-xs text-stone-500">Menampilkan seluruh pengguna dengan role customer.</p>
                    </div>

                    <form method="GET" action="{{ route('admin.customers.index') }}" class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5 w-full sm:w-auto">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau email..."
                               class="w-full sm:w-64 min-h-[44px] rounded-xl border-stone-300 text-sm text-stone-900 shadow-sm focus:border-orange-600 focus:ring-orange-600 transition-colors" />
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 sm:flex-initial min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-all duration-200 active:scale-95">
                                <i class="bi bi-search"></i>
                                <span>Cari</span>
                            </button>
                            @if ($search !== '')
                                <a href="{{ route('admin.customers.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1 px-3.5 py-2 border border-stone-300 text-stone-700 hover:bg-stone-50 text-sm font-semibold rounded-xl transition-all duration-200 active:scale-95">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    <span>Reset</span>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Tampilan Kartu Mobile (HP Android 360px-430px) -->
                <div class="md:hidden divide-y divide-stone-200/80">
                    @forelse ($customers as $customer)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-stone-900 break-words">{{ $customer->name }}</div>
                                    <div class="mt-0.5 text-xs text-stone-500 break-all">{{ $customer->email }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200 shrink-0">
                                    <i class="bi bi-person"></i>
                                    <span>Customer</span>
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-stone-100 text-xs text-stone-600">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-stone-800 tabular-nums">
                                    <i class="bi bi-bag text-orange-600"></i>
                                    <span>{{ $customer->orders_count }} Pesanan</span>
                                </span>
                                <span class="inline-flex items-center gap-1 text-stone-500 tabular-nums">
                                    <i class="bi bi-calendar3"></i>
                                    <span>{{ $customer->created_at?->format('d M Y') }}</span>
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-stone-100 text-stone-400 mb-2">
                                <i class="bi bi-people text-xl"></i>
                            </div>
                            <p>Belum ada data customer yang sesuai.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Tabel Desktop -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-[#FAF8F5] text-stone-600">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider">Jumlah Pesanan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider">Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/80 bg-white">
                            @forelse ($customers as $customer)
                                <tr class="hover:bg-stone-50/80 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-stone-900 whitespace-nowrap">
                                        {{ $customer->name }}
                                    </td>
                                    <td class="px-6 py-4 text-stone-600 whitespace-nowrap">
                                        {{ $customer->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                                            <i class="bi bi-person"></i>
                                            <span>Customer</span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-semibold text-stone-800 tabular-nums">
                                        {{ $customer->orders_count }}
                                    </td>
                                    <td class="px-6 py-4 text-xs text-stone-500 whitespace-nowrap tabular-nums">
                                        {{ $customer->created_at?->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-stone-500">
                                        <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-stone-100 text-stone-400 mb-2">
                                            <i class="bi bi-people text-xl"></i>
                                        </div>
                                        <p>Belum ada data customer yang sesuai.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($customers->hasPages())
                    <div class="px-5 sm:px-6 py-4 border-t border-stone-200/80 bg-[#FAF8F5]">
                        {{ $customers->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

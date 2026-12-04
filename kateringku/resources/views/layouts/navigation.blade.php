@php
    $brandUrl = url('/');
    if (auth()->check()) {
        if (auth()->user()->hasRole('owner')) {
            $brandUrl = url('/owner/dashboard');
        } elseif (auth()->user()->hasRole('admin')) {
            $brandUrl = url('/admin/dashboard');
        } elseif (auth()->user()->hasRole('customer')) {
            $brandUrl = url('/');
        }
    }

    $desktopLinkClass = fn (bool $active): string => $active
        ? 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-orange-600 text-sm font-semibold leading-5 text-stone-900 focus:outline-none transition-all duration-200'
        : 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-stone-600 hover:text-stone-900 hover:border-stone-300 focus:outline-none transition-all duration-200';

    $mobileLinkClass = fn (bool $active): string => $active
        ? 'min-h-[44px] flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-start text-sm font-semibold text-orange-700 bg-orange-50 border border-orange-200/80 focus:outline-none transition-all duration-200 active:scale-95'
        : 'min-h-[44px] flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-start text-sm font-medium text-stone-700 hover:text-stone-900 hover:bg-stone-100 focus:outline-none transition-all duration-200 active:scale-95';
@endphp

<nav x-data="{ open: false, scrolled: false }"
     @scroll.window="scrolled = window.scrollY > 12"
     :class="scrolled ? 'shadow-md shadow-stone-900/5 bg-[#FAF8F5]/95' : 'bg-[#FAF8F5]/85'"
     class="sticky top-0 z-40 backdrop-blur-md border-b border-stone-200/80 transition-all duration-200 print:hidden">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ $brandUrl }}" class="inline-flex items-center gap-2.5 text-stone-900 hover:text-orange-600 transition-colors duration-200">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-600 text-white shadow-sm">
                            <i class="bi bi-shop-window text-base"></i>
                        </span>
                        <span class="font-serif-editorial font-bold text-lg tracking-tight">{{ config('app.name', 'KateringKu') }}</span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    @guest
                        <a href="{{ url('/') }}" class="{{ $desktopLinkClass(request()->is('/')) }}">
                            <i class="bi bi-house"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ url('/catalog') }}" class="{{ $desktopLinkClass(request()->is('catalog*')) }}">
                            <i class="bi bi-grid"></i>
                            <span>Katalog</span>
                        </a>
                    @endguest

                    @auth
                        @role('customer')
                            <a href="{{ url('/') }}" class="{{ $desktopLinkClass(request()->is('/') || request()->is('customer/dashboard')) }}">
                                <i class="bi bi-house"></i>
                                <span>Beranda</span>
                            </a>
                            <a href="{{ url('/catalog') }}" class="{{ $desktopLinkClass(request()->is('catalog*')) }}">
                                <i class="bi bi-grid"></i>
                                <span>Katalog Menu</span>
                            </a>
                            <a href="{{ url('/customer/orders') }}" class="{{ $desktopLinkClass(request()->is('customer/orders*')) }}">
                                <i class="bi bi-receipt"></i>
                                <span>Pesanan Saya</span>
                            </a>
                        @endrole

                        @role('admin')
                            <a href="{{ url('/admin/dashboard') }}" class="{{ $desktopLinkClass(request()->is('admin/dashboard')) }}">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        @endrole

                        @role('owner')
                            <a href="{{ url('/owner/dashboard') }}" class="{{ $desktopLinkClass(request()->is('owner/dashboard')) }}">
                                <i class="bi bi-speedometer2"></i>
                                <span>Dashboard</span>
                            </a>
                        @endrole

                        @can('kelola-menu')
                            <a href="{{ url('/menus') }}" class="{{ $desktopLinkClass(request()->is('menus*')) }}">
                                <i class="bi bi-journal-text"></i>
                                <span>Kelola Menu</span>
                            </a>
                        @endcan

                        @can('validasi-pesanan')
                            <a href="{{ url('/admin/orders') }}" class="{{ $desktopLinkClass(request()->is('admin/orders*')) }}">
                                <i class="bi bi-bag-check"></i>
                                <span>Kelola Pesanan</span>
                            </a>
                        @endcan

                        @role('admin')
                            <a href="{{ url('/admin/customers') }}" class="{{ $desktopLinkClass(request()->is('admin/customers*')) }}">
                                <i class="bi bi-people"></i>
                                <span>Data Customer</span>
                            </a>
                        @endrole

                        @role('owner')
                            @can('lihat-laporan')
                                <a href="{{ url('/owner/reports') }}" class="{{ $desktopLinkClass(request()->is('owner/reports*')) }}">
                                    <i class="bi bi-bar-chart-line"></i>
                                    <span>Laporan Pemasukan</span>
                                </a>
                            @endcan
                            @can('kelola-user')
                                <a href="{{ url('/owner/users') }}" class="{{ $desktopLinkClass(request()->is('owner/users*')) }}">
                                    <i class="bi bi-person-gear"></i>
                                    <span>Kelola User</span>
                                </a>
                            @endcan
                        @endrole

                        <a href="{{ url('/profile') }}" class="{{ $desktopLinkClass(request()->is('profile*')) }}">
                            <i class="bi bi-person"></i>
                            <span>Profil</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Desktop Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                @guest
                    <a href="{{ route('login') }}" class="min-h-[40px] inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-stone-100 transition-all duration-200 active:scale-95">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white shadow-sm transition-all duration-200 active:scale-95">
                        <i class="bi bi-person-plus"></i>
                        <span>Register</span>
                    </a>
                @endguest

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="min-h-[40px] inline-flex items-center gap-2 px-3.5 py-2 border border-stone-200/80 text-sm leading-4 font-semibold rounded-xl text-stone-700 bg-white hover:text-stone-900 hover:bg-stone-50 focus:outline-none transition-all duration-200 active:scale-95">
                                <i class="bi bi-person-circle text-orange-600"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <i class="bi bi-chevron-down text-xs text-stone-400"></i>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="url('/profile')">
                                <i class="bi bi-person me-2"></i>Profil
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <!-- Hamburger (Mobile Touch Target >= 44px) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" @click="open = ! open" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center p-2 rounded-xl text-stone-600 hover:text-stone-900 hover:bg-stone-100 focus:outline-none transition-all duration-200 active:scale-95" aria-label="Toggle Menu">
                    <i class="bi bi-list text-2xl" x-show="!open"></i>
                    <i class="bi bi-x-lg text-xl" x-show="open" style="display: none;"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Drawer -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         style="display: none;"
         class="sm:hidden border-t border-stone-200/80 bg-white px-4 py-3 space-y-1.5 shadow-md">
        @guest
            <a href="{{ url('/') }}" class="{{ $mobileLinkClass(request()->is('/')) }}">
                <i class="bi bi-house text-base"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ url('/catalog') }}" class="{{ $mobileLinkClass(request()->is('catalog*')) }}">
                <i class="bi bi-grid text-base"></i>
                <span>Katalog</span>
            </a>
            <div class="pt-2 border-t border-stone-200/80 grid grid-cols-2 gap-2">
                <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold border border-stone-300 text-stone-800 hover:bg-stone-50 transition-all duration-200 active:scale-95">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Login</span>
                </a>
                <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold bg-orange-600 hover:bg-orange-700 text-white transition-all duration-200 active:scale-95">
                    <i class="bi bi-person-plus"></i>
                    <span>Register</span>
                </a>
            </div>
        @endguest

        @auth
            @role('customer')
                <a href="{{ url('/') }}" class="{{ $mobileLinkClass(request()->is('/') || request()->is('customer/dashboard')) }}">
                    <i class="bi bi-house text-base"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ url('/catalog') }}" class="{{ $mobileLinkClass(request()->is('catalog*')) }}">
                    <i class="bi bi-grid text-base"></i>
                    <span>Katalog Menu</span>
                </a>
                <a href="{{ url('/customer/orders') }}" class="{{ $mobileLinkClass(request()->is('customer/orders*')) }}">
                    <i class="bi bi-receipt text-base"></i>
                    <span>Pesanan Saya</span>
                </a>
            @endrole

            @role('admin')
                <a href="{{ url('/admin/dashboard') }}" class="{{ $mobileLinkClass(request()->is('admin/dashboard')) }}">
                    <i class="bi bi-speedometer2 text-base"></i>
                    <span>Dashboard</span>
                </a>
            @endrole

            @role('owner')
                <a href="{{ url('/owner/dashboard') }}" class="{{ $mobileLinkClass(request()->is('owner/dashboard')) }}">
                    <i class="bi bi-speedometer2 text-base"></i>
                    <span>Dashboard</span>
                </a>
            @endrole

            @can('kelola-menu')
                <a href="{{ url('/menus') }}" class="{{ $mobileLinkClass(request()->is('menus*')) }}">
                    <i class="bi bi-journal-text text-base"></i>
                    <span>Kelola Menu</span>
                </a>
            @endcan

            @can('validasi-pesanan')
                <a href="{{ url('/admin/orders') }}" class="{{ $mobileLinkClass(request()->is('admin/orders*')) }}">
                    <i class="bi bi-bag-check text-base"></i>
                    <span>Kelola Pesanan</span>
                </a>
            @endcan

            @role('admin')
                <a href="{{ url('/admin/customers') }}" class="{{ $mobileLinkClass(request()->is('admin/customers*')) }}">
                    <i class="bi bi-people text-base"></i>
                    <span>Data Customer</span>
                </a>
            @endrole

            @role('owner')
                @can('lihat-laporan')
                    <a href="{{ url('/owner/reports') }}" class="{{ $mobileLinkClass(request()->is('owner/reports*')) }}">
                        <i class="bi bi-bar-chart-line text-base"></i>
                        <span>Laporan Pemasukan</span>
                    </a>
                @endcan
                @can('kelola-user')
                    <a href="{{ url('/owner/users') }}" class="{{ $mobileLinkClass(request()->is('owner/users*')) }}">
                        <i class="bi bi-person-gear text-base"></i>
                        <span>Kelola User</span>
                    </a>
                @endcan
            @endrole

            <!-- Responsive Settings Options -->
            <div class="pt-3 mt-2 border-t border-stone-200/80 space-y-1.5">
                <div class="px-3 py-1">
                    <div class="font-semibold text-sm text-stone-900">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-stone-500">{{ Auth::user()->email }}</div>
                </div>

                <a href="{{ url('/profile') }}" class="{{ $mobileLinkClass(request()->is('profile*')) }}">
                    <i class="bi bi-person text-base"></i>
                    <span>Profil</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                            class="min-h-[44px] flex items-center gap-3 w-full px-4 py-2.5 rounded-xl text-start text-sm font-medium text-red-600 hover:bg-red-50 focus:outline-none transition-all duration-200 active:scale-95"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <i class="bi bi-box-arrow-right text-base"></i>
                        <span>Keluar</span>
                    </a>
                </form>
            </div>
        @endauth
    </div>
</nav>

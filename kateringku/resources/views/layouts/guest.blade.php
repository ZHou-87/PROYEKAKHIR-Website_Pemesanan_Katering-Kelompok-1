<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KateringKu') }}</title>

        <!-- Google Fonts: Fraunces & Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .font-serif-editorial {
                font-family: 'Fraunces', Georgia, serif;
            }
        </style>
    </head>
    <body class="text-stone-900 antialiased bg-[#FAF8F5] overflow-x-hidden" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        <div class="min-h-screen flex flex-col justify-between bg-[#FAF8F5]">
            <div class="flex-1 flex flex-col sm:justify-center items-center pt-10 pb-8 px-4">
                <div class="text-center">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-stone-900 hover:text-orange-600 transition-colors duration-200">
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-orange-600 text-white shadow-sm">
                            <i class="bi bi-shop-window text-xl"></i>
                        </span>
                        <span class="font-serif-editorial text-2xl font-bold tracking-tight">{{ config('app.name', 'KateringKu') }}</span>
                    </a>
                    <p class="mt-1.5 text-xs font-medium text-stone-500">Katering Harian &amp; Acara Terpercaya</p>
                </div>

                @if (session('success') || session('error'))
                    <div class="w-full sm:max-w-md mt-5 space-y-2">
                        @if (session('success'))
                            <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 rounded-2xl bg-white border border-stone-200/80 border-l-4 border-l-emerald-600 px-4 py-3 text-sm text-stone-900 shadow-sm" role="alert">
                                <div class="flex items-center gap-3">
                                    <i class="bi bi-check-circle text-emerald-700 text-lg shrink-0"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                                <button type="button" @click="show = false" class="text-stone-400 hover:text-stone-700" aria-label="Tutup">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 rounded-2xl bg-white border border-stone-200/80 border-l-4 border-l-red-600 px-4 py-3 text-sm text-stone-900 shadow-sm" role="alert">
                                <div class="flex items-center gap-3">
                                    <i class="bi bi-exclamation-triangle text-red-700 text-lg shrink-0"></i>
                                    <span>{{ session('error') }}</span>
                                </div>
                                <button type="button" @click="show = false" class="text-stone-400 hover:text-stone-700" aria-label="Tutup">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="w-full sm:max-w-md mt-6 px-6 py-7 bg-white border border-stone-200/80 shadow-sm overflow-hidden rounded-2xl">
                    @isset($slot)
                        {{ $slot }}
                    @endisset
                    @yield('content')
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ url('/') }}" class="min-h-[44px] inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:text-orange-600 hover:bg-white transition-all duration-200 active:scale-[0.97]">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>

            @include('layouts.footer')
        </div>

        @stack('scripts')
    </body>
</html>

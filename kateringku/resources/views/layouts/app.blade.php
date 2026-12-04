<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KateringKu') }}</title>

        <!-- Google Fonts: Fraunces (Editorial Serif) & Plus Jakarta Sans -->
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
            @media (prefers-reduced-motion: reduce) {
                .reveal-item {
                    opacity: 1 !important;
                    transform: none !important;
                    transition: none !important;
                }
            }
        </style>
    </head>
    <body class="antialiased bg-[#FAF8F5] text-stone-900 overflow-x-hidden" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
        <div class="min-h-screen flex flex-col bg-[#FAF8F5]">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="print:hidden bg-white border-b border-stone-200/80">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Alerts (Dismissible with Alpine.js) -->
            @if (session('success') || session('error'))
                <div class="print:hidden max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-2">
                    @if (session('success'))
                        <div x-data="{ show: true }"
                             x-show="show"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="flex items-center justify-between gap-3 rounded-2xl bg-white border border-stone-200/80 border-l-4 border-l-emerald-600 px-4 py-3.5 text-sm text-stone-900 shadow-sm"
                             role="alert">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 shrink-0">
                                    <i class="bi bi-check-circle text-base"></i>
                                </span>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                            <button type="button" @click="show = false" class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-all duration-200 active:scale-[0.97] focus:outline-none" aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }"
                             x-show="show"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="flex items-center justify-between gap-3 rounded-2xl bg-white border border-stone-200/80 border-l-4 border-l-red-600 px-4 py-3.5 text-sm text-stone-900 shadow-sm"
                             role="alert">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-red-50 text-red-700 shrink-0">
                                    <i class="bi bi-exclamation-triangle text-base"></i>
                                </span>
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                            <button type="button" @click="show = false" class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-all duration-200 active:scale-[0.97] focus:outline-none" aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1">
                @isset($slot)
                    {{ $slot }}
                @endisset
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>

        <script>
            function scrollReveal(delay = 0) {
                return {
                    shown: false,
                    delay,
                    init() {
                        if (!('IntersectionObserver' in window)) {
                            this.shown = true;
                            return;
                        }
                        const observer = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    setTimeout(() => {
                                        this.shown = true;
                                    }, this.delay);
                                    observer.unobserve(entry.target);
                                }
                            });
                        }, { threshold: 0.08 });
                        observer.observe(this.$el);
                    },
                };
            }
        </script>

        @stack('scripts')
    </body>
</html>

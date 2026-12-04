@php
    $primaryRole = $user->getRoleNames()->first() ?? 'customer';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/80 shrink-0">
                    <i class="bi bi-person-badge text-xl"></i>
                </span>
                <div>
                    <h1 class="font-serif-editorial font-bold text-2xl text-stone-900 leading-tight">
                        Profil Akun
                    </h1>
                    <p class="text-xs text-stone-500">Kelola nama tampilan dan keamanan password akun Anda.</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                <i class="bi bi-shield-check"></i>
                <span>Role: {{ ucfirst($primaryRole) }}</span>
            </span>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-5 sm:p-8 bg-white border border-stone-200/80 shadow-sm rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-5 sm:p-8 bg-white border border-stone-200/80 shadow-sm rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

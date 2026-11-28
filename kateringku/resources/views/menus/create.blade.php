<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Tambah Menu Baru</h1>
            <p class="text-sm text-stone-600 mt-0.5">Lengkapi detail hidangan dan aturan minimal order.</p>
        </div>
    </x-slot>

    <div class="bg-[#FAF8F5] min-h-screen">
        <div class="max-w-3xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-sm">
                <form method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data">
                    @include('menus._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

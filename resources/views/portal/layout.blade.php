{{-- File: resources/views/portal/layout.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Portal Siswa
        </h2>
    </x-slot>

    <div class="space-y-6">


        {{-- Konten Halaman --}}
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                @yield('content')
            </div>
        </div>
    </div>
</x-app-layout>
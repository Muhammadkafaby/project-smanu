<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pembebasan Biaya
        </h2>
    </x-slot>

    <div x-data="{ activeTab: new URLSearchParams(window.location.search).get('tab') || 'arrears' }">
        {{-- Navigasi Tab --}}
        <div class="mb-6 border-b border-gray-200">
            <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                <a href="#arrears" @click.prevent="activeTab = 'arrears'"
                   :class="activeTab === 'arrears' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                   Siswa Bebas Tunggakan
                </a>
                <a href="#specific" @click.prevent="activeTab = 'specific'"
                   :class="activeTab === 'specific' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                   class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                   Pembebasan Tagihan Spesifik
                </a>
            </nav>
        </div>

        {{-- Konten Tab --}}
        <div x-show="activeTab === 'arrears'">
            @include('exemptions.partials._arrears_exemptions_tab', ['enrollments' => $enrollments])
        </div>
        <div x-show="activeTab === 'specific'">
            @include('exemptions.partials._specific_exemptions_tab', ['exemptions' => $specificExemptions])
        </div>
    </div>
</x-app-layout>
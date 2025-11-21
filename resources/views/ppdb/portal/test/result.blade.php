<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Hasil Tes Kompetensi</h2></x-slot>
    <div class="bg-white p-6 rounded-lg shadow text-center">
        <h3 class="text-lg font-bold">Tes Telah Selesai</h3>
        <p class="text-gray-600 mt-2">Terima kasih telah menyelesaikan tes kompetensi dasar.</p>
        <div class="my-6">
            <p class="text-sm uppercase text-gray-500">Nilai Akhir Anda</p>
            <p class="text-6xl font-bold text-blue-600">{{ number_format($attempt->score, 2) }}</p>
        </div>
        <a href="{{ route('ppdb.portal.dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded">Kembali ke Dashboard</a>
    </div>
</x-app-layout>
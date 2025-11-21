<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Import Data Kelas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg-px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-800">
                        <div class="flex items-center mb-4">
                            <h3 class="text-lg font-semibold text-slate-800">Petunjuk Import Data</h3>
                        </div>

                        <ul class="space-y-3 text-slate-600 text-sm">
                            <li class="flex items-start">
                                <span>1. Unduh template Excel yang sesuai untuk jenjang sekolah Anda.</span>
                            </li>
                            <li class="flex items-start">
                                <div>
                                    2. Kolom yang wajib diisi:
                                    {{-- PETUNJUK DINAMIS BERDASARKAN JENJANG --}}
                                    @if(in_array($educationLevelCode, ['SMP', 'MTs']))
                                        <ul class="mt-2 space-y-2 pl-1">
                                            <li><code class="bg-slate-200 ...">nama_kelas</code> <span class="text-slate-500">(contoh: VII A, VIII B, IX C)</span></li>
                                            <li><code class="bg-slate-200 ...">tingkat</code> <span class="text-slate-500">(wajib: 7, 8, atau 9)</span></li>
                                        </ul>
                                    @elseif(in_array($educationLevelCode, ['SMA', 'MA']))
                                        <ul class="mt-2 space-y-2 pl-1">
                                            <li><code class="bg-slate-200 ...">nama_kelas</code> <span class="text-slate-500">(contoh: X IPA 1, XI IPS 2)</span></li>
                                            <li><code class="bg-slate-200 ...">tingkat</code> <span class="text-slate-500">(wajib: 10, 11, atau 12)</span></li>
                                            <li><code class="bg-slate-200 ...">jurusan</code> <span class="text-slate-500">(Opsional, sesuaikan dengan data jurusan di sistem)</span></li>
                                        </ul>
                                    @else {{-- Asumsi selain itu SMK/MAK --}}
                                        <ul class="mt-2 space-y-2 pl-1">
                                            <li><code class="bg-slate-200 ...">nama_kelas</code> <span class="text-slate-500">(contoh: X TKR 1)</span></li>
                                            <li><code class="bg-slate-200 ...">tingkat</code> <span class="text-slate-500">(wajib: 10, 11, 12, atau 13)</span></li>
                                            <li><code class="bg-slate-200 ...">jurusan</code> <span class="text-slate-500">(Wajib diisi, sesuaikan dengan data jurusan di sistem)</span></li>
                                        </ul>
                                    @endif
                                </div>
                            </li>
                        </ul>
                   </div>

                    {{-- Menampilkan notifikasi --}}
                    @if (session('success')) <div class="bg-green-100 border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div> @endif
                    @if (session('error')) <div class="bg-red-100 border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div> @endif

                    <form action="{{ route('admin.classes.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Pilih File Excel:</label>
                            <input type="file" name="file" id="file" class="border rounded w-full py-2 px-3 text-gray-700" required>
                            @error('file') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between mt-6 pt-4 border-t">
                             {{-- TOMBOL DOWNLOAD TEMPLATE --}}
                             <a href="{{ route('admin.classes.template') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Download Template
                            </a>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.classes.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Mulai Import
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
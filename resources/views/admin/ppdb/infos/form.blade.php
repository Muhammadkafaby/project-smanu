<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $row ? 'Edit Informasi PPDB' : 'Tambah Informasi PPDB' }}
        </h2>
    </x-slot>

    <div class="space-y-8">
        {{-- ================= FORM UTAMA (GABUNGAN) ================= --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @if(session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-green-700">
                    {!! session('success') !!}
                </div>
            @endif
             @if ($errors->any())
                <div class="mb-4 rounded border border-red-400 bg-red-50 px-4 py-2 text-red-700">
                    <strong>Oops! Terjadi kesalahan:</strong>
                    <ul class="list-disc list-inside mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tag form tunggal dengan `enctype` untuk file --}}
            <form method="POST" action="{{ $row ? route('admin.ppdb.infos.update', $row->id) : route('admin.ppdb.infos.store') }}" enctype="multipart/form-data">
                @csrf
                @if($row) @method('PUT') @endif

                {{-- Input Teks --}}
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">Tahun Ajaran</label>
                        <input type="text" value="{{ $row->year_name ?? $years->first()->name }}" class="mt-1 w-full rounded border-gray-300 bg-gray-100" disabled>
                        @if($row)
                            <input type="hidden" name="academic_year_id" value="{{ $row->academic_year_id }}">
                        @else
                             <select name="academic_year_id" class="mt-1 w-full rounded border-gray-300">
                                @foreach($years as $y)
                                    <option value="{{ $y->id }}" @selected(old('academic_year_id') == $y->id)>{{ $y->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Headline (opsional)</label>
                        <input type="text" name="headline" class="mt-1 w-full rounded border-gray-300" value="{{ old('headline', $row->headline ?? '') }}">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium">Konten Informasi (HTML/teks)</label>
                    <textarea name="info_html" rows="10" class="mt-1 w-full rounded border-gray-300">{{ old('info_html', $row->info_html ?? '') }}</textarea>
                </div>

                {{-- Input Upload File Baru (digabungkan di sini) --}}
                @if($row)
                <div class="mt-4 border-t pt-4">
                     <label class="block text-sm font-medium">Tambah Media/Brosur Baru</label>
                     <input type="file" name="files[]" multiple accept="image/*,.pdf" class="mt-1 w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                     <p class="text-xs text-gray-500 mt-1">Anda bisa memilih lebih dari satu file. Kosongkan jika tidak ingin menambah media baru.</p>
                </div>
                @endif

                {{-- Tombol Simpan & Batal --}}
                <div class="mt-6 flex items-center justify-between">
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" class="rounded" @checked(old('is_active', $row->is_active ?? true))>
                            <span class="ml-2">Aktifkan Informasi</span>
                        </label>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.ppdb.infos.index') }}" class="px-4 py-2 border rounded">Batal</a>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Simpan</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ================= BAGIAN MENAMPILKAN & HAPUS MEDIA ================= --}}
        @if($row)
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">Media/Brosur yang Sudah Diunggah (T.A. {{ $row->year_name }})</h3>
                    <form method="POST" action="{{ route('admin.ppdb.infos.duplicate.prev',$row->id) }}" onsubmit="return confirm('Ini akan menimpa info & media saat ini. Lanjutkan?')">
                        @csrf
                        <button class="px-3 py-1.5 rounded border text-blue-600 hover:bg-blue-50 text-sm">Duplikasi dari Tahun Sebelumnya</button>
                    </form>
                </div>
                <div class="grid md:grid-cols-4 gap-4 mt-4">
                    @forelse($media as $m)
                        <div class="border rounded p-2 relative">
                            <div class="text-xs truncate mb-2">{{ $m->title }}</div>
                            <a href="{{ asset($m->file_path) }}" target="_blank" class="block">
                                <img src="{{ str_contains(strtolower($m->mime_type),'pdf') ? asset('images/pdf-icon.png') : asset($m->file_path) }}" class="w-full h-32 object-cover">
                            </a>
                             {{-- Tombol Hapus untuk setiap media --}}
                            <form method="POST" action="{{ route('admin.ppdb.infos.media.delete', $m->id) }}" class="absolute top-2 right-2" onsubmit="return confirm('Hapus media ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="h-6 w-6 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700">&times;</button>
                            </form>
                        </div>
                    @empty
                        <p class="md:col-span-4 text-center text-sm text-gray-500 py-4">Belum ada media untuk tahun ajaran ini.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
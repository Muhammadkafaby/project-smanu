<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Informasi PPDB</h2>
  </x-slot>

  <div class="space-y-8">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      @if(session('success'))
        <div class="mb-4 rounded bg-green-50 text-green-800 px-3 py-2">{{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('admin.ppdb.info.save') }}" class="space-y-3">
        @csrf
        <label class="block text-sm font-medium">Informasi Pendaftaran (HTML/teks)</label>
        <textarea name="admission_info" rows="6"
          class="w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
        >{{ old('admission_info', $infoHtml) }}</textarea>
        <div class="text-xs text-gray-500">Tips: bisa tempel HTML sederhana (daftar syarat, jadwal, biaya, dll)</div>
        <button class="mt-2 inline-flex items-center px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Simpan Informasi</button>
      </form>
    </div>

    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      <h3 class="font-semibold mb-3">Media (foto/brosur)</h3>
      <form method="POST" action="{{ route('admin.ppdb.info.media.upload') }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="file" name="files[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf"
               class="block w-full rounded border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        <div class="text-xs text-gray-500">Bisa unggah banyak file sekaligus. Format: JPG/PNG/WEBP/PDF, max 4MB/berkas.</div>
        <button class="inline-flex items-center px-4 py-2 rounded bg-emerald-600 text-white hover:bg-emerald-700">Unggah</button>
      </form>

      <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($media as $m)
          <div class="border rounded p-3 space-y-2">
            @if(Str::of($m->mime_type)->contains('pdf'))
              <div class="h-40 bg-gray-100 flex items-center justify-center rounded">PDF</div>
            @else
              <img src="{{ $m->file_path }}" class="h-40 w-full object-cover rounded" alt="">
            @endif
            <form method="POST" action="{{ route('admin.ppdb.info.media.order', $m->id) }}" class="flex items-center gap-2">
              @csrf
              <label class="text-xs text-gray-600">Urutan</label>
              <input name="sort_order" type="number" value="{{ $m->sort_order }}" class="w-20 rounded border-gray-300">
              <button class="px-2 py-1 text-xs rounded border border-gray-300 hover:bg-gray-50">Simpan</button>
            </form>
            <form method="POST" action="{{ route('admin.ppdb.info.media.destroy', $m->id) }}"
                  onsubmit="return confirm('Hapus media ini?')">
              @csrf @method('DELETE')
              <button class="px-2 py-1 text-xs rounded border border-red-600 text-red-600 hover:bg-red-50">Hapus</button>
            </form>
          </div>
        @empty
          <div class="text-sm text-gray-500">Belum ada media.</div>
        @endforelse
      </div>
    </div>
  </div>
</x-app-layout>

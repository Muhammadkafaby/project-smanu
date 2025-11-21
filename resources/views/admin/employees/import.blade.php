<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl leading-tight">Import Pegawai</h2>
  </x-slot>
  @if (session('warnings') && count(session('warnings')))
  <div class="mb-4 p-3 rounded border border-amber-300 bg-amber-50 text-amber-800 text-sm">
    <div class="font-semibold mb-1">Catatan:</div>
    <ul class="list-disc pl-5 space-y-1">
      @foreach (session('warnings') as $w)
        <li>{!! $w !!}</li>
      @endforeach
    </ul>
  </div>
@endif
  <div class="space-y-8">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      @if (session('success'))
        <div class="mb-4 p-3 rounded border border-green-300 bg-green-50 text-green-700">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="mb-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">
          <div class="font-semibold">Terjadi kesalahan:</div>
          <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="mb-4 flex items-center gap-3">
        <a class="inline-flex items-center px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700"
           href="{{ route('admin.employees.template') }}">
          Unduh Template (XLS)
        </a>
        <span class="text-sm text-gray-500">Gunakan template ini agar header kolom benar.</span>
      </div>

      {{-- Petunjuk --}}
      <div class="grid md:grid-cols-2 gap-4 mb-6">
        <div class="rounded-lg p-4 bg-blue-50 border border-blue-200">
          <div class="font-semibold text-blue-900 mb-2">Header kolom yang dipakai</div>
          <ul class="list-disc pl-5 text-sm text-blue-900 space-y-1">
            <li><code>nama_lenkgap</code> (wajib)</li>
            <li><code>nik</code> & <code>nuptk</code> (opsional namun <b>disarankan</b> untuk mencegah data ganda)</li>
            <li><code>tanggal_lahir</code> (format <b>YYYY-MM-DD</b> atau tanggal Excel)</li>
            <li><code>agama (isi : Islam / Kriseten / Khatolik / Hindu / Budha)</code></li>
            <li><code>jenis_kelamin</code> (isi: <b>L</b> atau <b>P</b>)</li>
            <li><code>jabatan</code> (isi: <b>Kepala Sekolah</b> / <b>Guru</b></b> / <b>Tenaga Administrasi Sekolah</b>)</li>
            {{-- ⬇️ BARU --}}
            <li>
              <code>status_penempatan</code> (wajib) &rarr; isi salah satu:
              <b>induk</b> atau <b>non_induk</b>.  
              Kolom ini akan membuat relasi ke <i>sekolah yang mengimpor</i>.
            </li>
            <li><code>tanggal_mulai</code> (opsional, default <code>today()</code>)</li>
            <li>Kolom lain opsional: <code>gelar_depan</code>, <code>gelar_belakang</code>, <code>tempat_lahir</code>, <code>agama</code>, <code>no_hp</code>, <code>alamat_jalan</code>, <code>rt</code>, <code>rw</code>, <code>provinsi</code>, <code>kabupaten_kota</code>, <code>kecamatan</code>, <code>desa_kelurahan</code>.</li>
          </ul>
        </div>

        <div class="rounded-lg p-4 bg-amber-50 border border-amber-200">
          <div class="font-semibold text-amber-900 mb-2">Aturan alamat bertingkat</div>
          <ul class="list-disc pl-5 text-sm text-amber-900 space-y-1">
            <li><b>HARUS SAMA PERSIS</b> dengan referensi di sistem (huruf besar/kecil, titik, singkatan).</li>
            <li>Contoh benar:
              <div class="mt-1 ml-4 text-xs">
                provinsi: <b>JAWA BARAT</b><br>
                kabupaten_kota: <b>KAB. GARUT</b> atau <b>KOTA BANDUNG</b><br>
                kecamatan: <b>Cibatu</b> / <b>Sukawening</b><br>
                desa_kelurahan: <b>Karyamukti</b> / <b>Sindangsuka</b>
              </div>
            </li>
            <li>Jika tidak sama, dropdown/penampilan alamat di halaman edit tidak akan terset otomatis.</li>
          </ul>
        </div>
      </div>

      <form method="POST" action="{{ route('admin.employees.import.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="file" name="file" accept=".xlsx,.xls,.csv"
               class="w-full rounded border-gray-300" required>

        <div class="flex items-center justify-between">
          <a href="{{ route('admin.employees.index') }}" class="px-4 py-2 rounded border border-gray-300">Batal</a>
          <button class="px-4 py-2 rounded bg-blue-600 text-white">Import</button>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>

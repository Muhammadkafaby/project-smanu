<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Konfirmasi Pendaftaran</h2>
  </x-slot>

  <div class="space-y-8">
    @if(session('success'))
      <div class="bg-green-50 text-green-700 p-3 rounded">{{ session('success') }}</div>
    @endif

    @if($already)
      <div class="bg-blue-50 text-blue-700 p-3 rounded">
        Pendaftaran Anda sudah terkirim. Silakan cek status di dashboard.
      </div>
    @endif

    <div class="bg-white shadow sm:rounded-lg p-6">
      <h3 class="font-semibold mb-3">Data Ringkas</h3>
      <dl class="grid md:grid-cols-2 gap-4">
        <div><dt class="text-gray-500 text-sm">Nama Lengkap</dt><dd class="font-medium">{{ $student->full_name }}</dd></div>
        <div><dt class="text-gray-500 text-sm">NIK</dt><dd class="font-medium">{{ $student->nik }}</dd></div>
        <div><dt class="text-gray-500 text-sm">No. KK</dt><dd class="font-medium">{{ $student->kk_number }}</dd></div>
        <div><dt class="text-gray-500 text-sm">Jenis Kelamin</dt><dd class="font-medium">{{ $student->gender }}</dd></div>
        <div><dt class="text-gray-500 text-sm">Tempat/Tgl Lahir</dt>
          <dd class="font-medium">{{ $student->birth_place }}, {{ \Carbon\Carbon::parse($student->birth_date)->format('d-m-Y') }}</dd></div>
        <div><dt class="text-gray-500 text-sm">Agama</dt><dd class="font-medium">{{ $student->religion }}</dd></div>
        <div class="md:col-span-2"><dt class="text-gray-500 text-sm">Alamat</dt><dd class="font-medium">{{ $student->address }}</dd></div>
        <div><dt class="text-gray-500 text-sm">Sekolah Asal</dt><dd class="font-medium">{{ $student->source_school_name }}</dd></div>
        <div><dt class="text-gray-500 text-sm">Jurusan Pilihan</dt><dd class="font-medium">{{ optional($student->major)->name ?? '-' }}</dd></div>
      </dl>

      @if($missing->count())
        <div class="mt-5 bg-yellow-50 text-yellow-800 p-3 rounded">
          Beberapa data wajib belum lengkap:
          <ul class="list-disc pl-5">
            @foreach($missing as $f) <li>{{ str_replace('_',' ',$f) }}</li> @endforeach
          </ul>
          <a href="{{ route('ppdb.portal.form.quick') }}" class="inline-block mt-2 px-3 py-1 bg-yellow-600 text-white rounded">
            Lengkapi Dulu
          </a>
        </div>
      @endif

      <div class="mt-6 flex items-center gap-3">
        <a href="{{ route('ppdb.portal.dashboard') }}" class="px-4 py-2 rounded border">Kembali</a>
        <form method="POST" action="{{ route('ppdb.portal.submit') }}">
          @csrf
          <button {{ $missing->count() ? 'disabled' : '' }}
                  class="px-4 py-2 rounded bg-blue-600 text-white disabled:opacity-50">
            Konfirmasi & Kirim Pendaftaran
          </button>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>

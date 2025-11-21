@extends('layouts.guest') {{-- atau layout login Anda --}}

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8">

    {{-- PANEL INFORMASI (lebih lebar & panjang) --}}
    <div class="bg-white rounded-xl shadow p-6">
      <h1 class="text-2xl font-bold leading-tight">
        Informasi Pendaftaran Calon Siswa Baru
        @if($ppdbYear)
          <span class="block text-base font-medium text-gray-500 mt-1">
            Tahun Ajaran {{ $ppdbYear->name }}
          </span>
        @endif
        {{ $selectedId && isset($schoolsArr[$selectedId]) ? $schoolsArr[$selectedId] : '—' }}
      </h1>

      {{-- SLIDER MEDIA --}}
      @php $hasMedia = isset($media) && $media->count() > 0; @endphp
      <div class="mt-5">
        <div id="ppdb-media" class="relative overflow-hidden rounded-lg shadow border"
             style="height: 360px;">
          @if($hasMedia)
            @foreach($media as $idx => $item)
              <img
                src="{{ asset(ltrim($item->file_path,'/')) }}"
                alt="Media PPDB"
                class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
                style="opacity: {{ $idx === 0 ? 1 : 0 }};"
              >
            @endforeach
          @else
            <div class="absolute inset-0 flex items-center justify-center text-gray-400">
              Tidak ada media.
            </div>
          @endif
        </div>
      </div>

      {{-- INFO HTML SEKOLAH --}}
      <div class="prose max-w-none mt-6" id="ppdb-info-html">
        @if(!empty($admissionInfo))
          {!! $admissionInfo !!}
        @else
          <p class="text-gray-500">Informasi pendaftaran belum tersedia.</p>
        @endif
      </div>
    </div>

    {{-- PANEL FORM REGISTER --}}
    <div class="bg-white rounded-xl shadow p-6">
      <h2 class="text-2xl font-bold">Formulir Pendaftaran Akun Calon Siswa Baru</h2>

      {{-- Pilih sekolah: reload halaman dengan ?school_id= --}}
      <div class="mt-4">
        <label class="block text-sm font-medium mb-1">Sekolah Tujuan</label>
        <select id="school_select"
                class="w-full rounded border-gray-300"
                data-base="{{ route('ppdb.register') }}"
               @if(!$schools->count())
                <p class="mt-3 text-sm text-red-600">Belum ada data sekolah. Tambahkan sekolah terlebih dahulu.</p>
                @endif
                onchange="if(this.value){location.href=this.dataset.base+'?school_id='+this.value}">
        @foreach($schools as $s)
            <option value="{{ $s->id }}" {{ $selectedId==$s->id ? 'selected' : '' }}>
            {{ $s->name }}
            </option>
        @endforeach
        </select>
      </div>

      {{-- FORM DAFTAR --}}
      <form class="mt-6" method="POST" action="{{ route('ppdb.register.store') }}">
        @csrf
        <input type="hidden" name="school_id" value="{{ $selectedId ?? '' }}">

        <label class="block text-sm font-medium mt-4 mb-1">Nama Lengkap</label>
        <input name="name" class="w-full rounded border-gray-300" required>

        <label class="block text-sm font-medium mt-4 mb-1">Email</label>
        <input name="email" type="email" class="w-full rounded border-gray-300" required>

        <label class="block text-sm font-medium mt-4 mb-1">Nomor HP (opsional)</label>
        <input name="phone" class="w-full rounded border-gray-300">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
          <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input name="password" type="password" minlength="8" required class="w-full rounded border-gray-300">
            <p class="text-xs text-gray-500 mt-1">Min. 8 karakter.</p>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Ulangi Password</label>
            <input name="password_confirmation" type="password" minlength="8" required class="w-full rounded border-gray-300">
          </div>
        </div>

        <button class="mt-6 w-full py-3 rounded bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
          Daftar
        </button>

        <p class="text-center text-sm text-gray-500 mt-3">
          Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Masuk di sini</a>
        </p>
      </form>
    </div>
  </div>
</div>

{{-- Slider JS – auto-rotate tiap 4 detik --}}
@if($hasMedia)
<script>
  (function () {
    const wrap = document.getElementById('ppdb-media');
    if (!wrap) return;
    const slides = Array.from(wrap.querySelectorAll('img'));
    if (slides.length <= 1) return;
    let i = 0;
    setInterval(() => {
      slides[i].style.opacity = 0;
      i = (i + 1) % slides.length;
      slides[i].style.opacity = 1;
    }, 4000);
  })();
</script>
@endif
@endsection

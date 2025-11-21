<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Tes Kompetensi Dasar
    </h2>
  </x-slot>

  @php
    // fallback nilai jika controller belum kirim
    $required   = $required   ?? ($test->total_questions ?? 20);
    $duration   = $test->duration_minutes ?? 30;
    $available  = $available  ?? 0;

    // status attempt
    $hasRunning = isset($attempt) && $attempt && empty($attempt->end_time);
    $isFinished = isset($attempt) && $attempt && !empty($attempt->end_time);
  @endphp

  <div class="py-10">
    <div class="max-w-3xl mx-auto">

      {{-- Alert flash --}}
      @if (session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
          {{ session('error') }}
        </div>
      @endif
      @if (session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
          {{ session('success') }}
        </div>
      @endif

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
        <h3 class="text-2xl font-bold mb-6">Petunjuk Pelaksanaan Tes</h3>

        <div class="text-left space-y-2 max-w-xl mx-auto text-gray-700">
          <p>✓ Tes terdiri dari <strong>{{ $required }}</strong> soal pilihan ganda.</p>
          <p>✓ Waktu pengerjaan <strong>{{ $duration }}</strong> menit.</p>
          <p>✓ Pastikan koneksi internet stabil.</p>
          <p class="text-red-600">⚠️ Tes hanya dapat dikerjakan satu kali dan tidak dapat diulang.</p>

          {{-- Info ketersediaan soal --}}
          <p class="mt-3 text-sm">
            Bank soal aktif tersedia: <strong>{{ $available }}</strong> / {{ $required }} butir.
            @if($available < $required)
              <span class="text-red-600">(&nbsp;Belum cukup untuk memulai&nbsp;)</span>
            @endif
          </p>
        </div>

        <div class="mt-10">
          @if($hasRunning)
            {{-- Ada attempt berjalan: lanjutkan --}}
            <a href="{{ route('ppdb.portal.test.page') }}"
               class="inline-flex items-center justify-center px-8 py-4 rounded-md bg-blue-600 text-white font-semibold hover:bg-blue-700">
              Lanjutkan Tes
            </a>

          @elseif($isFinished)
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-green-50 text-green-700 border border-green-200">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17l-3.88-3.88a1 1 0 10-1.41 1.41l4.59 4.59a1 1 0 001.41 0l10-10a1 1 0 00-1.41-1.41L9 16.17z"/></svg>
              Anda sudah menyelesaikan tes ini.
              <a href="{{ route('ppdb.portal.test.result') }}" class="underline font-semibold ml-1">Lihat Hasil</a>
            </div>

          @else
            {{-- Mulai tes baru: WAJIB POST ke route start (tanpa parameter) --}}
            <form method="POST" action="{{ route('ppdb.portal.test.start') }}"
                  x-data="{submitting:false}" x-on:submit="submitting = true" class="inline-block">
              @csrf
              <button type="submit"
                      :disabled="submitting || {{ $available }} < {{ $required }}"
                      class="inline-flex items-center justify-center px-8 py-4 rounded-md text-white font-semibold
                             disabled:bg-gray-400 disabled:cursor-not-allowed
                             bg-blue-600 hover:bg-blue-700">
                <span x-show="!submitting">
                  @if ($available < $required)
                    Bank Soal Belum Siap
                  @else
                    Mulai Tes Sekarang
                  @endif
                </span>
                <span x-show="submitting">Menyiapkan tes…</span>
              </button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-app-layout>

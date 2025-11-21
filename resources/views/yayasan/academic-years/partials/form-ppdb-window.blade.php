@php
    $from = old('ppdb_window_from', optional($academicYear->ppdb_window_from)->format('Y-m-d'));
    $to   = old('ppdb_window_to',   optional($academicYear->ppdb_window_to)->format('Y-m-d'));
@endphp

<form id="ppdbWindowForm" method="POST"
      action="{{ route('yayasan.academic-years.ppdb-window.update', $academicYear) }}"
      class="space-y-5">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700">Rentang Mulai PPDB</label>
        <input type="date" name="ppdb_window_from" value="{{ $from }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <p class="text-xs text-gray-500 mt-1">Boleh dikosongkan untuk pakai aturan default.</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Rentang Selesai PPDB</label>
        <input type="date" name="ppdb_window_to" value="{{ $to }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        <p class="text-xs text-gray-500 mt-1">Harus ≥ tanggal mulai jika diisi.</p>
    </div>

    <div id="form-error" class="text-sm text-red-600 hidden mt-2"></div>
</form>

{{-- Isi tabel yang akan di-refresh via AJAX --}}
@php
    // Map angka tingkat -> label umum
    $gradeLabel = [10 => 'X', 11 => 'XI', 12 => 'XII'];
@endphp

<table class="min-w-full divide-y divide-gray-200 text-sm">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-2 text-left">Nama Biaya</th>
            <th class="px-4 py-2 text-right">Nominal</th>
            <th class="px-4 py-2 text-center">Target Tingkat</th> {{-- NEW --}}
            <th class="px-4 py-2 text-center">Jml. Tagihan</th>
            <th class="px-4 py-2 text-center">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @forelse($feeTypes as $fee)
            @php
                $tg = trim((string) $fee->target_grade_level);
                if ($tg === 'semua' || $tg === '' || $tg === '*') {
                    $targetText = 'Semua';
                } else {
                    $levels = collect(explode(',', $tg))
                        ->filter()
                        ->map(fn($v) => $gradeLabel[(int)$v] ?? trim($v))
                        ->unique()
                        ->values()
                        ->implode(', ');
                    $targetText = $levels === '' ? '—' : $levels;
                }
            @endphp
            <tr id="fee-row-{{ $fee->id }}">
                <td class="px-4 py-2">{{ $fee->name }}</td>
                <td class="px-4 py-2 text-right">Rp {{ number_format($fee->amount, 0, ',', '.') }}</td>
                <td class="px-4 py-2 text-center">{{ $targetText }}</td> {{-- NEW --}}
                <td class="px-4 py-2 text-center">{{ $fee->bills_count }}</td>
                <td class="px-4 py-2 text-center space-x-2">
                    <button onclick="editFeeType({{ $fee->id }})" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</button>
                    <span class="text-gray-300">|</span>
                    <button onclick="deleteFeeType({{ $fee->id }}, '{{ e($fee->name) }}')"
                        class="text-red-600 hover:text-red-900 font-medium @if($fee->bills_count > 0) opacity-50 cursor-not-allowed @endif"
                        @if($fee->bills_count > 0) disabled title="Tidak bisa dihapus karena sudah ada tagihan" @endif>
                        Hapus
                    </button>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada jenis biaya "Lainnya" untuk tahun ajaran ini.</td></tr>
        @endforelse
    </tbody>
</table>

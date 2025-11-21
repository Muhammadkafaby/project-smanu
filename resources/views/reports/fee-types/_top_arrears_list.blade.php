<ul class="space-y-3">
    @forelse ($topArrears as $arrear)
        <li class="flex items-center justify-between gap-4">
            <div class="flex-grow min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ $arrear->student?->full_name ?? 'Siswa tidak ditemukan' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ $arrear->student?->currentEnrollment?->studentClass?->name ?? 'Tanpa kelas' }}</p>
            </div>
            <div class="text-sm font-bold text-red-600 whitespace-nowrap">
                Rp {{ number_format($arrear->total_due, 0, ',', '.') }}
            </div>
        </li>
    @empty
        <li class="text-center text-sm text-gray-500 py-4">
            Tidak ada data tunggakan siswa pada rentang ini.
        </li>
    @endforelse
</ul>
{{-- resources/views/admin/employees/partials/employment_history.blade.php --}}

<div class="mb-4">
    <p class="text-sm text-gray-600">GTK:</p>
    <p class="font-semibold text-lg">{{ $employee->full_name }}</p>
</div>

<p class="text-sm text-gray-600 mb-2">
    Anda bisa menghapus riwayat kerja jika terjadi kesalahan input. Menghapus semua riwayat akan memungkinkan data GTK dihapus secara permanen.
</p>

<div class="overflow-x-auto border rounded-lg">
    <table class="min-w-full bg-white text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Sekolah</th>
                <th class="p-2 text-left">Status</th>
                <th class="p-2 text-left">Periode</th>
                <th class="p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($employments as $item)
                <tr>
                    <td class="p-2">{{ $item->school->name ?? 'N/A' }}</td>
                    <td class="p-2">{{ $item->is_primary ? 'Induk' : 'Non-Induk' }}</td>
                    <td class="p-2">
                        {{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }} - 
                        {{ $item->end_date ? \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') : 'Sekarang' }}
                    </td>
                    <td class="p-2 text-center">
                        <button class="text-red-600 hover:underline" onclick="deleteEmployment({{ $item->id }})">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">
                        Tidak ada riwayat penempatan kerja.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
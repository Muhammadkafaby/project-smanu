@forelse ($classes as $class)
    <tr class="class-row border-b hover:bg-blue-50 cursor-pointer" data-id="{{ $class->id }}">
        <td class="py-2 px-4">{{ $loop->iteration }}</td>
        <td class="py-2 px-4">{{ $class->major->name ?? '-' }}</td>
        <td class="py-2 px-4 font-semibold">{{ $class->name }}</td>
        <td class="py-2 px-4">{{ $class->grade_level }}</td> {{-- <-- TAMBAHKAN INI --}}
        
        </tr>
    </tr>
@empty
    <tr>
        <td colspan="3" class="text-center py-4 text-gray-500">Tidak ada data kelas.</td>
    </tr>
@endforelse
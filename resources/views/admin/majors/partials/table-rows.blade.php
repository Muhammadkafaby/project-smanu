@forelse ($majors as $major)
    <tr class="major-row border-b hover:bg-blue-50 cursor-pointer" data-id="{{ $major->id }}">
        <td class="py-2 px-4">{{ $loop->iteration }}</td>
        <td class="py-2 px-4 font-semibold">{{ $major->name }}</td>
        <td class="py-2 px-4">{{ $major->short_name }}</td>
    </tr>
@empty
    <tr>
        <td colspan="3" class="text-center py-4 text-gray-500">Belum ada jurusan.</td>
    </tr>
@endforelse
@foreach ($schools as $school)
@php $locked = in_array($school->id, $lockedIds ?? []); @endphp
<tr class="school-row border-b hover:bg-blue-50 cursor-pointer"
    data-id="{{ $school->id }}"
    data-locked="{{ $locked ? 'true' : 'false' }}">
    <td class="py-2 px-3 font-semibold">
        {{ $school->name }}
        @if($locked)
            <span class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-gray-200 text-gray-700 align-middle">TERKUNCI</span>
        @endif
        <div class="text-xs text-gray-500">
            {{ $school->address_line_1 }} {{ $school->address_line_2 }}
        </div>
    </td>
    <td class="py-2 px-3">{{ $school->npsn ?? '-' }}</td>
    <td class="py-2 px-3">{{ $school->principal_computed_name ?? '-' }}</td>
    <td class="py-2 px-3">
        @if($school->phone)<div>{{ $school->phone }}</div>@endif
        @if($school->email)<div class="text-xs text-gray-500">{{ $school->email }}</div>@endif
    </td>
    <td class="py-2 px-3 text-center text-xs text-gray-500">
        {{ $school->level_name ?? '-' }}
    </td>
</tr>
@endforeach
@if($schools->isEmpty())
<tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada data sekolah.</td></tr>
@endif

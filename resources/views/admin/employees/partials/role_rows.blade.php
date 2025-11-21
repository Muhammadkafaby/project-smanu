@php
/** @var \Illuminate\Database\Eloquent\Collection|\App\Models\EmployeeRoleAssignment[] $assignments */
@endphp

@if($assignments->isEmpty())
  <tr><td colspan="4" class="text-center text-gray-500 py-3">Belum ada riwayat role.</td></tr>
@else
  @foreach($assignments as $ra)
    <tr>
      <td class="py-2 px-3">{{ __('roles.' . $ra->role_name) }}</td>
      <td class="py-2 px-3">{{ \Carbon\Carbon::parse($ra->start_date)->format('d/m/Y') }}</td>
      <td class="py-2 px-3">
        {{ $ra->end_date ? \Carbon\Carbon::parse($ra->end_date)->format('d/m/Y') : '—' }}
      </td>
      <td class="py-2 px-3">
        <div class="flex gap-2">
          <button class="text-indigo-600" onclick="roleEdit({{ $ra->id }}, '{{ $ra->start_date }}', '{{ $ra->end_date }}')">Ubah</button>
          <button class="text-red-600" onclick="roleDelete({{ $ra->id }})">Hapus</button>
        </div>
      </td>
    </tr>
  @endforeach
@endif
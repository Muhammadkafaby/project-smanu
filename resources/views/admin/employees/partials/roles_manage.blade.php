<div class="p-4 space-y-4">
  <div class="text-sm">
    <div class="font-medium">{{ ($employee->title_prefix ? $employee->title_prefix.' ' : '').$employee->full_name.($employee->title_suffix ? ', '.$employee->title_suffix : '') }}</div>
    <div class="text-gray-500">NIK: {{ $employee->nik ?? '—' }} · NUPTK: {{ $employee->nuptk ?? '—' }}</div>
  </div>

  {{-- Form Tambah --}}
  <form method="POST" action="{{ route('admin.employees.roles.store', $employee) }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 js-roles-form">
    @csrf
    <div class="sm:col-span-2">
      <label class="block text-xs text-gray-600">Role</label>
      <select name="role_name" class="mt-1 w-full rounded border-gray-300" required>
        <option value="">— pilih —</option>
        @foreach($roles as $k => $v)
          <option value="{{ $k }}">{{ $v }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-xs text-gray-600">Mulai</label>
      <input type="date" name="start_date" value="{{ now()->toDateString() }}" class="mt-1 w-full rounded border-gray-300" required>
    </div>
    <div>
      <label class="block text-xs text-gray-600">Selesai</label>
      <input type="date" name="end_date" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div class="flex items-end">
      <button class="px-3 py-2 rounded bg-emerald-600 text-white">Tambah</button>
    </div>
  </form>

  {{-- Tabel Riwayat --}}
  <div class="overflow-x-auto">
    <table class="min-w-full bg-white">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-3 py-2 text-left">Role</th>
          <th class="px-3 py-2 text-left">Periode</th>
          <th class="px-3 py-2 text-left">Status</th>
          <th class="px-3 py-2 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @forelse($rows as $r)
          <tr>
            <td class="px-3 py-2">{{ $r->role_name }}</td>
            <td class="px-3 py-2">
              {{ \Carbon\Carbon::parse($r->start_date)->format('d/m/Y') }} –
              {{ $r->end_date ? \Carbon\Carbon::parse($r->end_date)->format('d/m/Y') : 'sekarang' }}
            </td>
            <td class="px-3 py-2">
              @if(!$r->end_date)
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700">Aktif</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Nonaktif</span>
              @endif
            </td>
            <td class="px-3 py-2 text-center space-x-2">
              {{-- Edit --}}
              <form method="POST" action="{{ route('admin.employees.roles.update', [$employee, $r]) }}" class="inline-flex items-center gap-2 js-roles-form">
                @csrf @method('PUT')
                <select name="role_name" class="rounded border-gray-300 text-sm">
                  @foreach($roles as $k => $v)
                    <option value="{{ $k }}" @selected($k === $r->role_name)>{{ $v }}</option>
                  @endforeach
                </select>
                <input type="date" name="start_date" value="{{ \Illuminate\Support\Carbon::parse($r->start_date)->toDateString() }}" class="rounded border-gray-300 text-sm">
                <input type="date" name="end_date" value="{{ $r->end_date ? \Illuminate\Support\Carbon::parse($r->end_date)->toDateString() : '' }}" class="rounded border-gray-300 text-sm">
                <button class="px-2 py-1 rounded bg-blue-600 text-white text-sm">Simpan</button>
              </form>

              {{-- Hapus --}}
              <form method="POST" action="{{ route('admin.employees.roles.destroy', [$employee, $r]) }}" class="inline js-roles-form" onsubmit="return confirm('Hapus riwayat role ini?')">
                @csrf @method('DELETE')
                <button class="px-2 py-1 rounded bg-red-600 text-white text-sm">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-3 py-4 text-center text-gray-500">Belum ada riwayat role.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
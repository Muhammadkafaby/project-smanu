<div class="p-4">
  <div class="mb-4">
    <div class="text-sm text-gray-500">Pegawai</div>
    <div class="font-semibold text-lg">{{ $displayName }}</div>
  </div>

  @isset($flashError)
    <div class="mb-3 p-3 rounded border border-red-300 bg-red-50 text-red-700">
      {{ $flashError }}
    </div>
  @endisset

  {{-- FORM TAMBAH --}}
  <form method="POST"
        action="{{ route('admin.employees.roles.store', $employee) }}"
        class="js-roles-form grid md:grid-cols-4 gap-3 items-end border rounded p-3 mb-4">
    @csrf
    <div>
      <label class="block text-sm text-gray-600">Role</label>
      <select name="role_name" required class="w-full rounded border-gray-300">
        <option value="">-- pilih role --</option>
        @foreach ($roleOptions as $r)
          <option value="{{ $r }}">{{ __('roles.' . $r->role_name) }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm text-gray-600">Tanggal Mulai</label>
      <input type="date" name="start_date" required value="{{ $today }}"
             class="w-full rounded border-gray-300">
    </div>
    <div class="md:col-span-2">
      <button class="px-4 py-2 rounded bg-emerald-600 text-white">Tambah Role</button>
      <p class="text-xs text-gray-500 mt-1">Setiap role wajib punya tanggal mulai. Beberapa role boleh aktif bersamaan.</p>
    </div>
  </form>

  {{-- RIWAYAT --}}
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-gray-100">
        <tr>
          <th class="text-left px-3 py-2">Role</th>
          <th class="text-left px-3 py-2">Mulai</th>
          <th class="text-left px-3 py-2">Berakhir</th>
          <th class="text-center px-3 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @forelse ($assignments as $a)
          <tr>
            <td class="px-3 py-2">{{ $a->role_name }}</td>
            <td class="px-3 py-2">{{ \Carbon\Carbon::parse($a->start_date)->format('d/m/Y') }}</td>
            <td class="px-3 py-2">
              @if ($a->end_date)
                {{ \Carbon\Carbon::parse($a->end_date)->format('d/m/Y') }}
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700">
                  Aktif
                </span>
              @endif
            </td>
            <td class="px-3 py-2 text-center space-x-2">
              @if (is_null($a->end_date))
                {{-- Akhiri --}}
                <form method="POST"
                      action="{{ route('admin.employees.roles.end', [$employee, $a]) }}"
                      class="js-roles-form inline-flex items-center gap-2">
                  @csrf @method('PATCH')
                  <input type="date" name="end_date" required value="{{ $today }}"
                         class="rounded border-gray-300">
                  <button class="px-3 py-1 rounded bg-gray-800 text-white text-sm">Akhiri</button>
                </form>
              @else
                {{-- Hapus --}}
                <form method="POST"
                      action="{{ route('admin.employees.roles.destroy', [$employee, $a]) }}"
                      class="js-roles-form inline-block"
                      onsubmit="return confirm('Hapus riwayat role ini?');">
                  @csrf @method('DELETE')
                  <button class="px-3 py-1 rounded bg-red-600 text-white text-sm">Hapus</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada riwayat role.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

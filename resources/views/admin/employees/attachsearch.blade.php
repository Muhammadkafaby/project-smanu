<x-app-layout> 
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl leading-tight">Cari Pegawai (Data Yayasan)</h2>
    </div>
  </x-slot>

  <div class="space-y-8">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      @if (session('success'))
        <div class="mb-4 p-3 rounded border border-green-300 bg-green-50 text-green-700">{{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="mb-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">{{ session('error') }}</div>
      @endif

      {{-- header aksi --}}
      <div class="flex flex-wrap gap-2 items-center mb-4">
        <form method="GET" class="flex gap-2">
          <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama / NIK / NUPTK"
                 class="rounded border-gray-300 w-80" autofocus />
          <button class="px-3 py-2 rounded bg-gray-800 text-white">Cari</button>
        </form>
        <a href="{{ route('admin.employees.index') }}" class="px-3 py-2 rounded border">Kembali</a>
      </div>

      @if(($q ?? '') === '')
        <div class="text-gray-500">Masukkan kata kunci untuk mencari pegawai di seluruh sekolah (data induk & non-induk).</div>
      @else
        @if($employees->isEmpty())
          <div class="text-gray-500">Tidak ditemukan pegawai yang cocok untuk: <strong>{{ $q }}</strong></div>
        @else
        <div class="overflow-x-auto">
          <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
              <tr>
                <th class="py-2 px-4 text-left">Nama</th>
                <th class="py-2 px-4 text-left">NIK</th>
                <th class="py-2 px-4 text-left">NUPTK</th>
                <th class="py-2 px-4 text-left">Sekolah Aktif</th>
                <th class="py-2 px-4 text-center">Tetapkan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($employees as $e)
                @php
                  $displayName = trim(($e->title_prefix ? $e->title_prefix.' ' : '').$e->full_name.($e->title_suffix ? ', '.$e->title_suffix : ''));
                  $primary = $e->primaryEmployment; // bisa null
                @endphp
                <tr class="border-b align-top">
                  <td class="py-2 px-4">
                    <div class="font-medium">{{ $displayName }}</div>
                    <div class="text-xs text-gray-500">{{ $e->gender === 'L' ? 'Laki-laki' : ($e->gender === 'P' ? 'Perempuan' : '-') }}</div>
                    @if($primary)
                      <div class="text-xs text-emerald-700 mt-1">
                        Induk: {{ $primary->school?->name ?? '—' }}
                      </div>
                    @endif
                  </td>
                  <td class="py-2 px-4">{{ $e->nik ?? '-' }}</td>
                  <td class="py-2 px-4">{{ $e->nuptk ?? '-' }}</td>
                  <td class="py-2 px-4">
                    @forelse($e->employments as $em)
                      <div class="text-sm">
                        {{ $em->school?->name ?? '—' }}
                        @if($em->is_primary)
                          <span class="ml-1 text-xs px-1 rounded bg-emerald-100 text-emerald-700 align-middle">Induk</span>
                        @endif
                      </div>
                    @empty
                      <span class="text-gray-400">Belum terpasang</span>
                    @endforelse
                  </td>
                  <td class="py-2 px-4 text-center">
                    <form method="POST" action="{{ route('admin.employees.attach.store') }}" class="inline-flex items-center gap-2">
                      @csrf
                      <input type="hidden" name="employee_id" value="{{ $e->id }}">
                      {{-- gunakan is_primary (boolean) agar match dengan controller --}}
                      <select name="is_primary" class="rounded border-gray-300">
                        <option value="0">Non-Induk</option>
                        <option value="1">Induk</option>
                      </select>
                      <input type="date" name="start_date" class="rounded border-gray-300" value="{{ now()->toDateString() }}">
                      <button class="px-3 py-1 rounded bg-blue-600 text-white">Tetapkan</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      @endif
    </div>
  </div>
</x-app-layout>

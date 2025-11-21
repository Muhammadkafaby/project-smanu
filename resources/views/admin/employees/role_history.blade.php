<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Riwayat Role: {{ $employee->full_name }}</h2>
  </x-slot>

  <div class="bg-white p-6 rounded shadow-sm">
    <table class="min-w-full">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-3 py-2 text-left">Role</th>
          <th class="px-3 py-2 text-left">Sekolah</th>
          <th class="px-3 py-2 text-left">Mulai</th>
          <th class="px-3 py-2 text-left">Selesai</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr class="border-b">
            <td class="px-3 py-2">{{ $r->role_name }}</td>
            <td class="px-3 py-2">{{ $r->school?->name ?? '—' }}</td>
            <td class="px-3 py-2">{{ $r->start_date?->format('d/m/Y') }}</td>
            <td class="px-3 py-2">{{ $r->end_date?->format('d/m/Y') ?? '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada riwayat.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</x-app-layout>

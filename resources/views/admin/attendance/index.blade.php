<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Laporan Absensi Siswa</h2>
    </x-slot>

    <div class="bg-white shadow sm:rounded-lg">
        <div class="p-6">
            <form method="GET" class="flex flex-wrap gap-4 mb-4">
                <input type="date" name="date" value="{{ request('date', now()->format('Y-m-d')) }}" class="rounded-md border-gray-300">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..." class="rounded-md border-gray-300">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Filter</button>
            </form>

            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full divide-y">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Siswa</th>
                            <th class="px-4 py-2 text-left">Waktu Absen</th>
                            <th class="px-4 py-2 text-center">Status</th>
                            <th class="px-4 py-2 text-right">Jarak</th>
                            <th class="px-4 py-2 text-left">Lokasi Siswa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($attendances as $att)
                        <tr>
                            <td class="px-4 py-2">{{ $att->student->full_name }} <br><span class="text-xs text-gray-500">NIS: {{ $att->student->nis }}</span></td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($att->recorded_at)->format('d M Y, H:i:s') }}</td>
                            <td class="px-4 py-2 text-center">
                                @if($att->status == 'present')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Dalam Radius</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Luar Radius</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-right">{{ $att->distance_m }} meter</td>
                            <td class="px-4 py-2">
                                <a href="https://www.google.com/maps?q={{ $att->lat }},{{ $att->lng }}" target="_blank" class="text-indigo-600 hover:underline">Lihat di Peta</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data absensi untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $attendances->links() }}</div>
        </div>
    </div>
</x-app-layout>
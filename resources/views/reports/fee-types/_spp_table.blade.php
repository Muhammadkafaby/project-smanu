<div class="overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">Bulan</th>
                <th class="px-3 py-2 text-right">Ditagih</th>
                <th class="px-3 py-2 text-right">Terbayar</th>
                <th class="px-3 py-2 text-right">Sisa</th>
                <th class="px-3 py-2 text-center">Siswa Bayar</th>
                <th class="px-3 py-2 text-center">Siswa Belum</th>
                <th class="px-3 py-2 text-left">Per Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spp['per_month'] as $row)
                <tr class="border-b">
                    <td class="px-3 py-2 font-medium">{{ \Carbon\Carbon::parse($row['month'].'-01')->translatedFormat('F Y') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($row['total_billed'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($row['total_paid'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($row['total_due'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-center">{{ $row['students_paid'] }}</td>
                    <td class="px-3 py-2 text-center">{{ $row['students_unpaid'] }}</td>
                    <td class="px-3 py-2">
                        @if(!empty($row['per_class']))
                            <details>
                                <summary class="cursor-pointer text-blue-600">Lihat</summary>
                                <div class="mt-2">
                                    <table class="min-w-full text-xs">
                                        <thead>
                                            <tr class="text-gray-600">
                                                <th class="px-2 py-1 text-left">Kelas</th>
                                                <th class="px-2 py-1 text-right">Tagih</th>
                                                <th class="px-2 py-1 text-right">Bayar</th>
                                                <th class="px-2 py-1 text-center">#Bayar</th>
                                                <th class="px-2 py-1 text-center">#Belum</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($row['per_class'] as $c)
                                                <tr>
                                                    @php $cls = $classes->firstWhere('id',$c['class_id']); @endphp
                                                    <td class="px-2 py-1">{{ $cls?->name ?? 'N/A' }}</td>
                                                    <td class="px-2 py-1 text-right">{{ number_format($c['total_billed'],0,',','.') }}</td>
                                                    <td class="px-2 py-1 text-right">{{ number_format($c['total_paid'],0,',','.') }}</td>
                                                    <td class="px-2 py-1 text-center">{{ $c['students_paid'] }}</td>
                                                    <td class="px-2 py-1 text-center">{{ $c['students_unpaid'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </details>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500 p-4">Tidak ada data SPP pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
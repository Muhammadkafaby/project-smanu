<div class="overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-3 py-2 text-left">Jenis Biaya</th>
                <th class="px-3 py-2 text-right">Ditagih</th>
                <th class="px-3 py-2 text-right">Terbayar</th>
                <th class="px-3 py-2 text-right">Sisa</th>
                <th class="px-3 py-2 text-center">Siswa Bayar</th>
                <th class="px-3 py-2 text-center">Siswa Belum</th>
                <th class="px-3 py-2 text-left">Per Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nonSpp['by_fee_type'] as $f)
                <tr class="border-b">
                    <td class="px-3 py-2 font-medium">{{ $f['fee_type_name'] }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($f['total_billed'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($f['total_paid'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-right">Rp {{ number_format($f['total_due'],0,',','.') }}</td>
                    <td class="px-3 py-2 text-center">{{ $f['students_paid'] }}</td>
                    <td class="px-3 py-2 text-center">{{ $f['students_unpaid'] }}</td>
                    <td class="px-3 py-2">
                        @if(!empty($f['per_class']))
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
                                            @foreach($f['per_class'] as $c)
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
                <tr><td colspan="7" class="text-center text-gray-500 p-4">Tidak ada data biaya lainnya pada rentang ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
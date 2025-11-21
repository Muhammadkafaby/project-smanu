@if(!empty($data) && !$data['enrollments']->isEmpty())
<table class="min-w-full text-xs">
    <thead class="bg-gray-100">
        <tr>
            <th class="py-2 px-3 text-left font-semibold text-gray-600">No</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600">Nama Siswa / NIS</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600">Jenis Biaya</th>
            <th class="py-2 px-3 text-right font-semibold text-gray-600">Total Tagihan</th>
            <th class="py-2 px-3 text-right font-semibold text-gray-600">Total Dibayar</th>
            <th class="py-2 px-3 text-right font-semibold text-gray-600">Tunggakan</th>
            <th class="py-2 px-3 text-left font-semibold text-gray-600">Keterangan</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach($data['enrollments'] as $enrollment)
            @php $rowCount = count($enrollment->fee_rows); @endphp
            @forelse($enrollment->fee_rows as $fee_row)
            <tr class="{{ $enrollment->is_arrears_exempt ? 'bg-blue-50' : '' }}">
                @if($loop->first)
                    <td class="py-2 px-3" rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">{{ $loop->parent->iteration }}</td>
                    <td class="py-2 px-3" rowspan="{{ $rowCount > 0 ? $rowCount + 1 : 1 }}">
                        {{ $enrollment->student->full_name }}
                        <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span>
                        @if($enrollment->is_arrears_exempt)
                            <span class="mt-1 inline-block text-blue-800 bg-blue-200 text-xs font-semibold px-2 py-0.5 rounded">P3KE</span>
                        @endif
                    </td>
                @endif
                <td class="py-2 px-3">{{ $fee_row->fee_name }}</td>
                <td class="py-2 px-3 text-right">{{ number_format($fee_row->billed) }}</td>
                <td class="py-2 px-3 text-right">{{ number_format($fee_row->paid) }}</td>
                <td class="py-2 px-3 text-right font-medium {{ $fee_row->arrears > 0 ? 'text-red-600' : '' }}">{{ number_format($fee_row->arrears) }}</td>
                <td class="py-2 px-3">
                    @if($fee_row->status === 'Dibebaskan')
                        <span class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">Dibebaskan</span>
                    @else
                        {{-- MODIFIKASI: Tambahkan class `text-blue-600` jika pembayaran di masa depan --}}
                        <span class="{{ $fee_row->is_future_payment ? 'font-semibold text-blue-600' : '' }}">
                            {{ $fee_row->description }}
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td class="py-2 px-3">{{ $loop->iteration }}</td>
                <td class="py-2 px-3">{{ $enrollment->student->full_name }} <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span></td>
                <td colspan="5" class="py-2 px-3 text-center text-gray-500">-- Tidak ada data tagihan --</td>
            </tr>
            @endforelse
            {{-- Baris Subtotal per Siswa --}}
            @if($rowCount > 0)
            <tr class="bg-gray-50 font-bold">
                {{-- MODIFIKASI: Hapus colspan agar alignment benar --}}
                <td class="py-1 px-3 text-right">Subtotal</td>
                <td class="py-1 px-3 text-right">{{ number_format($enrollment->total_billed) }}</td>
                <td class="py-1 px-3 text-right">{{ number_format($enrollment->total_paid) }}</td>
                <td class="py-1 px-3 text-right">{{ number_format($enrollment->total_arrears) }}</td>
                <td class="py-1 px-3"></td>
            </tr>
            @endif
        @endforeach
    </tbody>
    <tfoot class="bg-gray-200 font-bold text-sm">
        <tr>
            <td class="py-2 px-3 text-right" colspan="3">GRAND TOTAL</td>
            <td class="py-2 px-3 text-right">{{ number_format($data['grand_total_billed']) }}</td>
            <td class="py-2 px-3 text-right">{{ number_format($data['grand_total_paid']) }}</td>
            <td class="py-2 px-3 text-right">{{ number_format($data['grand_total_arrears']) }}</td>
            <td class="py-2 px-3"></td>
        </tr>
    </tfoot>
</table>
@endif
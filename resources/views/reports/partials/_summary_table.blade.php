{{-- File: resources/views/reports/partials/_summary_table.blade.php --}}

<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Biaya</th>
            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tunai</th>
            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Transfer</th>
            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-100">Jml. Transaksi</th>
            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-yellow-100">Pemb. Historis</th>
            <th scope="col" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-100">Jumlah Total</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @forelse ($summary as $item)
            @php
                $totalLangsung = $item->total_tunai + $item->total_transfer;
                $jumlahTotal = $totalLangsung + $item->total_historis;
            @endphp
            <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->fee_type_name }}</td>
                <td class="px-4 py-3 text-sm text-gray-500 text-right">Rp {{ number_format($item->total_tunai, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-500 text-right">Rp {{ number_format($item->total_transfer, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-800 text-right font-semibold bg-gray-50">Rp {{ number_format($totalLangsung, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-800 text-right font-semibold bg-yellow-50">Rp {{ number_format($item->total_historis, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-900 text-right font-bold bg-blue-50">Rp {{ number_format($jumlahTotal, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-gray-500">Tidak ada data untuk rentang waktu yang dipilih.</td>
            </tr>
        @endforelse
    </tbody>
    @if($summary->isNotEmpty())
        @php
            $totalLangsungGrand = $grandTotals['tunai'] + $grandTotals['transfer'];
            $jumlahTotalGrand = $totalLangsungGrand + $grandTotals['historis'];
        @endphp
        <tfoot class="bg-gray-100">
            <tr class="font-bold">
                <td class="px-4 py-3 text-right text-sm text-gray-700">TOTAL</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">Rp {{ number_format($grandTotals['tunai'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">Rp {{ number_format($grandTotals['transfer'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-800 bg-gray-200">Rp {{ number_format($totalLangsungGrand, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-800 bg-yellow-200">Rp {{ number_format($grandTotals['historis'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-900 bg-blue-200">Rp {{ number_format($jumlahTotalGrand, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>
<div class="overflow-x-auto border rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jenis Tagihan</th>
                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200 text-sm">
            @forelse($bills as $bill)
                <tr>
                    <td class="px-4 py-2 whitespace-nowrap">
                        {{ $bill->feeType->name }}
                        @if ($bill->feeType->type === 'bulanan')
                            <span class="text-xs text-gray-500">- {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-center">{{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-center">
                        
                        {{-- ▼▼▼ TAMBAHKAN KONDISI BARU DI SINI ▼▼▼ --}}
                        @if($bill->status == 'dibebaskan')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Dibebaskan
                            </span>
                        @elseif($bill->status == 'lunas')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Lunas
                            </span>
                        @elseif($bill->status == 'dicicil')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Dicicil
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Belum Dibayar
                            </span>
                        @endif
                        {{-- ▲▲▲ AKHIR DARI PENAMBAHAN KONDISI ▲▲▲ --}}

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-3 text-center text-gray-500">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
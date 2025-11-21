@php
    $groupedPayments = $payments->groupBy('receipt_number');
    $totalHistory = 0;
@endphp

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">No. Kwitansi</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Uraian Pembayaran</th>
                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($groupedPayments as $receiptNumber => $paymentGroup)
                @php
                    $firstPayment = $paymentGroup->first();
                    $totalHistory += $paymentGroup->sum('amount_paid');
                @endphp
                @foreach($paymentGroup as $index => $payment)
                    <tr>
                        @if($index === 0)
                            <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $paymentGroup->count() }}">
                                {{ \Carbon\Carbon::parse($firstPayment->payment_date)->format('d/m/Y') }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $paymentGroup->count() }}">
                                {{ $receiptNumber }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $paymentGroup->count() }}">
                                {{ $firstPayment->student->full_name }}
                                <p class="text-xs text-gray-500">NIS: {{ $firstPayment->student->nis }}</p>
                            </td>
                        @endif

                        <td class="px-3 py-2 whitespace-nowrap">
                            {{ $payment->bill->feeType->name }}
                            @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month && $payment->bill->period_year)
                                <span class="text-xs text-gray-500">
                                    ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                                </span>
                            @endif
                            <p class="text-xs text-gray-400">TA: {{ $payment->bill->academicYear->name ?? '' }}</p>
                        </td>

                        <td class="px-3 py-2 whitespace-nowrap text-right">
                            Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                        </td>

                        @if($index === 0)
                            <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $paymentGroup->count() }}">
                                {{ $firstPayment->user->name }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap text-center align-top" rowspan="{{ $paymentGroup->count() }}">
                                <a href="{{ route('payments.receipt', $receiptNumber) }}" class="text-indigo-600 hover:text-indigo-900">Cetak</a>
                            </td>
                        @endif
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="7" class="text-center py-3">Tidak ada data pembayaran untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="bg-gray-50 font-bold">
                <td colspan="4" class="px-3 py-2 text-right">Total</td>
                <td class="px-3 py-2 text-right">Rp {{ number_format($totalHistory, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</div>

@if ($payments instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4">
        {{-- penting: link tetap normal, akan di-hijack JS untuk AJAX --}}
        {{ $payments->links() }}
    </div>
@endif

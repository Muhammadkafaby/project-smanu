@extends('portal.layout')

@section('content')
    <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">
        Riwayat Pembayaran
    </h3>

    <div class="space-y-4">
        @forelse($paymentsGrouped as $receiptNumber => $payments)
            @php $firstPayment = $payments->first(); @endphp
            <div class="border rounded-lg shadow-sm">
                <div class="bg-gray-50 p-3 flex justify-between items-center rounded-t-lg">
                    <div>
                        <span class="font-semibold">No. Kwitansi: {{ $receiptNumber }}</span>
                        <span class="text-sm text-gray-600 ml-4">
                            Tanggal: {{ \Carbon\Carbon::parse($firstPayment->payment_date)->isoFormat('D MMMM YYYY') }}
                        </span>
                    </div>
                    <a href="{{ route('payments.receipt', $receiptNumber) }}" class="text-sm text-indigo-600 hover:underline">
                        Unduh Kwitansi
                    </a>
                </div>
                <table class="min-w-full">
                    <tbody class="divide-y">
                        @foreach($payments as $payment)
                            <tr class="text-sm">
                                <td class="p-3">
                                    {{ $payment->bill->feeType->name }}
                                    @if($payment->bill->feeType->type == 'bulanan')
                                        <span class="text-xs text-gray-500">
                                            ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-right font-medium">
                                    Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <p class="text-center text-gray-500">Belum ada riwayat pembayaran.</p>
        @endforelse
    </div>
@endsection
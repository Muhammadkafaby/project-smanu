@extends('portal.layout')

@section('content')
    <div class="mb-6">
        <p class="font-bold">Total Tunggakan Keseluruhan:</p>
        <p class="text-2xl text-red-500 font-bold">
            Rp {{ number_format($totalArrears, 0, ',', '.') }}
        </p>
    </div>

    <div class="overflow-x-auto border rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Tagihan</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Sisa Tagihan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($unpaidBills as $bill)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            {{ $bill->feeType->name }}
                            @if ($bill->feeType->type === 'bulanan')
                                - {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-red-500">
                            Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                            {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Selamat, Anda tidak memiliki tunggakan!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
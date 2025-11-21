{{-- File: resources/views/reports/partials/_transactions_table.blade.php --}}

@php
    // Kita tidak lagi mengelompokkan di sini, karena paginasi sudah menangani datanya per baris.
    // Kita akan cek secara manual di dalam loop.
    $lastReceiptNumber = null;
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
                @if($showActions ?? true)
                    <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($payments as $payment)
                <tr>
                    @if ($payment->receipt_number !== $lastReceiptNumber)
                        {{-- Ini adalah baris pertama dari sebuah grup transaksi baru --}}
                        @php
                            // Hitung rowspan berdasarkan sisa item di grup ini yang ada di halaman saat ini
                            $rowspanCount = $payments->where('receipt_number', $payment->receipt_number)->count();
                        @endphp
                        <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d/m/Y') }}
                        </td>
                        <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                            {{ $payment->receipt_number }}
                        </td>
                        <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                            {{ $payment->student->full_name }}
                            <p class="text-xs font-semibold" style="color: #16a34a;">
                                {{ $payment->student->enrollments->first()?->studentClass?->name ?? 'Tanpa Kelas' }}
                            </p>
                        </td>
                    @endif

                    <td class="px-3 py-4">
                        {{ $payment->bill->feeType->name }}
                        @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month)
                            <span class="text-xs text-gray-500">({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})</span>
                        @endif
                        @if($payment->bill->academic_year_id != $activeAcademicYearId)
                            <span class="ml-1 text-xs font-semibold text-red-600">(Tunggakan)</span>
                        @endif
                    </td>
                    <td class="px-3 py-4 text-right whitespace-nowrap">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>

                    @if ($payment->receipt_number !== $lastReceiptNumber)
                        <td class="px-3 py-4 align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                            {{ $payment->user->name }}
                        </td>
                        @if($showActions ?? true)
                            <td class="px-3 py-4 text-center align-top whitespace-nowrap" rowspan="{{ $rowspanCount }}">
                                <a href="{{ route('payments.receipt', $payment->receipt_number) }}" class="text-indigo-600 hover:text-indigo-900">Cetak</a>
                            </td>
                        @endif
                    @endif
                </tr>
                @php $lastReceiptNumber = $payment->receipt_number; @endphp
            @empty
                <tr><td colspan="{{ ($showActions ?? true) ? '7' : '6' }}" class="text-center py-5 text-gray-500">Tidak ada data transaksi yang cocok dengan filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Tampilkan link Paginasi --}}
<div class="mt-4" id="transactions-pagination">
    {{ $payments->onEachSide(1)->withQueryString()->links() }}
</div>
@php
    // SAFE DEFAULTS utk argumen include yg opsional
    $pageCount            = isset($pageCount) && is_numeric($pageCount) ? (int) $pageCount : 1;
    $pageNumber           = isset($pageNumber) && is_numeric($pageNumber) ? (int) $pageNumber : 1;
    $isLastPageForMethod  = isset($isLastPageForMethod) ? (bool) $isLastPageForMethod : true;
    $isLastPage           = isset($isLastPage) ? (bool) $isLastPage : true;
    $startCounter         = isset($startCounter) && is_numeric($startCounter) ? (int) $startCounter : 1;
    if (!isset($paymentsGrouped) || !($paymentsGrouped instanceof \Illuminate\Support\Collection)) {
        $paymentsGrouped = collect();
    }
@endphp
@if($paymentsGrouped->isNotEmpty())

<div class="section-title">PENERIMAAN METODE {{ $method }}</div>
<table class="payment-details-table">
    <thead>
        <tr>
            <th style="width: 4%; font-size: 8pt;">Waktu</th>
            <th style="width: 8%;">Kwitansi</th>
            <th style="width: 12%;">Kelas</th>
            <th>Nama Siswa</th>
            <th>Uraian</th>
            <th style="width: 14%;" class="text-right">Jumlah</th>
            <th style="width: 11%;">Petugas</th>
        </tr>
    </thead>
    <tbody>
    @php
        // subtotal halaman ini
        $pageSubtotal = 0;
        foreach ($paymentsGrouped as $group) {
            $pageSubtotal += $group->sum('amount_paid');
        }
    @endphp

    @forelse($paymentsGrouped as $receiptKey => $group)
        <tbody class="transaction-group">
            @php 
                $firstPayment = $group->first();
                $rowspanCount = $group->count(); // jumlah item yg tampil bareng di halaman ini
            @endphp

            @foreach($group as $payment)
                <tr>
                    @if($loop->first)
                        <td class="text-center" rowspan="{{ $rowspanCount }}" style="font-size: 8pt;">
                            {{ \Carbon\Carbon::parse($firstPayment->created_at)->format('H:i') }}
                        </td>

                        <td rowspan="{{ $rowspanCount }}" style="font-size: 9pt; text-align: center;">
                            {{ substr($firstPayment->receipt_number, -4) }}
                        </td>

                        <td rowspan="{{ $rowspanCount }}">
                            @php $latestEnrollment = $firstPayment->student->enrollments->first(); @endphp
                            {{ $latestEnrollment?->studentClass?->name ?? 'N/A' }}
                        </td>

                        <td rowspan="{{ $rowspanCount }}">
                            @php
                                $fullName = $firstPayment->student->full_name;
                                $words = explode(' ', $fullName);
                                $formattedName = $fullName;
                                if (count($words) > 3) {
                                    $firstThreeWords = array_slice($words, 0, 3);
                                    $remainingWords = array_slice($words, 3);
                                    $initials = '';
                                    foreach ($remainingWords as $word) {
                                        if (!empty($word)) $initials .= ' '.strtoupper(substr($word, 0, 1)).'.';
                                    }
                                    $formattedName = implode(' ', $firstThreeWords) . $initials;
                                }
                            @endphp
                            {{ $formattedName }}
                        </td>
                    @endif

                    <td>
                        {{ $payment->bill->feeType->name }}
                        @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month)
                            <span style="font-size: 8pt; color:#555;">
                                ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                            </span>
                        @endif

                        @if(isset($activeAcademicYearId) && (int)$payment->bill->academic_year_id !== (int)$activeAcademicYearId)
                            <span style="font-size:8pt; font-weight:600; color:#dc2626;">(Tgk)</span>
                        @endif
                    </td>

                    <td class="text-right">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>

                    @if($loop->first)
                        <td rowspan="{{ $rowspanCount }}">
                            @php
                                $officerFullName = trim($firstPayment->user->name ?? '');
                                $words = preg_split('/\s+/', $officerFullName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                                $abbr = $officerFullName;
                                if (count($words) > 1) {
                                    $abbr = $words[0];
                                    for ($i=1; $i<count($words); $i++) {
                                        $abbr .= ' '.strtoupper(mb_substr($words[$i],0,1)).'.';
                                    }
                                }
                                $display = (mb_strlen($abbr) > 10)
                                    ? trim($words[0].(isset($words[1]) ? ' '.strtoupper(mb_substr($words[1],0,1)).'.' : ''))
                                    : $abbr;
                                if (mb_strlen($display) > 10) $display = $words[0] ?? $abbr;
                            @endphp
                            {{ $display }}
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    @empty
        <tbody class="transaction-group">
            <tr><td colspan="7" class="text-center">Tidak ada pembayaran {{ strtolower($method) }} hari ini.</td></tr>
        </tbody>
    @endforelse
    </tbody>

    <tfoot>
        {{-- SUB JUMLAH hanya jika tabel metode ini terpecah > 1 halaman --}}
        @if(($pageCount ?? 1) > 1)
            <tr class="font-bold">
                <td colspan="5" class="text-right">SUB JUMLAH {{ $pageNumber }}</td>
                <td class="text-right">Rp {{ number_format($pageSubtotal, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @endif

        @if($isLastPageForMethod)
            @if(($pageCount ?? 1) > 1)
                <tr class="font-bold">
                    <td colspan="5" class="text-right">
                        TOTAL PENERIMAAN {{ $method }} (Akumulasi dari {{ $pageCount }} Halaman)
                    </td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @else
                <tr class="font-bold">
                    <td colspan="5" class="text-right">TOTAL PENERIMAAN {{ $method }}</td>
                    <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        @endif
    </tfoot>
</table>

@if(!$isLastPage)
    <div class="page-break"></div>
@endif
@endif

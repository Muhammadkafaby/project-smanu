<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Bukti Pembayaran - {{ $payment->receipt_number }}</title>
    <style>
        @page { margin: 2mm 13mm 3mm 13mm; }
        body { font-family: 'Helvetica', Arial, sans-serif; color: #333; font-size: 13pt; line-height: 1; }
        table { width: 100%; border-collapse: collapse; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .kop-surat-wrapper { text-align: center; border-bottom: 3px double black; padding-bottom: 8px; margin-bottom: 17px; }
        .kop-surat-table td { vertical-align: middle; border: none; }
        .kop-logo { width: 80px; text-align: center; }
        .kop-logo img { max-width: 120%; max-height: 70px; }
        .kop-text { text-align: center; line-height: 1; font-size: 12pt; }
        .kop-text * { margin: 0; padding: 0; }
        .title { font-size: 14pt; font-weight: bold; text-decoration: underline; text-align: center; margin-bottom: 17px; }
        .info-table { width: 100%; margin-bottom: 12px; }
        .info-table td { padding: 1.5px 0; vertical-align: top; }
        .content-table { width: 100%; margin-top: 8px; page-break-inside: auto; }
        .content-table tr { page-break-inside: avoid; }
        .content-table th, .content-table td { border: 1px solid #888; padding: 5px 7px; text-align: left; }
        .content-table th { background-color: #f2f2f2; text-align: center; }
        .section-h { margin-top: 20px; font-size: 14pt; font-weight: bold; margin-bottom: 5px; page-break-before: auto; }
        .sign-qr-table { margin-top: 20px; width: 100%; page-break-inside: avoid; }
        .sign-qr-table td { vertical-align: top; border: none; width: 50%; }
        .sign-left { text-align: center; }
        .qr-right { text-align: right; }
        .note { margin-top: 0px; font-size: 8pt; color: #555; text-align: left; page-break-inside: avoid; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
<main id="content">
    {{-- KOP SURAT --}}
    <div class="kop-surat-wrapper">
        <table class="kop-surat-table">
            <tr>
                <td class="kop-logo">@if(isset($logoLeft))<img src="{{ $logoLeft }}" alt="Logo Kiri">@endif</td>
                <td class="kop-text">
                    @forelse($identityLines as $line)
                        {!! $line->text !!}
                    @empty
                        <h3>{{ $school->name ?? 'Nama Sekolah' }}</h3>
                    @endforelse
                </td>
                <td class="kop-logo">@if(isset($logoRight))<img src="{{ $logoRight }}" alt="Logo Kanan">@endif</td>
            </tr>
        </table>
    </div>

    <h2 class="title">BUKTI PEMBAYARAN</h2>
    <table class="info-table">
        <tr>
            <td style="width:20%;"><strong>No. Kwitansi</strong></td>
            <td style="width:35%;">: {{ $payment->receipt_number }}</td>
            <td style="width:13%;"><strong>Metode</strong></td>
            <td>: {{ ucfirst($payment->payment_method) }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td>: {{ \Carbon\Carbon::parse($payment->payment_date)->isoFormat('D MMMM YYYY') }}</td>
            <td><strong>NIS</strong></td>
            <td>: {{ $header['nis'] }}</td>
        </tr>
        <tr>
            <td><strong>Petugas</strong></td>
            <td>: {{ $officerNameWithTitle }}</td>
            <td><strong>Kelas</strong></td>
            <td>: {{ $header['class_name'] }}</td>
        </tr>
        <tr>
            <td><strong>Nama Siswa</strong></td>
            <td colspan="3">: <strong>{{ $header['student_name'] }}</strong></td>
        </tr>
    </table>

    @php $paymentOffset = 0; $arrearsOffset = 0; @endphp

    @foreach($contentPages as $pageIndex => $pageItems)
        @php
            $paymentsOnThisPage = $pageItems->where('type', 'payment');
            $arrearsOnThisPage  = $pageItems->where('type', 'arrear');
        @endphp

        {{-- 1) PEMBAYARAN --}}
        @if($paymentsOnThisPage->isNotEmpty())
            <h4 class="section-h">{{ $paymentOffset === 0 ? 'Rincian Pembayaran' : 'Rincian Pembayaran (Lanjutan)' }}</h4>
            <table class="content-table">
                <thead>
                <tr>
                    <th class="text-center" style="width:7%;">No</th>
                    <th>Keterangan</th>
                    <th class="text-right" style="width:28%;">Jumlah</th>
                </tr>
                </thead>
                <tbody>
                @foreach($paymentsOnThisPage as $item)
                    <tr>
                        <td class="text-center">{{ $paymentOffset + $loop->iteration }}</td>
                        <td>
                            {{ $item['data']->bill->feeType->name ?? 'Pembayaran' }}
                            @if(($item['data']->bill->feeType->type ?? null) === 'bulanan' && $item['data']->bill->period_month)
                                ({{ \Carbon\Carbon::create($item['data']->bill->period_year, $item['data']->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
                            @endif
                        </td>
                        <td class="text-right">Rp {{ number_format((float) $item['data']->amount_paid, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                @if($paymentPageCount > 1)
                    <tr class="font-bold">
                        <th colspan="2" class="text-right">Subtotal <i>Pembayaran</i> Halaman Ini</th>
                        <th class="text-right">Rp {{ number_format($paymentsOnThisPage->sum('data.amount_paid'), 0, ',', '.') }}</th>
                    </tr>
                @endif
                @if($pageIndex === $lastPaymentPageIndex)
                    <tr class="font-bold" style="background-color:#e0e0e0;">
                        <th colspan="2" class="text-right">Total Dibayar</th>
                        <th class="text-right">Rp {{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}</th>
                    </tr>
                @endif
                </tfoot>
            </table>
            @php $paymentOffset += $paymentsOnThisPage->count(); @endphp
        @endif

        {{-- 2) TUNGGAKAN --}}
        @if($arrearsOnThisPage->isNotEmpty())
            <h4 class="section-h">Tunggakan per {{ \Carbon\Carbon::parse($payment->payment_date)->isoFormat('D MMMM YYYY') }}</h4>
            <table class="content-table">
                <thead>
                <tr>
                    <th class="text-center" style="width:7%;">No</th>
                    <th>Keterangan Tunggakan</th>
                    <th class="text-right" style="width:28%;">Jumlah</th>
                </tr>
                </thead>
                <tbody>
                @foreach($arrearsOnThisPage as $item)
                    <tr>
                        <td class="text-center">{{ $arrearsOffset + $loop->iteration }}</td>
                        <td>{{ $item['data']->name }}</td>
                        <td class="text-right">Rp {{ number_format($item['data']->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                @if($arrearsPageCount > 1)
                    <tr class="font-bold">
                        <th colspan="2" class="text-right">Subtotal <i>Tunggakan</i> Halaman Ini</th>
                        <th class="text-right">Rp {{ number_format(collect($pageItems)->where('type','arrear')->sum('data.amount'), 0, ',', '.') }}</th>
                    </tr>
                @endif
                @if($pageIndex === $lastArrearsPageIndex)
                    <tr class="font-bold" style="background-color:#e0e0e0;">
                        <th colspan="2" class="text-right">Total Tunggakan</th>
                        <th class="text-right">Rp {{ number_format($snapshotArrears['total'], 0, ',', '.') }}</th>
                    </tr>
                @endif
                </tfoot>
            </table>
            @php $arrearsOffset += $arrearsOnThisPage->count(); @endphp
        @endif

        {{-- 3) FOOTER + NOMOR HALAMAN DI BAWAH QR --}}
        @if($loop->last)
            @include('payments.partials._receipt_footer_full', [
                'pageIndex'  => $pageIndex,
                'totalPages' => $totalPages,
            ])
        @else
            @include('payments.partials._receipt_footer_simple', [
                'pageIndex'  => $pageIndex,
                'totalPages' => $totalPages,
            ])
            <div class="page-break"></div>
        @endif
    @endforeach
</main>
</body>
</html>

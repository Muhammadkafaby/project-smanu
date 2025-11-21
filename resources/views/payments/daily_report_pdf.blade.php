{{-- resources/views/payments/daily_report_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran Harian</title>
    <style>
        /* ==== KERTAS & DASAR ==== */
        @page {
            size: A4;
            margin: 4mm 4mm 3mm 10mm; /* atas kanan bawah kiri */
        }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10pt; color: #0d0d0d; }
        table { width: 100%; border-collapse: collapse; }
        .page-break { page-break-after: always; }

        /* ==== KOP (hanya halaman pertama) ==== */
        .header-container { display: flex; justify-content: center; align-items: center; margin-bottom: 12px; }
        .kop-surat      { width: 100%; max-width: 900px; text-align: center; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo  { width: 90px; text-align: center; }
        .kop-logo img { max-height: 75px; width: auto; }
        .kop-text  { text-align: center; line-height: 1; }
        .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; margin-top: 0px; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; margin-bottom: 2px }

        /* ==== JUDUL & TANGGAL ==== */
        .report-title { text-align: center; font-size: 14px; font-weight: bold; margin: 0 0 6px 0; text-transform: uppercase; }
        .report-date  { text-align: center; font-size: 12px; margin: 0 0 8px 0; }

        /* ==== TABEL TRANSAKSI / SUMMARY (kita restore style lama) ==== */
        .section-title { font-size: 13px; font-weight: bold; margin: 10px 0 6px 0; }

        .payment-details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;         /* >>> jarak antar tabel */
            font-size: 10pt;
        }
        .payment-details-table th,
        .payment-details-table td {
            border: 1px solid #040404;   /* >>> border kembali tampil */
            padding: 4px 5px;            /* >>> ruang sel sedikit lega */
            vertical-align: top;
            text-align: left;
        }
        .payment-details-table th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .summary-table {
            width: 60%;
            border-collapse: collapse;
            font-size: 9pt;
            margin-top: 6px;
            margin-bottom: 12px;         /* >>> beri jeda dari tanda tangan */
        }
        .summary-table th, .summary-table td {
            border: 1px solid #090909;
            padding: 5px;
            vertical-align: top;
        }
        .summary-table th { background-color: #f2f2f2; }

        /* ==== TANDA TANGAN + NOMOR HALAMAN ==== */
        .signatures { page-break-inside: avoid; margin-top: 3px; }
        .signatures table { border: none; width: 100%; }
        .signatures td { border: none; width: 50%; text-align: center; vertical-align: top; padding: 4mm 2mm; }
        .sig-gap { height: 12mm; }
        .u { text-decoration: underline; font-weight: bold; }
        .pagenum { font-size: 9pt; text-align: right; margin-top: 0mm; }

        /* ==== UTIL ==== */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
@php
    // Guard biar nggak kosong karena null
    $pages = $pages ?? [];
    if (!is_array($pages)) $pages = (array) $pages;
    $totalPages = is_countable($pages) ? count($pages) : 0;
    if ($totalPages < 1) $totalPages = 1;

    // hitung total chunk per metode untuk logic SUBTOTAL/TOTAL di partial
    $methodChunkTotals = ['TUNAI' => 0, 'TRANSFER' => 0];
    foreach ($pages as $p) {
        $secs = $p['sections'] ?? [];
        if (!is_array($secs)) continue;
        foreach ($secs as $sec) {
            if (($sec['type'] ?? null) === 'payments') {
                $m = strtoupper($sec['payload']['method'] ?? '');
                if (isset($methodChunkTotals[$m])) $methodChunkTotals[$m] += 1;
            }
        }
    }
    $methodChunkIndex = ['TUNAI' => 0, 'TRANSFER' => 0];
    $toCollection = fn($v) => $v instanceof \Illuminate\Support\Collection ? $v : collect($v ?? []);
@endphp

<main>
@foreach ($pages as $pi => $page)
    {{-- Header hanya di halaman pertama --}}
    @if($pi === 0)
        <div class="header-container">
            <div class="kop-surat">
                <table class="kop-surat-table">
                    <tr>
                        <td class="kop-logo">
                            @if(!empty($logoKiriBase64))
                                <img src="{{ $logoKiriBase64 }}" alt="Logo Kiri">
                            @endif
                        </td>
                        <td class="kop-text">
                            @if(isset($school) && $school && method_exists($school,'identityLines'))
                                @foreach($school->identityLines as $line)
                                    {!! $line->text !!}
                                @endforeach
                            @else
                                <h3>{{ $school->name ?? 'Nama Sekolah' }}</h3>
                            @endif
                        </td>
                        <td class="kop-logo">
                            @if(!empty($logoKananBase64))
                                <img src="{{ $logoKananBase64 }}" alt="Logo Kanan">
                            @endif
                        </td>
                    </tr>
                </table>
                <div class="kop-divider"></div>
                <div class="kop-divider-thin"></div>
            </div>
        </div>

        <div class="report-title">LAPORAN PEMBAYARAN HARIAN</div>
        <div class="report-date">Tanggal: {{ $reportDate->translatedFormat('d F Y') }}</div>
    @endif

    @php
        $sections = $page['sections'] ?? [];
        if (!is_array($sections)) $sections = [];
    @endphp

    @foreach ($sections as $s)
        @php $type = $s['type'] ?? null; @endphp

        @if ($type === 'payments')
            @php
                $payload   = $s['payload'] ?? [];
                $method    = strtoupper($payload['method'] ?? '');
                $groupsArr = $payload['groups'] ?? [];
                $groupsCol = $toCollection($groupsArr);

                $methodChunkIndex[$method] += 1;
                $pageCountForMethod = max(1, (int)($methodChunkTotals[$method] ?? 1));
                $thisChunkIndex     = $methodChunkIndex[$method];
                $isLastChunkForMethod = ($thisChunkIndex === $pageCountForMethod);

                $totalForMethod = ($method === 'TUNAI')
                                ? ($totalCashPayments ?? 0)
                                : (($method === 'TRANSFER') ? ($totalTransferPayments ?? 0) : 0);
            @endphp

            @include('payments.partials.payment_table', [
                'paymentsGrouped'      => $groupsCol,
                'total'                => $totalForMethod,
                'method'               => $method,
                'startCounter'         => 1,
                'isLastPage'           => true,                 {{-- biar partial tidak menambah page-break internal --}}
                'isLastPageForMethod'  => $isLastChunkForMethod,
                'pageNumber'           => $thisChunkIndex,
                'pageCount'            => $pageCountForMethod,
                'activeAcademicYearId' => $activeAcademicYearId ?? null,
            ])
        @elseif ($type === 'summary')
            @include('payments.partials.summary_table', [
                'mergedSummary'         => $mergedSummary ?? collect(),
                'totalCashPayments'     => $totalCashPayments ?? 0,
                'totalTransferPayments' => $totalTransferPayments ?? 0,
                'totalTodaysPayments'   => $totalTodaysPayments ?? 0,
            ])
        @endif
    @endforeach

    {{-- Tanda tangan + nomor halaman (selalu ada di setiap halaman) --}}
   <div class="signatures">
    {{-- ========================================================== --}}
    {{-- LOGIKA TANDA TANGAN DINAMIS --}}
    {{-- ========================================================== --}}
    <table>
        {{-- Jika yang mencetak adalah Staf Keuangan ($officerName ada isinya) --}}
        @if($officerName)
            <tr>
                {{-- KIRI: Tanda Tangan Bendahara --}}
                <td>
                    <div>Mengetahui,</div>
                    <div>Bendahara</div>
                    <div class="sig-gap"></div>
                    <div class="u">{{ $treasurerName }}</div>
                </td>
                {{-- KANAN: Tanda Tangan Staf Keuangan --}}
                <td>
                    <div>{{ $school->address_line_2 ?? 'Kota' }}, {{ $reportDate->translatedFormat('d F Y') }}</div>
                    <div>Staf Keuangan</div>
                    <div class="sig-gap"></div>
                    <div class="u">{{ $officerName }}</div>
                </td>
            </tr>
        {{-- Jika yang mencetak adalah Bendahara (Tampilan seperti semula) --}}
        @else
            <tr>
                {{-- KIRI: Tanda Tangan Kepala Sekolah --}}
                <td>
                    <div>Mengetahui,</div>
                    <div>Kepala Sekolah</div>
                    <div class="sig-gap"></div>
                    <div class="u">{{ $headmasterName }}</div>
                </td>
                {{-- KANAN: Tanda Tangan Bendahara --}}
                <td>
                    <div>{{ $school->address_line_2 ?? 'Kota' }}, {{ $reportDate->translatedFormat('d F Y') }}</div>
                    <div>Bendahara</div>
                    <div class="sig-gap"></div>
                    <div class="u">{{ $treasurerName }}</div>
                </td>
            </tr>
        @endif
    </table>
    {{-- ========================================================== --}}

    <div class="pagenum">
        Laporan Penerimaan Pembayaran Harian Tanggal {{ $reportDate->translatedFormat('d F Y') }}
        — Halaman {{ $pi + 1 }} dari {{ $totalPages }}
    </div>
</div>

    @if(($pi + 1) < $totalPages)
        <div class="page-break"></div>
    @endif
@endforeach
</main>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Vertikal - {{ $selectedClass->name }}</title>
    <style>
        @page { margin: 7mm 5mm 5mm 13mm; } /* Beri margin atas bawah */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #020202; }
        .page-break { page-break-after: always; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        .header-container { text-align: center; margin-bottom: 12px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; } .kop-logo img { max-height: 70px; width: auto; }
        .kop-text { line-height: 1.1; font-size: 12px;} .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; }

        .report-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }

        table.main-table { width: 100%; border-collapse: collapse; }
        .main-table th, .main-table td { border: 1px solid #888; padding: 3px; vertical-align: middle; }
        .main-table th { background-color: #f2f2f2; font-weight: bold; font-size: 10px; }
        .main-table tbody tr.subtotal-row { background-color: #f0f0f0; font-weight: bold; }
        .main-table tfoot tr { background-color: #e0e0e0; font-weight: bold; font-size: 10px; }
        .main-table .exempted-badge { font-weight: bold; color: #065f46; }
        .main-table .p3ke-row { background-color: #eef8ff; }

        .footer { width: 100%; text-align: right; font-size: 10px; margin-top: 10px; }

        .signatures { margin-top: 10px; width: 100%; page-break-inside: avoid; }
        .signatures p {
            margin: 0; /* Menghilangkan margin atas dan bawah */
            padding: 0; /* Menghilangkan padding jika ada */
            line-height: 1.1; /* Mengatur jarak antar baris, sesuaikan jika perlu */
        }
        .signatures table { width: 100%; border: none; }
        .signatures td { width: 50%; text-align: center; border: none; padding: 0 1px; }
        .sig-space { height: 40px; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>
    @foreach($pages as $page)
        @if($loop->first)
            <header class="header-container">
                <table class="kop-surat-table">
                     <tr>
                        <td class="kop-logo">@if($logoKiriBase64)<img src="{{ $logoKiriBase64 }}">@endif</td>
                        <td class="kop-text">
                            @foreach($selectedSchool->identityLines as $line){!! $line->text !!}@endforeach
                        </td>
                        <td class="kop-logo">@if($logoKananBase64)<img src="{{ $logoKananBase64 }}">@endif</td>
                    </tr>
                </table>
                <div class="kop-divider"></div>
                <div class="kop-divider-thin"></div>
            </header>
            <div class="report-title">
                REKAPITULASI KEUANGAN SISWA TAHUN AJARAN {{ $selectedYear->name }} <br>
                KELAS: {{ $selectedClass->name }}
            </div>
        @endif

        <table class="main-table">
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 20%;">Nama Siswa / NIS</th>
                    <th style="width: 15%;">Jenis Biaya</th>
                    <th style="width: 12%;">Total Tagihan</th>
                    <th style="width: 12%;">Total Dibayar</th>
                    <th style="width: 12%;">Tunggakan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($page['enrollments_chunk'] as $enrollment)
                    @php 
                        $rowCount = count($enrollment->fee_rows); 
                        $chunkSubtotalBilled = collect($enrollment->fee_rows)->sum('billed');
                        $chunkSubtotalPaid = collect($enrollment->fee_rows)->sum('paid');
                        $chunkSubtotalArrears = collect($enrollment->fee_rows)->sum('arrears');
                    @endphp
                    @forelse($enrollment->fee_rows as $fee_row)
                    <tr class="{{ $enrollment->is_arrears_exempt ? 'p3ke-row' : '' }}">
                        @if($loop->first)
                            <td class="text-center" rowspan="{{ $rowCount + 1 }}">{{ $enrollment->original_index }}</td>
                            <td rowspan="{{ $rowCount + 1 }}">
                                {{ $enrollment->student->full_name }}
                                @if($enrollment->is_continuation)
                                    <div style="font-size: 9px; font-style: italic; color: #555;">(Lanjutan)</div>
                                @endif
                                <div style="color: #555; font-size: 9px;">NIS: {{ $enrollment->student->nis }}</div>
                                @if($enrollment->is_arrears_exempt)
                                    <div style="font-size: 9px; font-weight: bold; color: #005a99;">(P3KE)</div>
                                @endif
                            </td>
                        @endif
                        <td>{{ $fee_row->fee_name }}</td>
                        <td class="text-right">{{ number_format($fee_row->billed) }}</td>
                        <td class="text-right">{{ number_format($fee_row->paid) }}</td>
                        <td class="text-right font-bold" style="{{ $fee_row->arrears > 0 ? 'color: #dd2c00;' : '' }}">
                           {{ number_format($fee_row->arrears) }}
                        </td>
                        <td style="font-size: 9px;">
                             @if($fee_row->status === 'Dibebaskan')
                                <span class="exempted-badge">Dibebaskan</span>
                            @else
                                <span style="{{ $fee_row->is_future_payment ? 'font-weight: bold; color: #005a99;' : '' }}">
                                    {{ $fee_row->description }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    @endforelse
                    <tr class="subtotal-row">
                        <td class="text-right" >
                            {{ $enrollment->is_continuation ? 'Subtotal' : 'Subtotal' }}
                        </td>
                        <td class="text-right">{{ number_format($chunkSubtotalBilled) }}</td>
                        <td class="text-right">{{ number_format($chunkSubtotalPaid) }}</td>
                        <td class="text-right">{{ number_format($chunkSubtotalArrears) }}</td>
                        <td></td>
                    </tr>
                @endforeach
            </tbody>
            
            @if($loop->last)
                <tfoot>
                    <tr>
                        <td class="text-right" colspan="3">GRAND TOTAL</td>
                        {{-- ========================================================== --}}
                        {{-- PERBAIKAN DI SINI: Sesuaikan nama kunci array --}}
                        {{-- ========================================================== --}}
                        <td class="text-right">{{ number_format($grandTotals['billed']) }}</td>
                        <td class="text-right">{{ number_format($grandTotals['paid']) }}</td>
                        <td class="text-right">{{ number_format($grandTotals['arrears']) }}</td>
                        {{-- ========================================================== --}}
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        @if($loop->last)
            <div class="signatures">
                <table>
                    <tr>
                        <td>
                            <p>Mengetahui,</p>
                            <p>Kepala Sekolah</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $selectedSchool->principal_name ?? '..............................' }}</p>
                        </td>
                        <td>
                            <p>{{ $selectedSchool->address_line_2 ?? 'Kota' }}, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
                            <p>Bendahara</p>
                            <div class="sig-space"></div>
                            <p class="font-bold underline">{{ $treasurerName }}</p>
                        </td>
                    </tr>
                </table>
            </div>
        @endif
        <div class="footer">
            Laporan Keuangan Kelas {{ $selectedClass->name }} Tahun Ajaran {{ $selectedYear->name }} - Halaman {{ $loop->iteration }} dari {{ $totalPages }}
        </div>
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
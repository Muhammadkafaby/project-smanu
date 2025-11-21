{{-- Salin dan ganti seluruh isi file di: resources/views/reports/recapitulation_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan Kelas {{ $selectedClass->name }}</title>
    <style>
         @page { size: a3 landscape; margin: 1cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #0d0d0d; }
        
        /* ==== KOP SURAT (DINAMIS) ==== */
        .header-container { text-align: center; margin-bottom: 12px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; text-align: center; }
        .kop-logo img { max-height: 75px; width: auto; }
        .kop-text { text-align: center; line-height: 1; font-size: 12px}
        .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; margin-top: 0px; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; margin-bottom: 2px; }

        /* ==== JUDUL & TABEL ==== */
        .report-title { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }
        .report-section { margin-bottom: 15px; }
        .report-group-title { font-size: 10px; font-weight: bold; margin-bottom: 5px; padding: 4px; background-color: #f2f2f2; border: 1px solid #333; }
        .p3ke-note { font-size: 8px; font-style: italic; color: #333; margin-bottom: 5px; text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 3px; text-align: left; vertical-align: middle; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        tfoot { background-color: #f2f2f2; }
        .exempted-badge { background-color: #d1fae5; color: #065f46; padding: 2px 4px; border-radius: 4px; font-size: 7px; font-weight: bold; }
        .inactive-row { background-color: #fef9c3; } /* Kuning muda untuk siswa keluar/lulus */

        /* ==== TANDA TANGAN ==== */
        .signatures { margin-top: 30px; width: 100%; page-break-inside: avoid; }
        .signatures table { width: 100%; border: none; }
        .signatures td { width: 33%; text-align: center; border: none; padding: 0 10px; }
        .sig-space { height: 25px; }
        .underline { text-decoration: underline; }
    </style>
</head>
<body>
    {{-- KOP SURAT DINAMIS --}}
    <div class="header-container">
        <table class="kop-surat-table">
            <tr>
                <td class="kop-logo">
                    @if(!empty($logoKiriBase64))
                        <img src="{{ $logoKiriBase64 }}" alt="Logo Kiri">
                    @endif
                </td>
                <td class="kop-text">
                    @if(method_exists($selectedSchool,'identityLines'))
                        @foreach($selectedSchool->identityLines as $line)
                            {!! $line->text !!}
                        @endforeach
                    @else
                        <h3>{{ $selectedSchool->name ?? 'Nama Sekolah' }}</h3>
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

    <div class="report-title">
        REKAPITULASI KEUANGAN SISWA TAHUN AJARAN {{ $selectedYear->name }} <br>
        KELAS: {{ $selectedClass->name }}
    </div>

    {{-- MEMANGGIL PARTIAL UNTUK SETIAP GRUP SISWA --}}
    @include('reports.partials._report_table_pdf', ['title' => 'Siswa Aktif, Lulus & Keluar', 'data' => $existingData])
    @include('reports.partials._report_table_pdf', ['title' => 'Siswa Pindahan', 'data' => $transferData])
    @include('reports.partials._report_table_pdf', ['title' => 'Siswa Kembali', 'data' => $returningData])
    @include('reports.partials._report_table_pdf', ['title' => 'Siswa Titipan (P3KE) - Tunggakan Dibebaskan', 'data' => $p3keData])

    {{-- TANDA TANGAN --}}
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
                    {{-- Spasi tengah --}}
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
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Berita Acara Pembebasan Biaya - {{ $exemption->student->nis }}</title>
    <style>
        /* ▼▼▼ TAMBAHKAN BLOK INI ▼▼▼ */
        @page {
            margin: 1.2cm; /* Atur margin halaman menjadi 1cm di semua sisi */
        }
        /* ▲▲▲ AKHIR BLOK ▲▲▲ */

        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12pt; 
            /* Margin di body dihapus karena sudah diatur oleh @page */
            line-height: 1.05; 
        }
        .kop-surat-wrapper { text-align: center; border-bottom: 3px double black; padding-bottom: 10px; margin-bottom: 25px; }
        .kop-surat-table { width: 100%; border-collapse: collapse; }
        .kop-logo { width: 80px; text-align: center; vertical-align: middle; }
        .kop-logo img { max-width: 100%; max-height: 75px; }
        .kop-text { text-align: center; line-height: 1; }
        .kop-text * { margin: 0; padding: 0; }
        .judul { text-align: center; font-weight: bold; text-decoration: underline; font-size: 14pt; margin-top: 25px; margin-bottom: 25px; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { border: none; padding: 2px 0; vertical-align: top; }
        .content-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .content-table th, .content-table td { border: 1px solid black; padding: 6px 8px; text-align: left; vertical-align: top; }
        .content-table th { background-color: #f2f2f2; text-align: center; }
        .signatures { margin-top: 40px; width: 100%; page-break-inside: avoid; }
        .signer { width: 48%; float: left; text-align: center; }
        .signer.right { float: right; }
    </style>
</head>
<body>
    {{-- KOP SURAT --}}
    <div class="kop-surat-wrapper">
        <table class="kop-surat-table">
            <tr>
                <td class="kop-logo">@if($logoLeft)<img src="{{ $logoLeft }}" alt="Logo">@endif</td>
                <td class="kop-text">
                    @forelse($identityLines as $line) {!! $line->text !!} @empty
                        <h3>{{ $school->name ?? 'Nama Sekolah' }}</h3>
                    @endforelse
                </td>
                <td class="kop-logo"></td>
            </tr>
        </table>
    </div>

    <h4 class="judul">BERITA ACARA PEMBEBASAN BIAYA</h4>

    <p>Pada hari ini, {{ \Carbon\Carbon::parse($exemption->created_at)->translatedFormat('l, d F Y') }}, telah dilakukan pembebasan biaya administrasi sekolah untuk siswa:</p>
    
    <table class="info-table" style="margin-left: 20px;">
        <tr><td width="30%">Nama Siswa</td><td>: <strong>{{ $exemption->student->full_name }}</strong></td></tr>
        <tr><td>NIS</td><td>: {{ $exemption->student->nis }}</td></tr>
        <tr><td>Kelas</td><td>: {{ $className }}</td></tr>
        <tr><td>Tahun Ajaran</td><td>: {{ $academicYearName }}</td></tr>
    </table>

    <p>Adapun rincian biaya yang dibebaskan adalah sebagai berikut:</p>
    <table class="content-table">
        <thead>
            <tr>
                <th style="width: 5%;">No.</th>
                <th>Jenis Biaya</th>
                <th>Keterangan Periode</th>
                <th style="width: 25%; text-align: right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exemptedBills as $index => $bill)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $bill->feeType->name }}</td>
                <td>@if($bill->period_month){{ \Carbon\Carbon::create($bill->period_year, $bill->period_month)->translatedFormat('F Y') }}@else - @endif</td>
                <td style="text-align: right;">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold;">
                <td colspan="3" style="text-align: right;">TOTAL PEMBEBASAN</td>
                <td style="text-align: right;">Rp {{ number_format($exemptedBills->sum('amount'), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <p style="margin-top: 20px;"><strong>Alasan pembebasan:</strong> {{ $exemption->notes ?: '-' }}</p>
    <p>Demikian Berita Acara ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="signatures">
        <div class="signer">
            <p>Mengetahui,</p>
            <p>{{ $exemption->responsible_person === 'Yayasan' ? 'Ketua Yayasan' : 'Kepala Sekolah' }}</p>
            <div style="height: 70px;"></div>
            <p><strong>( <u>{{ $responsiblePersonName }}</u> )</strong></p>
        </div>
        <div class="signer right">
            {{-- Cukup ubah $school->city menjadi $school->address_line_2 --}}
            <p>{{ $school->address_line_2 ?? 'Kota' }}, {{ \Carbon\Carbon::parse($exemption->created_at)->translatedFormat('d F Y') }}</p>
            <p>Petugas,</p>
            <div style="height: 70px;"></div>
            <p><strong>( <u>{{ $creatorName }}</u> )</strong></p>
        </div>
    </div>
</body>
</html>
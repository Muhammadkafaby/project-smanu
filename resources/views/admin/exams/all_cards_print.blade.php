<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Peserta - {{ $exam->name }}</title>
    <style>
        @page { size: 8.5in 13in; margin: 7mm; }
        @media print { .no-print { display:none !important; } -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body{ font-family: "Times New Roman", Times, serif; margin:0; background:#fff; }
        .page-container{ display:grid; grid-template-columns: 1fr 1fr; gap: 6mm; }
        .participant-card{ border: 1.2px solid #000; padding: 6mm 6mm 5mm; box-sizing: border-box; display: flex; flex-direction: column; min-height: 90mm; break-inside: avoid; page-break-inside: avoid; }
        
        /* ▼▼▼ CSS BARU UNTUK KOP SURAT ▼▼▼ */
        .card-header {
            display: flex;
            align-items: center; /* Vertically center logo and text */
            gap: 3mm; /* Space between logo and text */
            border-bottom: 1.6px solid #000;
            padding-bottom: 2mm;
            margin-bottom: 2mm;
            min-height: 18mm;
        }
        .card-header-logo {
            width: 16mm; /* Logo lebih kecil untuk kartu */
            height: 16mm;
            object-fit: contain;
            flex-shrink: 0; /* Mencegah logo mengecil */
        }
        .card-header-text {
            flex-grow: 1;
            text-align: center;
        }
        .card-header-text p {
            margin: 0;
            padding: 0;
            line-height: 1; /* Spasi antar baris yang rapat */
        }
        /* ▲▲▲ AKHIR CSS BARU ▲▲▲ */

        .card-title{ text-align:center; font-weight:bold; font-size:11pt; text-decoration:underline; margin:2mm 0 1mm; }
        .card-exam-name{ text-align:center; font-weight:bold; font-size:11pt; text-transform:uppercase; }
        .card-subtitle{ text-align:center; font-size:10pt; margin:1mm 0 3mm; }
        .student-data-table{ width:100%; font-size:11pt; border-collapse:collapse; line-height:1.25; }
        .student-data-table td{ padding:1mm 0; vertical-align:top; }
        .student-data-table td:first-child{ width:36%; }
        .student-data-table td:nth-child(2){ width:4%; }
        .card-footer{ margin-top:auto; display:flex; justify-content:space-between; align-items:flex-end; gap:6mm; }
        .footer-boxes{ display:flex; gap:3mm; }
        .info-box{ border:1px solid #000; width:26mm; padding:1mm; text-align:center; font-size:9pt; }
        .info-box .label{ display:block; font-weight:bold; margin-bottom:6mm; }
        .qr-code-footer img{ width:18mm; height:18mm; display:block; }
        .signature-block{ text-align:center; font-size:10pt; min-width:48mm; }
        .signature-gap{ height:14mm; }
    </style>
</head>
<body>

    <div class="no-print" style="text-align:center; margin:10px 0 16px;">
        <button onclick="window.print()" style="padding:8px 14px; font-size:14px;">🖨️ Cetak Semua Kartu</button>
    </div>

    <div class="page-container">
        @forelse ($assignments as $assignment)
            <div class="participant-card">
                
                {{-- ▼▼▼ KOP SURAT BARU ▼▼▼ --}}
                <div class="card-header">
                    @if($school->logo_kiri)
                        <img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo" class="card-header-logo">
                    @endif
                    <div class="card-header-text">
                        @if(isset($identityLines))
                            @foreach($identityLines as $line)
    @php
        // Ambil ukuran font dasar dari database
        $baseFontSize = $line->font_size ?? 10;
        
        // Atur pengecilan standar
        $fontSize = $baseFontSize * 0.8; 
        
        // JIKA INI ADALAH BARIS TERAKHIR, perkecil lagi ukurannya
        if ($loop->last) {
            $fontSize = $baseFontSize * 0.55; // Pengecilan lebih banyak untuk baris terakhir
        }

        // Terapkan batas ukuran font terkecil agar tetap terbaca
        if ($fontSize < 5.5) $fontSize = 5.5; 
    @endphp
    <p style="font-size: {{ $fontSize }}pt; @if($line->is_bold) font-weight: bold; @endif">
        {!! str_replace(['<p>','</p>'], '', $line->text) !!}
    </p>
@endforeach
                        @else
                             <p style="font-weight:bold; font-size: 9pt;">{{ $school->name }}</p>
                        @endif
                    </div>
                </div>
                {{-- ▲▲▲ AKHIR KOP SURAT BARU ▲▲▲ --}}

                <div class="card-title">KARTU PESERTA</div>
                <div class="card-exam-name">{{ strtoupper($exam->name) }}</div>
                <div class="card-subtitle">TAHUN AJARAN {{ $exam->academicYear->name }}</div>

                <table class="student-data-table">
                    <tr>
                        <td>Nama</td><td>:</td>
                        <td><b>{{ $assignment->student->full_name ?? 'N/A' }}</b></td>
                    </tr>
                    <tr>
                        <td>Tempat, Tgl. Lahir</td><td>:</td>
                        <td>
                            {{ $assignment->student->birth_place ?? '' }},
                            {{ $assignment->student->birth_date ? \Carbon\Carbon::parse($assignment->student->birth_date)->translatedFormat('d F Y') : '' }}
                        </td>
                    </tr>
                    <tr>
                        <td>NIS / NISN</td><td>:</td>
                        <td>{{ $assignment->student->nis ?? '' }} / {{ $assignment->student->nisn ?? '' }}</td>
                    </tr>
                    <tr>
                        <td>Kelas</td><td>:</td>
                        <td>{{ $assignment->student->currentEnrollment?->studentClass?->name ?? 'N/A' }}</td>
                    </tr>
                </table>

                <div class="card-footer">
                    <div style="display:flex; align-items:flex-end; gap:5mm;">
                        <div class="footer-boxes">
                            <div class="info-box">
                                <span class="label">NO. RUANG</span>
                                <b>{{ $assignment->room_number ?? '-' }}</b>
                            </div>
                            <div class="info-box">
                                <span class="label">NO. KURSI</span>
                                <b>{{ $assignment->seat_number ?? '-' }}</b>
                            </div>
                        </div>
                        <div class="qr-code-footer">
                            @php
                                $qrContent = sprintf('%s, %s, %s', $exam->name, $exam->academicYear->name, $assignment->student->full_name);
                            @endphp
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=72x72&data={{ urlencode($qrContent) }}" alt="QR">
                        </div>
                    </div>

                    <div class="signature-block">
                        <div>
                            {{ $school->address_line_2 ?? 'Garut' }}, {{ now()->isoFormat('D MMMM YYYY') }}<br>
                            Kepala Sekolah,
                        </div>
                        <div class="signature-gap"></div>
                        <div><b><u>{{ $school->principal_name ?? 'Nama Kepala Sekolah' }}</u></b></div>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada data siswa yang bisa ditampilkan untuk dicetak.</p>
        @endforelse
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kop Map Soal - {{ $exam->name }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Times+New+Roman&family=Cambria&display=swap');
        body {
            font-family: 'Cambria', 'Times New Roman', serif;
            margin: 0;
            background-color: #f0f0f0;
        }
        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 15mm;
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }
        .envelope-label {
            border: 2px solid black;
            padding: 1cm;
            height: calc(297mm - 30mm - 2cm - 4px); /* Full page minus padding and border */
            display: flex;
            flex-direction: column;
        }
        .header {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }
        .header img {
            width: 80px;
            height: auto;
        }
        .header-text {
            flex-grow: 1;
            text-align: center;
        }
        .header-text p {
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }
        .main-title {
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 30px;
            font-size: 14pt;
            border-bottom: 2px solid black;
            padding-bottom: 15px;
            line-height: 1.5;
        }
        .room-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .room-box {
            border: 2px solid black;
            width: 100px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24pt;
            font-weight: bold;
        }
        .room-label {
            font-weight: bold;
            font-size: 16pt;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
            font-size: 12pt;
        }
        .details-table td {
            padding: 10px;
            vertical-align: top;
        }
        .details-table td:first-child {
            width: 120px;
        }
        .details-table tr {
            border: 1px solid black;
        }
        .content-list {
            font-size: 12pt;
        }
        .content-list h3 {
            margin-bottom: 10px;
            text-decoration: underline;
        }
        .content-list table {
            width: 50%;
        }
        .content-list td {
            padding: 4px 0;
        }
        .content-list td:nth-child(2) {
            padding: 0 10px;
        }

        .no-print {
            position: fixed;
            top: 10px;
            right: 10px;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        @media print {
            body { background-color: white; }
            .page {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
            }
            .page:last-child {
                page-break-after: auto;
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<button class="no-print" onclick="window.print()">Cetak Semua</button>

@forelse ($printableLabels as $label)
<div class="page">
    <div class="envelope-label">
        <div class="header">
            @if($school->logo_kiri)
            <img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo Sekolah">
            @endif
            <div class="header-text">
                @foreach($identityLines as $line)
                    <p style="font-size: {{ $line->font_size ?? 12 }}pt; @if($line->is_bold) font-weight: bold; @endif">
                        {!! str_replace(['<p>','</p>'], '', $line->text) !!}
                    </p>
                @endforeach
            </div>
        </div>

        {{-- ▼▼▼ PERUBAHAN JUDUL DINAMIS DI SINI ▼▼▼ --}}
        <div class="main-title">
            {{ strtoupper($exam->name) }}<br>
            TAHUN AJARAN {{ $exam->academicYear->name }}
        </div>
        {{-- ▲▲▲ AKHIR PERUBAHAN ▲▲▲ --}}

        <div class="room-section">
            <div class="room-box"></div>
            <span class="room-label">RUANG:</span>
            <div class="room-box">
                {{ $label['room_number'] }}
            </div>
        </div>

        <table class="details-table">
            <tr>
                <td><strong>Mata Diklat</strong></td>
                <td>: {{ $label['schedule']->subject_name }}</td>
            </tr>
            <tr>
                <td><strong>Hari/tanggal</strong></td>
                <td>: {{ \Carbon\Carbon::parse($label['schedule']->date)->isoFormat('dddd, D MMMM YYYY') }}</td>
            </tr>
            <tr>
                <td><strong>Tingkat</strong></td>
                <td>: {{ $label['schedule']->studentClass->name ?? 'Semua Kelas' }}</td>
            </tr>
            <tr>
                <td><strong>Waktu</strong></td>
                <td>: {{ \Carbon\Carbon::parse($label['schedule']->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($label['schedule']->end_time)->format('H:i') }}</td>
            </tr>
        </table>

        <div class="content-list">
            <h3>Isi Amplop</h3>
            <table>
                <tr>
                    <td>1. Jumlah Soal</td>
                    <td>:</td>
                    <td>{{ $label['student_count'] }} eksemplar</td>
                </tr>
                 <tr>
                    <td>2. Lembar Jawaban</td>
                    <td>:</td>
                    <td>{{ $label['student_count'] }} lembar</td>
                </tr>
                 <tr>
                    <td>3. Berita Acara</td>
                    <td>:</td>
                    <td>1 lembar</td>
                </tr>
                 <tr>
                    <td>4. Daftar Hadir</td>
                    <td>:</td>
                    <td>1 lembar</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@empty
<div class="page">
    <p style="text-align: center; font-size: 16pt; margin-top: 2cm;">
        <strong>Tidak ada data yang bisa dicetak.</strong>
        <br><br>
        Pastikan data Jadwal Ujian dan Denah Duduk (Ruangan & No. Kursi) sudah diisi dengan lengkap.
    </p>
</div>
@endforelse

</body>
</html>
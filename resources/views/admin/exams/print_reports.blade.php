<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Berita Acara - {{ $exam->name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            background-color: #f0f0f0;
        }
        /* Ukuran kertas F4 Portrait: 21.5cm x 33cm atau 215mm x 330mm */
        .page {
            width: 215mm;
            min-height: 330mm;
            padding: 1.5cm;
            margin: 0.7cm auto;
            background: white;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        .header {
    position: relative; /* <-- Ditambah */
    display: flex;
    justify-content: center; /* <-- Ditambah */
    align-items: center;
    border-bottom: 2px solid black;
    padding-bottom: 10px;
    /* Beri sedikit padding agar teks tidak terlalu mepet logo jika halaman sempit */
    padding-left: 95px; 
    padding-right: 95px;
}
.header img {
    position: absolute; /* <-- Diubah */
    left: 0; /* <-- Ditambah */
    top: 50%; /* <-- Ditambah */
    transform: translateY(-50%); /* <-- Ditambah */
    width: 80px;
    height: auto;
}
.header-text {
    /* Properti flex-grow: 1; sudah tidak diperlukan lagi */
    text-align: center;
}
        .header-text p { margin: 0; padding: 0; line-height: 1; } /* Spasi header dirapatkan */
        .title { text-align: center; font-weight: bold; margin-top: 1.1em; margin-bottom: 1.1em; text-decoration: underline; line-height: 1.3; }
        .body-text { line-height: 1.5; text-align: justify; } /* Spasi utama dirapatkan */
        .details-table { width: 100%; margin: 1em 0; line-height: 1.5; } /* Spasi tabel dirapatkan */
        .details-table td { padding: 2px 0; vertical-align: top; }
        .details-table td:nth-child(1) { width: 200px; }
        .details-table td:nth-child(2) { width: 15px; }
        .blank-lines {
            padding-left: 20px;
            font-family: monospace;
            line-height: 1.6;
            margin: 5px 0 10px 0;
        }
        .signature-section { margin-top: 3em; float: right; width: 250px; text-align: left; }
        .notes { font-size: 10pt; margin-top: 6em; line-height: 1.3; }
        .no-print { position: fixed; top: 10px; right: 10px; background-color: #007bff; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; z-index: 1000; font-family: sans-serif; }
        @media print {
            body { background-color: white; }
            .page {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
                width: 215mm;
                height: 330mm;
            }
            .page:last-child { page-break-after: auto; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<button class="no-print" onclick="window.print()">Cetak Semua</button>

@forelse($printableLabels as $data)
    <div class="page">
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

        {{-- ▼▼▼ JUDUL DIPERBARUI DENGAN TAHUN AJARAN ▼▼▼ --}}
        <h3 class="title">
            BERITA ACARA<br> PELAKSANAAN {{ strtoupper($exam->name) }}<br>
            TAHUN AJARAN {{ $exam->academicYear->name }}
        </h3>
        
        <p class="body-text">
            Pada hari ini {{ \Carbon\Carbon::parse($data['schedule']->date)->isoFormat('dddd') }} tanggal {{ \Carbon\Carbon::parse($data['schedule']->date)->isoFormat('D MMMM YYYY') }}.
            Telah diselenggarakan {{ $exam->name }} ({{ $exam->academicYear->short_name ?? $exam->academicYear->name }}) dari pukul {{ \Carbon\Carbon::parse($data['schedule']->start_time)->format('H:i') }} sampai dengan pukul {{ \Carbon\Carbon::parse($data['schedule']->end_time)->format('H:i') }}.
        </p>

        <table class="details-table">
            <tr>
                <td>Pada Sekolah</td>
                <td>:</td>
                <td>{{ $school->name }}</td>
            </tr>
            <tr>
                <td>Ruang</td>
                <td>:</td>
                <td>{{ $data['room_number'] }}</td>
            </tr>
            <tr>
                <td>Jumlah Peserta Seharusnya</td>
                <td>:</td>
                <td>{{ $data['student_count'] }} Orang</td>
            </tr>
            <tr>
                <td style="vertical-align: top;">Jumlah Peserta Yang Hadir</td>
                <td style="vertical-align: top;">:</td>
                <td>
                    ______________ Orang, yakni nomor
                    {{-- ▼▼▼ BAGIAN BARU UNTUK NOMOR PESERTA HADIR ▼▼▼ --}}
                    <div class="blank-lines">
                        _________, _________, _________, _________, _________,<br>
                        _________, _________, _________, _________, _________,<br>
                        _________, _________, _________, _________, _________,<br>
                        _________, _________, _________, _________, _________,<br>
                    </div>
                </td>
            </tr>
             <tr>
                <td style="vertical-align: top;">Jumlah Peserta Yang Tidak Hadir</td>
                <td style="vertical-align: top;">:</td>
                <td>
                    ______________ Orang, yakni nomor
                    {{-- ▼▼▼ BAGIAN BARU UNTUK NOMOR PESERTA TIDAK HADIR ▼▼▼ --}}
                    <div class="blank-lines">
                        _________, _________, _________, _________, _________,<br>
                        _________, _________, _________, _________, _________,<br>
                    </div>
                </td>
            </tr>
        </table>

        <p class="body-text">
            Telah dibuka sampul {{ $exam->name }} Tahun Ajaran {{ $exam->academicYear->name }} Mata Pelajaran {{ $data['schedule']->subject_name }} di ruang Penilaian, disaksikan oleh para peserta, yang berisi Lembar soal sebanyak {{ $data['student_count'] }} eksemplar, lembar jawaban sebanyak {{ $data['student_count'] }} lembar, Blangko berita acara sebanyak 1 lembar, dan blangko daftar hadir sebanyak 1 lembar.
            <br>
            Sebelum dibuka sampul dalam keadaan baik.
        </p>

        <p>Catatan selama pelaksanaan :***)</p>
        <div style="border-bottom: 1px dotted #000; height: 1.3em; margin-bottom: 1.3em;"></div>
        <div style="border-bottom: 1px dotted #000; height: 1.3em; margin-bottom: 1.3em;"></div>
        <div style="border-bottom: 1px dotted #000; height: 1.3em; margin-bottom: 1.3em;"></div>
        
        <p>Berita acara ini dibuat dengan sesungguhnya.</p>

        <div class="signature-section">
            <p>Yang membuat berita acara<br>Pengawas</p>
            <br><br><br>
            <p style="border-bottom: 1px dotted #000;">.................................................................</p>
        </div>

        <div class="notes">
            <strong>Keterangan:</strong><br>
            ***) Diisi apabila terjadi hal hal antara lain : <br>Ketidaksesuaian perangkat soal yang diterima. <br>Ketidaksesuaian jumlah siswa yang hadir/alasan ketidak hadiran. <br>Pelanggaran tata tertib oleh peserta ujian ,dll.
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
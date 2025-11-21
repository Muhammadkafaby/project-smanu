<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Kartu Ujian - {{ $student->full_name }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; }
        .kop-surat { width: 100%; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 15px; }
        .kop-surat img { width: 100%; height: auto; }
        .judul { text-align: center; font-weight: bold; font-size: 14px; text-decoration: underline; text-transform: uppercase; }
        .sub-judul { text-align: center; font-size: 12px; }
        .table-bio { margin-top: 15px; width: 100%; }
        .table-bio td { padding: 2px 5px; vertical-align: top; }
        .pas-foto { width: 90px; height: 120px; border: 1px solid #ccc; object-fit: cover; }
        .table-jadwal { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 9px; }
        .table-jadwal th, .table-jadwal td { border: 1px solid black; padding: 4px; text-align: left; }
        .table-jadwal th { background-color: #f2f2f2; text-align: center; }
    </style>
</head>
<body>
    @if($school->letterhead_path)
        <div class="kop-surat">
            <img src="{{ storage_path('app/public/' . $school->letterhead_path) }}" alt="Kop Surat">
        </div>
    @endif
    <div class="judul">KARTU PESERTA {{ $exam->name }}</div>
    <div class="sub-judul">TAHUN AJARAN {{ $exam->academicYear->name }}</div>

    <table class="table-bio">
        <tr>
            <td style="width: 75%;">
                <table>
                    <tr><td width="30%"><strong>Nama Lengkap</strong></td><td>: {{ $student->full_name }}</td></tr>
                    <tr><td><strong>NIS / NISN</strong></td><td>: {{ $student->nis }} / {{ $student->nisn }}</td></tr>
                    <tr><td><strong>Tempat, Tgl Lahir</strong></td><td>: {{ $student->birth_place }}, {{ optional($student->birth_date)->isoFormat('D MMMM YYYY') }}</td></tr>
                    <tr><td><strong>Kelas</strong></td><td>: {{ $student->enrollments->last()->studentClass->name ?? '-' }}</td></tr>
                    <tr><td><strong>Ruang Ujian</strong></td><td>: <strong>{{ $seating->room_number ?? '-' }}</strong></td></tr>
                    <tr><td><strong>Nomor Kursi</strong></td><td>: <strong>{{ $seating->seat_number ?? '-' }}</strong></td></tr>
                </table>
            </td>
            <td style="width: 25%; text-align: right;">
                @if($student->path_pas_foto)
                    <img src="{{ storage_path('app/public/' . $student->path_pas_foto) }}" class="pas-foto">
                @else
                    <div class="pas-foto" style="text-align: center; padding-top: 50px;">Pas Foto 3x4</div>
                @endif
            </td>
        </tr>
    </table>

    <table class="table-jadwal">
        <thead>
            <tr>
                <th>Hari, Tanggal</th>
                <th>Waktu</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedule as $item)
            <tr>
                <td>{{ $item->day }}, {{ $item->date->isoFormat('D MMM YYYY') }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }}</td>
                <td>{{ $item->subject_name }}</td>
                <td style="text-align: center;">{{ $item->studentClass->name ?? 'Semua' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
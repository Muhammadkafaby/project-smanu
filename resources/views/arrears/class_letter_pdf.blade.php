<!DOCTYPE html>
<html>
<head>
    <title>Surat Pemberitahuan Tunggakan Kelas {{ $class->name }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12px; line-height: 1.5; color: #000; }
        .page-break { page-break-after: always; }
        .container { width: 100%; margin: 0 auto; padding: 0; }
        .content p { margin: 0 0 5px 0; }
        .student-info table { border-collapse: collapse; width: auto; margin-left: 20px; }
        .student-info td { border: none; padding: 1px 5px; }
        .bill-table { width: 100%; border-collapse: collapse; margin: 20px auto; font-size: 12px; }
        .bill-table th, .bill-table td { padding: 5px; border: 1px solid black; text-align: left; }
        .bill-table th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .signature-wrapper { width: 100%; margin-top: 30px; }
        .signature { width: 40%; float: right; text-align: center; }
        .signature .signature-space { height: 60px; }
        .clearfix::after { content: ""; clear: both; display: table; }

        /* Style untuk Kop Surat Dinamis */
        .header-container { text-align: center; margin-bottom: 20px; }
        .kop-surat-table { width: 100%; border: none; }
        .kop-surat-table td { border: none; vertical-align: middle; }
        .kop-logo { width: 90px; } .kop-logo img { max-height: 75px; width: auto; }
        .kop-text { line-height: 1.1; font-size: 14px; } .kop-text * { margin: 0; padding: 0; }
        .kop-divider { border-top: 3px solid #000; margin-top: 2px; }
        .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; }
    </style>
</head>
<body>
    @foreach ($students as $student)
        <div class="container">
            <div class="header-container">
                <table class="kop-surat-table">
                     <tr>
                        <td class="kop-logo">@if($logoKiriBase64)<img src="{{ $logoKiriBase64 }}">@endif</td>
                        <td class="kop-text">
                            @foreach($school->identityLines as $line){!! $line->text !!}@endforeach
                        </td>
                        <td class="kop-logo">@if($logoKananBase64)<img src="{{ $logoKananBase64 }}">@endif</td>
                    </tr>
                </table>
                <div class="kop-divider"></div>
                <div class="kop-divider-thin"></div>
            </div>

            <div class="content">
                <p style="text-align: right;">Garut, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}</p>
                <table>
                    <tr><td style="border:0; padding: 1px 0;"><strong>Nomor &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</strong> ...</td></tr>
                    <tr><td style="border:0; padding: 1px 0;"><strong>Lampiran :</strong> 1 (satu) lembar</td></tr>
                    <tr><td style="border:0; padding: 1px 0;"><strong>Perihal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</strong> Pemberitahuan Tunggakan</td></tr>
                </table>
                <br>
                <p>Kepada Yth.</p>
                <p><strong>Bapak/Ibu Orang Tua/Wali dari:</strong></p>
                <div class="student-info">
                    <table>
                        <tr>
                            <td>Nama Siswa</td>
                            <td>: <strong>{{ $student->full_name }}</strong></td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td>: <strong>{{ $class->name }}</strong></td>
                        </tr>
                    </table>
                </div>
                <p>di Tempat</p>
                <br>
                <p>Dengan hormat,</p>
                <p>Sehubungan dengan kewajiban administrasi keuangan siswa, ...</p>

                <table class="bill-table">
                    <thead>
                        <tr>
                            <th style="text-align: center;" width="5%">No</th>
                            <th>Keterangan Tunggakan</th>
                            <th class="text-right" width="25%">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($student->processed_bills as $bill)
                        <tr>
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td>{{ $bill->description }}</td>
                            <td class="text-right">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" style="text-align: right;">TOTAL TUNGGAKAN</th>
                            <th class="text-right">Rp {{ number_format($student->total_cumulative_arrears, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <p>Kami mohon kepada Bapak/Ibu Orang Tua/Wali Siswa untuk segera menyelesaikan administrasi tersebut...</p>
                <p>Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.</p>
                
                <div class="signature-wrapper clearfix">
                    <div class="signature">
                        <p>Hormat kami,</p>
                        <p>Kepala Sekolah</p>
                        <div class="signature-space"></div>
                        <p><strong><u>{{ $school->principal_name ?? '(Nama Kepala Sekolah)' }}</u></strong></p>
                    </div>
                </div>
            </div>
        </div>
        @if (!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
</html>
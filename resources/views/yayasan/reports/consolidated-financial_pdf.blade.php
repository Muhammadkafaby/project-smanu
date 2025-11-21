<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan Konsolidasi</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; }
        .report-title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; text-align: left; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="report-title">
        Laporan Keuangan Konsolidasi
        @if($activeYear)
            <p style="font-size: 14px; margin: 0;">Tahun Ajaran: {{ $activeYear->name }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Sekolah</th>
                <th class="text-right">Total Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOverall = 0; @endphp
            @forelse ($schools as $school)
                @php 
                    $totalSchoolIncome = $school->payments_sum_amount_paid ?? 0;
                    $totalOverall += $totalSchoolIncome; 
                @endphp
                <tr>
                    <td>{{ $school->name }}</td>
                    <td class="text-right">Rp {{ number_format($totalSchoolIncome, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align: center;">Tidak ada data untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="font-bold">
                <td class="text-right">Total Keseluruhan</td>
                <td class="text-right">Rp {{ number_format($totalOverall, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>

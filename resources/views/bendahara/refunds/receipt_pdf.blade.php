<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Pengembalian Dana (Refund)</title>
    <style>
        body { font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #555; font-size: 14px; line-height: 24px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); background: #fff; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; color: #333; }
        .header p { margin: 0; }
        .details-table, .items { width: 100%; border-collapse: collapse; }
        .details-table td { padding: 5px; }
        .items th, .items td { border: 1px solid #eee; padding: 8px; text-align: left; }
        .items th { background: #f9f9f9; }
        .items .text-right { text-align: right; }
        .total-row td { border-top: 2px solid #ddd; font-weight: bold; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #888; }
        .text-muted { color: #888; font-size: 12px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h1>BUKTI PENGEMBALIAN DANA (REFUND)</h1>
            <p>{{ $school->name ?? 'Nama Sekolah' }}</p>
        </div>

        <table class="details-table" style="margin-bottom: 30px;">
            <tr>
                <td><strong>Nama Siswa:</strong></td>
                <td>{{ $refund->student->full_name ?? 'N/A' }}</td>
                <td><strong>Tanggal Refund:</strong></td>
                <td>{{ \Carbon\Carbon::parse($refund->refund_date)->isoFormat('D MMMM YYYY') }}</td>
            </tr>
            <tr>
                <td><strong>Alasan:</strong></td>
                <td colspan="3">{{ $refund->reason ?? 'Mengundurkan Diri' }}</td>
            </tr>
             <tr>
                <td><strong>Diproses oleh:</strong></td>
                <td colspan="3">{{ $refund->user->name ?? 'N/A' }}</td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th class="text-left">Rincian Biaya PPDB yang Telah Dibayar</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ppdbBills as $bill)
                <tr>
                    <td>{{ $bill->feeType->name ?? 'Biaya PPDB' }}</td>
                    <td class="text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2">Tidak ada rincian.</td>
                </tr>
                @endforelse
                
                <tr class="total-row">
                    <td class="text-right"><b>Total Dana Dibayar</b></td>
                    <td class="text-right"><b>Rp {{ number_format($ppdbBills->sum('amount'), 0, ',', '.') }}</b></td>
                </tr>
                <tr class="total-row">
                    <td class="text-right"><b>Total Dana Dikembalikan</b></td>
                    <td class="text-right"><b>Rp {{ number_format($refund->amount, 0, ',', '.') }}</b></td>
                </tr>
            </tbody>
        </table>

        {{-- BAGIAN TANDA TANGAN BARU --}}
        <div style="width: 100%; margin-top: 50px;">
            <div style="width: 40%; float: right; text-align: center;">
                <p>Orang Tua/Wali Siswa,</p>
                <div style="height: 60px;"></div>
                    ( ............................ )
                </p>
            </div>
            <div style="clear: both;"></div>
        </div>

        <div class="footer">
            Ini adalah bukti yang dicetak secara otomatis oleh sistem.
        </div>
    </div>
</body>
</html>

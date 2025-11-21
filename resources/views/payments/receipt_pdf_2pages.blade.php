<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Bukti Pembayaran</title>
  <style>
    @page { size: A4; margin: 0; }
    html, body { margin:0; padding:0; }
    body { font-family: Arial, Helvetica, "DejaVu Sans", sans-serif; color:#333; }

    .page { width: 210mm; min-height: 297mm; }
    .container { padding: 15mm 10mm 20mm 10mm; display:flex; flex-direction:column; min-height:297mm; box-sizing:border-box; }

    .header { display: table; width: 100%; }
    .header .cell { display: table-cell; vertical-align: middle; }
    .logo { height: 22mm; object-fit: contain; }

    .title { font-size: 16pt; font-weight: 700; text-align: center; margin-top: 2mm; }
    .meta { font-size: 10pt; margin-top: 3mm; line-height: 1.4; }

    table.table { width: 100%; border-collapse: collapse; margin-top: 6mm; font-size: 10pt; }
    .table th, .table td { border: 1px solid #999; padding: 4px 6px; }
    .table th { text-align: left; background: #fafafa; }
    .table td.num, .table th.num { text-align: right; white-space: nowrap; }
    .table td.center { text-align: center; }

    .footer { margin-top: auto; }
    .sign-row { display: table; width: 100%; margin-top: 10mm; }
    .sign-cell { display: table-cell; vertical-align: bottom; }
    .sign-left { text-align: center; }
    .qr-right { text-align: right; }
    .qr-right img { width: 27mm; height: 27mm; object-fit: contain; }

    .page-number { font-size: 8pt; color: #555; text-align: right; margin-top: 3mm; }
  </style>
</head>
<body>
@php $totalPages = ($needsSecondPage ?? false) ? 2 : 1; @endphp

<!-- ================= PAGE 1 ================= -->
<section class="page">
  <div class="container">

    <div class="header">
      <div class="cell" style="width:25%;">
        @if(!empty($logoLeft))
          <img class="logo" src="{{ $logoLeft }}" alt="Logo kiri">
        @endif
      </div>
      <div class="cell" style="width:50%; text-align:center;">
        <div style="font-weight:700; font-size:12pt;">
          {{ $school->name ?? 'Sekolah' }}
        </div>
        @if(isset($schoolIdentityLines) && $schoolIdentityLines->count())
          <div style="font-size:9pt; line-height:1.3;">
            @foreach($schoolIdentityLines as $line)
              <div>{{ $line->content }}</div>
            @endforeach
          </div>
        @endif
      </div>
      <div class="cell" style="width:25%; text-align:right;">
        @if(!empty($logoRight))
          <img class="logo" src="{{ $logoRight }}" alt="Logo kanan">
        @endif
      </div>
    </div>

    <div class="title">BUKTI PEMBAYARAN</div>

    <div class="meta">
      <div>No. Kwitansi: <strong>{{ $payment->receipt_number }}</strong></div>
      <div>Nama: <strong>{{ $header['student_name'] ?? '' }}</strong></div>
      <div>NIS: <strong>{{ $header['nis'] ?? '-' }}</strong></div>
      <div>No. Pendaftaran: <strong>{{ $header['registration_number'] ?? '-' }}</strong></div>
      <div>Kelas: <strong>{{ $header['class_name'] ?? '-' }}</strong></div>
      <div>Tanggal: <strong>{{ \Carbon\Carbon::parse($payment->paid_at ?? $payment->created_at)->format('d/m/Y H:i') }}</strong></div>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th style="width:12mm; text-align:center;">No</th>
          <th>Uraian</th>
          <th class="num" style="width:38mm;">Nominal (Rp)</th>
        </tr>
      </thead>
      <tbody>
        @forelse(($page1Items ?? []) as $row)
          <tr>
            <td class="center">{{ $row->no }}</td>
            <td>{{ $row->text }}</td>
            <td class="num">{{ number_format($row->amt, 0, ',', '.') }}</td>
          </tr>
        @empty
          <tr><td colspan="3" class="center">Tidak ada data.</td></tr>
        @endforelse
      </tbody>

      @if(empty($needsSecondPage) || !$needsSecondPage)
        <tfoot>
          <tr>
            <th colspan="2" style="text-align:right;">Total Dibayar</th>
            <th class="num">{{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}</th>
          </tr>
          @if(($totalArrears ?? 0) > 0)
          <tr>
            <th colspan="2" style="text-align:right;">Total Tunggakan</th>
            <th class="num">{{ number_format($totalArrears, 0, ',', '.') }}</th>
          </tr>
          @endif
        </tfoot>
      @endif
    </table>

    @if(empty($needsSecondPage) || !$needsSecondPage)
      <div class="footer">
        <div class="sign-row">
          <div class="sign-cell sign-left" style="width:65%;">
            <div>Diterima Oleh,</div>
            <div style="height:18mm;"></div>
            <div style="font-weight:700;">( {{ $officerNameWithTitle }} )</div>
          </div>
          <div class="sign-cell qr-right" style="width:35%;">
            <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR Code">
          </div>
        </div>
        <div class="page-number">Halaman 1 dari {{ $totalPages }}</div>
      </div>
    @else
      <div class="page-number" style="margin-top:6mm;">Halaman 1 dari {{ $totalPages }}</div>
    @endif

  </div>
</section>

<!-- ================= PAGE 2 (opsional) ================= -->
@if(!empty($needsSecondPage) && $needsSecondPage)
<section class="page">
  <div class="container">

    <table class="table" style="margin-top:0;">
      <thead>
        <tr>
          <th style="width:12mm; text-align:center;">No</th>
          <th>Uraian (lanjutan)</th>
          <th class="num" style="width:38mm;">Nominal (Rp)</th>
        </tr>
      </thead>
      <tbody>
        @foreach(($page2Items ?? []) as $row)
          <tr>
            <td class="center">{{ $row->no }}</td>
            <td>{{ $row->text }}</td>
            <td class="num">{{ number_format($row->amt, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="2" style="text-align:right;">Total Dibayar</th>
          <th class="num">{{ number_format($payments->sum('amount_paid'), 0, ',', '.') }}</th>
        </tr>
        @if(($totalArrears ?? 0) > 0)
        <tr>
          <th colspan="2" style="text-align:right;">Total Tunggakan</th>
          <th class="num">{{ number_format($totalArrears, 0, ',', '.') }}</th>
        </tr>
        @endif
      </tfoot>
    </table>

    <div class="footer">
      <div class="sign-row">
        <div class="sign-cell sign-left" style="width:65%;">
          <div>Diterima Oleh,</div>
          <div style="height:18mm;"></div>
          <div style="font-weight:700;">( {{ $officerNameWithTitle }} )</div>
        </div>
        <div class="sign-cell qr-right" style="width:35%;">
          <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR Code">
        </div>
      </div>
      <div class="page-number">Halaman 2 dari {{ $totalPages }}</div>
    </div>

  </div>
</section>
@endif

</body>
</html>

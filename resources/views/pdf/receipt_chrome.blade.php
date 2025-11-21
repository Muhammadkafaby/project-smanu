<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>
    @php
      $firstPaymentForTitle = isset($payments) ? $payments->first() : null;
      $receiptNumberTitle   = $firstPaymentForTitle->receipt_number ?? 'Kwitansi';
    @endphp
    Bukti Pembayaran - {{ $receiptNumberTitle }}
  </title>

  @php
    /* ===================== VARIABEL GLOBAL ===================== */
    $firstPayment = $payments->first();
    $student      = $firstPayment->student ?? null;
    $school       = $firstPayment->school ?? null;
    $totalPaid    = $payments->sum('amount_paid');

    // Mode halaman: 'A6' (default) atau 'A4'
    $PAGE_MODE = $PAGE_MODE ?? 'A6';

    if ($PAGE_MODE === 'A4') {
        // A4 – konten dibuat proporsional untuk A4; nanti saat print bisa "Fit to A6"
        $pageSize = 'A4 portrait';
        $kopH     = '22mm';   // tinggi kop + garis
        $botM     = '12mm';   // margin bawah
        $baseFont = '10.2pt';
        $cellPad  = '6px';
        $titleGapTop = '6px';
        $titleGapBottom = '10px';
    } else {
        // A6 portrait – paling pas untuk kertas kecil
        $pageSize = '105mm 148mm'; // set eksplisit
        $kopH     = '20mm';
        $botM     = '12mm';
        $baseFont = '8.8pt';
        $cellPad  = '3px';
        $titleGapTop = '4px';
        $titleGapBottom = '6px';
    }

    /* ===================== KOP SURAT HTML ===================== */
    // logo dari kolom schools.logos (fallback logo/logo_path)
    $logoRel = $school->logos ?? $school->logo ?? $school->logo_path ?? null;
    $logoUrl = null;
    if ($logoRel) {
        if (preg_match('#^(https?://|data:)#i', $logoRel)) {
            $logoUrl = $logoRel;
        } else {
            $abs = storage_path('app/public/'.$logoRel);
            if (file_exists($abs)) $logoUrl = asset('storage/'.$logoRel);
        }
    }

    $kopHtml = trim((string)($school->letterhead_html ?? ''));
    // Ganti placeholder umum (opsional)
    if ($kopHtml !== '') {
        $kopHtml = str_replace(
          ['__URL_LOGO__','__URL_LOGO_KIRI__','__URL_LOGO_KANAN__','__SCHOOL_NAME__','__PHONE__','__EMAIL__','__ADDRESS1__','__ADDRESS2__','__NPSN__'],
          [$logoUrl, $logoUrl, $logoUrl, ($school->name ?? ''), ($school->phone ?? ''), ($school->email ?? ''), ($school->address_line_1 ?? ''), ($school->address_line_2 ?? ''), ($school->npsn ?? '')],
          $kopHtml
        );
    }

    // CSS custom (kalau kamu simpan di DB); optional
    $kopCss = trim((string)($school->letterhead_css ?? ''));

    /* ===================== QR CODE ===================== */
    $dataToEncode  = ($firstPayment->receipt_number ?? '') . "\n"
                   . 'Rp ' . number_format($totalPaid, 0, ',', '.') . "\n"
                   . ($student->full_name ?? '');
    $qr = QrCode::format('png')->size(80)->errorCorrection('H')->margin(0);
    $logoRelForQR = $school->logo_path ?? $school->logo ?? null;
    if ($logoRelForQR) {
        $absLogoForQR = storage_path('app/public/'.$logoRelForQR);
        if (file_exists($absLogoForQR)) $qr->merge($absLogoForQR, 0.30, true);
    }
    $qrImageBase64 = base64_encode($qr->generate($dataToEncode));
  @endphp

  <style>
    /* ===== PAGE (Chrome menghormati @page + preferCSSPageSize) ===== */
    @page { size: {{ $pageSize }}; margin: {{ $kopH }} 8mm {{ $botM }} 8mm; }

    body{ font-family: Helvetica, Arial, sans-serif; font-size: {{ $baseFont }}; color:#333; }
    .tabnums{ font-variant-numeric: tabular-nums; }

    /* ===== HEADER & FOOTER ===== */
    .page-header, .page-footer{
      position: fixed; left: 8mm; right: 8mm; width: calc(100% - 16mm);
    }
    .page-header{
      top: -{{ $kopH }}; height: {{ $kopH }};
      display:flex; flex-direction:column; justify-content:flex-end; align-items:center;
      text-align:center; padding:0; border:0;
    }

    /* Kop HTML dari DB dibungkus agar selalu center dan proporsional */
    .kop-wrap{
      display:inline-block; max-width:100%;
      line-height:1.2;
      /* skala default kecil untuk A6; cukup estetis di A4 juga */
      font-size: calc({{ $baseFont }} - 1.6pt);
    }
    .kop-wrap img{ vertical-align:middle; max-height: 28px; } /* logo dalam kop */
    .kop-hr{ width:100%; border:0; border-top:1px solid #333; margin:2px 0 0; }

    .page-footer{ bottom: -{{ $botM }}; height: {{ $botM }}; font-size: calc({{ $baseFont }} - 1.2pt); }
    .page-number::after{ content:"Halaman " counter(page); }

    /* ===== KONTEN ===== */
    .title{ text-align:center; font-weight:bold; text-decoration:underline; margin: {{ $titleGapTop }} 0 {{ $titleGapBottom }}; }
    table{ width:100%; border-collapse:collapse; table-layout:fixed; }
    .info-table td{ border:0; padding: 2px 0; vertical-align:top; }
    .content-table th, .content-table td{ border:1px solid #999; padding: {{ $cellPad }}; }
    .content-table th{ background:#f2f2f2; }
    .content-table thead{ display: table-header-group; } /* header tabel akan diulang */
    .content-table tbody tr{ page-break-inside: avoid; }
    .text-right{ text-align:right; } .text-center{ text-align:center; }

    /* tanda tangan + QR di akhir konten (hanya muncul di halaman terakhir) */
    .sign-qr{ display:flex; justify-content:space-between; align-items:flex-end; gap:10px; margin-top:10px; }
    .sign-box{ flex:1; text-align:center; }
    .qr-box img{ width:80px; height:80px; }
    .note-row{ display:flex; justify-content:space-between; margin-top:6px; font-size: calc({{ $baseFont }} - 1.2pt); }

    /* ==== CSS kop custom dari DB (opsional) ==== */
    {!! $kopCss ? $kopCss : '' !!}
  </style>
</head>
<body>

  {{-- =============== HEADER =============== --}}
  <header class="page-header">
    <div class="kop-wrap">
      @if($kopHtml !== '')
        {!! $kopHtml !!}
      @else
        {{-- Fallback kalau HTML kop kosong --}}
        @if($logoUrl)
          <div style="margin-bottom:2px;"><img src="{{ $logoUrl }}" alt="Logo"></div>
        @endif
        <div style="font-weight:bold;">{{ $school->name ?? 'Nama Sekolah' }}</div>
        <div style="font-size:0.9em;">{{ trim(($school->address_line_1 ?? '').' '.($school->address_line_2 ?? '')) }}</div>
      @endif
    </div>
    <div class="kop-hr"></div>
  </header>

  {{-- =============== FOOTER MINIMAL (nomor halaman) =============== --}}
  <footer class="page-footer">
    <div class="page-number tabnums"></div>
  </footer>

  {{-- =============== KONTEN =============== --}}
  <main>
    <h2 class="title">BUKTI PEMBAYARAN</h2>

    <table class="info-table">
      <tr>
        <td width="22%"><strong>No. Kwitansi</strong></td><td width="33%">: {{ $firstPayment->receipt_number ?? '-' }}</td>
        <td width="15%"><strong>NIS</strong></td><td class="tabnums">: {{ $firstPayment->snap('nis', $student->nis ?? '-') }}</td>
      </tr>
      <tr>
        <td><strong>Tanggal</strong></td><td>: {{ \Carbon\Carbon::parse($firstPayment->payment_date)->isoFormat('D MMM YYYY') }}</td>
        <td><strong>Nama</strong></td><td>: {{ $firstPayment->snap('student_name', $student->full_name ?? '-') }}</td>
      </tr>
      <tr>
        <td><strong>Petugas</strong></td><td>: {{ $firstPayment->snap('cashier_name', $firstPayment->user->name ?? '-') }}</td>
        <td><strong>Kelas</strong></td><td>: {{ $firstPayment->snap('class_name', 'N/A') }}</td>
      </tr>
      <tr>
        <td><strong>Metode</strong></td><td colspan="3">: {{ ucfirst($firstPayment->snap('method', $firstPayment->payment_method ?? '-')) }}</td>
      </tr>
    </table>

    <table class="content-table">
      <thead>
        <tr>
          <th class="text-center" width="6%">No</th>
          <th>Keterangan</th>
          <th class="text-right" width="27%">Jumlah</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($payments as $p)
          <tr>
            <td class="text-center tabnums">{{ $loop->iteration }}</td>
            <td>
              @php
                $desc = $p->bill->feeType->name ?? 'Pembayaran';
                if (($p->bill->feeType->type ?? null) === 'bulanan' && $p->bill->period_month) {
                  try {
                    $desc .= ' (' . \Carbon\Carbon::create($p->bill->period_year, $p->bill->period_month, 1)->isoFormat('MMMM YYYY') . ')';
                  } catch (\Throwable $e) {}
                }
              @endphp
              {{ $desc }}
            </td>
            <td class="text-right tabnums">Rp {{ number_format((float) ($p->amount_paid ?? 0), 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="2" class="text-right">TOTAL DIBAYAR</th>
          <th class="text-right tabnums">Rp {{ number_format((float) $totalPaid, 0, ',', '.') }}</th>
        </tr>
      </tfoot>
    </table>

    @if(isset($unpaidBills) && $unpaidBills->isNotEmpty())
      <h4 class="title" style="text-decoration:none; font-weight:bold; margin:8px 0 4px;">
        Tunggakan per {{ \Carbon\Carbon::now()->isoFormat('D MMM YYYY') }}
      </h4>
      <table class="content-table">
        <thead>
          <tr>
            <th class="text-center" width="6%">No</th>
            <th>Keterangan</th>
            <th class="text-right" width="27%">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($unpaidBills as $bill)
            <tr>
              <td class="text-center tabnums">{{ $loop->iteration }}</td>
              <td>
                @php
                  $desc = $bill->feeType->name ?? 'Tagihan';
                  if (($bill->feeType->type ?? null) === 'bulanan' && $bill->period_month) {
                    try {
                      $desc .= ' (' . \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') . ')';
                    } catch (\Throwable $e) {}
                  }
                @endphp
                {{ $desc }}
              </td>
              <td class="text-right tabnums">Rp {{ number_format((float) ($bill->remaining_amount ?? 0), 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <th colspan="2" class="text-right">TOTAL TUNGGAKAN</th>
            <th class="text-right tabnums">Rp {{ number_format((float) ($totalArrears ?? 0), 0, ',', '.') }}</th>
          </tr>
        </tfoot>
      </table>
    @endif

    {{-- tanda tangan + QR (ikut konten → hanya di halaman terakhir) --}}
    <div class="sign-qr">
      <div class="sign-box">
        <div>Diterima Oleh,</div>
        <div style="height:34px;"></div>
        <div>( {{ $firstPayment->user->name ?? '-' }} )</div>
      </div>
      <div class="qr-box">
        <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR">
      </div>
    </div>
    <div class="note-row">
      <em>Dicetak dari sistem dan merupakan bukti pembayaran yang sah.</em>
      <!-- nomor halaman sudah di footer -->
    </div>
  </main>
</body>
</html>

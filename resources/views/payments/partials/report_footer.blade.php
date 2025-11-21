<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body{ font-family: Helvetica, Arial, sans-serif; font-size:11pt; color:#0b0b0b; margin:0; }
  .wrap{ width:100%; padding:0 5mm; }          /* <— padding kanan/kiri 10mm */
  table{ width:100%; border-collapse:collapse; }
  td{ border:none; width:50%; text-align:center; vertical-align:top; padding:2mm; }
  .gap{ height:10mm; }
  .u{ text-decoration:underline; font-weight:bold; }
  .pagenum{ font-size:9pt; text-align:right; margin-top:3mm; }
  </style>
</head>
<body>
  <div class="wrap">
    <table>
      <tr>
        <td>
          <div>Mengetahui,</div>
          <div>Kepala Sekolah</div>
          <div class="gap"></div>
          <div class="u">{{ $headmasterName }}</div>
        </td>
        <td>
          <div>{{ $school->address_line_2 ?? 'Kota' }}, {{ $reportDate->translatedFormat('d F Y') }}</div>
          <div>Bendahara</div>
          <div class="gap"></div>
          <div class="u">{{ $treasurerName }}</div>
        </td>
      </tr>
    </table>
    <div class="pagenum">
      Laporan Penerimaan Pembayaran Harian Tanggal {{ $reportDate->translatedFormat('d F Y') }} - Halaman <span class="pageNumber"></span> dari <span class="totalPages"></span>
    </div>
  </div>
</body>
</html>
 
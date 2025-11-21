<style>
  /* F4: 215.9mm × 330mm (pakai orientasi landscape) */
  @page { size: 330mm 215.9mm; margin: 8mm 8mm 14mm 10mm; }

  body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 10pt; color:#0d0d0d; }

  /* supaya header ulang di setiap halaman */
  thead { display: table-header-group; }
  tfoot { display: table-footer-group; }
  tr    { page-break-inside: avoid; }

  /* KOP (gaya payments) */
  .header-container { display:flex; justify-content:center; align-items:center; margin-bottom: 8px; }
  .kop-surat { width:100%; max-width: 1200px; text-align:center; } /* sedikit dilebarkan */
  .kop-surat-table { width:100%; border:none; }
  .kop-surat-table td { border:none; vertical-align:middle; }
  .kop-logo { width: 90px; text-align:center; }
  .kop-logo img { max-height: 75px; width:auto; }
  .kop-text { text-align:center; line-height:1; }
  .kop-text * { margin:0; padding:0; }
  .kop-divider { border-top: 3px solid #000; margin-top: 0px; }
  .kop-divider-thin { border-top: 1px solid #000; margin-top: 1px; margin-bottom: 4px; }

  /* Tabel */
  table { width:100%; border-collapse: collapse; }
  th, td { border: 1px solid #555; padding: 3px 4px; vertical-align: middle; line-height:1; } /* middle align */
.sign   { height: 10mm; vertical-align: middle; }  /* kotak tanda tangan juga di-tengah */
  th { background:#f2f2f2; text-align:center; }
  .center { text-align:center; }
  .nowrap { white-space:nowrap; }

  /* kolom kecil */
  .w-num  { width:9mm; font-size: 10pt;}
  .w-seat { width:12mm; font-size: 10pt;}
  .w-nis  { width:24mm; }
  .w-nama  { width:60mm; }

  .sign  { height: 10mm; }
  .page-break { page-break-after: always; }
  .session { font-weight:600; }
  .date-head {
  font-size: 10pt;       /* ← kecilkan di sini (mis. 9pt / 8.5pt) */
  line-height: 1.1;
  padding: 2px 3px;     /* rapatkan padding */
  font-weight: 600;     /* opsional: bisa 500 jika mau lebih ringan */
}

/* kalau mau angka sesi juga agak kecil */
thead .session {
  font-size: 10pt;     /* opsional */
  line-height: 1.05;
  padding: 1px 2px;
}
</style>

<script type="text/php">
if (isset($pdf)) {
    $font = $fontMetrics->get_font("DejaVu Sans","normal");
    $size = 9;
    $pageText = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
    $width = $fontMetrics->get_text_width($pageText, $font, $size);
    $x = $pdf->get_width() - $width - 20;
    $y = $pdf->get_height() - 20;
    $pdf->page_text($x, $y, $pageText, $font, $size, [0,0,0]);
}
</script>
</head>
<body>

@foreach($contexts as $idx => $ctx)

  {{-- KOP --}}
  <div class="header-container">
    <div class="kop-surat">
      <table class="kop-surat-table">
        <tbody>
          <tr>
            <td class="kop-logo">
              @if(!empty($logoKiriBase64))
                <img src="{{ $logoKiriBase64 }}" alt="Logo Kiri">
              @endif
            </td>
            <td class="kop-text">
              @if(isset($school->identityLines) && $school->identityLines->count())
                @foreach($school->identityLines as $line)
                  {!! $line->text !!}
                @endforeach
              @else
                <h3 style="margin:0; font-weight:700; text-transform:uppercase;">{{ $school->name }}</h3>
                <div style="font-size:10pt;">
                  {{ trim(($school->address_line_1 ?? '').' '.($school->address_line_2 ?? '')) }}
                </div>
              @endif
            </td>
            <td class="kop-logo">
              @if(!empty($logoKananBase64))
                <img src="{{ $logoKananBase64 }}" alt="Logo Kanan">
              @endif
            </td>
          </tr>
        </tbody>
      </table>
      <div class="kop-divider"></div>
      <div class="kop-divider-thin"></div>
    </div>
  </div>

  {{-- Judul & info ruang --}}
  <div style="text-align:center; margin: 0 0 6px;">
    <div style="font-size:14px; font-weight:bold; text-transform:uppercase; margin-bottom:2px;">
      DAFTAR HADIR PELAKSANAAN {{ strtoupper($exam->name) }}
    </div>
    @if(isset($exam->academicYear)) <div><strong>Tahun Ajaran:</strong> {{ $exam->academicYear->name }}</div> @endif
    <div><strong>Ruang:</strong> {{ $ctx['room'] }} &nbsp; &nbsp; &nbsp; &nbsp; @if(!empty($ctx['class_name'])) <strong>Kelas:</strong> {{ $ctx['class_name'] }}@endif</div>
  </div>

  @php
    // === AMBIL VARIABEL KONTEN DARI KONTEXT ===
    $orderedDates  = $ctx['orderedDates']  ?? collect();
    $dateSubCounts = $ctx['dateSubCounts'] ?? [];
    $rows          = $ctx['rows']          ?? collect();
    $split         = !empty($ctx['splitByClass']); // true = tabel sudah per-kelas → sembunyikan kolom "Kelas"
  @endphp

  <table>
  <thead>
    <tr>
      <th class="w-num" rowspan="2">Urut</th>
      <th class="w-seat" rowspan="2">No Kursi</th>
      <th class="w-nis" rowspan="2">NIS</th>
      <th class="w-nama"rowspan="2">Nama</th>
      @unless($split)
        <th class="w-class" rowspan="2">Kelas</th>
      @endunless

      @foreach($orderedDates as $date)
        @php
          $cnt = max(1, (int)($dateSubCounts[$date] ?? 1));
          $label = \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM YYYY');
        @endphp
        <th class="center date-head" colspan="{{ $cnt }}">{{ $label }}</th>
      @endforeach

      <th class="nowrap" rowspan="2">Ket</th>
    </tr>
    <tr>
      @foreach($orderedDates as $date)
        @php $cnt = max(1, (int)($dateSubCounts[$date] ?? 1)); @endphp
        @for($i=1; $i<=$cnt; $i++)
          <th class="center session">{{ $i }}</th>
        @endfor
      @endforeach
    </tr>
  </thead>

  <tbody>
    @php $rowNo = 0; @endphp
    @foreach($rows as $r)
      @php $rowNo++; @endphp
      <tr>
        <td class="center">{{ $rowNo }}</td>
        <td class="center">{{ $r->seat }}</td>
        <td class="center">{{ $r->nis }}</td>
        @php
    $nm = trim((string)$r->name);
    $parts = preg_split('/\s+/u', $nm, -1, PREG_SPLIT_NO_EMPTY);
    if (count($parts) > 3) {
        $first3 = array_slice($parts, 0, 3);
        $rest   = array_slice($parts, 3);
        $restInits = array_map(function($w){ return mb_substr($w, 0, 1) . '.'; }, $rest);
        $nm = implode(' ', array_merge($first3, $restInits));
    }
@endphp
<td class="name-cell">{{ $nm }}</td>
        @unless($split)
          <td class="center">{{ $r->class }}</td>
        @endunless

        @foreach($orderedDates as $date)
          @php $cnt = max(1, (int)($dateSubCounts[$date] ?? 1)); @endphp
          @for($k=0; $k<$cnt; $k++)
            <td class="sign"></td>
          @endfor
        @endforeach

        <td></td>
      </tr>
    @endforeach
  </tbody>
</table>

  @if($idx < count($contexts) - 1)
    <div class="page-break"></div>
  @endif
@endforeach

</body>
</html>

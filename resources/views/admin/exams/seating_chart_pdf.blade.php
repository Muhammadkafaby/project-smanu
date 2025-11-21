<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Denah Duduk - Ruang {{ $roomNumber }}</title>
  <style>
    /* Halaman */
    @page { size: A4 portrait; margin: 12mm; }
    body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 10px; }
    .container { width: 186mm; margin: 0 auto; } /* 210 - 2*12 */

    /* KOP SEKOLAH (dibesarkan) */
    .kop-wrap { text-align: center; }
    .kop-img  { max-width: 186mm; max-height: 34mm; height: auto; width: auto; } /* ← was 26mm */
    .kop-line { border-bottom: 2px solid #000; margin: 6px 0 10px; }

    /* Judul */
    .header { text-align: center; }
    .header h1 { font-size: 14px; margin: 0; font-weight: bold; text-transform: uppercase; }
    .header p.sub { font-size: 12px; margin: 2px 0; }
    .room-box { font-size: 18px; font-weight: bold; margin-top: 6px; border: 2px solid #000; display: inline-block; padding: 3px 14px; }

    /* Pengawas: total 186mm => 45 | 96 | 45  */
    table.table-pengawas { width: 186mm; border-collapse: collapse; table-layout: fixed; margin: 12px 0 10px; }
    .table-pengawas td { border: 1px solid #000; padding: 8px; text-align: center; font-weight: bold; }

    /* GRID MEJA: 4 x 46mm = 184mm di tengah halaman */
    table.grid { width: 184mm; margin: 0 auto; border-collapse: collapse; table-layout: fixed; }
    .grid tr { page-break-inside: avoid; }
    .grid td.meja-cell { vertical-align: top; padding: 2.5mm; }

    .meja-box { border: 1px solid #000; width: 100%; box-sizing: border-box; }

    /* Dalam meja: 2 kursi @ 23mm */
    table.meja-inner { width: 100%; border-collapse: collapse; table-layout: fixed; }
    .meja-inner td { padding: 4mm 3mm; vertical-align: top; box-sizing: border-box; min-height: 18mm; }
    .kursi-left { border-right: 1px dashed #999; }

    .kursi-nomor { font-weight: bold; font-size: 11px; }
    .kursi-nama  { font-size: 9px; white-space: nowrap; }
    .kursi-kelas { font-size: 8px; color: #555; }

    .ghost { visibility: hidden; height: 12mm; }

    /* Rekap + QR */
    table.summary { width: 186mm; margin-top: 16px; border-collapse: collapse; table-layout: fixed; }
    .summary td { vertical-align: top; }
    .summary .left  { width: 80mm; }
    .summary .spacer{ width: auto; }
    .summary .right { width: 38mm; text-align: center; }

    table.rekap { width: 80mm; border: 1px solid #000; padding: 8px; font-size: 11px; display: inline-table; table-layout: fixed; }
    .rekap td { padding: 2px 6px; }

    .qr-img { width: 32mm; height: 32mm; }
    .qr-caption { font-size: 8px; margin-top: 3mm; color: #444; }
  </style>
</head>
<body>
<div class="container">

  {{-- KOP SEKOLAH + GARIS --}}
  @php
      $kopOk = false;
      if (!empty($school->letterhead_path)) {
          $absKop = storage_path('app/public/' . ltrim($school->letterhead_path, '/'));
          $kopOk = file_exists($absKop);
      }
  @endphp
  <div class="kop-wrap">
    @if($kopOk)
      <img class="kop-img" src="{{ $absKop }}" alt="Kop Sekolah">
    @else
      <div style="font-weight:bold; font-size:14px; text-transform:uppercase;">{{ $school->name }}</div>
      <div style="font-size:12px;">
        {{ trim(($school->address_line_1 ?? '').' '.($school->address_line_2 ?? '')) }}
      </div>
    @endif
    <div class="kop-line"></div>
  </div>

  {{-- JUDUL --}}
  <div class="header">
    <h1>DENAH TEMPAT DUDUK</h1>
    <p class="sub">{{ strtoupper($exam->name) }}</p>
    <p class="sub">Tahun Ajaran {{ $exam->academicYear->name }}</p>
    <div class="room-box">RUANG: {{ $roomNumber }}</div>
  </div>

  {{-- PENGAWAS --}}
  <table class="table-pengawas">
    <colgroup>
      <col style="width:45mm"><col style="width:96mm"><col style="width:45mm">
    </colgroup>
    <tr>
      <td>PENGAWAS 1</td>
      <td style="border:none;"></td>
      <td>PENGAWAS 2</td>
    </tr>
  </table>

  @php
    /* ====== FUNGSI & DATA ====== */
    $getClassName = fn($s) => optional(optional($s)->student->currentEnrollment->studentClass)->name ?? '';
    $getLevel = function($className) {
        if (preg_match('/\b(XII|XI|X)\b/u', strtoupper($className), $m)) return $m[1];
        return '';
    };
    $nisOf = function($student) {
        return $student->nis ?? $student->nisn ?? $student->student_number ?? $student->registration_number ?? $student->id;
    };

    $tablesPerRow  = 4;
    $seatsPerTable = 2;

    // Urutkan nomor kursi natural
    $sorted = $assignments->sortBy(function ($a) {
        $num = (int) preg_replace('/\D+/', '', (string) $a->seat_number);
        $suf = preg_replace('/^\d+/', '', (string) $a->seat_number);
        return sprintf('%05d-%s', $num, $suf);
    })->values();

    // Greedy pairing (beda tingkat/kelas), jika tidak ada, kanan kosong
    $list = $sorted->values()->all();
    $pairs = [];
    while (count($list) > 0) {
        $a = array_shift($list);
        $pair = [$a, null];

        $aClass = $getClassName($a);
        $aLevel = $getLevel($aClass);

        $foundIdx = null;
        foreach ($list as $idx => $cand) {
            $cClass = $getClassName($cand);
            $cLevel = $getLevel($cClass);
            $sameClass = trim(strtoupper($aClass)) === trim(strtoupper($cClass));
            $sameLevel = $aLevel !== '' && $aLevel === $cLevel;
            if (!$sameClass && !$sameLevel) { $foundIdx = $idx; break; }
        }
        if ($foundIdx !== null) {
            $pair[1] = $list[$foundIdx];
            array_splice($list, $foundIdx, 1);
        }
        $pairs[] = $pair;
    }

    $rows = collect($pairs)->chunk($tablesPerRow);
    $rekap = $sorted->groupBy('student.currentEnrollment.studentClass.name');
    $totalPeserta = $sorted->count();

    // QR
    $qrText = "Ujian: ".trim($exam->name)
           . "\nTahun Ajaran: ".trim($exam->academicYear->name)
           . "\nRuang: ".$roomNumber
           . "\nTotal Peserta: ".$totalPeserta;

    $logoAttr = $school->logo ?? $school->logo_path ?? null;
    $logoAbs  = $logoAttr ? storage_path('app/public/' . ltrim($logoAttr, '/')) : null;
    $logoOk2  = $logoAbs && file_exists($logoAbs);

    $qrPngBase64 = null;
    try {
        if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
            $qr = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(360)->errorCorrection('H');
            if ($logoOk2) { $qr = $qr->merge($logoAbs, .25, true); } // ubah .25 untuk skala logo
            $qrPngBase64 = base64_encode($qr->generate($qrText));
        } elseif (class_exists(\SimpleSoftwareIO\QrCode\Generator::class)) {
            $gen = app(\SimpleSoftwareIO\QrCode\Generator::class)->format('png')->size(360)->errorCorrection('H');
            if ($logoOk2) { $gen = $gen->merge($logoAbs, .25, true); }
            $qrPngBase64 = base64_encode($gen->generate($qrText));
        }
    } catch (\Throwable $e) { $qrPngBase64 = null; }
  @endphp

  {{-- DENAH --}}
  <table class="grid">
    <colgroup>
      <col style="width:46mm"><col style="width:46mm"><col style="width:46mm"><col style="width:46mm">
    </colgroup>

    @foreach($rows as $row)
      <tr>
        @foreach($row as $pair)
          @php $p1 = $pair[0]; $p2 = $pair[1]; @endphp
          <td class="meja-cell">
            <div class="meja-box">
              <table class="meja-inner">
                <colgroup><col style="width:23mm"><col style="width:23mm"></colgroup>
                <tr>
                  <td class="kursi-left">
                    @if($p1)
                      <div class="kursi-nomor">{{ $p1->seat_number }}</div>
                      <div class="kursi-nama">{{ $nisOf($p1->student) }}</div>
                      <div class="kursi-kelas">{{ $getClassName($p1) }}</div>
                    @else
                      <div class="ghost">&nbsp;</div>
                    @endif
                  </td>
                  <td>
                    @if($p2)
                      <div class="kursi-nomor">{{ $p2->seat_number }}</div>
                      <div class="kursi-nama">{{ $nisOf($p2->student) }}</div>
                      <div class="kursi-kelas">{{ $getClassName($p2) }}</div>
                    @else
                      <div class="ghost">&nbsp;</div>
                    @endif
                  </td>
                </tr>
              </table>
            </div>
          </td>
        @endforeach

        @for($i = $row->count(); $i < $tablesPerRow; $i++)
          <td class="meja-cell">
            <div class="meja-box">
              <table class="meja-inner">
                <colgroup><col style="width:23mm"><col style="width:23mm"></colgroup>
                <tr>
                  <td class="kursi-left"><div class="ghost">&nbsp;</div></td>
                  <td><div class="ghost">&nbsp;</div></td>
                </tr>
              </table>
            </div>
          </td>
        @endfor
      </tr>
    @endforeach
  </table>

  {{-- REKAP + QR --}}
  <table class="summary">
    <colgroup>
      <col style="width:80mm"><col style="width:auto"><col style="width:38mm">
    </colgroup>
    <tr>
      <td class="left">
        <table class="rekap">
          <colgroup><col style="width:52mm"><col style="width:6mm"><col style="width:22mm"></colgroup>
          <tr><td colspan="3" style="font-weight:bold; text-transform:uppercase;">REKAPITULASI PESERTA RUANG {{ $roomNumber }}</td></tr>
          @foreach($rekap as $kls => $items)
            <tr><td>{{ $kls }}</td><td>:</td><td>{{ $items->count() }} Orang</td></tr>
          @endforeach
          <tr><td style="font-weight:bold;">TOTAL</td><td style="font-weight:bold;">:</td><td style="font-weight:bold;">{{ $totalPeserta }} Orang</td></tr>
        </table>
      </td>
      <td class="spacer"></td>
      <td class="right">
        @if($qrPngBase64)
          <img class="qr-img" src="data:image/png;base64,{{ $qrPngBase64 }}" alt="QR">
          <div class="qr-caption">Scan untuk verifikasi</div>
        @endif
      </td>
    </tr>
  </table>

</div>
</body>
</html>

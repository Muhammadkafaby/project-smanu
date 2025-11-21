@php
  $cols = 3; $rows = 4;
@endphp
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Label Kursi - {{ $exam->name }}</title>
<style>
  @page { size: 200mm 145mm; margin: 15mm 4mm 7mm; }
  
  html,body{margin:0;padding:0}
  body{font-family:DejaVu Sans,Arial,sans-serif;color:#111}

  .sheet{width:100%;}
  .sheet + .sheet{ page-break-before: always; }

  table{width:100%; border-collapse:separate; border-spacing: 0 3.8mm; table-layout:fixed}

  td.cell{
    box-sizing:border-box;
    width:64mm;
    height: 27mm;
    padding:1.5mm 2.5mm;
    border:.3mm dashed #ffffff;
    border-radius:2mm;
    vertical-align:middle;
    text-align:center;
    overflow:hidden;
  }
  .inner{ display:inline-block; text-align:left; max-width:100% }
  .sch{ font-size:9px; color:#444; line-height:1.15; }
  .seat{ font-size:20px; font-weight:800; line-height:1; margin:.5mm 0 .5mm; }
  .meta{ font-size:9.5px; line-height:1.2; }
  .meta .row{ margin-top:.3mm; display:flex; gap:1mm; }
  .meta .lbl{ min-width:13mm; color:#333; }

  /* ▼▼▼ STYLE BARU UNTUK PEWARNAAN ▼▼▼ */
  .seat.is-grade-11,
  .meta-value.is-grade-11 {
    color: #0d6efd; /* Warna Biru yang Elegan */
  }
</style>
</head>
<body>

@foreach($pages as $page)
  @php
    $currentPageItems = $page->values();
  @endphp
  <table class="sheet">
    @for($r=0; $r<$rows; $r++)
      <tr>
        @for($c=0; $c<$cols; $c++)
          @php 
            $idx = $r*$cols + $c; 
            $item = $currentPageItems[$idx] ?? null; 
          @endphp
          <td class="cell">
            @if($item)
              @php
                // Ambil data tingkatan kelas (misal: 10, 11, atau 12)
                $grade = $item->student?->currentEnrollment?->studentClass?->grade_level;
              @endphp
              <div class="inner">
                <div class="sch">{{ $school->name }}</div>
                <div class="sch">{{ $exam->name }}</div>
                
                {{-- Beri class 'is-grade-11' jika tingkatannya adalah 11 --}}
                <div class="seat @if($grade == 11) is-grade-11 @endif">
                    No. {{ $item->seat_number ?: '-' }}
                </div>
                
                <div class="meta">
                  <div class="row">
                      <span class="lbl"><strong>Ruang</strong></span>
                      <span>: {{ $item->room_number ?: '-' }}</span>
                  </div>
                  <div class="row">
                      <span class="lbl"><strong>Kelas</strong></span>
                      {{-- Beri class 'is-grade-11' pada span nama kelas jika tingkatannya 11 --}}
                      <span class="meta-value @if($grade == 11) is-grade-11 @endif">
                          : {{ $item->student?->currentEnrollment?->studentClass?->name ?: '-' }}
                      </span>
                  </div>
                  <div class="row">
                      <span class="lbl"><strong>NIS</strong></span>
                      <span>: {{ $item->student?->nis ?: '-' }}</span>
                  </div>
                </div>
              </div>
            @endif
          </td>
        @endfor
      </tr>
    @endfor
  </table>
@endforeach

</body>
</html>
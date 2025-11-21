<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Hadir – {{ $exam->name }} – Ruang {{ $room }}</title>
<style>
  @page { size: A4 landscape; margin: 10mm 12mm; }
  body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10pt; color:#111; }
  table { width:100%; border-collapse: collapse; }
  th, td { border: 1px solid #555; padding: 3px 4px; }
  th { background:#f3f3f3; }
  .kop td { border:0; }
  .kop h2 { margin:6px 0 2px; font-size: 14pt; }
  .kop small { display:block; line-height:1.2; }
  .center { text-align:center; }
  .nowrap { white-space:nowrap; }
  .w-num { width:14mm; }
  .w-nis { width:28mm; }
  .w-seat{ width:18mm; }
  .w-class{ width:24mm; }
  .sign { height: 10mm; } /* tinggi kotak tanda tangan */
</style>
</head>
<body>

<table class="kop" width="100%">
  <tr>
    <td width="18%" class="center">
      @php
        $logo = $school->logo_kiri ? storage_path('app/public/'.$school->logo_kiri) : null;
      @endphp
      @if($logo && file_exists($logo))
        <img src="data:{{ \Illuminate\Support\Facades\File::mimeType($logo) }};base64,{{ base64_encode(\Illuminate\Support\Facades\File::get($logo)) }}" style="max-height:70px;">
      @endif
    </td>
    <td class="center">
      @forelse($identityLines as $line){!! $line->text !!}@empty
        <h2>{{ $school->name }}</h2>
        <small>{{ $school->address }}</small>
      @endforelse
      <hr>
      <h2>DAFTAR HADIR PELAKSANAAN {{ strtoupper($exam->name) }}</h2>
      <div><strong>Ruang:</strong> {{ $room }}</div>
    </td>
    <td width="18%"></td>
  </tr>
</table>

@php
  // hitung total subkolom semua hari untuk lebar tabel
  $totalSubCols = collect($orderedDates)->sum(fn($d) => count($days[$d] ?? []));
@endphp

<table>
  {{-- HEADER 2 BARIS --}}
  <tr>
    <th class="w-num" rowspan="2">Urut</th>
    <th class="w-seat" rowspan="2">No Kursi</th>
    <th class="w-nis" rowspan="2">NIS/NISN</th>
    <th rowspan="2">Nama</th>
    <th class="w-class" rowspan="2">Kelas</th>

    @foreach($orderedDates as $date)
      @php
        $subs = $days[$date] ?? [];
        $label = \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM YYYY');
      @endphp
      <th class="center" colspan="{{ max(1,count($subs)) }}">{{ $label }}</th>
    @endforeach

    <th class="nowrap" rowspan="2">Ket</th>
  </tr>
  <tr>
    @foreach($orderedDates as $date)
      @php $subs = $days[$date] ?? []; @endphp
      @forelse($subs as $i => $sub)
        <th class="center nowrap">{{ $sub['subject'] }}</th>
      @empty
        <th class="center">—</th>
      @endforelse
    @endforeach
  </tr>

  {{-- DATA SISWA --}}
  @foreach($rows as $i => $r)
    <tr>
      <td class="center">{{ $i+1 }}</td>
      <td class="center">{{ $r->seat }}</td>
      <td class="center">{{ $r->nis }}</td>
      <td>{{ $r->name }}</td>
      <td class="center">{{ $r->class }}</td>

      @foreach($orderedDates as $date)
        @php $subs = $days[$date] ?? []; $cnt = max(1,count($subs)); @endphp
        @for($k=0;$k<$cnt;$k++)
          <td class="sign"></td>
        @endfor
      @endforeach

      <td></td>
    </tr>
  @endforeach
</table>

</body>
</html>

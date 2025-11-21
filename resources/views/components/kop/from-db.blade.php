@props([
  /** @var \App\Models\School $school */
  'school',
  /** @var \Illuminate\Support\Collection|\App\Models\SchoolIdentityLine[] $lines */
  'lines' => collect(),
  // tinggi maksimum logo dalam piksel (sesuaikan bila ingin lebih besar/kecil)
  'maxLogoPx' => 52,
  // jarak antar-baris teks
  'lineHeight' => 1.2,
  // tambahan class wrapper opsional
  'class' => '',
])

@php
  $logoLeft  = $school->logoLeftDataUri();
  $logoRight = $school->logoRightDataUri();
@endphp

<table class="kop-table {{ $class }}" width="100%" style="border-collapse:collapse;">
  <tbody>
  <tr>
    <td width="16%" align="center" style="vertical-align:middle;">
      @if($logoLeft)
        <img src="{{ $logoLeft }}" alt="Logo Kiri" style="max-height:{{ $maxLogoPx }}px;">
      @endif
    </td>
    <td align="center" style="padding:0;">
      {{-- Normalisasi margin <p> yang tersimpan dari editor --}}
      <div style="line-height: {{ $lineHeight }}; margin:0;">
        <style>.kop-table p{margin:0}</style>
        @foreach($lines as $line)
          <div style="font-size: {{ (int)($line->font_size ?: 12) }}pt; {{ $line->is_bold ? 'font-weight:700;' : '' }}">
            {{-- text boleh HTML (span/b/i/u dsb) --}}
            {!! $line->text !!}
          </div>
        @endforeach
      </div>
    </td>
    <td width="16%" align="center" style="vertical-align:middle;">
      @if($logoRight)
        <img src="{{ $logoRight }}" alt="Logo Kanan" style="max-height:{{ $maxLogoPx }}px;">
      @endif
    </td>
  </tr>
  </tbody>
</table>

<hr style="border:0;border-top:1px solid #333; margin:4px 0 6px;">

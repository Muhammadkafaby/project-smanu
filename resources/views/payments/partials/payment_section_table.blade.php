{{-- resources/views/payments/partials/payment_section_table.blade.php --}}
@php
  // ambil flag dari payload
  $showSubtotal = $show_subtotal ?? false;
  $first        = $firstPayment;
  $rowspan      = $chunkItems->count();
  $latestEnrollment = $first->student->enrollments->first();
  $className    = $latestEnrollment?->studentClass?->name ?? 'N/A';
@endphp

<div class="section-title">PENERIMAAN METODE {{ strtoupper($method) }}</div>

<table class="payment-details-table">
  <thead>
    <tr>
      <th style="width:6%;font-size:8pt;">Waktu</th>
      <th style="width:10%;">Kwitansi</th>
      <th style="width:12%;">Kelas</th>
      <th>Nama Siswa</th>
      <th>Uraian</th>
      <th style="width:14%;" class="text-right">Jumlah</th>
      <th style="width:14%;">Petugas</th>
    </tr>
  </thead>
  <tbody>
    @foreach($chunkItems as $idx => $payment)
      <tr>
        @if($idx === 0)
          <td class="text-center" rowspan="{{ $rowspan }}" style="font-size:8pt;">
            {{ \Carbon\Carbon::parse($first->created_at)->format('H:i') }}
          </td>
          <td rowspan="{{ $rowspan }}" style="text-align:center;font-size:9pt;">
            {{ substr($first->receipt_number, -4) }}
          </td>
          <td rowspan="{{ $rowspan }}">{{ $className }}</td>
          <td rowspan="{{ $rowspan }}">
            @php
              $fullName = trim($first->student->full_name);
              $words = preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $formattedName = $fullName;
              if (count($words) > 3) {
                $firstThree = array_slice($words, 0, 3);
                $rest = array_slice($words, 3);
                $initials = '';
                foreach ($rest as $w) { $initials .= ' '.strtoupper(mb_substr($w,0,1)).'.'; }
                $formattedName = implode(' ', $firstThree).$initials;
              }
            @endphp
            {{ $formattedName }}
          </td>
        @endif

        <td>
          {{ $payment->bill->feeType->name }}
          @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month)
            <span style="font-size:8pt;color:#555;">
              ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
            </span>
          @endif
          @if(isset($activeAcademicYearId) && (int)$payment->bill->academic_year_id !== (int)$activeAcademicYearId)
            <span style="font-size:8pt;font-weight:600;color:#dc2626;">(Tgk)</span>
          @endif
        </td>

        <td class="text-right">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>

        @if($idx === 0)
          <td rowspan="{{ $rowspan }}">
            @php
              $officerFullName = trim($first->user->name ?? '');
              $words = preg_split('/\s+/', $officerFullName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
              $abbr = $officerFullName;
              if (count($words) > 1) {
                $abbr = $words[0];
                for ($i=1;$i<count($words);$i++) $abbr .= ' '.strtoupper(mb_substr($words[$i],0,1)).'.';
              }
              $strlen = fn($s) => mb_strlen($s);
              $substr = fn($s,$a,$b=null) => is_null($b)?mb_substr($s,$a):mb_substr($s,$a,$b);
              $display = $abbr;
              if ($strlen($display) > 10) {
                $firstW = $words[0] ?? '';
                $mi = (count($words)>=2) ? (' '.strtoupper($substr($words[1],0,1)).'.') : '';
                $candidate = trim($firstW.$mi);
                $display = ($strlen($candidate) <= 10) ? $candidate : $firstW;
              }
            @endphp
            {{ $display }}
          </td>
        @endif
      </tr>
    @endforeach
  </tbody>

  @if($showSubtotal)
    <tfoot>
      <tr class="font-bold">
        <td colspan="5" class="text-right">SUB JUMLAH</td>
        <td class="text-right">Rp {{ number_format($chunkItems->sum('amount_paid'), 0, ',', '.') }}</td>
        <td></td>
      </tr>
    </tfoot>
  @endif
</table>

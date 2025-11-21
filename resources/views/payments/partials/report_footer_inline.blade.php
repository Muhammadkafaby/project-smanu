{{-- resources/views/payments/partials/report_footer_inline.blade.php --}}
<div class="final-signatures" style="page-break-inside: avoid; margin-top:10px;">
  <table style="width:100%; border-collapse:collapse;">
    <tr>
      <td style="width:50%; text-align:center; vertical-align:top; padding:4mm 2mm; border:none;">
        <div>Mengetahui,</div>
        <div>Kepala Sekolah</div>
        <div style="height:12mm;"></div>
        <div style="text-decoration:underline; font-weight:bold;">
          {{ $headmasterName ?: '..............................' }}
        </div>
      </td>
      <td style="width:50%; text-align:center; vertical-align:top; padding:4mm 2mm; border:none;">
        <div>{{ $school->address_line_2 ?? 'Kota' }}, {{ $reportDate->translatedFormat('d F Y') }}</div>
        <div>Bendahara</div>
        <div style="height:12mm;"></div>
        <div style="text-decoration:underline; font-weight:bold;">
          {{ $treasurerName ?: '..............................' }}
        </div>
      </td>
    </tr>
  </table>

  <div style="font-size:9pt; text-align:right; margin-top:0;">
    Halaman {{ $pageNumber }} dari {{ $totalPages }}
  </div>
</div>

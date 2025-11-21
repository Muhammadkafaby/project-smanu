<table class="sign-qr-table">
    <tr>
        <td class="sign-left">
            {{-- Dikosongkan untuk halaman 1 --}}
        </td>
        <td class="qr-right">
            @if(isset($qrImageBase64))
                <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR Code" style="width: 27mm; height: 27mm;">
            @endif
        </td>
    </tr>
</table>
{{-- ▼ Nomor halaman di bawah QR --}}
<div style="margin-top:6px; font-size:9pt; color:#666; text-align:right;">
    Halaman {{ ($pageIndex ?? 0) + 1 }} dari {{ $totalPages ?? 1 }}
</div>
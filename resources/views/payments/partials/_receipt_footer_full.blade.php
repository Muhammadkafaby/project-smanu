<table class="sign-qr-table">
    <tr>
        <td class="sign-left">
            <div>Diterima Oleh,</div>
            <div style="height: 15mm;"></div>
            <div class="font-bold">( {{ $officerNameWithTitle }} )</div>
        </td>
        <td class="qr-right">
            @if(isset($qrImageBase64))
                <img src="data:image/png;base64,{{ $qrImageBase64 }}" alt="QR Code" style="width: 27mm; height: 27mm;">
            @endif
        </td>
    </tr>
</table>
<div class="note">
    <em>Bukti pembayaran ini dicetak dari sistem dan merupakan bukti pembayaran yang sah.</em>
</div>
<div style="margin-top:6px; font-size:9pt; color:#666; text-align:right;">
    Halaman {{ ($pageIndex ?? 0) + 1 }} dari {{ $totalPages ?? 1 }}
</div>
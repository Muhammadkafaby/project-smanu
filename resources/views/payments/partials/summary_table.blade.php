{{-- resources/views/payments/partials/summary_table.blade.php --}}
<div class="summary-container">
    <div class="section-title" style="margin-bottom:5px;">REKAPAN PEMASUKAN PER JENIS BIAYA</div>
    <table class="payment-details-table">
        <thead>
            <tr>
                <th>JENIS BIAYA</th>
                <th class="text-right" style="width:20%;">TUNAI</th>
                <th class="text-right" style="width:20%;">TRANSFER</th>
                <th class="text-right" style="width:20%;">JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mergedSummary as $summary)
                <tr>
                    <td>{{ $summary->fee_type_name }}</td>
                    <td class="text-right">Rp {{ number_format($summary->cash_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($summary->transfer_amount, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($summary->total_amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold">
                <td class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right">Rp {{ number_format($totalCashPayments, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalTransferPayments, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalTodaysPayments, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

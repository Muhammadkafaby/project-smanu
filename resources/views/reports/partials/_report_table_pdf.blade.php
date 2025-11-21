{{-- File baru di: resources/views/reports/partials/_report_table_pdf.blade.php --}}
@if(!empty($data) && !$data['enrollments']->isEmpty())
<div class="report-section">
    <div class="report-group-title">{{ $title }}</div>
    
    @if($data['is_p3ke_group'] ?? false)
        <p class="p3ke-note">Catatan: Tunggakan siswa pada tabel ini dianggap Rp 0.</p>
    @endif

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" style="width: 15%;">Nama Siswa / NIS</th>
                @if($data['spp_fee_type'])
                    <th colspan="4">SPP</th>
                @endif
                @foreach($data['other_headers'] as $header)
                    <th colspan="2">{{ $header->name }}</th>
                @endforeach
                <th colspan="2">Jumlah</th> 
            </tr>
            <tr>
                @if($data['spp_fee_type'])
                    <th style="width: 8%;">Bln Akhir Bayar</th>
                    <th style="width: 7%;">Dibayar</th>
                    <th style="width: 7%;">Tunggakan</th>
                    <th style="width: 4%;">Sisa Bln</th>
                @endif
                @foreach($data['other_headers'] as $header)
                    <th style="width: 7%;">Dibayar</th>
                    <th style="width: 7%;">Tunggakan</th>
                @endforeach
                <th style="width: 8%;">Total Bayar</th>
                <th style="width: 8%;">Total Tunggakan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['enrollments'] as $enrollment)
                <tr class="{{ ($enrollment->is_inactive_entry ?? false) ? 'inactive-row' : '' }}">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        {{ $enrollment->student->full_name }} <br>
                        <span style="color: #555;">{{ $enrollment->student->nis }}</span>
                    </td>
                    @if($data['spp_fee_type'])
                        <td>{{ $enrollment->spp_summary['last_paid_month'] }}</td>
                        <td class="text-right">{{ number_format($enrollment->spp_summary['total_paid']) }}</td>
                        <td class="text-right">{{ number_format($enrollment->spp_summary['total_arrears']) }}</td>
                        <td class="text-center">{{ $enrollment->spp_summary['arrears_months'] }}</td>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        @php
                            $feeSummary = $enrollment->other_fees_summary[$header->id];
                        @endphp
                        <td class="text-right">{{ number_format($feeSummary['paid']) }}</td>
                        <td class="text-right">
                            @if($feeSummary['is_exempted'])
                                <span class="exempted-badge">Dibebaskan</span>
                            @else
                                {{ number_format($feeSummary['arrears']) }}
                            @endif
                        </td>
                    @endforeach
                    <td class="text-right font-bold">{{ number_format($enrollment->grand_total_paid) }}</td>
                    <td class="text-right font-bold">{{ number_format($enrollment->grand_total_arrears) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td class="text-right font-bold" colspan="2">JUMLAH</td>
                @if($data['spp_fee_type'])
                    <td></td>
                    <td class="text-right font-bold">{{ number_format($data['totals']['spp_paid']) }}</td>
                    <td class="text-right font-bold">{{ number_format($data['totals']['spp_arrears']) }}</td>
                    <td></td>
                @endif
                @foreach($data['other_headers'] as $header)
                    <td class="text-right font-bold">{{ number_format($data['totals'][$header->id]['paid']) }}</td>
                    <td class="text-right font-bold">{{ number_format($data['totals'][$header->id]['arrears']) }}</td>
                @endforeach
                <td class="text-right font-bold">{{ number_format($data['totals']['grand_total_paid']) }}</td>
                <td class="text-right font-bold">{{ number_format($data['totals']['grand_total_arrears']) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endif
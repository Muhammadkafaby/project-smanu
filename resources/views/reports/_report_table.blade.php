@if(!empty($data) && !$data['enrollments']->isEmpty())
<div class="report-section p-4">
    {{-- PENYESUAIAN: Tambahkan catatan khusus jika ini adalah tabel P3KE --}}
    <div class="flex justify-between items-center mb-4">
        <h3 class="report-group-title text-lg font-semibold">{{ $title }}</h3>
        @if($data['is_p3ke_group'] ?? false)
            <span class="text-sm font-medium text-blue-800 bg-blue-100 px-3 py-1 rounded-full">
                Catatan: Tunggakan siswa pada tabel ini dianggap Rp 0
            </span>
        @endif
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full text-xs">
            <thead class="bg-gray-100">
                <tr>
                    <th rowspan="2" class="py-1 px-2 text-left font-semibold text-gray-600 sticky left-0 bg-gray-100 z-10 w-10">No</th>
                    <th rowspan="2" class="py-1 px-2 text-left font-semibold text-gray-600 sticky left-10 bg-gray-100 z-10 min-w-[180px]">Nama Siswa</th>
                    
                    @if($data['spp_fee_type'])
                        <th colspan="4" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">SPP</th>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <th colspan="2" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">{{ $header->name }}</th>
                    @endforeach
                    <th colspan="2" class="py-1 px-2 text-center font-semibold text-gray-600 border-l">Jumlah</th> 
                </tr>
                <tr>
                    @if($data['spp_fee_type'])
                        <th class="py-1 px-2 text-left font-medium text-gray-500 border-l">Bln Akhir Bayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Dibayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                        <th class="py-1 px-2 text-center font-medium text-gray-500">Sisa Bln</th>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <th class="py-1 px-2 text-right font-medium text-gray-500 border-l">Dibayar</th>
                        <th class="py-1 px-2 text-right font-medium text-gray-500">Tunggakan</th>
                    @endforeach
                    <th class="py-1 px-2 text-right font-medium text-gray-500 border-l">Total Bayar</th>
                    <th class="py-1 px-2 text-right font-medium text-gray-500">Total Tunggakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($data['enrollments'] as $enrollment)
                    <tr class="{{ ($enrollment->is_inactive_entry ?? false) ? 'bg-yellow-50' : '' }}">
                        <td class="py-1 px-2 sticky left-0 z-10 {{ ($enrollment->is_inactive_entry ?? false) ? 'bg-yellow-50' : 'bg-white' }}">{{ $loop->iteration }}</td>
                        <td class="py-1 px-2 sticky left-10 z-10 {{ ($enrollment->is_inactive_entry ?? false) ? 'bg-yellow-50' : 'bg-white' }} whitespace-nowrap">
                            <span class="{{ ($enrollment->is_inactive_entry ?? false) ? 'text-red-600 font-semibold' : '' }}">{{ $enrollment->student->full_name }}</span>
                            <span class="block text-gray-500">NIS: {{ $enrollment->student->nis }}</span>
                        </td>

                        @if($data['spp_fee_type'])
                            <td class="py-1 px-2 border-l">{{ $enrollment->spp_summary['last_paid_month'] }}</td>
                            <td class="py-1 px-2 text-right">{{ number_format($enrollment->spp_summary['total_paid']) }}</td>
                            <td class="py-1 px-2 text-right text-red-600">{{ number_format($enrollment->spp_summary['total_arrears']) }}</td>
                            <td class="py-1 px-2 text-center">{{ $enrollment->spp_summary['arrears_months'] }}</td>
                        @endif
                        
                        {{-- ====================================================================== --}}
                        {{-- MODIFIKASI KUNCI ADA DI SINI --}}
                        {{-- ====================================================================== --}}
                        @foreach($data['other_headers'] as $header)
                            @php
                                $feeSummary = $enrollment->other_fees_summary[$header->id];
                            @endphp
                            <td class="py-1 px-2 text-right border-l">{{ number_format($feeSummary['paid']) }}</td>
                            <td class="py-1 px-2 text-right text-red-600">
                                {{-- Jika biaya dibebaskan mutlak, tampilkan label --}}
                                @if($feeSummary['is_exempted'])
                                    <span class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">
                                        Dibebaskan
                                    </span>
                                {{-- Jika tidak, tampilkan jumlah tunggakan --}}
                                @else
                                    {{ number_format($feeSummary['arrears']) }}
                                @endif
                            </td>
                        @endforeach
                        {{-- ====================================================================== --}}
                        {{-- AKHIR DARI MODIFIKASI --}}
                        {{-- ====================================================================== --}}
                        
                        <td class="py-1 px-2 text-right font-bold border-l">{{ number_format($enrollment->grand_total_paid) }}</td>
                        <td class="py-1 px-2 text-right font-bold text-red-600">{{ number_format($enrollment->grand_total_arrears) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-100 font-bold">
                <tr>
                    <td class="py-1 px-2 text-right sticky left-0 bg-gray-100 z-10" colspan="2">JUMLAH</td>
                    @if($data['spp_fee_type'])
                        <td class="py-1 px-2 border-l"></td>
                        <td class="py-1 px-2 text-right">{{ number_format($data['totals']['spp_paid']) }}</td>
                        <td class="py-1 px-2 text-right">{{ number_format($data['totals']['spp_arrears']) }}</td>
                        <td class="py-1 px-2"></td>
                    @endif
                    @foreach($data['other_headers'] as $header)
                        <td class="py-1 px-2 text-right border-l">{{ number_format($data['totals'][$header->id]['paid']) }}</td>
                        <td class="py-1 px-2 text-right">{{ number_format($data['totals'][$header->id]['arrears']) }}</td>
                    @endforeach
                    <td class="py-1 px-2 text-right border-l">{{ number_format($data['totals']['grand_total_paid']) }}</td>
                    <td class="py-1 px-2 text-right">{{ number_format($data['totals']['grand_total_arrears']) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif
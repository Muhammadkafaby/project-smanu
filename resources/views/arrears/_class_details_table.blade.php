@if ($data['enrollments']->isEmpty())
    {{-- Do nothing --}}
@else
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6 text-gray-900">
            <h3 class="text-lg font-semibold mb-4">{{ $title }}</h3>
            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 text-left">No</th>
                            <th class="py-2 px-4 text-left">Nama Siswa</th>
                            
                            @foreach($data['feeTypes'] as $header)
                                <th class="py-2 px-4 text-right">{{ $header->name }}</th>
                            @endforeach
                            
                            <th class="py-2 px-4 text-right font-bold">Total Tunggakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['enrollments'] as $enrollment)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-4">{{ $loop->iteration }}</td>
                                <td class="py-2 px-4 font-medium">{{ $enrollment->student->full_name }}</td>
                                
                                @foreach($data['feeTypes'] as $header)
                                    <td class="py-2 px-4 text-right">
                                        @if($enrollment->arrears_by_fee[$header->id] > 0)
                                            {{ number_format($enrollment->arrears_by_fee[$header->id], 0, ',', '.') }}
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="py-2 px-4 text-right font-bold text-red-600">
                                    {{ number_format($enrollment->total_arrears, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="2" class="py-2 px-4 text-right">Total per Jenis Biaya</td>
                            
                            @foreach($data['feeTypes'] as $header)
                                <td class="py-2 px-4 text-right">
                                    {{ number_format($data['totalsByFee'][$header->id], 0, ',', '.') }}
                                </td>
                            @endforeach

                            <td class="py-2 px-4 text-right text-red-700">
                                {{ number_format($data['grandTotal'], 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endif

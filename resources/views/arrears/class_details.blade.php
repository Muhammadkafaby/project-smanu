<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rincian Tunggakan Kelas: {{ $class->name }}
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="mb-4">
                <a href="{{ route('arrears.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    &larr; Kembali ke Daftar Tunggakan
                </a>
            </div>

            @forelse ($preparedGroups as $key => $group)
                <div class="mb-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold mb-4">
                            Kelompok Tagihan #{{ $loop->iteration }} ({{ $group['groupOfStudents']->count() }} Siswa)
                        </h3>
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-200">
                                    <tr class="border-b">
                                        <th class="py-1 px-4 text-left align-bottom" rowspan="2">Nama Siswa</th>
                                        @foreach ($group['feeTypesByYear'] as $yearData)
                                            <th class="py-1 px-4 text-center font-semibold @if(!$loop->first) border-l @endif" colspan="{{ $yearData['fee_types']->count() }}">
                                                T.A. {{ $yearData['year_name'] }}
                                            </th>
                                        @endforeach
                                        <th class="py-1 px-4 text-right align-bottom border-l" rowspan="2">Total Tunggakan</th>
                                    </tr>
                                    <tr>
                                        @foreach ($group['feeTypesByYear'] as $yearData)
                                            @foreach ($yearData['fee_types'] as $feeType)
                                                <th class="py-2 px-4 text-right font-normal @if($loop->first) border-l @endif">{{ $feeType->name }}</th>
                                            @endforeach
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($group['groupOfStudents']->sortBy('full_name') as $student)
                                        <tr class="border-b">
                                            <td class="py-2 px-4 align-top">
                                                <div>{{ $student->full_name }}</div>
                                                @php
                                                    $status = $student->status_in_class; $statusText = str_replace('_', ' ', $status);
                                                    $colorClasses = ['aktif' => 'bg-green-100 text-green-800', 'aktif_kembali' => 'bg-blue-100 text-blue-800', 'keluar' => 'bg-yellow-100 text-yellow-800', 'lulus' => 'bg-purple-100 text-purple-800', 'naik_kelas' => 'bg-indigo-100 text-indigo-800', 'default' => 'bg-gray-100 text-gray-800'];
                                                    $bgColor = $colorClasses[$status] ?? $colorClasses['default'];
                                                @endphp
                                                <div class="text-xs font-semibold inline-block px-2 py-0.5 rounded-full uppercase {{ $bgColor }}">{{ $statusText }}</div>
                                            </td>
                                            
                                            @foreach ($group['feeTypesByYear'] as $yearData)
                                                @foreach ($yearData['fee_types'] as $feeType)
                                                    <td class="py-2 px-4 text-right align-top @if($loop->first) border-l @endif">
                                                        @php
                                                            $arrearsData = $student->arrears_by_fee[$feeType->id]; $amount = $arrearsData['amount'];
                                                        @endphp
                                                        @if ($feeType->type === 'bulanan' && $amount > 0)
                                                          @php
                                                              $bills = $arrearsData['bills']; $count = $bills->count();
                                                              $sortedBills = $bills->sortBy(fn($bill) => $bill->period_year * 100 + $bill->period_month);
                                                              $firstBill = $sortedBills->first(); $lastBill = $sortedBills->last();
                                                              $range = date('M Y', mktime(0,0,0, $firstBill->period_month, 1, $firstBill->period_year));
                                                              if ($count > 1) { $range .= ' - ' . date('M Y', mktime(0,0,0, $lastBill->period_month, 1, $lastBill->period_year)); }
                                                          @endphp
                                                          <div class="font-semibold">{{ $count }} Bulan</div>
                                                          <div class="text-xs text-gray-500 -mt-1">{{ $range }}</div>
                                                        @endif
                                                        <span>Rp {{ number_format($amount, 0, ',', '.') }}</span>
                                                    </td>
                                                @endforeach
                                            @endforeach

                                            <td class="py-2 px-4 text-right align-top font-bold text-red-600 border-l">
                                                Rp {{ number_format($student->total_arrears, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-100 font-bold">
                                    <tr>
                                        <td class="py-2 px-4 text-left">TOTAL PER KOLOM</td>
                                        @foreach ($group['feeTypesByYear'] as $yearData)
                                            @foreach ($yearData['fee_types'] as $feeType)
                                                <td class="py-2 px-4 text-right @if($loop->first) border-l @endif">
                                                    Rp {{ number_format($group['totalsByFee'][$feeType->id], 0, ',', '.') }}
                                                </td>
                                            @endforeach
                                        @endforeach
                                        <td class="py-2 px-4 text-right text-blue-600 border-l">
                                            Rp {{ number_format($group['grandTotal'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 text-center text-gray-500">
                        Tidak ada data tunggakan untuk ditampilkan di kelas ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
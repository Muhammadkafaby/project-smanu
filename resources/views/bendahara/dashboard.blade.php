<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Bendahara
        </h2>
    </x-slot>

<div class="space-y-8">

            {{-- Kartu Statistik Utama --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Hari Ini</h4>
                    <p class="mt-1 text-3xl font-semibold text-green-600">Rp {{ number_format($stats['income_today'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Bulan Ini</h4>
                    <p class="mt-1 text-3xl font-semibold text-blue-600">Rp {{ number_format($stats['income_this_month'], 0, ',', '.') }}</p>
                </div>
                 <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Tunggakan Kumulatif</h4>
                    <p class="mt-1 text-3xl font-semibold text-red-600">Rp {{ number_format($stats['arrears'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Siswa Aktif</h4>
                    <p class="mt-1 text-3xl font-semibold text-indigo-600">{{ number_format($stats['aktif']) }}</p>
                </div>
            </div>

            {{-- Pemasukan Harian 7 Hari Terakhir --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Pemasukan Harian (7 Hari Terakhir)</h3>
                    <div class="grid grid-cols-7 gap-2 text-center">
                        @foreach($dailyIncome as $date => $income)
                            @php
                                $isToday = $date == now()->format('Y-m-d');
                                $carbonDate = \Carbon\Carbon::parse($date);
                            @endphp
                            <div class="p-3 rounded-lg {{ $isToday ? 'bg-blue-100 ring-2 ring-blue-300' : 'bg-gray-50' }}">
                                <div class="text-sm font-semibold text-gray-700">
                                    {{ $carbonDate->isoFormat('dd, D MMM') }}
                                </div>
                                <div class="mt-2 text-lg font-bold text-gray-800">
                                    Rp {{ number_format($income, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Statistik Detail Per Jurusan --}}
            <div>
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Statistik Siswa Aktif Per Jurusan (T.A. {{ $selectedAcademicYear->name }})</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($stats['major_details'] as $majorName => $details)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                            <h4 class="text-md font-bold text-gray-800 truncate mb-3">Jurusan: {{ $majorName }}</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Kelas</th>
                                            <th class="py-2 px-3 text-center font-semibold text-gray-600">L</th>
                                            <th class="py-2 px-3 text-center font-semibold text-gray-600">P</th>
                                            <th class="py-2 px-3 text-center font-semibold text-gray-600">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($details['classes'] as $className => $counts)
                                            <tr>
                                                <td class="py-2 px-3 whitespace-nowrap">{{ $className }}</td>
                                                <td class="py-2 px-3 text-center">{{ $counts['L'] }}</td>
                                                <td class="py-2 px-3 text-center">{{ $counts['P'] }}</td>
                                                <td class="py-2 px-3 text-center font-medium">{{ $counts['total'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-50 font-bold">
                                        <tr>
                                            <td class="py-2 px-3">Jumlah</td>
                                            <td class="py-2 px-3 text-center">{{ $details['total_L'] }}</td>
                                            <td class="py-2 px-3 text-center">{{ $details['total_P'] }}</td>
                                            <td class="py-2 px-3 text-center">{{ $details['total_all'] }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="md:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                            <p class="text-center text-gray-500">Data statistik per jurusan tidak tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Statistik Detail Per Tingkat --}}
            <div>
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Statistik Siswa Aktif Per Tingkat (T.A. {{ $selectedAcademicYear->name }})</h3>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    @if($stats['grade_details']->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="py-2 px-3 text-left font-semibold text-gray-600">Tingkat</th>
                                        @foreach($stats['all_majors'] as $major)
                                            <th class="py-2 px-3 text-center font-semibold text-gray-600">{{ $major }}</th>
                                        @endforeach
                                        <th class="py-2 px-3 text-center font-semibold text-gray-600">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($stats['grade_details'] as $grade => $details)
                                        <tr>
                                            <td class="py-2 px-3 font-medium">{{ $grade }}</td>
                                            @foreach($details['majors'] as $count)
                                                <td class="py-2 px-3 text-center">{{ $count }}</td>
                                            @endforeach
                                            <td class="py-2 px-3 text-center font-bold">{{ $details['total'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 font-bold">
                                    <tr>
                                        <td class="py-2 px-3">Jumlah</td>
                                        @foreach($stats['major_totals'] as $total)
                                            <td class="py-2 px-3 text-center">{{ $total }}</td>
                                        @endforeach
                                        <td class="py-2 px-3 text-center">{{ $stats['grand_total'] }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-500">Data statistik per tingkat tidak tersedia.</p>
                    @endif
                </div>
            </div>

    </div>
</x-app-layout>
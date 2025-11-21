<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Tunggakan Siswa
        </h2>
    </x-slot>

    <div class="space-y-8">
        
            
            <div class="bg-red-600 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <h3 class="text-lg font-semibold">Total Tunggakan Kumulatif (Semua Tahun)</h3>
                    <p class="text-4xl font-bold">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-4 gap-4">
                        <h3 class="text-lg font-semibold">Rincian Tunggakan per Kelas</h3>
                        <a href="{{ route('arrears.inactive') }}" class="text-blue-600 hover:underline font-semibold whitespace-nowrap">
                            Lihat Tunggakan Alumni / Non-Aktif &rarr;
                        </a>
                    </div>
                    
                    <form method="GET" action="{{ route('arrears.index') }}" class="mb-4">
                        <div class="flex flex-wrap items-end gap-4">
                            @if(Auth::user()->role == 'yayasan')
                                <div>
                                    <label for="school_id" class="block text-sm font-medium text-gray-700">Pilih Sekolah</label>
                                    <select name="school_id" id="school_id" class="mt-1 rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                                        <option value="">-- Pilih Sekolah --</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" {{ $schoolId == $school->id ? 'selected' : '' }}>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            @if($schoolId)
                                <div>
                                    <label for="class_id" class="block text-sm font-medium text-gray-700">Filter Kelas</label>
                                    <select name="class_id" id="class_id" class="mt-1 rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                                        <option value="">Semua Kelas</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                        </div>
                    </form>

                    @if((Auth::user()->role == 'yayasan' && !$schoolId))
                        <div class="text-center py-10 text-gray-500">
                            <p>Silakan pilih sekolah terlebih dahulu untuk menampilkan data tunggakan.</p>
                        </div>
                    @else
                        @if($enrollmentsByClass->isEmpty() && request()->has('class_id'))
                             <p class="text-center text-gray-500 py-4">Tidak ada data tunggakan untuk kelas yang dipilih.</p>
                        @endif

                        @foreach ($classes as $class)
                            @if(isset($enrollmentsByClass[$class->id]))
                                <div class="mb-6" x-data="{ open: false }">
                                    <div @click="open = !open" class="bg-gray-100 p-3 rounded-t-lg border cursor-pointer flex justify-between items-center">
                                        <h4 class="font-semibold text-gray-800">{{ $class->name }}</h4>
                                        <div class="flex items-center space-x-4">
                                            <a href="{{ route('arrears.class.details', $class) }}" class="text-sm text-blue-600 hover:underline">Detail per Jenis Biaya</a>
                                            @php $me = auth()->user(); @endphp
                                            @if($me->hasAnyRole(['bendahara_sekolah','staf_keuangan','admin_sekolah']))
                                            <a href="{{ route('arrears.class.letter', $class) }}" class="text-sm text-green-600 hover:underline">Cetak Surat Massal</a>
                                            @endif
                                            <span x-show="!open" class="text-gray-600 font-bold text-xl">+</span>
                                            <span x-show="open" class="text-gray-600 font-bold text-xl">-</span>
                                        </div>
                                    </div>
                                    <div x-show="open" x-transition class="overflow-x-auto border-l border-r border-b rounded-b-lg">
                                        <table class="min-w-full bg-white">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="py-2 px-4 text-left">Nama Siswa</th>
                                                    <th class="py-2 px-4 text-left">NIS</th>
                                                    <th class="py-2 px-4 text-left">Status di T.A. Ini</th>
                                                    <th class="py-2 px-4 text-right">Total Tunggakan (Akumulasi)</th>
                                                    <th class="py-2 px-4 text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($enrollmentsByClass[$class->id] as $enrollment)
                                                    <tr class="border-t">
                                                        <td class="py-2 px-4">{{ $enrollment->student->full_name }}</td>
                                                        <td class="py-2 px-4">{{ $enrollment->student->nis }}</td>
                                                        <td class="py-2 px-4">
                                                            @php
                                                                $status = $enrollment->status;
                                                                $colorClasses = ['aktif' => 'bg-green-200 text-green-800', 'aktif_kembali' => 'bg-blue-200 text-blue-800', 'keluar' => 'bg-yellow-200 text-yellow-800', 'naik_kelas' => 'bg-indigo-200 text-indigo-800', 'default' => 'bg-gray-200 text-gray-800'];
                                                                $bgColor = $colorClasses[$status] ?? $colorClasses['default'];
                                                            @endphp
                                                            <span class="px-2 py-1 text-xs font-semibold rounded-full uppercase {{ $bgColor }}">
                                                                {{ str_replace('_', ' ', $status) }}
                                                            </span>
                                                        </td>
                                                        <td class="py-2 px-4 text-right font-bold text-red-600">
                                                            Rp {{ number_format($enrollment->student->total_cumulative_arrears, 0, ',', '.') }}
                                                        </td>
                                                        <td class="py-2 px-4 text-center">
                                                            <a href="{{ route('arrears.details', $enrollment->student) }}" class="text-blue-600 hover:underline">Detail</a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
    </div>
</x-app-layout>
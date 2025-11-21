<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin Sekolah
        </h2>
    </x-slot>

    <style>
        .kop-preview-container {
            border: 1px solid #e5e7eb;
            padding: 1rem;
            border-radius: 0.5rem;
        }
        .kop-preview-table {
            width: 100%;
            border: none;
        }
        .kop-preview-table td {
            border: none;
            vertical-align: middle;
            text-align: center;
        }
        .kop-preview-logo {
            width: 90px; /* Sedikit diperbesar */
        }
        .kop-preview-logo img {
            max-height: 75px; /* Sedikit diperbesar */
            width: auto;
            display: inline-block;
        }
        .kop-preview-text {
            line-height: 1.2;
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px; /* Sedikit diperbesar */
        }
        .kop-preview-divider {
            border-top: 2px solid #000;
            margin-top: 4px;
        }
        .kop-preview-divider-thin {
            border-top: 0.5px solid #000;
            margin-top: 1px;
        }
    </style>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Pratinjau Profil Sekolah</h3>
                    <a href="{{ route('admin.school-profile.edit') }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-sm">
                        Lengkapi Profil
                    </a>
                </div>
                
                {{-- ========================================================== --}}
                {{-- PERUBAHAN STRUKTUR LAYOUT TOTAL DI SINI --}}
                {{-- ========================================================== --}}
                <div class="border-t pt-4">
                    
                    {{-- Bagian Info Sekolah (sekarang di atas) --}}
                    <div class="mb-8">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                             <div>
                                <h4 class="text-sm font-medium text-gray-500">Nama Sekolah</h4>
                                <p class="text-lg font-semibold">{{ $school->name }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">NPSN</h4>
                                <p>{{ $school->npsn ?? 'Belum diisi' }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">Kepala Sekolah</h4>
                                <p>{{ $school->principal_name ?? 'Belum diisi' }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-500">Alamat</h4>
                                <p>{{ $school->address_line_1 ?? 'Belum diisi' }}</p>
                                <p>{{ $school->address_line_2 ?? '' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Pratinjau Kop Surat (sekarang di bawah, dengan lebar penuh) --}}
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Pratinjau Kop Surat</h4>
                        
                        <div class="kop-preview-container">
                            <table class="kop-preview-table">
                                <tr>
                                    <td class="kop-preview-logo">
                                        @if($school->logo_kiri)
                                            <img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo Kiri">
                                        @endif
                                    </td>
                                    <td class="kop-preview-text">
                                        @forelse($school->identityLines as $line)
                                            {!! $line->text !!}
                                        @empty
                                            <p class="text-sm text-gray-400 italic">Identitas sekolah belum diisi.</p>
                                        @endforelse
                                    </td>
                                    <td class="kop-preview-logo">
                                        @if($school->logo_kanan)
                                            <img src="{{ asset('storage/' . $school->logo_kanan) }}" alt="Logo Kanan">
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @if($school->identityLines->isNotEmpty())
                                <div class="kop-preview-divider"></div>
                                <div class="kop-preview-divider-thin"></div>
                            @endif
                        </div>
                    </div>
                </div>
                {{-- ========================================================== --}}
            </div>
        </div>


            {{-- Kartu Statistik Siswa Utama --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                {{-- Siswa Aktif --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Siswa Aktif (T.A. Ini)</h4>
                    <p class="mt-1 text-3xl font-semibold text-indigo-600">{{ number_format($stats['aktif']) }}</p>
                    <ul class="mt-2 text-xs text-gray-600 space-y-1">
                        <li>• Reguler: <span class="font-medium">{{ number_format($stats['aktif_reguler']) }}</span></li>
                        <li>• Pindahan: <span class="font-medium">{{ number_format($stats['aktif_pindahan']) }}</span></li>
                        <li>• Masuk Kembali: <span class="font-medium">{{ number_format($stats['aktif_kembali']) }}</span></li>
                    </ul>
                </div>
                {{-- Jumlah Kelas --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Jumlah Kelas (T.A. {{ $selectedAcademicYear->name }})</h4>
                    <p class="mt-1 text-3xl font-semibold text-indigo-600">{{ number_format($stats['jumlah_kelas']) }}</p>
                </div>
                {{-- Total Alumni --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Alumni (s.d. {{ $selectedAcademicYear->name }})</h4>
                    <p class="mt-1 text-3xl font-semibold text-green-600">{{ number_format($stats['lulus']) }}</p>
                </div>
                {{-- Siswa Keluar --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Siswa Keluar (T.A. {{ $selectedAcademicYear->name }})</h4>
                    <p class="mt-1 text-3xl font-semibold text-red-600">{{ number_format($stats['keluar']) }}</p>
                </div>
            </div>

            {{-- Statistik Detail Per Jurusan --}}
            <div class="mb-8">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Statistik Jumlah Siswa Aktif Per Jurusan</h3>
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
                                    <tfoot class="bg-gray-50">
                                        <tr class="font-bold text-gray-700">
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

            {{-- --- KARTU STATISTIK BARU PER TINGKAT --- --}}
            <div class="mb-8">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Statistik Jumlah Siswa Aktif Per Tingkat</h3>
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
                                <tfoot class="bg-gray-50">
                                    <tr class="font-bold text-gray-700">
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

            {{-- Statistik Keuangan --}}
            <div class="mb-8">
                <h3 class="text-xl font-semibold mb-4 text-gray-700">Statistik Keuangan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Pemasukan Hari Ini --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                        <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Hari Ini</h4>
                        <p class="mt-1 text-3xl font-semibold text-green-600">Rp {{ number_format($stats['income_today'], 0, ',', '.') }}</p>
                    </div>
                    {{-- Pemasukan Bulan Ini --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                        <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Bulan Ini</h4>
                        <p class="mt-1 text-3xl font-semibold text-blue-600">Rp {{ number_format($stats['income_this_month'], 0, ',', '.') }}</p>
                    </div>
                    {{-- Total Tunggakan --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                        <h4 class="text-sm font-medium text-gray-500 truncate">Total Tunggakan (T.A. Ini)</h4>
                        <p class="mt-1 text-3xl font-semibold text-red-600">Rp {{ number_format($stats['arrears'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

    </div>
</x-app-layout>

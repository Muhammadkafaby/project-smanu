<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-600 leading-tight">
            Laporan Keuangan Konsolidasi
        </h2>
    </x-slot>

    <div class="space-y-8">
         
                    
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-medium">Ringkasan Pemasukan per Sekolah</h3>
                            <p class="text-sm text-gray-500">Data ditampilkan berdasarkan Tahun Ajaran yang dipilih di navigasi atas.</p>
                        </div>
                        <a href="{{ route('yayasan.reports.consolidated.download') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Unduh Laporan (PDF)
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama Sekolah</th>
                                    <th class="py-2 px-4 text-right">Total Pemasukan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @php $totalOverall = 0; @endphp
                                @forelse ($schools as $school)
                                    @php 
                                        // ✅ PERBAIKAN: Menggunakan nama kolom hasil withSum yang benar
                                        $totalSchoolIncome = $school->payments_sum_amount_paid ?? 0;
                                        $totalOverall += $totalSchoolIncome; 
                                    @endphp
                                    <tr>
                                        <td class="py-2 px-4">{{ $school->name }}</td>
                                        <td class="py-2 px-4 text-right">Rp {{ number_format($totalSchoolIncome, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4">Tidak ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-200 font-bold">
                                <tr>
                                    <td class="py-2 px-4 text-right">Total Keseluruhan</td>
                                    <td class="py-2 px-4 text-right">Rp {{ number_format($totalOverall, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table></div>
            </div>
        </div>
    </div>
</x-app-layout>

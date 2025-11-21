<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-600 leading-tight">
            Rincian Tunggakan: {{ $student->full_name }}
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6 flex justify-between items-center">
                        <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-600 uppercase tracking-widest hover:bg-gray-400">
                            &larr; Kembali
                        </a>
                        @php $me = auth()->user(); @endphp
                        @if($me->hasAnyRole(['bendahara_sekolah','staf_keuangan','admin_sekolah']))
                        <a href="{{ route('arrears.letter', $student) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                            Cetak Surat Tunggakan
                        </a>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <div>
                            <p class="font-bold">Nama Siswa:</p>
                            <p>{{ $student->full_name }}</p>
                        </div>
                        <div>
                            <p class="font-bold">NIS:</p>
                            <p>{{ $student->nis }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="font-bold">Total Tunggakan Keseluruhan:</p>
                            <p class="text-2xl text-red-500 font-bold">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @forelse($enrollments as $enrollment)
                        <div class="mb-8">
                            <div class="p-3 bg-gray-100 rounded-t-lg border">
                                <h3 class="font-semibold">
                                    Riwayat Kelas: {{ $enrollment->studentClass->name }} 
                                    <span class="text-sm font-normal text-gray-600">
                                        (T.A. {{ $enrollment->academicYear->name }} | Status: <span class="uppercase font-medium">{{ str_replace('_', ' ', $enrollment->status) }}</span>)
                                    </span>
                                </h3>
                                {{-- PERUBAHAN DI SINI: Menambahkan detail tanggal --}}
                                @if(in_array($enrollment->status, ['keluar', 'lulus', 'naik_kelas']))
                                    <p class="text-xs text-gray-500">Tanggal Selesai: {{ \Carbon\Carbon::parse($enrollment->end_date)->isoFormat('D MMMM YYYY') }}</p>
                                @else
                                    <p class="text-xs text-gray-500">Tanggal Aktif: {{ \Carbon\Carbon::parse($enrollment->start_date)->isoFormat('D MMMM YYYY') }}</p>
                                @endif
                            </div>
                            <div class="overflow-x-auto border-l border-r border-b rounded-b-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        {{-- PERUBAHAN DI SINI: Menambahkan header tabel lengkap --}}
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Tagihan</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Tagihan</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sudah Dibayar</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa Tagihan</th>
                                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($billsByEnrollment->get($enrollment->id, []) as $bill)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    {{ $bill->feeType->name }}
                                                    @if ($bill->feeType->type === 'bulanan')
                                                        - {{ \Carbon\Carbon::create($bill->period_year, $bill->period_month, 1)->isoFormat('MMMM YYYY') }}
                                                    @endif
                                                </td>
                                                {{-- PERUBAHAN DI SINI: Menambahkan kolom-kolom baru --}}
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-green-600">Rp {{ number_format($bill->payments_sum_amount_paid, 0, ',', '.') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-red-500">Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">{{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full @if($bill->status == 'belum_dibayar') bg-red-100 text-red-800 @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $bill->status)) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada tagihan untuk riwayat kelas ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500">Siswa ini tidak memiliki tunggakan yang sudah jatuh tempo.</p>
                    @endforelse

                </div>
        </div>
    </div>
</x-app-layout>
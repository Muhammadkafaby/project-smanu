<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Jenis Biaya
        </h2>
    </x-slot>

    <div class="space-y-8">
            {{-- Menampilkan Pesan --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    {!! session('success') !!}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    {!! session('error') !!}
                </div>
            @endif

            {{-- BIAYA MASSAL REGULER --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
                        <h3 class="text-lg font-semibold">Biaya Massal Reguler (T.A. {{ session('selected_academic_year_id') ? \App\Models\AcademicYear::find(session('selected_academic_year_id'))->name : '' }})</h3>
                        <div class="flex gap-2">
                            <a href="{{ route('bendahara.fee-types.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                                Tambah Jenis Biaya
                            </a>
                            <a href="{{ route('bendahara.fee-types.create-for-student') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold px-4 py-2 rounded-lg text-sm">
                                Tagihan Siswa Pindahan
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama</th>
                                    <th class="py-2 px-4 text-left">Tipe</th>
                                    <th class="py-2 px-4 text-left">Opsional</th>
                                    <th class="py-2 px-4 text-right">Nominal</th>
                                    <th class="py-2 px-4 text-left">Target Kelas</th>
                                    <th class="py-2 px-4 text-left">Tanggal Penetapan</th>
                                    <th class="py-2 px-4 text-center">Jml. Tagihan</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($massFeeTypes as $feeType)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4 font-medium">{{ $feeType->name }}</td>
                                        <td class="py-2 px-4">{{ ucfirst($feeType->type) }}</td>
                                        <td class="py-2 px-4">
                                        {{ $feeType->is_optional ? 'Ya' : 'Tidak' }}
                                        </td>
                                        <td class="py-2 px-4 text-right">Rp {{ number_format($feeType->amount, 0, ',', '.') }}</td>
                                        <td class="py-2 px-4">{{ str_replace(',', ', ', $feeType->target_grade_level) }}</td>
                                        <td class="py-2 px-4">
                                            @if($feeType->type === 'bulanan')
                                                Setiap Bulan
                                            @else
                                                {{ $feeType->start_billing_date ? \Carbon\Carbon::parse($feeType->start_billing_date)->format('d-m-Y') : '-' }}
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 text-center">{{ $feeType->bills_count }}</td>
                                        <td class="py-2 px-4 text-center">
                                            @if($feeType->payments_count > 0)
                                                <span class="text-gray-400 text-xs italic">Terkunci</span>
                                            @else
                                                <form action="{{ route('bendahara.fee-types.destroy', $feeType->id) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus jenis biaya ini? Ini akan menghapus semua tagihan terkait.')" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center py-4 text-gray-500">Tidak ada biaya massal reguler.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $massFeeTypes->links() }}</div>
                </div>
            </div>

            {{-- BIAYA INDIVIDUAL --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Biaya Individual & Khusus per Siswa (T.A. {{ session('selected_academic_year_id') ? \App\Models\AcademicYear::find(session('selected_academic_year_id'))->name : '' }})</h3>
                    @forelse($individualFeeTypes as $studentName => $feeTypes)
                        <div class="mb-2 border rounded">
                            <h4 class="px-4 py-2 bg-gray-50 font-semibold">{{ $studentName ?: 'Tanpa Nama Siswa' }}</h4>
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100 text-xs text-gray-600 uppercase">
                                    <tr>
                                        <th class="px-4 py-1 text-left">Nama Biaya</th>
                                        
                                        <th class="px-4 py-1 text-right">Nominal</th>
                                        <th class="py-2 px-4 text-left">Opsional</th>
                                        <!-- KOLOM BARU -->
                                        <th class="px-4 py-1 text-left">Tanggal Penetapan</th>
                                        <th class="px-4 py-1 text-center">Jml. Tagihan</th>
                                        <th class="px-4 py-1 text-center w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($feeTypes as $feeType)
                                        <tr class="border-t">
                                            <td class="px-4 py-2">{{ $feeType->name }}</td>
                                            <td class="px-4 py-2 text-right font-mono">Rp {{ number_format($feeType->amount, 0, ',', '.') }}</td>
                                            <!-- DATA BARU -->
                                            <td class="py-2 px-4">
                                        {{ $feeType->is_optional ? 'Ya' : 'Tidak' }}
                                        </td>
                                            <td class="px-4 py-2">{{ $feeType->start_billing_date ? \Carbon\Carbon::parse($feeType->start_billing_date)->format('d-m-Y') : '-' }}</td>
                                            <td class="px-4 py-2 text-center">{{ $feeType->bills_count }}</td>
                                            <td class="px-4 py-2 text-center w-24">
                                                @if($feeType->bills->first() && $feeType->bills->first()->payments->isNotEmpty())
                                                    <span class="text-gray-400 text-xs italic">Terkunci</span>
                                                @else
                                                    <form action="{{ route('bendahara.fee-types.destroy', $feeType->id) }}" method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus jenis biaya ini?')" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @empty
                        <p class="text-gray-500">Tidak ada biaya individual atau khusus untuk tahun ajaran ini.</p>
                    @endforelse
                </div>
            </div>
            
            {{-- DAFTAR TEMPLATE BIAYA PPDB --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">
                        Daftar Template Biaya PPDB 
                        @if($nextYear)
                            (Untuk Tahun Ajaran {{ $nextYear->name }})
                        @else
                            (Tahun Ajaran Berikutnya Belum Dibuat)
                        @endif
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama Biaya</th>
                                    <th class="py-2 px-4 text-left">Tipe</th>
                                    <th class="py-2 px-4 text-right">Nominal</th>
                                    <!-- KOLOM BARU -->
                                    <th class="py-2 px-4 text-left">Tanggal Penetapan</th>
                                    <th class="py-2 px-4 text-center">Jml. Tagihan Dibuat</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ppdbFeeTemplates as $feeTemplate)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4 font-medium">{{ $feeTemplate->name }}</td>
                                        <td class="py-2 px-4">{{ ucfirst($feeTemplate->type) }}</td>
                                        <td class="py-2 px-4 text-right">Rp {{ number_format($feeTemplate->amount, 0, ',', '.') }}</td>
                                        <!-- DATA BARU -->
                                        <td class="py-2 px-4">
                                            @if($feeTemplate->type === 'bulanan')
                                                Setiap Bulan
                                            @else
                                                {{ $feeTemplate->start_billing_date ? \Carbon\Carbon::parse($feeTemplate->start_billing_date)->format('d-m-Y') : '-' }}
                                            @endif
                                        </td>
                                        <td class="py-2 px-4 text-center">{{ $feeTemplate->bills_count }}</td>
                                        <td class="py-2 px-4 text-center">
                                            @if($feeTemplate->payments_count > 0)
                                                <span class="text-gray-400 text-xs italic">Terkunci (Sudah ada pembayaran)</span>
                                            @else
                                                <form action="{{ route('bendahara.fee-types.destroy', $feeTemplate->id) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus template biaya PPDB ini?')" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-4 text-gray-500">Belum ada template biaya yang dibuat untuk PPDB tahun ajaran berikutnya.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


    </div>
</x-app-layout>
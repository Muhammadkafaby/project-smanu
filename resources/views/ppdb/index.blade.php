<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Calon Siswa (PPDB T.A. {{ $nextYear->name }})
            </h2>
        
        </div>
    </x-slot>

<div class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">✅ Pendaftar Sudah Bayar</h4>
                    <p class="mt-1 text-3xl font-semibold text-green-600">{{ number_format($paidCount) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">⏳ Pendaftar Belum Bayar</h4>
                    <p class="mt-1 text-3xl font-semibold text-yellow-600">{{ number_format($unpaidCount) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">👍 Siswa Diterima</h4>
                    <p class="mt-1 text-3xl font-semibold text-blue-600">{{ number_format($acceptedCount) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">👋 Mengundurkan Diri</h4>
                    <p class="mt-1 text-3xl font-semibold text-red-600">{{ number_format($withdrawnCount) }}</p>
                </div>
            </div>

             <!-- Statistik Per Jurusan dengan Toggle -->
            <div class="mb-8" x-data="{ open: false }">
                <button @click="open = !open" class="w-full bg-white shadow-sm sm:rounded-lg p-4 flex justify-between items-center text-left">
                    <h3 class="text-lg font-semibold text-gray-700">Statistik Pendaftar per Jurusan</h3>
                    <svg class="w-6 h-6 transform transition-transform" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-transition class="mt-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($statsByMajor as $stats)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                            <h4 class="font-bold text-gray-800 truncate mb-3">{{ $stats['major_name'] }}</h4>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between"><span class="text-gray-600">Total Pendaftar:</span><span class="font-semibold text-gray-900">{{ $stats['total'] }}</span></div><hr>
                                <div class="flex justify-between"><span class="text-gray-600">Calon Siswa:</span><span class="font-semibold text-blue-600">{{ $stats['prospective'] }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Diterima:</span><span class="font-semibold text-green-600">{{ $stats['accepted'] }}</span></div>
                                <div class="flex justify-between"><span class="text-gray-600">Mengundurkan Diri:</span><span class="font-semibold text-red-600">{{ $stats['withdrawn'] }}</span></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 md:col-span-3">Belum ada data pendaftar untuk ditampilkan.</p>
                    @endforelse
                </div>
            </div>
            <!-- Tabel Utama -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">{!! session('success') !!}</div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">{!! session('error') !!}</div>
                    @endif

                    <form method="GET" action="{{ route('admin.ppdb.management') }}" class="mb-4">
                        <div class="flex items-center gap-4">
                            <label for="major_id" class="font-semibold">Filter Jurusan:</label>
                            <select name="major_id" id="major_id" onchange="this.form.submit()" class="form-select rounded-md shadow-sm">
                                <option value="">Semua Jurusan</option>
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" @selected(request('major_id') == $major->id)>{{ $major->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                     <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama / Tgl Daftar</th>
                                    <th class="py-2 px-4 text-left">No. Pendaftaran</th>
                                    <th class="py-2 px-4 text-left">Jurusan</th>
                                    <th class="py-2 px-4 text-center">Status</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                               @forelse ($enrollments as $enrollment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-4">
                                            <p class="font-medium">{{ $enrollment->student->full_name }}</p>
                                            <p class="text-xs text-gray-500">Daftar: {{ $enrollment->created_at->isoFormat('D MMM Y, HH:mm') }}</p>
                                        </td>
                                        <td class="py-2 px-4 font-mono">{{ $enrollment->student->ppdbRegistration->registration_number ?? '-' }}</td>
                                        <td class="py-2 px-4">{{ $enrollment->student->ppdbRegistration->major->name ?? '-' }}</td>
                                        <td class="py-2 px-4 text-center">
                                            @php
                                                $status = $enrollment->status;
                                                $statusText = 'Calon Siswa';
                                                $statusColor = 'bg-blue-100 text-blue-800';
                                                if ($status == 'diterima') {
                                                    $statusText = 'Diterima';
                                                    $statusColor = 'bg-green-100 text-green-800';
                                                } elseif ($status == 'mengundurkan_diri') {
                                                    $statusText = 'Mengundurkan Diri';
                                                    $statusColor = 'bg-red-100 text-red-800';
                                                } elseif ($status == 'aktif') {
                                                    $statusText = 'Aktif di Kelas ' . $enrollment->studentClass->name;
                                                    $statusColor = 'bg-purple-100 text-purple-800';
                                                }
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                                {{ $statusText }}
                                            </span>
                                        </td>
                                       <td class="py-2 px-4 text-center space-x-2">
                                            @if($enrollment->status == 'calon_siswa')
                                                <form action="{{ route('admin.ppdb.accept', $enrollment) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menerima siswa ini?')">
                                                    @csrf
                                                    <button type="submit" class="text-white bg-green-500 hover:bg-green-600 font-medium rounded-lg text-xs px-3 py-1.5">Terima</button>
                                                </form>
                                                <form action="{{ route('admin.ppdb.withdraw', $enrollment) }}" method="POST" class="inline" onsubmit="return confirm('Anda yakin siswa ini mengundurkan diri? Sisa tagihan akan dihapus.')">
                                                    @csrf
                                                    <button type="submit" class="text-white bg-yellow-500 hover:bg-yellow-600 font-medium rounded-lg text-xs px-3 py-1.5">Undur Diri</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-gray-500 italic">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4">Belum ada calon siswa yang terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
    </div>
</x-app-layout>

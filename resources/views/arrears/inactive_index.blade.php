<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tunggakan Alumni & Siswa Keluar
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-4">
                        <a href="{{ route('arrears.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            &larr; Kembali ke Tunggakan Siswa Aktif
                        </a>
                    </div>
                    
                    <form method="GET" action="{{ route('arrears.inactive') }}" class="mb-6 p-4 border rounded-md bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 items-end">
                            
                            @if(Auth::user()->role == 'yayasan')
                                <div>
                                    <label for="school_id" class="block text-sm font-medium text-gray-700">Filter Sekolah</label>
                                    <select name="school_id" id="school_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                        <option value="">-- Pilih Sekolah --</option>
                                        @foreach($schools as $school)
                                            <option value="{{ $school->id }}" {{ $schoolId == $school->id ? 'selected' : '' }}>
                                                {{ $school->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700">Cari Nama / NIS</label>
                                <input type="text" name="search" id="search" placeholder="Cari..." value="{{ request('search') }}" class="mt-1 block w-full form-input rounded-md shadow-sm">
                            </div>
                            
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" id="status" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                    <option value="">Semua Status</option>
                                    @foreach($inactiveStatuses as $status)
                                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Tahun Lulus/Keluar</label>
                                <select name="academic_year_id" id="academic_year_id" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                    <option value="">Semua Tahun</option>
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex space-x-2">
                                <button type="submit" class="w-full justify-center inline-flex items-center px-4 py-2 bg-blue-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">Filter</button>
                                <a href="{{ route('arrears.inactive') }}" class="w-full justify-center inline-flex items-center px-4 py-2 bg-gray-300 border rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-gray-400">Reset</a>
                            </div>
                        </div>
                    </form>
                    
                    <div class="overflow-x-auto border rounded-lg">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 text-left">No</th>
                                    <th class="py-2 px-4 text-left">Nama Siswa</th>
                                    <th class="py-2 px-4 text-left">Kelas Terakhir</th>
                                    <th class="py-2 px-4 text-left">Status Terakhir</th>
                                    <th class="py-2 px-4 text-left">Tahun Ajaran</th>
                                    <th class="py-2 px-4 text-right">Total Tunggakan</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    @php $lastEnrollment = $student->enrollments->first(); @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2 px-4">{{ $students->firstItem() + $loop->index }}</td>
                                        <td class="py-2 px-4 font-medium">{{ $student->full_name }} <br> <span class="text-xs text-gray-500">NIS: {{ $student->nis }}</span></td>
                                        <td class="py-2 px-4">{{ $lastEnrollment->studentClass->name ?? 'N/A' }}</td>
                                        <td class="py-2 px-4"><span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $lastEnrollment->status == 'lulus' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">{{ ucwords(str_replace('_', ' ', $lastEnrollment->status ?? 'N/A')) }}</span></td>
                                        <td class="py-2 px-4">{{ $lastEnrollment->academicYear->name ?? 'N/A' }}</td>
                                        <td class="py-2 px-4 text-right font-bold text-red-600">Rp {{ number_format($student->total_arrears, 0, ',', '.') }}</td>
                                        <td class="py-2 px-4 text-center">
                                            <a href="{{ route('arrears.details', $student) }}" class="text-green-600 hover:underline font-semibold">Rincian</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-4 text-center text-gray-500">Tidak ada data tunggakan ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $students->withQueryString()->links() }}
                    </div>
                </div>
            </div>
    </div>
</x-app-layout>
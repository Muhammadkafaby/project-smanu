<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Penerimaan Siswa ke Tahun Ajaran Baru ({{ $currentAcademicYear->name }})
        </h2>
    </x-slot>

    <div class="space-y-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Pesan Peringatan dan Info --}}
                    @if (!$previousAcademicYear)
                        <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                            <p class="font-bold">Error!</p>
                            <p>Data Tahun Ajaran sebelumnya tidak ditemukan.</p>
                        </div>
                    @endif
                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {!! $message !!}
                        </div>
                    @endif
                    @if ($message = Session::get('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {!! $message !!}
                        </div>
                    @endif

                    {{-- Form Filter Kelas --}}
                    <div class="mb-6 border-b pb-4">
                        <form method="GET" action="{{ route('admin.students.year-end.form') }}">
                            <label for="class_id" class="block text-sm font-medium text-gray-700">
                                Tampilkan siswa dari kelas (T.A. {{ $previousAcademicYear->name ?? '' }})
                            </label>
                            <div class="flex items-center gap-2">
                                <select name="class_id" id="class_id" class="block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm" onchange="this.form.submit()">
                                    <option value="">-- Pilih Kelas Asal --</option>
                                    @foreach($previousYearClasses as $class)
                                        <option value="{{ $class->id }}" @selected($selectedClassId == $class->id)>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <a href="{{ route('admin.students.index') }}" class="w-full bg-white hover:bg-gray-100 text-gray-700 font-bold py-2 px-3 rounded-md text-sm border text-center">
                                    Kembali
                                </a>
                            </div>
                        </form>

                    </div>

                    {{-- Form Proses Siswa --}}
                    @if($selectedClassId)
                    <form action="{{ route('admin.students.year-end.process') }}" method="POST">
                        @csrf
                        <h3 class="text-lg font-semibold mb-3">Daftar Siswa yang Belum Terdaftar di T.A. {{ $currentAcademicYear->name }}</h3>
                        
                        @if($unenrolledStudents->isEmpty())
                            <p class="text-gray-500">Semua siswa dari kelas ini sudah diproses atau tidak ada siswa aktif.</p>
                        @else
                            {{-- Daftar Siswa dengan Checkbox --}}
                            <div class="border rounded-lg p-4 mb-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($unenrolledStudents as $enrollment)
                                        <div class="flex items-center">
                                            <input type="checkbox" name="students[]" value="{{ $enrollment->student->id }}" id="student_{{ $enrollment->student->id }}" class="mr-2 h-4 w-4 rounded border-gray-300">
                                            <label for="student_{{ $enrollment->student->id }}">{{ $enrollment->student->nis }} - {{ $enrollment->student->full_name }}</label>
                                        </div>
                                    @endforeach</div>

                            {{-- Pilihan Aksi --}}
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-semibold">Aksi untuk siswa terpilih:</h4>
                                <div class="mt-2 space-y-2">
                                    {{-- Aksi 1: Naik Kelas --}}
                                    <div class="flex items-center">
                                        <input type="radio" id="action_promote" name="action" value="promote" class="h-4 w-4">
                                        <label for="action_promote" class="ml-2">Naikkan/Masukkan ke kelas:</label>
                                        <select name="destination_class_id" class="ml-2 block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm text-sm">
                                            @foreach($newYearClasses as $class)
                                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Aksi 2: Luluskan --}}
                                    <div class="flex items-center">
                                        <input type="radio" id="action_graduated" name="action" value="graduated" class="h-4 w-4">
                                        <label for="action_graduated" class="ml-2">Ubah status menjadi LULUS</label>
                                    </div>
                                    {{-- Aksi 3: Keluar --}}
                                    <div class="flex items-center">
                                        <input type="radio" id="action_out" name="action" value="out" class="h-4 w-4">
                                        <label for="action_out" class="ml-2">Ubah status menjadi KELUAR</label>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Tombol Submit --}}
                            <div class="mt-6 flex justify-end">
                                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg" onclick="return confirm('Anda yakin ingin memproses data siswa yang dipilih?')">
                                    Proses Siswa Terpilih
                                </button>
                            </div>
                        @endif
                    </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
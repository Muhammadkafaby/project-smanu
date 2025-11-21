<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Historis untuk Tahun Ajaran {{ $historicalYear->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Menampilkan Pesan Sukses atau Error --}}
            @if ($message = Session::get('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{!! $message !!}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <strong>Oops!</strong> Pastikan Anda memilih siswa dan kelas tujuan.
                </div>
            @endif

            {{-- BAGIAN UTAMA: Mendaftarkan Siswa ke Kelas Historis --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Langkah 2: Daftarkan Siswa ke Kelas</h3>
                    
                    @if(!$sourceYear)
                        <p class="text-red-500">Data tahun ajaran setelah {{ $historicalYear->name }} tidak ditemukan. Tidak dapat mengambil data siswa.</p>
                    @else
                    <form action="{{ route('admin.historical-data.enroll.process') }}" method="POST">
                        @csrf
                        <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
                        
                        {{-- Pemilihan Siswa --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Pilih Siswa (Berdasarkan data kelas di T.A. {{ $sourceYear->name }})</label>
                            <div class="mt-2 h-60 border rounded-md p-2 overflow-y-auto space-y-2">
                                @forelse($unenrolledStudentsByClass as $className => $enrollments)
                                    <details class="border rounded-md">
                                        <summary class="p-2 cursor-pointer font-semibold bg-gray-50 hover:bg-gray-100">
                                            {{ $className }} ({{ $enrollments->count() }} siswa)
                                        </summary>
                                        <div class="p-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                            <div class="col-span-full mb-2 border-b pb-2">
                                                <input type="checkbox" class="select-all-class" data-class-group="{{ Str::slug($className) }}">
                                                <label class="font-medium">Pilih Semua di Kelas Ini</label>
                                            </div>
                                            @foreach($enrollments as $enrollment)
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="student_ids[]" value="{{ $enrollment->student->id }}" id="student_{{ $enrollment->student->id }}" class="mr-2 rounded student-checkbox-{{ Str::slug($className) }}">
                                                    <label for="student_{{ $enrollment->student->id }}">{{ $enrollment->student->nis }} - {{ $enrollment->student->full_name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </details>
                                @empty
                                    <p class="text-gray-500 p-2">Semua siswa dari T.A. {{ $sourceYear->name }} sudah terdaftar di tahun ajaran ini.</p>
                                @endforelse
                            </div>
                        </div>
                        
                        {{-- Pemilihan Kelas Tujuan --}}
                        <div class="mb-4">
                            <label for="class_id" class="block text-sm font-medium text-gray-700">Daftarkan ke Kelas (di T.A. {{ $historicalYear->name }})</label>
                            <select name="class_id" id="class_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Pilih Kelas Tujuan --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Daftarkan Siswa Terpilih</button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            {{-- BAGIAN BARU: Instruksi Proses Selanjutnya --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                     <h3 class="text-lg font-semibold border-b pb-2 mb-4">Proses Selanjutnya</h3>
                     <div class="prose max-w-none">
                        <p>Setelah data siswa historis berhasil didaftarkan, proses selanjutnya dilakukan oleh Bendahara:</p>
                        <ol>
                            <li>Bendahara perlu login ke akunnya.</li>
                            <li>Masuk ke menu <strong>Kelola Keuangan &rarr; Jenis Biaya</strong>.</li>
                            <li>Pastikan jenis biaya (seperti SPP Bulanan) sudah dibuat untuk tahun ajaran <strong>{{ $historicalYear->name }}</strong>.</li>
                            <li>Terakhir, Bendahara dapat membuat tagihan untuk siswa melalui menu <strong>Penagihan</strong>.</li>
                        </ol>
                     </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Script untuk checkbox "Pilih Semua" --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.select-all-class').forEach(function(selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const classGroup = this.dataset.classGroup;
                    const isChecked = this.checked;
                    document.querySelectorAll(`.student-checkbox-${classGroup}`).forEach(function(studentCheckbox) {
                        studentCheckbox.checked = isChecked;
                    });
                });
            });
        });
    </script>
    @endpush
</x-app-layout>

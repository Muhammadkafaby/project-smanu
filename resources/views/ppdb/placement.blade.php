<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Penempatan Kelas & NIS Siswa Baru (T.A. {{ $nextYear->name }})
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-800">
                        <p class="font-bold">Petunjuk:</p>
                        <ul class="list-disc list-inside text-sm mt-2 space-y-1">
                            <li>Filter siswa berdasarkan jurusan untuk mempermudah pengisian.</li>
                            <li>Isi kolom **NIS** dan **Nama Kelas** untuk setiap siswa yang diterima.</li>
                            <li>Pastikan **Nama Kelas** yang Anda ketik **sama persis** dengan nama kelas yang sudah dibuat di menu "Kelas".</li>
                            <li>Daftar kelas yang tersedia: <strong class="font-mono">{{ $classes }}</strong>.</li>
                        </ul>
                    </div>

                    <form method="GET" action="{{ route('admin.ppdb.placement.form') }}" class="mb-4">
                        <div class="flex items-center gap-4">
                            <label for="major_id" class="font-semibold">Filter Jurusan:</label>
                            <select name="major_id" id="major_id" onchange="this.form.submit()" class="form-select rounded-md shadow-sm">
                                <option value="">Tampilkan Semua Jurusan</option>
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" @selected(request('major_id') == $major->id)>{{ $major->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">{!! session('success') !!}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <strong class="font-bold">Oops! Terjadi kesalahan.</strong>
                            <ul class="list-disc list-inside text-sm mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.ppdb.placement.process') }}" method="POST">
                        @csrf
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="py-2 px-4 text-left">Nama Siswa</th>
                                        <th class="py-2 px-4 text-left">Jurusan Pilihan</th>
                                        <th class="py-2 px-4 text-left">NIS (Wajib Diisi)</th>
                                        <th class="py-2 px-4 text-left">Nama Kelas (Wajib Diisi)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($acceptedStudents as $enrollment)
                                        <tr class="border-b">
                                            <td class="py-2 px-4 font-medium">{{ $enrollment->student->full_name }}</td>
                                            <td class="py-2 px-4">{{ $enrollment->student->ppdbRegistration->major->name ?? '-' }}</td>
                                            <td class="py-2 px-4">
                                                <input type="hidden" name="students[{{ $loop->index }}][enrollment_id]" value="{{ $enrollment->id }}">
                                                <input type="text" name="students[{{ $loop->index }}][nis]" class="form-input w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                            </td>
                                            <td class="py-2 px-4">
                                                <input type="text" name="students[{{ $loop->index }}][class_name]" class="form-input w-full rounded-md border-gray-300 shadow-sm text-sm" required>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-gray-500">Tidak ada siswa yang berstatus "Diterima" dengan filter ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        @if($acceptedStudents->isNotEmpty())
                        <div class="flex justify-end mt-6">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                Simpan Penempatan
                            </button>
                        </div>
                        @endif
                    </form>

                    <div class="mt-8 border-t pt-4">
                        <a href="{{ route('admin.ppdb.management') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Manajemen PPDB</a>
                    </div>
                </div>
            </div>
    </div>
</x-app-layout>
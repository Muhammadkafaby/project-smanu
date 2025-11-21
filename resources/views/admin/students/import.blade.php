<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Import Data Siswa
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-800">
                        <h3 class="text-lg font-semibold text-slate-800 mb-2">Petunjuk Import Data</h3>
                        <ol class="list-decimal list-inside space-y-2 text-sm text-slate-600">
                            <li>Unduh template Excel terbaru dengan menekan tombol di bawah.</li>
                            <li>
                                Isi data siswa sesuai kolom. Aturan penting:
                                <ul class="mt-2 space-y-1 pl-5">
                                    <li>Kolom wajib: <code>nik</code>, <code>nis</code>, <code>nama_lengkap</code>, <code>gender</code>, <code>nama_kelas</code>.</li>
                                    <li><strong><code>nik</code></strong> harus unik di seluruh sistem. Jika NIK sudah ada, baris data tersebut akan <strong>dilewati</strong>.</li>
                                    <li><code>gender</code> harus diisi <strong>L</strong> atau <strong>P</strong>.</li>
                                    <li><code>nama_kelas</code> harus sama persis dengan yang ada di sistem untuk Tahun Ajaran aktif.</li>
                                    <li>Format tanggal adalah <strong>YYYY-MM-DD</strong>.</li>
                                </ul>
                            </li>
                            <li>Simpan file, lalu unggah melalui form di bawah ini.</li>
                        </ol>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                             <span class="block sm:inline">{!! $message !!}</span>
                        </div>
                    @endif
                    @if ($message = Session::get('error'))
                         <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{!! $message !!}</span>
                        </div>
                     @endif

                    <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                             <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Pilih File Excel:</label>
                            <input type="file" name="file" id="file" class="border rounded w-full py-2 px-3 text-gray-700" required>
                            @error('file') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                         </div>

                        <div class="flex items-center justify-between mt-6 pt-4 border-t">
                            <a href="{{ route('admin.students.template') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Download Template (Format Baru)
                            </a>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Mulai Import
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
             </div>
        </div>
    </div>
</x-app-layout>
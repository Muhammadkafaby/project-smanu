<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Formulir Pendaftaran Peserta Didik Baru (PPDB)
        </h2>
    </x-slot>

<div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
                <div class="p-6 md:p-8 text-gray-900">
                    <div class="mb-6 text-center">
                        <h3 class="text-xl font-bold text-gray-800">Selamat Datang Calon Siswa Baru</h3>
                        <p class="text-sm text-gray-500">Silakan isi data di bawah ini dengan lengkap dan benar.</p>
                    </div>

                    {{-- ✅ KODE UNTUK MENAMPILKAN NOTIFIKASI DITAMBAHKAN DI SINI --}}
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">{!! session('success') !!}</div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">{!! session('error') !!}</div>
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

                    <form action="{{ route('admin.ppdb.store') }}" method="POST" class="space-y-8">
                        @csrf

                        {{-- Data Diri Calon Siswa --}}
                        <div class="border-b pb-6">
                            {{-- ... (sisa kode form tidak berubah) ... --}}
                            <h4 class="text-lg font-semibold text-gray-700 mb-4">1. Data Diri Calon Siswa</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="full_name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" required>
                                </div>
                                <div>
                                    <label for="gender" class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
                                    <select id="gender" name="gender" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" @selected(old('gender') == 'L')>Laki-laki</option>
                                        <option value="P" @selected(old('gender') == 'P')>Perempuan</option>
                                    </select>
                                </div>
                                {{-- ✅ FIELD BARU: PILIHAN JURUSAN --}}
                                <div class="md:col-span-2">
                                    <label for="major_choice_id" class="block text-sm font-medium text-gray-700">Pilihan Jurusan yang Diminati</label>
                                    <select id="major_choice_id" name="major_choice_id" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        @foreach ($majors as $major)
                                            <option value="{{ $major->id }}" @selected(old('major_choice_id') == $major->id)>{{ $major->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="birth_place" class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                                    <input type="text" id="birth_place" name="birth_place" value="{{ old('birth_place') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label for="birth_date" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                                    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                                    <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Data Orang Tua --}}
                        <div class="border-b pb-6">
                            <h4 class="text-lg font-semibold text-gray-700 mb-4">2. Data Orang Tua / Wali</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="father_name" class="block text-sm font-medium text-gray-700">Nama Ayah</label>
                                    <input type="text" id="father_name" name="father_name" value="{{ old('father_name') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label for="mother_name" class="block text-sm font-medium text-gray-700">Nama Ibu</label>
                                    <input type="text" id="mother_name" name="mother_name" value="{{ old('mother_name') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                                </div>
                            </div>
                        </div>
                        
                        {{-- Kontak --}}
                        <div>
                            <h4 class="text-lg font-semibold text-gray-700 mb-4">3. Kontak yang Bisa Dihubungi</h4>
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-gray-700">Nomor Telepon / WhatsApp</label>
                                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" placeholder="Contoh: 081234567890">
                            </div>
                        </div>
                        
                        {{-- Tombol Aksi --}}
                        <div class="flex justify-end gap-3 pt-4 mt-4 border-t">
                            <a href="{{ route('admin.ppdb.management') }}" class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-medium shadow-lg">
                                Daftarkan Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
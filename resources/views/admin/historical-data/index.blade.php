<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lengkapi Data Historis - Langkah 1: Pilih Tahun Ajaran
        </h2>
    </x-slot>

<div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(!$is_active_year)
                    <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                    <span class="font-medium">Mode Hanya Lihat!</span> Anda harus berada di tahun ajaran aktif untuk bisa mengubah data historis.
                    </div>
                    @endif
                    {{-- Instruksi yang Diperbarui --}}
                    <div class="mb-4 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700">
                        <p class="font-bold">Instruksi:</p>
                        <p class="mb-2">Pilih salah satu tahun ajaran lampau yang datanya ingin Anda lengkapi. Proses ini bersifat mundur, dimulai dari tahun ajaran terdekat dengan tahun ajaran aktif saat ini.</p>
                        <p class="font-bold mt-2">Penting:</p>
                        <p>Pastikan Anda sudah menyiapkan file Excel untuk data Jurusan & Kelas. Anda tidak akan bisa melanjutkan ke tahap registrasi siswa jika data kelas untuk tahun ajaran tujuan belum diimpor.</p>
                    </div>

                    @if ($message = Session::get('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            {{ $message }}
                        </div>
                    @endif

                    {{-- Form ini sekarang mengarah ke halaman setup (Tahap 2) --}}
                    <form action="{{ route('admin.historical-data.setup.show') }}" method="GET">
                        <div>
                            <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Pilih Tahun Ajaran Historis</label>
                            <select name="academic_year_id" id="academic_year_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Silakan Pilih --</option>
                                @foreach($historicalYears as $year)
                                    <option value="{{ $year->id }}">{{ $year->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-6 flex justify-end">

                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg disabled:bg-gray-400 disabled:cursor-not-allowed"
                                    @if(!$is_active_year) disabled @endif>
                                Lanjutkan &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</x-app-layout>
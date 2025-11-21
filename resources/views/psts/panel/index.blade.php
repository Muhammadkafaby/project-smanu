<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Panel PSTS</h2>
    </x-slot>

    <div class="space-y-6">
        {{-- flash --}}
        @if(session('success'))
            <div class="rounded-md bg-green-50 border border-green-200 text-green-700 px-4 py-3">
                {!! session('success') !!}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-md bg-red-50 border border-red-200 text-red-700 px-4 py-3">
                {!! session('error') !!}
            </div>
        @endif

        {{-- Pencarian siswa --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="GET" action="{{ route('psts.panel') }}" class="flex gap-3 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700">Cari Siswa (NIS / NISN / Nama)</label>
                    <input type="text" name="q" value="{{ $q ?? '' }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" placeholder="mis. 1402510001 / 004165623 / Budi">
                </div>
                <button class="px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">Cari</button>
            </form>
        </div>

        {{-- Hasil --}}
        @php($student = $student ?? null)
        @if($student)
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-6">
                <div class="flex items-center gap-4">
                    <img src="{{ $student->photo_url ?? asset('images/avatar-student.png') }}" alt="Foto" class="h-16 w-16 rounded-full object-cover">
                    <div>
                        <div class="text-lg font-semibold">{{ $student->full_name }}</div>
                        <div class="text-sm text-gray-600">
                            NIS: {{ $student->nis ?? '-' }} · NISN: {{ $student->nisn ?? '-' }}
                            · Kelas: {{ $student->studentClass->name ?? '-' }}
                            @if(optional($student->studentClass->school)->name)
                                · {{ $student->studentClass->school->name }}
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Form cek disiplin (ceklist oleh panitia) --}}
                <form method="POST" action="{{ route('psts.check.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="attendance_good" class="rounded border-gray-300">
                        <span>Kehadiran baik</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="hair_ok" class="rounded border-gray-300">
                        <span>Rambut sudah pendek/rapi</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="uniform_ok" class="rounded border-gray-300">
                        <span>Seragam/atribut sesuai</span>
                    </label>

                    <div class="md:col-span-2 flex justify-end">
                        <button class="px-4 py-2 rounded-md bg-green-600 text-white hover:bg-green-700">Simpan Pemeriksaan</button>
                    </div>
                </form>

                {{-- Opsi kelonggaran/override --}}
                <form method="POST" action="{{ route('psts.override') }}" class="border-t pt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kelonggaran (opsional)</label>
                        <input type="text" name="reason" class="mt-1 w-full rounded-md border-gray-300 shadow-sm" placeholder="Alasan kelonggaran…">
                    </div>
                    <div class="flex justify-end">
                        <button class="px-4 py-2 rounded-md bg-amber-600 text-white hover:bg-amber-700">Setujui Kelonggaran</button>
                    </div>
                </form>
            </div>
        @elseif(($q ?? '') !== '')
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-600">Siswa tidak ditemukan.</p>
            </div>
        @endif
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pencarian & Penarikan Siswa Lintas Sekolah
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- FORM PENCARIAN --}}
                <div class="bg-gray-50 border rounded-lg p-4 mb-6">
                    <form method="GET" action="{{ route('admin.students.transfer.find') }}" class="grid md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Cari Nama / NIS / NIK</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label for="mode" class="block text-sm font-medium text-gray-700">Mode Pencarian</label>
                            <select name="mode" id="mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Pilih Mode --</option>
                                @if(in_array('lulusan_smp', $allowedModes))
                                    <option value="lulusan_smp" @selected(request('mode') == 'lulusan_smp')>Cari Lulusan SMP/MTs</option>
                                @endif
                                @if(in_array('keluaran_sma', $allowedModes))
                                    <option value="keluaran_sma" @selected(request('mode') == 'keluaran_sma')>Cari Siswa Keluar (SMA/SMK Sederajat)</option>
                                @endif
                                @if(in_array('keluaran_smp', $allowedModes))
                                    <option value="keluaran_smp" @selected(request('mode') == 'keluaran_smp')>Cari Siswa Keluar (SMP/MTs)</option>
                                @endif
                            </select>
                        </div>
                        {{-- ✅ PERUBAHAN DI SINI --}}
        <div class="flex items-center gap-2">
            <button type="submit" class="w-full bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-3 rounded-md text-sm">
                Cari Siswa
            </button>
            <a href="{{ route('admin.students.index') }}" class="w-full bg-white hover:bg-gray-100 text-gray-700 font-bold py-2 px-3 rounded-md text-sm border text-center">
                Kembali
            </a>
        </div>
    </form>
</div>

                {{-- TABEL HASIL --}}
                @if(request('search'))
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">Nama Lengkap</th>
                                <th class="py-2 px-4 text-left">NIS</th>
                                <th class="py-2 px-4 text-left">Sekolah Terakhir</th>
                                <th class="py-2 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($students as $student)
                                <tr>
                                    <td class="py-2 px-4">{{ $student->full_name }}</td>
                                    <td class="py-2 px-4">{{ $student->nis }}</td>
                                    <td class="py-2 px-4">{{ $student->last_school_name ?? '-' }}</td>
                                    <td class="py-2 px-4 text-center">
                                        <button type="button" class="btn-pull-student bg-teal-600 hover:bg-teal-700 text-white font-bold py-1 px-3 rounded text-sm"
                                            data-student-id="{{ $student->id }}"
                                            data-student-name="{{ $student->full_name }}">
                                            Tarik Siswa Ini
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">
                                        Siswa tidak ditemukan untuk kriteria pencarian Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $students->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    {{-- MODAL UNTUK TARIK SISWA --}}
    <div id="pullStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <form id="pullStudentForm" method="POST" action="">
                @csrf
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="pullModalTitle">Tarik Siswa</h3>
                    <div class="mt-4 px-7 py-3 text-left space-y-4">
                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700">Masukkan ke Kelas</label>
                            <select name="class_id" id="class_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Pilih Kelas Tujuan --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Masuk</label>
                            <input type="date" name="start_date" id="start_date" value="{{ now()->toDateString() }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                    </div>
                    <div class="items-center px-4 py-3">
                        <button type="submit" class="px-4 py-2 bg-teal-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-teal-700">
                            Simpan dan Daftarkan
                        </button>
                        <button id="closePullModal" type="button" class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('pullStudentModal');
            const form = document.getElementById('pullStudentForm');
            const modalTitle = document.getElementById('pullModalTitle');
            const openBtns = document.querySelectorAll('.btn-pull-student');
            const closeBtn = document.getElementById('closePullModal');

            openBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const studentId = this.dataset.studentId;
                    const studentName = this.dataset.studentName;
                    
                    modalTitle.textContent = `Tarik Siswa: ${studentName}`;
                    form.action = `{{ url('admin/students/transfer/adopt') }}/${studentId}`;
                    modal.classList.remove('hidden');
                });
            });

            const closeModal = () => modal.classList.add('hidden');
            closeBtn.addEventListener('click', closeModal);
            window.addEventListener('click', (event) => {
                if (event.target == modal) {
                    closeModal();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
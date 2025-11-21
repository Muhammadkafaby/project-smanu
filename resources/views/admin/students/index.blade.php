<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Data Siswa
        </h2>
    </x-slot>

    <div class="space-y-8">
        @if(!$is_active_year)
            <div class="p-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi perubahan data dinonaktifkan.
            </div>
        @endif
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">

                @if ($message = Session::get('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! $message !!}</span>
                    </div>
                @endif
                @if ($message = Session::get('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! $message !!}</span>
                    </div>
                @endif
                
                {{-- HEADER STICKY BARU --}}
                <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-2 pb-1">
                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Form Pencarian dan Filter --}}
                        <form id="filterForm" method="GET" action="{{ route('admin.students.index') }}" class="flex flex-wrap items-center gap-2">
                            <input id="searchInput" type="text" name="search" value="{{ request('search') }}" placeholder="NIS atau Nama" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <select id="classFilter" name="class_filter" class="rounded-md border-gray-300 shadow-sm text-sm">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" @selected(request('class_filter') == $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="hidden">Terapkan</button>
                        </form>

                        {{-- WADAH UNTUK SEMUA TOMBOL AKSI --}}
                        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto md:ml-auto">
                            @if($is_active_year)
                                {{-- Grup Tombol Aksi Utama --}}
                                <div class="inline-flex rounded-md shadow-sm" role="group">
                                    <a href="{{ route('admin.students.import.form') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-green-500 hover:bg-green-700 rounded-l-lg -ml-px">Import Siswa Existing</a>
                                    <a href="{{ route('admin.students.year-end.form') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 -ml-px">Proses Awal Tahun</a>
                                    <a href="{{ route('admin.students.transfer.find') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 -ml-px">Tarik Siswa</a>
                                    <a href="{{ route('admin.students.create') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-blue-500 hover:bg-blue-700 -ml-px">Siswa Pindahan</a>
                                    <a href="{{ route('admin.students.out.index') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-r-lg">Siswa Keluar</a>
                                </div>
                            @endif
                            {{-- Grup Tombol Aksi Kontekstual --}}
                            <div id="actionBar" class="inline-flex rounded-md shadow-sm" role="group">
                                <button id="btnMoveClass" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-cyan-600 rounded-l-lg hover:bg-cyan-700 disabled:bg-gray-400">Pindah Kelas</button>
                                <a id="btnEdit" href="#" class="px-3 py-1.5 text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600 -ml-px disabled:bg-gray-400" aria-disabled="true">Edit</a>
                                <button id="btnMarkAsLeft" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-gray-500 hover:bg-gray-600 -ml-px disabled:bg-gray-400">Keluar</button>
                                <button id="btnDelete" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-r-lg hover:bg-red-700 -ml-px disabled:bg-gray-400">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>

                <form id="formDelete" method="POST" class="hidden"> @csrf @method('DELETE') </form>
                
                <div class="mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">NIS</th>
                                <th class="py-2 px-4 text-left">Nama Lengkap</th>
                                <th class="py-2 px-4 text-left">Tempat, Tgl Lahir</th>
                                <th class="py-2 px-4 text-left">Kelas</th>
                                <th class="py-2 px-4 text-left">Tingkat</th>
                                <th class="py-2 px-4 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($enrollments as $enrollment)
                                @if ($enrollment->student)
                                    @php
                                        $canBeDeleted = !$enrollment->student->payments()->exists() && !$enrollment->student->bills()->exists();
                                    @endphp
                                    <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                                        data-id="{{ $enrollment->student->id }}"
                                        data-name="{{ $enrollment->student->full_name }}"
                                        data-edit-url="{{ route('admin.students.edit', ['student' => $enrollment->student->id, 'back' => request()->fullUrl()]) }}"
                                        data-delete-url="{{ route('admin.students.destroy', $enrollment->student->id) }}"
                                        data-exit-url="{{ route('admin.students.mark-as-left', $enrollment->student->id) }}"
                                        data-move-url="{{ route('admin.students.move-class', $enrollment->student) }}"
                                        data-can-delete="{{ $canBeDeleted ? 'true' : 'false' }}">
                                        
                                        <td class="py-2 px-4">{{ $enrollment->student->nis }}</td>
                                        <td class="py-2 px-4">
                                            <div class="font-medium">{{ $enrollment->student->full_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $enrollment->student->gender == 'L' ? 'Laki-laki' : ($enrollment->student->gender == 'P' ? 'Perempuan' : '-') }}</div>
                                            {{-- ▼▼▼ INI BLOK YANG DIPERBAIKI ▼▼▼ --}}
                                            @if($enrollment->notes)
                                                <div class="text-xs text-blue-600 mt-1 italic">{{ $enrollment->notes }}</div>
                                            @endif
                                        </td>
                                        <td class="py-2 px-4">
                                            @php
                                                $birthInfo = ($enrollment->student->birth_place ?? '') . ($enrollment->student->birth_date ? ', ' . \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') : '');
                                            @endphp
                                            {{ $birthInfo ?: '-' }}
                                        </td>
                                        <td class="py-2 px-4">{{ $enrollment->studentClass->name ?? '-' }}</td>
                                        <td class="py-2 px-4">{{ $enrollment->grade_level ?? '-' }}</td>
                                        <td class="py-2 px-4">
                                            @php
                                                $statusConfig = [
                                                    'aktif'           => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Aktif'],
                                                    'aktif_kembali'   => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'label' => 'Aktif Kembali'],
                                                    'aktif_pindahan' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-800', 'label' => 'Pindahan'],
                                                    'lulus'           => ['bg' => 'bg-indigo-200', 'text' => 'text-indigo-900', 'label' => 'Lulus'],
                                                    'keluar'          => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Keluar'],
                                                ];
                                                $config = $statusConfig[$enrollment->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => ucfirst(str_replace('_', ' ', $enrollment->status))];
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $config['bg'] }} {{ $config['text'] }}">
                                                {{ $config['label'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr><td colspan="6" class="text-center py-4">Data siswa tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">{{ $enrollments->links() }}</div>
            </div>
        </div>
    </div>
    
    @if($is_active_year)
        @include('admin.students.partials.modal-mark-as-left')
    @endif
    @if(!$is_active_year)
        @include('admin.students.partials.modal-edit-historical')
    @endif

    {{-- MODAL PINDAH KELAS --}}
    <div id="moveClassModal" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center">
        <div class="bg-white max-w-lg w-full rounded shadow p-6">
            <h3 class="font-semibold text-lg mb-1">Pindahkan Siswa</h3>
            <p class="text-sm mb-4">Siswa: <b id="modalStudentName"></b></p>
            <form id="moveClassForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="new_class_id" class="block mb-1">Pindahkan ke Kelas:</label>
                        <select name="new_class_id" id="new_class_id" class="w-full border-gray-300 rounded-md" required>
                            <option value="">-- Pilih Kelas Tujuan --</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="button" onclick="closeMoveModal()" class="btn px-4 py-2">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 py-2">Pindahkan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- DEKLARASI ELEMEN ---
    const btnMoveClass = document.getElementById('btnMoveClass');
    const btnEdit = document.getElementById('btnEdit');
    const btnMarkAsLeft = document.getElementById('btnMarkAsLeft');
    const btnDelete = document.getElementById('btnDelete');
    const formDelete = document.getElementById('formDelete');
    const rows = document.querySelectorAll('.student-row');
    let selectedRow = null;

    // Live filter
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const classFilter = document.getElementById('classFilter');
    let debounceTimer;

    // Modal Pindah Kelas
    const moveClassModal = document.getElementById('moveClassModal');
    const moveClassForm = document.getElementById('moveClassForm');
    const modalStudentName = document.getElementById('modalStudentName');

    // Modal keluar
    const markAsLeftModal  = document.getElementById('markAsLeftModal');
    const markAsLeftDialog = document.getElementById('markAsLeftDialog');
    const modalTitle       = document.getElementById('modalTitle');
    const formExit         = document.getElementById('markAsLeftForm');
    const closeModalButton = document.getElementById('closeModal');
    const submitModalBtn   = document.getElementById('submitModal');

    // --- FUNGSI UTIL ---
    const resetButtons = () => {
        // Nonaktifkan semua tombol
        btnMoveClass.disabled = true;
        btnMarkAsLeft.disabled = true;
        btnDelete.disabled = true;

        // Atur status visual untuk link <a>
        btnEdit.setAttribute('aria-disabled', 'true');
        btnEdit.href = '#';

        // Reset action form
        formDelete.action = '#';
    };

    // --- EVENT ROW SELECT ---
    rows.forEach(row => {
        row.addEventListener('click', () => {
            if (selectedRow) {
                selectedRow.classList.remove('bg-blue-100', 'font-semibold');
            }
            if (selectedRow === row) {
                selectedRow = null;
                resetButtons();
                return;
            }
            selectedRow = row;
            selectedRow.classList.add('bg-blue-100', 'font-semibold');

            const isActiveYear = {{ $is_active_year ? 'true' : 'false' }};
            if (isActiveYear) {
                // Aktifkan semua tombol yang relevan
                btnMoveClass.disabled = false;
                btnMarkAsLeft.disabled = false;
                btnEdit.removeAttribute('aria-disabled');
                btnEdit.href = selectedRow.dataset.editUrl;
                
                if (selectedRow.dataset.canDelete === 'true') {
                    btnDelete.disabled = false;
                    const url = new URL(selectedRow.dataset.deleteUrl);
                    url.search = new URLSearchParams(window.location.search).toString();
                    formDelete.action = url.toString();
                } else {
                    btnDelete.disabled = true;
                }
            } else {
                resetButtons();
            }
        });
    });

    // --- LIVE FILTER ---
    if (filterForm) {
        classFilter.addEventListener('change', function() {
            filterForm.submit();
        });
        searchInput.addEventListener('keyup', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                filterForm.submit();
            }, 500);
        });
    }

    // --- AKSI TOMBOL ---
    // Tampilkan Modal Pindah Kelas
    if (btnMoveClass) {
        btnMoveClass.addEventListener('click', () => {
            if (selectedRow) {
                modalStudentName.textContent = selectedRow.dataset.name;
                moveClassForm.action = selectedRow.dataset.moveUrl;
                moveClassModal.classList.remove('hidden');
            }
        });
    }

    // Tombol 'Keluar' -> buka modal
    if (markAsLeftModal && btnMarkAsLeft) {
        btnMarkAsLeft.addEventListener('click', () => {
            if (!selectedRow) return;
            modalTitle.textContent = `Tandai ${selectedRow.dataset.name} Keluar`;
            const url = new URL(selectedRow.dataset.exitUrl);
            url.search = new URLSearchParams(window.location.search).toString();
            formExit.action = url.toString();
            // Panggil fungsi pembuka modal Anda, contoh: openModalPositioned();
            markAsLeftModal.classList.remove('hidden'); 
        });
        
        // (Event listener lain untuk modal keluar Anda...)
    }

    // Hapus permanen
    if (btnDelete) {
        btnDelete.addEventListener('click', () => {
            if (selectedRow && confirm('Anda yakin ingin MENGHAPUS PERMANEN data siswa ini? Aksi ini tidak bisa dibatalkan.')) {
                formDelete.submit();
            }
        });
    }

    // Inisialisasi: Panggil reset saat halaman dimuat
    resetButtons();
});

// --- FUNGSI MODAL ---
function closeMoveModal() {
    if(document.getElementById('moveClassModal')) {
        document.getElementById('moveClassModal').classList.add('hidden');
    }
}
// Pastikan Anda juga memiliki fungsi closeModal untuk modal keluar
function closeModal() {
    if(document.getElementById('markAsLeftModal')) {
        document.getElementById('markAsLeftModal').classList.add('hidden');
    }
}
</script>
@endpush
</x-app-layout>
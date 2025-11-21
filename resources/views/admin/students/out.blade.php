<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Siswa Non Aktif
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">
                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('success') !!}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4" role="alert">
                        <span class="block sm:inline">{!! session('error') !!}</span>
                    </div>
                @endif
                
                {{-- Header Sticky --}}
                <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <form id="filterForm" method="GET" action="{{ route('admin.students.out.index') }}" class="flex-grow">
                            <input id="searchInput" type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan NIS atau Nama" class="rounded-md border-gray-300 shadow-sm text-sm w-full sm:w-1/3">
                            <button type="submit" class="hidden">Cari</button>
                        </form>
                        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto md:ml-auto">
                            <a href="{{ route('admin.students.index') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-gray-600 hover:bg-gray-700 rounded-lg">
                                ⬅ Kembali ke Daftar Siswa Aktif
                            </a>
                            <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                                <button id="btnReAdmit" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>
                                    ✅ Kembalikan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Siswa --}}
                <div class="mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">NIS</th>
                                <th class="py-2 px-4 text-left">Nama Lengkap</th>
                                <th class="py-2 px-4 text-left">Kelas Terakhir</th>
                                <th class="py-2 px-4 text-left">Status</th>
                                <th class="py-2 px-4 text-left">Tanggal Non Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($outStudents as $row)
                        @php
                            // ambil 1 enrollment aktif di sekolah lain (dari eager load enrollmentsAll)
                            $elsewhere          = optional($row->student)->enrollmentsAll->first();
                            $isActiveElsewhere  = !is_null($elsewhere);
                            $elsewhereSchool    = optional(optional($elsewhere)->studentClass)->school->name ?? null;

                            $endDateStr = $row->end_date
                                ? \Carbon\Carbon::parse($row->end_date)->format('d/m/Y')
                                : '-';
                        @endphp

                        <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                            data-student-id="{{ $row->student->id }}"
                            data-student-name="{{ $row->student->full_name }}"
                            data-is-active-elsewhere="{{ $isActiveElsewhere ? 'true' : 'false' }}">
                            <td class="py-2 px-4 align-top">{{ $row->student->nis }}</td>
                            <td class="py-2 px-4 align-top">
                            <div class="font-medium">{{ $row->student->full_name }}</div>
                            @if($isActiveElsewhere)
                                <div class="text-xs text-blue-600">
                                Aktif di: {{ $elsewhereSchool ?? 'Sekolah lain' }}
                                </div>
                            @endif
                            </td>
                            <td class="py-2 px-4 align-top">{{ $row->studentClass->name ?? '-' }}</td>
                            <td class="py-2 px-4 align-top">
                            @if($row->status === 'lulus')
                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">Lulus</span>
                            @else
                                <span class="px-2 inline-flex text-xs font-semibold rounded-full bg-red-100 text-red-800">Keluar</span>
                            @endif
                            </td>
                            <td class="py-2 px-4 align-top">{{ $endDateStr }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Tidak ada data siswa non-aktif.</td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $outStudents->links() }}
                </div>
            </div>
        </div>
    </div>


    @include('admin.students.out-modal-re-admit')

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // --- BAGIAN MODAL RE-ADMIT ---
                const modal = document.getElementById('reAdmitModal');
                if (modal) {
                    const modalTitle  = document.getElementById('reAdmitModalTitle');
                    const form        = document.getElementById('reAdmitForm');
                    const closeBtn    = document.getElementById('closeReAdmitModal');
                    const submitBtn   = document.getElementById('submitReAdmit');
                    const dateInput   = document.getElementById('re_admission_date');
                    const taSelect    = document.getElementById('academic_year_id');
                    const classSelect = document.getElementById('new_class_id');
                    
                    if(dateInput) dateInput.valueAsDate = new Date();
                    const classesByYear = @json($classesByYear ?? []);

                    function renderClassOptions(yearId) {
                        const list = classesByYear[yearId] || [];
                        classSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';
                        if (list.length > 0) {
                            list.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c.id;
                                opt.textContent = c.name;
                                classSelect.appendChild(opt);
                            });
                        }
                    }
                    if(taSelect) {
                        renderClassOptions(taSelect.value);
                        taSelect.addEventListener('change', () => renderClassOptions(taSelect.value));
                    }
                    if(closeBtn) closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
                    if(submitBtn) submitBtn.addEventListener('click', () => form.submit());
                    // tutup saat klik overlay (di luar kartu)
                    window.addEventListener('click', (e) => {
                    if (e.target.id === 'reAdmitModal') modal.classList.add('hidden');
                    });
                    // tutup saat ESC
                    window.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') modal.classList.add('hidden');
                    });
                }

                // --- BAGIAN ACTION BAR & ROW SELECTION ---
                const btnReAdmit = document.getElementById('btnReAdmit');
                const rows = document.querySelectorAll('.student-row');
                let selectedRow = null;

                const resetButtons = () => {
                    if (btnReAdmit) {
                        btnReAdmit.disabled = true;
                        btnReAdmit.classList.add('disabled:bg-gray-400');
                        btnReAdmit.setAttribute('title', ''); // Hapus tooltip
                    }
                };

                rows.forEach(row => {
                    row.addEventListener('click', () => {
                        if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold');
                        if (selectedRow === row) {
                            selectedRow = null;
                            resetButtons();
                            return;
                        }
                        selectedRow = row;
                        selectedRow.classList.add('bg-blue-100', 'font-semibold');
                        const isActiveElsewhere = selectedRow.dataset.isActiveElsewhere === 'true';
                        
                        if (!isActiveElsewhere) {
                            btnReAdmit.disabled = false;
                            btnReAdmit.classList.remove('disabled:bg-gray-400');
                            btnReAdmit.setAttribute('title', 'Aktifkan kembali siswa ini');
                        } else {
                            resetButtons();
                            btnReAdmit.setAttribute('title', 'Siswa sudah aktif di sekolah lain.');
                        }
                    });
                });

                if (btnReAdmit && modal) {
                     btnReAdmit.addEventListener('click', function () {
                        if (this.disabled || !selectedRow) return;
                        
                        const studentId = selectedRow.dataset.studentId;
                        const studentName = selectedRow.dataset.studentName;
                        const modalTitle = document.getElementById('reAdmitModalTitle');
                        const form = document.getElementById('reAdmitForm');
                        const taSelect = document.getElementById('academic_year_id');
                        
                        modalTitle.textContent = `Aktifkan Kembali: ${studentName}`;
                        form.setAttribute('action', `{{ url('admin/students') }}/${studentId}/re-admit`);
                        
                        if(taSelect) {
                            taSelect.value = "{{ $activeYearId }}";
                            taSelect.dispatchEvent(new Event('change'));
                        }
                        document.getElementById('new_class_id').value = '';
                        modal.classList.remove('hidden');
                    });
                }
                resetButtons();

                // --- BAGIAN LIVE SEARCH ---
                const filterForm = document.getElementById('filterForm');
                const searchInput = document.getElementById('searchInput');
                let debounceTimer;
                if (filterForm && searchInput) {
                    searchInput.addEventListener('keyup', () => {
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(() => filterForm.submit(), 500);
                    });
                }
            });
        </script>
    @endpush
</x-app-layout>


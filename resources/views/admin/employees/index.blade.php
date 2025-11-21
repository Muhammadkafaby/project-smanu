<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl leading-tight">Data Pegawai</h2>
    </div>
  </x-slot>

  <div class="space-y-8">
    <div class="bg-white shadow-sm sm:rounded-lg pt-0 px-6 pb-6">

      {{-- NOTIF HASIL IMPORT --}}
      @if (session('import_result'))
        @php
          $r = session('import_result');
        @endphp

        <div class="rounded-md border border-green-300 bg-green-50 p-4 text-green-800">
          <div class="font-semibold mb-2">Import selesai</div>

          <ul class="grid sm:grid-cols-3 gap-2 text-sm">
            <li class="bg-white/60 rounded px-3 py-1.5">Dibuat: <b>{{ $r['created'] ?? 0 }}</b></li>
            <li class="bg-white/60 rounded px-3 py-1.5">Diperbarui (NIK sama &amp; Induk): <b>{{ $r['updated'] ?? 0 }}</b></li>
            <li class="bg-white/60 rounded px-3 py-1.5">Dilewati (NIK sama &amp; Non-Induk): <b>{{ isset($r['skipped']) ? count($r['skipped']) : 0 }}</b></li>
          </ul>

          @if (!empty($r['skipped']))
            <details class="mt-3">
              <summary class="cursor-pointer text-amber-700">Lihat daftar yang dilewati</summary>
              <ul class="list-disc pl-5 mt-2 text-sm">
                @foreach ($r['skipped'] as $s)
                  <li>
                    {{ $s['name'] ?? '-' }}
                    <span class="text-gray-600">(NIK: {{ $s['nik'] ?? '-' }})</span>
                    — {{ $s['reason'] ?? 'Dilewati' }}
                  </li>
                @endforeach
              </ul>
            </details>
          @endif
        </div>
      @endif
        @if (session('success'))
            <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if(!$is_active_year)
                <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
                  <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi dinonaktifkan.
                </div>
            @endif        
    {{-- BAR ATAS (PERBAIKAN FINAL DENGAN STICKY) --}}
        <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-2 pb-1">
            <div class="flex flex-wrap items-center gap-2">

                {{-- Form Pencarian (Tetap di kiri) --}}
                <form id="searchForm" method="GET" class="flex-grow md:flex-grow-0">
                    <input id="searchInput" type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama/NUPTK/No HP..." class="rounded border-gray-300">
                    <button id="searchButton" class="px-3 py-1.5 rounded bg-gray-800 text-white">Cari</button>
                </form>
                    {{-- GRUP TOMBOL 1: Aksi Utama --}}
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        <a href="{{ route('admin.employees.create') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-blue-600 rounded-l-lg hover:bg-blue-700 @if(!$is_active_year) opacity-50 cursor-not-allowed @endif" @if(!$is_active_year) onclick="return false;" @endif>
                            Tambah GTK
                        </a>
                        <a href="{{ route('admin.employees.import') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-orange-500 border-t border-b border-gray-900/20 hover:bg-orange-600 -ml-px @if(!$is_active_year) opacity-50 cursor-not-allowed @endif" @if(!$is_active_year) onclick="return false;" @endif>
                            Import Excel
                        </a>
                        <a href="{{ route('admin.employees.exited') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-gray-600 border-t border-b border-gray-900/20 hover:bg-gray-700 -ml-px">
                            GTK Keluar
                        </a>
                        <a href="{{ route('admin.employees.attachsearch') }}" class="px-3 py-1.5 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-r-lg -ml-px @if(!$is_active_year) opacity-50 cursor-not-allowed @endif" @if(!$is_active_year) onclick="return false;" @endif>
                            Cari GTK
                        </a>
                    </div>

                {{-- WADAH BARU untuk semua tombol agar bisa didorong ke kanan di layar besar --}}
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto md:ml-auto">
                
                    {{-- GRUP TOMBOL 2: Aksi Kontekstual (saat baris dipilih) --}}
                    <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                        <a id="btnEdit" href="#" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-l-lg hover:bg-blue-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" aria-disabled="true">Edit</a>
                        <button id="btnHistory" type="button" class="px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Riwayat Kerja</button>
                        <button id="btnExit" type="button" class="px-4 py-2 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Keluarkan</button>
                        <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-md hover:bg-red-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Hapus</button>
                    </div>

                </div>

            </div>


        <form id="formExit" method="POST" class="hidden">
            @csrf
            <input type="hidden" name="page" value="">
            <input type="hidden" name="q" value="">
        </form>
        <form id="formDelete" method="POST" class="hidden">
            @csrf
            @method('DELETE')
            <input type="hidden" name="page" value="">
            <input type="hidden" name="q" value="">
        </form>
    </div>
    <div class="mt-4 overflow-x-auto border rounded-lg">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-200">
                <tr>
                    {{-- Kolom Nama sekarang akan mencakup foto --}}
                    <th class="py-2 px-4 text-left">Nama</th>
                    {{-- Kolom baru untuk Tempat & Tgl Lahir --}}
                    <th class="py-2 px-4 text-left">Tempat, Tanggal Lahir</th>
                    <th class="py-2 px-4 text-left">NUPTK</th>
                    <th class="py-2 px-4 text-left">Jabatan</th>
                    <th class="py-2 px-4 text-left">Induk</th>
                    {{-- Kolom Aksi dipindahkan ke atas tabel --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    {{-- Atur variabel agar lebih rapi --}}
                    @php
                        $displayName = trim(($employee->title_prefix ? $employee->title_prefix . ' ' : '') . $employee->full_name . ($employee->title_suffix ? ', ' . $employee->title_suffix : ''));
                        $gender = $employee->gender === 'L' ? 'Laki-laki' : ($employee->gender === 'P' ? 'Perempuan' : '-');
                        $birthInfo = ($employee->birth_place ?? '') . ($employee->birth_date ? ', ' . \Carbon\Carbon::parse($employee->birth_date)->format('d/m/Y') : '');
                    @endphp
                    @php
                        // Siapkan semua parameter query (page, q, filter, dll)
                        $queryParams = ['page' => $employees->currentPage()];
                        if (request('q')) {
                            $queryParams['q'] = request('q');
                        }
                    @endphp
                    <tr class="employee-row border-b hover:bg-blue-50 cursor-pointer"
                        data-id="{{ $employee->id }}"
                        data-edit-url="{{ route('admin.employees.edit', $employee) . '?' . http_build_query($queryParams) }}"
                        data-exit-url="{{ route('admin.employees.exit', $employee) }}"
                        data-delete-url="{{ route('admin.employees.destroy', $employee) }}"
                        data-can-delete="{{ $employee->can_be_deleted ? 'true' : 'false' }}">
                        
                        {{-- Kolom 1: Foto, Nama, dan Jenis Kelamin --}}
                        <td class="py-2 px-4">
                            <div class="flex items-center">
                                @if ($employee->photo_path)
                                    <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto {{ $employee->full_name }}" class="w-10 h-10 rounded-full mr-3 object-cover flex-shrink-0">
                                @else
                                    <span class="flex-shrink-0 inline-flex items-center justify-center h-10 w-10 rounded-full bg-gray-400 mr-3">
                                        <span class="text-sm font-medium leading-none text-white">{{ strtoupper(substr($employee->full_name, 0, 2)) }}</span>
                                    </span>
                                @endif

                                <div>
                                    <div class="font-medium text-gray-900">{{ $displayName }}</div>
                                    <div class="text-xs text-gray-500">{{ $gender }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Kolom 2: Tempat, Tanggal Lahir --}}
                        <td class="py-2 px-4 text-sm text-gray-600 align-top">
                            {{ $birthInfo ?: '-' }}
                        </td>

                        {{-- Kolom-kolom lainnya --}}
                        <td class="py-2 px-4 align-top">{{ $employee->nuptk ?? '-' }}</td>
                        <td class="py-2 px-4 align-top">{{ $employee->position ?? '-' }}</td>
                        <td class="py-2 px-4 align-top">
                            @if($employee->primaryEmployment)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Induk
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Non-Induk
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

      <div class="mt-4">{{ $employees->links() }}</div>
    </div>
  </div>
  {{-- ========= Modal Riwayat Kerja (AJAX) ========= --}}
    <div id="historyModal" class="fixed inset-0 bg-black/40 hidden z-50" onclick="if(event.target===this) closeModal()">
        <div class="bg-white max-w-2xl mx-auto mt-24 rounded shadow-lg">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="font-semibold text-lg">Riwayat Penempatan Kerja</h3>
                <button class="text-gray-500 hover:text-gray-700" onclick="closeModal()">✕</button>
            </div>
            <div id="historyModalContent" class="p-6">
                {{-- Konten akan diisi oleh AJAX --}}
                <p class="text-center text-gray-500">Memuat data...</p>
            </div>
        </div>
    </div>
  @push('scripts')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- DEKLARASI ELEMEN ---
    const btnEdit = document.getElementById('btnEdit');
    const btnHistory = document.getElementById('btnHistory');
    const btnExit = document.getElementById('btnExit');
    const btnDelete = document.getElementById('btnDelete');
    const formExit = document.getElementById('formExit');
    const formDelete = document.getElementById('formDelete');
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const historyModal = document.getElementById('historyModal');
    const historyModalContent = document.getElementById('historyModalContent');

    // --- STATE ---
    let selectedRow = null;
    const IS_ACTIVE_YEAR = {{ $is_active_year ? 'true' : 'false' }};
    let debounceTimer;

    // --- FUNGSI HELPER ---
    const resetButtons = () => {
        btnEdit.setAttribute('aria-disabled', 'true');
        btnEdit.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
        btnEdit.href = '#';
        [btnHistory, btnExit, btnDelete].forEach(btn => {
            btn.disabled = true;
            btn.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
        });
        formExit.action = '#';
        formDelete.action = '#';
    };

    const openHistoryModal = () => {
        if (!selectedRow) return;
        const employeeId = selectedRow.dataset.id;
        historyModal.classList.remove('hidden');
        historyModalContent.innerHTML = '<p class="text-center text-gray-500">Memuat data...</p>';
        
        fetch(`/admin/employments/${employeeId}`)
            .then(response => response.text())
            .then(html => { historyModalContent.innerHTML = html; })
            .catch(error => {
                historyModalContent.innerHTML = '<p class="text-red-500">Gagal memuat data.</p>';
                console.error('Error:', error);
            });
    };

    // --- FUNGSI AJAX ---
    async function fetchAndHydrateIndex(url) {
        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const html = await response.text();
            const newDoc = new DOMParser().parseFromString(html, 'text/html');

            document.querySelector('tbody').innerHTML = newDoc.querySelector('tbody').innerHTML;
            const newPagination = newDoc.querySelector('.mt-4 nav');
            const paginationContainer = document.querySelector('.mt-4');
            if (paginationContainer) {
                 paginationContainer.innerHTML = newPagination ? newPagination.outerHTML : '';
            }

            window.history.replaceState({}, '', url);
            attachAllListeners();
        } catch (error) {
            console.error('Gagal me-refresh tabel:', error);
            window.location.href = url;
        }
    }
    
    // --- EVENT LISTENERS ---
    function attachRowListeners() {
        document.querySelectorAll('.employee-row').forEach(row => {
            row.addEventListener('click', () => {
                const isSameRow = selectedRow === row;
                
                if (selectedRow) {
                    selectedRow.classList.remove('bg-blue-100', 'font-semibold');
                }

                if (isSameRow) {
                    selectedRow = null;
                    resetButtons();
                    return;
                }

                selectedRow = row;
                selectedRow.classList.add('bg-blue-100', 'font-semibold');
                
                if (IS_ACTIVE_YEAR) {
                    btnEdit.removeAttribute('aria-disabled');
                    btnEdit.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                    btnEdit.href = selectedRow.dataset.editUrl;

                    btnHistory.disabled = false;
                    btnHistory.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');

                    btnExit.disabled = false;
                    btnExit.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                    formExit.action = selectedRow.dataset.exitUrl;

                    if (selectedRow.dataset.canDelete === 'true') {
                        btnDelete.disabled = false;
                        btnDelete.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                        formDelete.action = selectedRow.dataset.deleteUrl;
                    } else {
                        btnDelete.disabled = true;
                        btnDelete.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                    }
                } else {
                    resetButtons();
                }

                const urlParams = new URLSearchParams(window.location.search);
                const currentPage = urlParams.get('page');
                const currentQuery = urlParams.get('q');
                
                formExit.querySelector('input[name="page"]').value = currentPage || '';
                formExit.querySelector('input[name="q"]').value = currentQuery || '';
                formDelete.querySelector('input[name="page"]').value = currentPage || '';
                formDelete.querySelector('input[name="q"]').value = currentQuery || '';
            });
        });
    }

    function attachPaginationListeners() {
        document.querySelector('.mt-4')?.addEventListener('click', (e) => {
            if (e.target.tagName === 'A' && e.target.closest('nav')) {
                e.preventDefault();
                fetchAndHydrateIndex(e.target.href);
            }
        });
    }

    function attachAllListeners() {
        attachRowListeners();
        attachPaginationListeners();
    }

    // --- INISIALISASI ---
    resetButtons();
    attachAllListeners();

    // Event Listener untuk tombol-tombol yang selalu ada
    btnHistory.addEventListener('click', openHistoryModal);
    
    btnExit.addEventListener('click', () => {
        if (!IS_ACTIVE_YEAR || btnExit.disabled) return;
        if (confirm('Apakah Anda yakin ingin mengeluarkan pegawai ini?')) {
            formExit.submit();
        }
    });

    btnDelete.addEventListener('click', () => {
        if (!IS_ACTIVE_YEAR || btnDelete.disabled) return;
        if (confirm('Apakah Anda yakin ingin MENGHAPUS PERMANEN data pegawai ini?')) {
            formDelete.submit();
        }
    });
    
    // Live search (debounce)
    searchInput.addEventListener('keyup', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const url = new URL(window.location.href);
            url.searchParams.set('q', this.value);
            url.searchParams.set('page', 1);
            fetchAndHydrateIndex(url.toString());
        }, 500);
    });
    searchForm.addEventListener('submit', (e) => e.preventDefault());
});

// Fungsi-fungsi modal yang dipanggil dari luar (onclick)
function closeModal() {
    document.getElementById('historyModal').classList.add('hidden');
    document.getElementById('historyModalContent').innerHTML = '<p class="text-center text-gray-500">Memuat data...</p>';
}

function deleteEmployment(employmentId) {
    if (!confirm('Apakah Anda yakin ingin menghapus riwayat kerja ini? Aksi ini tidak bisa dibatalkan.')) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch(`/admin/employments/${employmentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => { throw new Error(err.message) });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('historyModalContent').innerHTML = data.html;
            alert('Riwayat kerja berhasil dihapus.');

            if (data.refresh_main_list) {
                closeModal();
                // 'fetchAndHydrateIndex' ada di scope luar, jadi kita panggil langsung
                window.location.reload(); // Ganti dengan reload halaman penuh untuk kesederhanaan
            }
        }
    })
    .catch(error => {
        alert('Gagal menghapus: ' + error.message);
        console.error('Error:', error);
    });
}
</script>
@endpush
@endpush
</x-app-layout>

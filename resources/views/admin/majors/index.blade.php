<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kelola Jurusan</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <div id="notification" class="mb-4 hidden"></div>

            {{-- Div ini menyimpan data dari controller untuk dibaca oleh JavaScript --}}
            <div id="page-metadata" 
                 data-is-vocational="{{ $is_vocational ? 'true' : 'false' }}"
                 data-is-active-year="{{ $is_active_year ? 'true' : 'false' }}">
            </div>

            <div class="sticky top-0 z-5 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-4 pb-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        @if($is_vocational && $is_active_year)
                            {{-- Hanya bisa diklik untuk SMK & Tahun Ajaran Aktif --}}
                            <button id="btnCreate" type="button" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-gray-200 rounded-l-lg hover:bg-blue-700">Tambah Jurusan</button>
                        @else
                            <button class="px-4 py-2 text-sm font-medium text-white bg-gray-400 rounded-l-lg cursor-not-allowed" disabled title="Tambah Jurusan hanya untuk SMK di tahun ajaran aktif">Tambah Jurusan</button>
                        @endif
                        
                        <button id="btnEdit" type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border-t border-b border-gray-200 hover:bg-indigo-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Edit</button>
                        <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-gray-200 rounded-r-lg hover:bg-red-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Hapus</button>
                    </div>
                    
                    <a href="{{ route('admin.classes.index') }}" class="ml-auto bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm">Kembali ke Kelas</a>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-1/12 py-2 px-4 text-left">No</th>
                            <th class="w-6/12 py-2 px-4 text-left">Nama Jurusan</th>
                            <th class="w-5/12 py-2 px-4 text-left">Singkatan</th>
                        </tr>
                    </thead>
                    <tbody id="majors-table-body" class="divide-y">
                        @include('admin.majors.partials.table-rows', ['majors' => $majors])
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    {{-- Modal --}}
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 id="modalTitle" class="font-semibold text-lg"></h3>
                <button type="button" onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            <div id="modalContent" class="p-6"></div>
            <div class="flex justify-end p-4 bg-gray-50 border-t">
                <button type="button" onclick="closeModal()" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2">Batal</button>
                <button id="btnSave" type="button" class="bg-blue-600 text-white px-4 py-2 rounded-md">Simpan</button>
            </div>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

@push('scripts')
<script>
    // --- Variabel Global & Fungsi Helper ---
    const formModal = document.getElementById('formModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    const tableBody = document.getElementById('majors-table-body');
    const notificationDiv = document.getElementById('notification');
    let selectedRow = null;

    function showNotification(type, message) {
        const colors = type === 'success' ? 'bg-green-100 border-green-300 text-green-700' : 'bg-red-100 border-red-300 text-red-700';
        notificationDiv.className = `p-3 rounded border ${colors} mb-4`;
        notificationDiv.textContent = message;
        notificationDiv.classList.remove('hidden');
        setTimeout(() => notificationDiv.classList.add('hidden'), 5000);
    }

    // ✅ [PERBAIKAN] FUNGSI INI DITAMBAHKAN KEMBALI
    function initializeTomSelect() {
        const selectEl = document.getElementById('major-select');
        // Jika elemen tidak ada (misal di form SMA), hentikan fungsi
        if (!selectEl || selectEl.tomselect) return;

        const isEdit = !!selectEl.dataset.editName;

        new TomSelect(selectEl, {
            valueField: 'text',
            labelField: 'text',
            searchField: 'text',
            create: true, // Izinkan pengguna membuat jurusan baru jika tidak ada di referensi
            options: isEdit ? [{ text: selectEl.dataset.editName }] : [],
            items: isEdit ? [selectEl.dataset.editName] : [],
            load: async (query, callback) => {
                if (!query || query.length < 2) return callback();
                try {
                    const res = await fetch(`{{ route('api.ref-majors.search') }}?q=${encodeURIComponent(query)}`);
                    callback(await res.json());
                } catch (e) {
                    callback();
                }
            },
        });
    }

    async function openModal(title, url) {
        modalTitle.textContent = title;
        formModal.classList.remove('hidden');
        modalContent.innerHTML = '<p class="text-center py-8">Memuat...</p>';
        try {
            const response = await fetch(url, { headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } });
            modalContent.innerHTML = await response.text();
            
            // ✅ [PERBAIKAN] Panggil fungsi Tom-Select setelah form berhasil dimuat
            initializeTomSelect();
        } catch (error) {
            modalContent.innerHTML = '<p class="text-red-500 text-center py-8">Gagal memuat form.</p>';
        }
    }

    function closeModal() {
        formModal.classList.add('hidden');
    }

    async function handleFormSubmit() {
        const form = document.getElementById('majorForm');
        if (!form) return;
        const btnSave = document.getElementById('btnSave');
        btnSave.disabled = true;
        btnSave.textContent = 'Menyimpan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                body: new FormData(form)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan.');
            tableBody.innerHTML = data.table_html;
            showNotification('success', data.message);
            closeModal();
            resetSelection();
        } catch (error) {
            const errorDiv = document.getElementById('form-error');
            if(errorDiv) {
                errorDiv.textContent = error.message;
                errorDiv.classList.remove('hidden');
            } else { showNotification('error', error.message); }
        } finally {
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan';
        }
    }

    async function handleDelete() {
        if (!selectedRow || !confirm('Apakah Anda yakin ingin menghapus jurusan ini?')) return;
        try {
            const response = await fetch(`/admin/majors/${selectedRow.dataset.id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Gagal menghapus.');
            tableBody.innerHTML = data.table_html;
            showNotification('success', data.message);
            resetSelection();
        } catch (error) {
            showNotification('error', error.message);
        }
    }

    function resetSelection() {
        if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold');
        selectedRow = null;
        document.getElementById('btnEdit').disabled = true;
        document.getElementById('btnDelete').disabled = true;
    }

    // --- SCRIPT UTAMA HALAMAN ---
    document.addEventListener('DOMContentLoaded', function() {
        resetSelection();

        const metadata = document.getElementById('page-metadata').dataset;
        const isVocational = metadata.isVocational === 'true';
        const isActiveYear = metadata.isActiveYear === 'true';

        document.body.addEventListener('click', function(e) {
            const clickedRow = e.target.closest('.major-row');
            if (clickedRow) {
                if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold');
                
                if (selectedRow === clickedRow) {
                    resetSelection();
                } else {
                    selectedRow = clickedRow;
                    selectedRow.classList.add('bg-blue-100', 'font-semibold');
                    
                    const canEditOrDelete = isVocational && isActiveYear;
                    document.getElementById('btnEdit').disabled = !canEditOrDelete;
                    document.getElementById('btnDelete').disabled = !canEditOrDelete;
                    const disabledTitle = "Aksi hanya bisa dilakukan untuk jenjang SMK di tahun ajaran aktif.";
                    document.getElementById('btnEdit').title = canEditOrDelete ? '' : disabledTitle;
                    document.getElementById('btnDelete').title = canEditOrDelete ? '' : disabledTitle;
                }
                return;
            }

            const targetId = e.target.id;
            if (targetId === 'btnCreate') openModal('Tambah Jurusan Baru', '{{ route('admin.majors.create') }}');
            if (targetId === 'btnEdit') { if(selectedRow) openModal('Edit Jurusan', `/admin/majors/${selectedRow.dataset.id}/edit`); }
            if (targetId === 'btnDelete') handleDelete();
            if (targetId === 'btnSave') handleFormSubmit();
            if (targetId === 'btnCancel' || e.target.closest('#closeModal')) closeModal();
        });
    });
</script>
@endpush
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Surat Keluar</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        {{-- ========================================================== --}}
        {{-- HEADER STICKY DENGAN FILTER DAN ACTION BAR --}}
        {{-- ========================================================== --}}
        <div class="sticky top-0 z-10 bg-white border-b py-2 pb-1 -mx-6 px-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                {{-- Form Filter & Pencarian --}}
                <form id="filterForm" method="GET" class="flex gap-2 items-center">
                    <input id="searchInput" type="text" name="s" value="{{ $searchQuery ?? '' }}" placeholder="Cari subjek surat..." class="rounded border-gray-300 text-sm">
                    <select name="division_id" id="divisionSelect" class="rounded border-gray-300 text-sm">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)
                        <option value="{{ $div->id }}" @selected(($divisionId ?? null) == $div->id)>{{ $div->name }}</option>
                        @endforeach
                    </select>
                </form>

                {{-- Grup Tombol Aksi --}}
                <div id="actionBar" class="ml-auto inline-flex rounded-md shadow-sm" role="group">
                    <a id="btnView" href="#" target="_blank" class="hidden items-center px-4 py-2 text-sm font-medium text-white bg-sky-600 rounded-l-lg hover:bg-sky-700">Lihat Scan</a>
                    <a id="btnEdit" href="#" class="hidden items-center px-4 py-2 text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600 -ml-px">Edit</a>
                    <button id="btnUploadScan" type="button" class="hidden items-center px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 -ml-px">Upload Scan</button>
                    <button id="btnDelete" type="button" class="hidden items-center px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-md hover:bg-red-700 -ml-px">Hapus</button>
                </div>
            </div>
        </div>
        
        {{-- Form & Modal Tersembunyi --}}
        <form id="deleteForm" method="POST" class="hidden">@csrf @method('DELETE')</form>
        @include('surat.partials.modal-upload-scan')
        
        {{-- TABEL DATA --}}
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Nomor</th>
                        <th class="p-3 text-left">Subjek</th>
                        <th class="p-3 text-left">Dibuat Oleh</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $l)
                    <tr class="letter-row border-t align-top hover:bg-blue-50 cursor-pointer"
                        data-subject="{{ $l->subject }}"
                        data-edit-url="{{ route('surat.edit', $l) }}"
                        data-delete-url="{{ route('surat.destroy', $l) }}"
                        data-upload-url="{{ route('surat.upload-scan.form', $l) }}"
                        data-scan-url="{{ $l->first_scan_url }}"
                        data-can-update="{{ auth()->user()->can('update', $l) ? 'true' : 'false' }}">
                        
                        <td class="p-3">{{ $l->number ?? '—' }}</td>
                        <td class="p-3">{{ $l->subject }}</td>
                        <td class="p-3">{{ $l->creator?->name ?? 'N/A' }}</td>
                        <td class="p-3">
                             @php
                                $statusClass = [
                                    'draft' => 'bg-yellow-100 text-yellow-800',
                                    'booked' => 'bg-blue-100 text-blue-800',
                                    'archived' => 'bg-green-100 text-green-800',
                                ][$l->status] ?? 'bg-gray-100';
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-medium {{ $statusClass }}">{{ strtoupper($l->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td class="p-3 text-center" colspan="4">Belum ada data surat keluar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $letters->withQueryString()->links() }}
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedRow = null;
    const rows = document.querySelectorAll('.letter-row');
    const btnView = document.getElementById('btnView');
    const btnEdit = document.getElementById('btnEdit');
    const btnDelete = document.getElementById('btnDelete');
    const btnUploadScan = document.getElementById('btnUploadScan');
    const deleteForm = document.getElementById('deleteForm');

    const isAdminSurat = @json(auth()->user()->can('surat.full'));

    const resetActionButtons = () => {
        [btnView, btnEdit, btnDelete, btnUploadScan].forEach(btn => btn.classList.add('hidden'));
    };

    rows.forEach(row => {
        row.addEventListener('click', () => {
            document.querySelectorAll('.letter-row').forEach(r => r.classList.remove('bg-blue-100', 'font-semibold'));
            
            if (selectedRow === row) {
                selectedRow = null;
                resetActionButtons();
                return;
            }
            selectedRow = row;
            selectedRow.classList.add('bg-blue-100', 'font-semibold');
            
            resetActionButtons(); 
            const scanUrl = selectedRow.dataset.scanUrl;
            const editUrl = selectedRow.dataset.editUrl;
            
            if (scanUrl) {
                btnView.classList.remove('hidden');
                btnView.href = scanUrl;
            }

            if (isAdminSurat) {
                btnEdit.classList.remove('hidden');
                btnEdit.href = editUrl;
                btnUploadScan.classList.remove('hidden');
                if (selectedRow.dataset.canUpdate === 'true') {
                    btnDelete.classList.remove('hidden');
                }
            }
        });
    });

    btnDelete.addEventListener('click', () => {
        if (selectedRow && confirm('Anda yakin ingin menghapus surat ini?')) {
            deleteForm.action = selectedRow.dataset.deleteUrl;
            deleteForm.submit();
        }
    });
    
    btnUploadScan.addEventListener('click', () => {
        if(selectedRow) {
            openUploadModal(selectedRow.dataset.uploadUrl, selectedRow.dataset.subject);
        }
    });

    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const divisionSelect = document.getElementById('divisionSelect');
    let debounceTimer;
    const submitFilter = () => filterForm.submit();
    divisionSelect.addEventListener('change', submitFilter);
    searchInput.addEventListener('keyup', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(submitFilter, 500);
    });

    resetActionButtons();
});
</script>
@endpush
</x-app-layout>
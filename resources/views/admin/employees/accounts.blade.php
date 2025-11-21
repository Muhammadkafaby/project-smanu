<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Akun GTK & Penugasan Role</h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg pt-0 px-6 pb-6">

            {{-- Menampilkan notifikasi sukses atau error --}}
            @if (session('success'))
                <div class="p-3 rounded border border-green-300 bg-green-50 text-green-700">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded border border-red-300 bg-red-50 text-red-700">{{ session('error') }}</div>
            @endif
            {{-- ✅ [PERBAIKAN] Tambahkan pesan peringatan jika tahun ajaran tidak aktif --}}
            @if(!$is_active_year)
            <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
              <span class="font-medium">Mode Hanya Lihat!</span> Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi dinonaktifkan.
            </div>
            @endif
            <div id="page-metadata" data-is-active-year="{{ $is_active_year ? 'true' : 'false' }}"></div>
            {{-- ========================================================== --}}
            {{-- BAGIAN HEADER BARU YANG STICKY --}}
            {{-- ========================================================== --}}
            <div class="sticky top-0 z-5 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-2 pb-1">
    
                {{-- Baris Navigasi & Aksi (Digabung) --}}
                <div class="flex flex-wrap items-center gap-2">
                    <form id="searchForm" method="GET" class="flex gap-2 items-center">
                        <input id="searchInput" type="text" name="q" value="{{ $q }}" placeholder="Cari nama/NUPTK/jabatan..." class="rounded border-gray-300">
                        <select name="filter" id="filterInput" class="rounded border-gray-300">
                            <option value="all"     @selected($filter==='all')>Semua</option>
                            <option value="with"    @selected($filter==='with')>Sudah punya akun</option>
                            <option value="without" @selected($filter==='without')>Belum punya akun</option>
                        </select>
                        <button id="searchButton" type="submit" class="px-3 py-2 rounded bg-gray-800 text-white">Cari</button> 
                    </form>

                    {{-- Grup Tombol Aksi di Sebelah Kanan --}}
                    <div id="action-bar" class="ml-auto inline-flex rounded-md shadow-sm" role="group"> 
                        <form id="bulkGenForm" method="POST" action="{{ route('admin.employee-accounts.generate') }}" class="inline-flex">
                            @csrf
                            {{-- ✅ [PERBAIKAN] Tambahkan kondisi disabled --}}
                            <button type="button" id="btnGenerateSelected"
                                    class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-l-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed"
                                    title="Buat akun untuk pegawai yang belum memiliki akun (yang dicentang)"
                                    @if(!$is_active_year) disabled @endif>
                                Generate Akun
                            </button>
                        </form>
                        <button id="btnManageRole" type="button" class="px-4 py-2 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 -ml-px disabled:bg-gray-400" disabled>Manajemen Role</button>
                        <a id="btnManagePermission" href="#" class="hidden items-center px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 -ml-px disabled:bg-gray-400">Atur Izin</a>
                        <button id="btnResetPass" type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 -ml-px disabled:bg-gray-400" disabled>Reset Password</button>
                        <button id="btnDeleteAccount" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-r-md hover:bg-red-700 -ml-px disabled:bg-gray-400" disabled>Hapus Akun</button>
                    </div>
                </div>
            </div>
            
            {{-- Form Tersembunyi untuk Aksi --}}
            <form id="formResetPass" method="POST" class="hidden">@csrf</form>
            <form id="formDeleteAccount" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="page" value="">
                <input type="hidden" name="q" value="">
                <input type="hidden" name="filter" value="">
            </form>
            
            {{-- ========================================================== --}}
            {{-- AKHIR DARI BAGIAN HEADER BARU --}}
            {{-- ========================================================== --}}




      <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2 px-3"><input type="checkbox" id="chkAll"></th>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">NUPTK</th>
                            <th class="py-2 px-4 text-left">Jabatan</th> 
                            <th class="py-2 px-4 text-left">Email Akun</th>
                            <th class="py-2 px-4 text-left">Role Aktif</th>
                            {{-- Kolom Aksi dihilangkan dari sini --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $e)
                            @php
                                $displayName = trim(($e->title_prefix ? $e->title_prefix.' ' : '').$e->full_name.($e->title_suffix ? ', '.$e->title_suffix : ''));
                                $user = $e->user;
                                $activeRoles = $e->roleAssignments->pluck('role_name')->unique()->values()->all(); 
                            @endphp
                            {{-- Tambahkan data-* attributes pada <tr> --}}
                            <tr class="account-row border-b align-top hover:bg-blue-50 {{ $user ? 'has-account' : '' }}"
                                data-employee-id="{{ $e->id }}"
                                data-display-name="@js($displayName)"
                                data-reset-url="{{ $user ? route('admin.employee-accounts.reset', $e) : '' }}"
                                data-delete-url="{{ $user ? route('admin.employee-accounts.destroy', $e) : '' }}"
                                data-permission-url="{{ $user ? route('admin.users.permissions', $user) : '' }}">

                                <td class="py-2 px-3">
                                    @if (!$user)
                                        <input type="checkbox" class="chkRow" value="{{ $e->id }}"> 
                                    @endif
                                </td>
                                <td class="py-2 px-4">
                                    <div class="font-medium">{{ $displayName }}</div> 
                                    <div class="text-xs text-gray-500">{{ $e->gender === 'L' ? 'Laki-laki' : ($e->gender === 'P' ? 'Perempuan' : '-') }}</div> 
                                </td>
                                <td class="py-2 px-4">{{ $e->nuptk ?: '-' }}</td> 
                                <td class="py-2 px-4">{{ $e->position ?: '-' }}</td>
                                <td class="py-2 px-4">{{ $user?->email ?? '— belum ada —' }}</td> 
                                <td class="py-2 px-4">
                                    <div id="rolePills-{{ $e->id }}">
                                        @if ($user && count($activeRoles))
                                            <div class="flex flex-wrap gap-1"> 
                                                @foreach ($activeRoles as $rn)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-indigo-50 text-indigo-700">
                                                        {{ __('roles.' . $rn) }} {{-- Menggunakan terjemahan --}}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @elseif ($user)
                                            <span class="text-gray-400">— belum ada —</span>
                                        @else
                                            <span class="text-gray-400">-</span> 
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $employees->links() }}</div> 
        </div>
    </div>

  {{-- ========= Modal (AJAX) ========= --}}
  <div id="roleModal" class="fixed inset-0 bg-black/40 hidden z-50" onclick="if(event.target===this) closeRoleModal()">
    <div class="bg-white max-w-2xl mx-auto mt-24 rounded shadow p-4">
      <div class="flex justify-between items-center mb-3">
        <div class="font-semibold">Manajemen Role Pegawai</div>
        <button class="text-gray-500 hover:text-gray-700" onclick="closeRoleModal()">✕</button>
      </div>

      <div class="mb-2 text-sm">Pegawai: <b id="roleEmpName">-</b></div>

      <div class="flex flex-wrap gap-2 items-end mb-4">
        <div>
          <label class="text-sm">Role</label>
          <select id="roleSelect" class="rounded border-gray-300">
            <option value="">— pilih role —</option>
            @foreach($roles as $r)
              <option value="{{ $r }}">{{ $r }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="text-sm">Tanggal Mulai</label>
          <input id="roleStart" type="date" class="rounded border-gray-300" value="{{ now()->toDateString() }}">
        </div>
        <button id="btnAddRole" class="px-3 py-2 rounded bg-emerald-600 text-white" onclick="roleAdd()">Tambah Role</button>
      </div>

      <table class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-3 py-2 text-left">Role</th>
            <th class="px-3 py-2">Mulai</th>
            <th class="px-3 py-2">Berakhir</th>
            <th class="px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody id="roleRows">
          <tr><td colspan="4" class="py-4 text-center text-gray-500">Memuat…</td></tr>
        </tbody>
      </table>
    </div>
  </div>

<meta name="csrf-token" content="{{ csrf_token() }}">

@push('scripts')
<script>
    // --- FUNGSI-FUNGSI GLOBAL UNTUK MODAL ROLE ---
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let currentEmpId = null;
    let currentEmpName = '';

    const jsonGuard = async (resp) => {
        const ct = resp.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
            const text = await resp.text();
            throw new Error('Respon bukan JSON.\n\n' + text.slice(0, 400));
        }
        return resp.json();
    };

    function openRoleModal(empId, name) {
        currentEmpId = empId;
        currentEmpName = name || '';
        document.getElementById('roleEmpName').textContent = currentEmpName;
        document.getElementById('roleModal').classList.remove('hidden');
        document.getElementById('roleRows').innerHTML = '<tr><td colspan="4" class="py-4 text-center text-gray-500">Memuat…</td></tr>';
        
        const url = `{{ route('admin.employee-accounts.roles.index') }}?employee_id=${empId}`;
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(jsonGuard)
            .then(res => {
                if(res.html) document.getElementById('roleRows').innerHTML = res.html;
            })
            .catch(e => {
                alert('Gagal memuat riwayat role:\n' + e.message);
                closeRoleModal();
            });
    }

    function closeRoleModal() {
        document.getElementById('roleModal').classList.add('hidden');
    }

    function roleAdd() {
        const role = document.getElementById('roleSelect').value;
        const start = document.getElementById('roleStart').value;
        if (!role || !start) { alert('Pilih role dan tanggal mulai.'); return; }

        const btn = document.getElementById('btnAddRole');
        btn.disabled = true;
        const body = { employee_id: currentEmpId, role_name: role, start_date: start };

        fetch(`{{ route('admin.employee-accounts.roles.store') }}`, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body)
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menambah role');
            document.getElementById('roleRows').innerHTML = data.html || '';
            if (data.pills && document.getElementById('rolePills-' + currentEmpId)) {
                document.getElementById('rolePills-' + currentEmpId).innerHTML = data.pills;
            }
            document.getElementById('roleSelect').value = '';
        })
        .catch(e => alert(e.message))
        .finally(() => btn.disabled = false);
    }

    function roleEdit(id, start, end) {
        const ns = prompt('Tanggal mulai (YYYY-MM-DD):', start || '');
        if (ns === null) return;
        const ne = prompt('Tanggal berakhir (YYYY-MM-DD atau kosong):', end || '');
        if (ne === null) return;

        const body = { start_date: ns || null, end_date: (ne || '') === '' ? null : ne };
        fetch(`{{ url('admin/employee-accounts/roles') }}/${id}`, {
            method: 'PATCH',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify(body)
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menyimpan');
            document.getElementById('roleRows').innerHTML = data.html || '';
            if (data.pills && document.getElementById('rolePills-' + currentEmpId)) {
                document.getElementById('rolePills-' + currentEmpId).innerHTML = data.pills;
            }
        })
        .catch(e => alert(e.message));
    }

    function roleDelete(id) {
        if (!confirm('Hapus riwayat role ini?')) return;
        fetch(`{{ url('admin/employee-accounts/roles') }}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        })
        .then(jsonGuard)
        .then(data => {
            if (!data.ok) throw new Error(data.message || 'Gagal menghapus');
            document.getElementById('roleRows').innerHTML = data.html || '';
            if (data.pills && document.getElementById('rolePills-' + currentEmpId)) {
                document.getElementById('rolePills-' + currentEmpId).innerHTML = data.pills;
            }
        })
        .catch(e => alert(e.message));
    }

    // --- SKRIP UTAMA HALAMAN ---
    document.addEventListener('DOMContentLoaded', function() {
        const actionBar = document.getElementById('action-bar');
        const btnManageRole = document.getElementById('btnManageRole');
        const btnResetPass = document.getElementById('btnResetPass');
        const btnDeleteAccount = document.getElementById('btnDeleteAccount');
        const formResetPass = document.getElementById('formResetPass');
        const formDeleteAccount = document.getElementById('formDeleteAccount');
        const rows = document.querySelectorAll('.account-row');
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const filterInput = document.getElementById('filterInput');
        const chkAll = document.getElementById('chkAll');
        const chkRows = document.querySelectorAll('.chkRow');
        const btnGenerateSelected = document.getElementById('btnGenerateSelected');
        const formBulkGenerate = document.getElementById('bulkGenForm');
        let selectedRow = null;
        let debounceTimer;
        // ✅ [PERBAIKAN] Baca status tahun ajaran dari metadata
        const IS_ACTIVE_YEAR = document.getElementById('page-metadata').dataset.isActiveYear === 'true';
        const resetActionButtons = () => {
            [btnManageRole, btnResetPass, btnDeleteAccount].forEach(btn => btn.disabled = true); btnManagePermission.classList.add('hidden');
        };

        rows.forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.matches('input[type="checkbox"]')) return;
                if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold');
                
                if (selectedRow === row) {
                    selectedRow = null;
                    actionBar.classList.add('hidden');
                    btnManagePermission.classList.add('hidden');
                    resetActionButtons();
                    return;
                }
                
                selectedRow = row;
                selectedRow.classList.add('bg-blue-100', 'font-semibold');
                actionBar.classList.remove('hidden');

                const hasAccount = selectedRow.classList.contains('has-account');
                btnManageRole.disabled = !hasAccount;
                btnResetPass.disabled = !hasAccount;
                btnDeleteAccount.disabled = !hasAccount;

                if (hasAccount) {
                    formResetPass.action = selectedRow.dataset.resetUrl;
                    formDeleteAccount.action = selectedRow.dataset.deleteUrl;

                    btnManagePermission.href = selectedRow.dataset.permissionUrl;
                     btnManagePermission.classList.remove('hidden'); 

                    // TAMBAHKAN INI: Isi nilai page, q, dan filter ke form hapus akun
                    const urlParams = new URLSearchParams(window.location.search);
                    formDeleteAccount.querySelector('input[name="page"]').value = urlParams.get('page') || '';
                    formDeleteAccount.querySelector('input[name="q"]').value = urlParams.get('q') || '';
                    formDeleteAccount.querySelector('input[name="filter"]').value = urlParams.get('filter') || 'all';
                }
            });
        });

        btnManageRole?.addEventListener('click', () => {
            if (selectedRow) openRoleModal(selectedRow.dataset.employeeId, selectedRow.dataset.displayName);
        });
        btnResetPass?.addEventListener('click', () => {
            if (confirm('Reset password ke tanggal lahir?')) formResetPass.submit();
        });
        btnDeleteAccount?.addEventListener('click', () => {
            if (confirm('Hapus akun pegawai ini? Aksi ini tidak bisa dibatalkan.')) formDeleteAccount.submit();
        });

        if(searchForm) {
            if (searchButton) searchButton.style.display = 'none';
            const submitSearch = () => searchForm.submit();
            searchInput.addEventListener('keyup', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(submitSearch, 500);
            });
            filterInput.addEventListener('change', submitSearch);
        }

        chkAll?.addEventListener('change', () => chkRows.forEach(cb => cb.checked = chkAll.checked));
        btnGenerateSelected?.addEventListener('click', () => {
            if (!IS_ACTIVE_YEAR) return; // ✅ Tambahkan pengecekan
            const ids = Array.from(chkRows).filter(cb => cb.checked).map(cb => cb.value);
            if (!ids.length) { alert('Pilih minimal satu pegawai tanpa akun.'); return; }
            formBulkGenerate.querySelectorAll('input[name="ids[]"]').forEach(n => n.remove());
            ids.forEach(id => {
                const h = document.createElement('input');
                h.type = 'hidden'; h.name = 'ids[]'; h.value = id;
                formBulkGenerate.appendChild(h);
            });
            formBulkGenerate.submit();
        });

        resetActionButtons();
    });
</script>
@endpush
</x-app-layout>

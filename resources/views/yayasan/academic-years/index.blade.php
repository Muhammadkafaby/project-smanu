<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kelola Tahun Ajaran</h2>
    </x-slot>

    @php $active = $activeYear ?? null; @endphp

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <div id="notification" class="mb-4 hidden"></div>

            {{-- BAR AKSI + FILTER --}}
            <div class="sticky top-0 z-10 bg-white border-b py-4 pb-1">
                <div class="flex items-center gap-4">
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        <button id="btnCreate" type="button" class="px-4 py-2 text-sm font-medium text-white rounded-l-lg bg-blue-600 hover:bg-blue-700">Tambah Tahun Ajaran</button>
                        <button id="btnEdit" type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Edit</button>
                        <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Hapus</button>
                        <button id="btnSetActive" type="button" class="px-4 py-2 text-sm font-medium text-white bg-green-600 hover:bg-green-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Aktifkan</button>
                        <!-- Tombol PPDB -->
                        <button id="btnPpdbWindow" type="button" class="px-4 py-2 text-sm font-medium text-white bg-sky-600 hover:bg-sky-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Atur Rentang PPDB</button>
                        <button id="btnOpenPpdb" type="button" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Buka PPDB</button>
                        <button id="btnClosePpdb" type="button" class="px-4 py-2 text-sm font-medium text-white bg-amber-600 hover:bg-amber-700 rounded-r-lg -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Tutup PPDB</button>
                    </div>

                    {{-- Filter rentang 5 tahunan --}}
                    <form id="filterForm" method="GET" class="ml-auto flex items-center gap-2">
                        <label for="range" class="text-sm font-medium text-gray-700">Rentang Tahun:</label>
                        <select name="range" id="range" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="">Semua</option>
                            @foreach($rangeBuckets as $bucket)
                                <option value="{{ $bucket['value'] }}" @selected($selectedRange === $bucket['value'])>
                                    {{ $bucket['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>

            {{-- TABEL --}}
            <div class="mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-4/12 py-2 px-4 text-left">Nama Tahun Ajaran</th>
                            <th class="w-3/12 py-2 px-4 text-left">Tanggal Mulai</th>
                            <th class="w-3/12 py-2 px-4 text-left">Tanggal Selesai</th>
                            <th class="w-2/12 py-2 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody id="years-table-body" class="divide-y">
                        @include('yayasan.academic-years.partials.table-rows', ['academicYears' => $academicYears, 'activeYear' => $active])
                    </tbody>
                </table>
            </div>
            <div id="years-pagination-links" class="mt-4">
                {{ $academicYears->links() }}
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50">
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
            {{-- Akan diisi AJAX --}}
        </div>
    </div>

@push('scripts')
<script>
(function(){
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // ====== Elemen utama ======
  const tableBody        = document.getElementById('years-table-body');
  const paginationWrap   = document.getElementById('years-pagination-links');
  const notificationDiv  = document.getElementById('notification');
  const formModal        = document.getElementById('formModal');
  const filterForm       = document.getElementById('filterForm');
  const rangeSelect      = document.getElementById('range');

  const btnCreate        = document.getElementById('btnCreate');
  const btnEdit          = document.getElementById('btnEdit');
  const btnDelete        = document.getElementById('btnDelete');
  const btnSetActive     = document.getElementById('btnSetActive');
  const btnPpdbWindow    = document.getElementById('btnPpdbWindow');
  const btnOpenPpdb      = document.getElementById('btnOpenPpdb');
  const btnClosePpdb     = document.getElementById('btnClosePpdb');

  const BASE = '/yayasan/academic-years';

  // ====== State ======
  let selectedRow = null;

  // ====== Utils ======
  function notify(type, message){
    const cls = type === 'success'
      ? 'bg-green-100 border-green-300 text-green-800'
      : 'bg-red-100 border-red-300 text-red-700';
    notificationDiv.className = `p-3 rounded border ${cls}`;
    notificationDiv.textContent = message;
    notificationDiv.classList.remove('hidden');
    clearTimeout(notify._t);
    notify._t = setTimeout(()=>notificationDiv.classList.add('hidden'), 4000);
  }

  function buildUrl(url, paramsObj){
    const u = new URL(url, window.location.origin);
    if (paramsObj) for (const [k,v] of Object.entries(paramsObj)){
      if (v !== undefined && v !== null && v !== '') u.searchParams.set(k, v);
    }
    return u.pathname + (u.search || '');
  }

  function currentQuery(){
    const q = new URLSearchParams(window.location.search), o = {};
    q.forEach((v,k)=>o[k]=v); return o;
  }

  // ✅ sinkronkan dropdown filter dengan query string saat ini
  function syncFilterFromUrl(){
    if (!rangeSelect) return;
    const q = new URLSearchParams(window.location.search);
    const val = q.get('range') || '';
    if (rangeSelect.value !== val) rangeSelect.value = val;
  }

  function resetSelection(){
    if (selectedRow){
      selectedRow.classList.remove('bg-blue-100','font-semibold');
      selectedRow = null;
    }
    if (btnEdit)        btnEdit.disabled = true;
    if (btnDelete)      btnDelete.disabled = true;
    if (btnPpdbWindow)  btnPpdbWindow.disabled = true;
    if (btnOpenPpdb)    btnOpenPpdb.disabled = true;
    if (btnClosePpdb)   btnClosePpdb.disabled = true;
  }

  function setBusy(btn, text){
    if (!btn) return ()=>{};
    const old = btn.textContent;
    btn.disabled = true; btn.textContent = text;
    return ()=>{ btn.disabled = false; btn.textContent = old; };
  }

  // ====== AJAX load index (pagination/filter) ======
  async function fetchAndHydrateIndex(url){
    try{
      const res = await fetch(url, { headers: { 'X-Requested-With':'XMLHttpRequest' }});
      const html = await res.text();
      const dom = new DOMParser().parseFromString(html, 'text/html');

      const newBody = dom.querySelector('#years-table-body');
      const newPag  = dom.querySelector('#years-pagination-links');

      if (!newBody || !newPag) { window.location.href = url; return; }

      tableBody.innerHTML      = newBody.innerHTML;
      paginationWrap.innerHTML = newPag.innerHTML;

      window.history.replaceState({}, '', url);

      attachRowClickHandler();
      attachPaginationHandler();
      resetSelection();
      syncFilterFromUrl(); // <— penting
    }catch(e){
      notify('error', e.message || 'Gagal memuat data.');
    }
  }

  // ====== Modal ======
  function openModalSkeleton(){
    formModal.innerHTML = `
      <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
        <div class="p-6 text-center text-gray-500">Memuat form...</div>
      </div>`;
    formModal.classList.remove('hidden');
  }
  function closeModal(){ formModal.classList.add('hidden'); }

  async function openModalWith(url, title){
    try{
      openModalSkeleton();
      const res = await fetch(url, { headers: { 'Accept':'text/html', 'X-Requested-With':'XMLHttpRequest' }});
      if (!res.ok) throw new Error('Gagal memuat form.');
      const html = await res.text();
      formModal.innerHTML = `
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
          <div class="flex justify-between items-center p-4 border-b">
            <h3 class="font-semibold text-lg">${title}</h3>
            <button type="button" class="text-gray-500 hover:text-gray-700" data-action="close">✕</button>
          </div>
          <div class="p-6">${html}</div>
          <div class="flex justify-end p-4 bg-gray-50 border-t">
            <button type="button" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2" data-action="close">Batal</button>
            <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded-md" data-action="save">Simpan</button>
          </div>
        </div>`;
    }catch(e){
      formModal.innerHTML = `
        <div class="bg-white max-w-lg mx-auto mt-24 rounded shadow-lg">
          <div class="p-6 text-center text-red-600">${e.message}</div>
          <div class="flex justify-end p-4 bg-gray-50 border-t">
            <button type="button" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md" data-action="close">Tutup</button>
          </div>
        </div>`;
    }
  }

  async function submitModalForm(){
    const form = document.getElementById('academicYearForm') || document.getElementById('ppdbWindowForm');
    if (!form) return;

    const freeBtn = setBusy(formModal.querySelector('[data-action="save"]'), 'Menyimpan...');
    const fd = new FormData(form);

    const q = currentQuery();
    Object.entries(q).forEach(([k,v])=>{ if(!fd.has(k)) fd.append(k,v); });

    try{
      const res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': CSRF },
        body: fd
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Gagal menyimpan.');

      if (data.table_html)      tableBody.innerHTML = data.table_html;
      if (data.pagination_html) paginationWrap.innerHTML = data.pagination_html;
      if (data.push_state_url)  window.history.replaceState({}, '', data.push_state_url);

      attachRowClickHandler();
      attachPaginationHandler();
      resetSelection();
      syncFilterFromUrl(); // <— penting
      closeModal();
      notify('success', data.message || 'Berhasil menyimpan.');
    }catch(e){
      const err = document.getElementById('form-error');
      if (err){ err.textContent = e.message; err.classList.remove('hidden'); }
      else notify('error', e.message);
    }finally{
      freeBtn();
    }
  }

  // ====== CRUD & PPDB ======
  async function doDeleteSelected(){
    if (!selectedRow) return;
    if (!confirm('Hapus tahun ajaran ini?')) return;

    const freeDel = setBusy(btnDelete, 'Menghapus...');
    const q = currentQuery();
    const url = buildUrl(`${BASE}/${selectedRow.dataset.id}`, q);

    try{
      const res = await fetch(url, {
        method: 'DELETE',
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': CSRF }
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Gagal menghapus.');

      if (data.table_html)      tableBody.innerHTML = data.table_html;
      if (data.pagination_html) paginationWrap.innerHTML = data.pagination_html;
      if (data.push_state_url)  window.history.replaceState({}, '', data.push_state_url);

      attachRowClickHandler();
      attachPaginationHandler();
      resetSelection();
      syncFilterFromUrl(); // optional, biar aman
      notify('success', data.message || 'Berhasil menghapus.');
    }catch(e){
      notify('error', e.message);
    }finally{
      freeDel();
    }
  }

  async function postPpdb(url, busyBtn, fallbackFormId){
    const free = setBusy(busyBtn, 'Memproses...');
    try{
      const res = await fetch(url, { method:'POST', headers:{ 'Accept':'application/json','X-CSRF-TOKEN':CSRF } });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Gagal memproses PPDB.');

      tableBody.innerHTML      = data.table_html;
      paginationWrap.innerHTML = data.pagination_html;
      if (data.push_state_url) window.history.replaceState({}, '', data.push_state_url);

      attachRowClickHandler();
      attachPaginationHandler();
      resetSelection();
      syncFilterFromUrl(); // optional, biar aman
      notify('success', data.message || 'Berhasil diproses.');
    } catch(e){
      // Fallback POST form tersembunyi (tidak pernah GET)
      const form = document.getElementById(fallbackFormId);
      if (form){ form.action = url; form.submit(); return; }
      notify('error', e.message);
    } finally {
      free();
    }
  }

  async function postAction(url, busyBtn, confirmMsg = null){
        if (confirmMsg && !confirm(confirmMsg)) return;

        const free = setBusy(busyBtn, 'Memproses...');
        const q = currentQuery();
        const fullUrl = buildUrl(url, q);

        try{
            const res = await fetch(fullUrl, { 
                method:'POST', 
                headers:{ 'Accept':'application/json','X-CSRF-TOKEN':CSRF } 
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal memproses.');

            tableBody.innerHTML      = data.table_html;
            paginationWrap.innerHTML = data.pagination_html;
            if (data.push_state_url) window.history.replaceState({}, '', data.push_state_url);

            attachRowClickHandler();
            attachPaginationHandler();
            resetSelection();
            syncFilterFromUrl();
            notify('success', data.message || 'Berhasil diproses.');
        } catch(e){
            notify('error', e.message);
        } finally {
            free();
        }
    }

  // ====== Handlers ======
  function onRowSelected(row){
    if (selectedRow) selectedRow.classList.remove('bg-blue-100','font-semibold');
    selectedRow = row;
    selectedRow.classList.add('bg-blue-100','font-semibold');

    const locked       = selectedRow.dataset.locked === 'true';
    const inWindow     = selectedRow.dataset.ppdbWindow === 'true';
    const isOpen       = selectedRow.dataset.ppdbOpen === 'true';
    const beforeActive = selectedRow.dataset.beforeActive === 'true';
    const isActive     = selectedRow.dataset.isActive === 'true';

    // CRUD
    if (btnEdit)   { btnEdit.disabled   = locked; btnEdit.title   = locked ? 'Terkunci: sudah ada data turunan.' : ''; }
    if (btnDelete) { btnDelete.disabled = locked; btnDelete.title = locked ? 'Terkunci: sudah ada data turunan.' : ''; }
    if (btnSetActive){
            btnSetActive.disabled = isActive;
            btnSetActive.title = isActive ? 'Tahun ajaran ini sudah aktif.' : 'Jadikan tahun ajaran ini sebagai yang aktif';
        }

    // Atur Rentang PPDB
    if (btnPpdbWindow){
      btnPpdbWindow.disabled = beforeActive;
      btnPpdbWindow.title = beforeActive
        ? 'Tidak dapat mengatur rentang PPDB untuk tahun ajaran sebelum tahun aktif.'
        : '';
    }

    // Buka/Tutup PPDB
    if (btnOpenPpdb && btnClosePpdb){
      btnOpenPpdb.disabled  = beforeActive || !inWindow || isOpen;
      btnClosePpdb.disabled = beforeActive || !inWindow || !isOpen;

      const from = selectedRow.dataset.ppdbWindowFrom || '';
      const to   = selectedRow.dataset.ppdbWindowTo   || '';
      if (!inWindow){
        btnOpenPpdb.title  = `Di luar jendela PPDB (${from} s/d ${to})`;
        btnClosePpdb.title = `Di luar jendela PPDB (${from} s/d ${to})`;
      } else if (beforeActive){
        btnOpenPpdb.title  = 'Tidak dapat membuka PPDB untuk tahun ajaran sebelum tahun aktif.';
        btnClosePpdb.title = 'Tidak dapat menutup PPDB untuk tahun ajaran sebelum tahun aktif.';
      } else {
        btnOpenPpdb.title  = isOpen ? 'PPDB sudah terbuka' : '';
        btnClosePpdb.title = isOpen ? '' : 'PPDB belum terbuka';
      }
    }
  }

  function attachRowClickHandler(){
    tableBody.addEventListener('click', onTBodyClick, { once:true });
  }

  function onTBodyClick(e){
    const row = e.target.closest('.year-row');
    if (row) {
      if (selectedRow === row){ resetSelection(); }
      else { onRowSelected(row); }
      e.preventDefault(); e.stopPropagation();
    }
    attachRowClickHandler(); // re-attach
  }

  function attachPaginationHandler(){
    const links = paginationWrap.querySelectorAll('a');
    links.forEach(a=>{
      a.addEventListener('click', function(ev){
        ev.preventDefault();
        const url = this.getAttribute('href');
        if (url) fetchAndHydrateIndex(url);
      });
    });
  }

  function attachGlobalClicks(){
    document.body.addEventListener('click', function(e){
      const act = e.target.id || e.target.dataset.action;

      if (act === 'btnCreate'){
        const url = `${BASE}/create${window.location.search || ''}`;
        openModalWith(url, 'Tambah Tahun Ajaran');
      }
      else if (act === 'btnEdit'){
        if (!selectedRow) return;
        const url = `${BASE}/${selectedRow.dataset.id}/edit${window.location.search || ''}`;
        openModalWith(url, 'Edit Tahun Ajaran');
      }
      else if (act === 'btnDelete'){
        doDeleteSelected();
      }
      else if (act === 'btnSetActive'){
                e.preventDefault();
                if (!selectedRow) return;
                const url = `${BASE}/${selectedRow.dataset.id}/set-active-ajax`;
                const msg = 'Anda yakin ingin mengaktifkan tahun ajaran ini? Semua tahun ajaran lain akan dinonaktifkan.';
                postAction(url, btnSetActive, msg);
            }
      else if (act === 'save'){
        submitModalForm();
      }
      else if (act === 'close'){
        closeModal();
      }
      
      else if (act === 'btnPpdbWindow'){
        if (!selectedRow) return;
        const url = `${BASE}/${selectedRow.dataset.id}/ppdb-window/edit${window.location.search || ''}`;
        openModalWith(url, 'Atur Rentang PPDB');
      }
      else if (act === 'btnOpenPpdb'){
        e.preventDefault(); e.stopPropagation();
        if (!selectedRow) return;
        const url = buildUrl(`${BASE}/${selectedRow.dataset.id}/ppdb-open`, currentQuery());
        postPpdb(url, btnOpenPpdb, 'ppdbOpenForm');
      }
      else if (act === 'btnClosePpdb'){
        e.preventDefault(); e.stopPropagation();
        if (!selectedRow) return;
        const url = buildUrl(`${BASE}/${selectedRow.dataset.id}/ppdb-close`, currentQuery());
        postPpdb(url, btnClosePpdb, 'ppdbCloseForm');
      }
    });
  }

  function attachFilterHandler(){
    if (!filterForm || !rangeSelect) return;
    rangeSelect.addEventListener('change', function(){
      const q = currentQuery();
      if (this.value) q.range = this.value; else delete q.range;
      q.page = 1;
      const url = buildUrl(window.location.pathname, q);
      fetchAndHydrateIndex(url);
    });
    filterForm.addEventListener('submit', function(e){ e.preventDefault(); });
  }

  // ====== Init ======
  function init(){
    attachRowClickHandler();
    attachPaginationHandler();
    attachGlobalClicks();
    attachFilterHandler();
    resetSelection();
    syncFilterFromUrl(); // <— sinkron awal
  }

  init();
})();
</script>

<!-- Fallback form POST untuk PPDB (dipakai jika AJAX gagal) -->
<form id="ppdbOpenForm"  method="POST" class="hidden">@csrf</form>
<form id="ppdbCloseForm" method="POST" class="hidden">@csrf</form>
@endpush




</x-app-layout>

<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl leading-tight">Kelola Data Sekolah</h2>
  </x-slot>

  <div class="space-y-8">
    <div class="bg-white shadow-sm sm:rounded-lg p-6">
      <div id="notification" class="mb-4 hidden"></div>

      {{-- BAR AKSI --}}
      <div class="sticky top-0 z-10 bg-white border-b py-4 pb-1">
        <div class="flex items-center gap-4">
          <div class="inline-flex rounded-md shadow-sm" role="group">
            <button id="btnCreate" type="button" class="px-4 py-2 text-sm font-medium text-white rounded-l-lg bg-blue-600 hover:bg-blue-700">Tambah Sekolah</button>
            <button id="btnEdit"   type="button" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Edit</button>
            <button id="btnDelete" type="button" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-r-lg -ml-px disabled:bg-gray-400 disabled:cursor-not-allowed" disabled>Hapus</button>
          </div>

          {{-- (opsional) bisa tambahkan filter/keyword di sini nanti --}}
        </div>
      </div>

      {{-- TABEL --}}
      <div class="mt-4 overflow-x-auto border rounded-lg">
        <table class="min-w-full bg-white text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="w-4/12 py-2 px-3 text-left">Nama Sekolah</th>
              <th class="w-2/12 py-2 px-3 text-left">NPSN</th>
              <th class="w-3/12 py-2 px-3 text-left">Kepala Sekolah</th>
              <th class="w-3/12 py-2 px-3 text-left">Kontak</th>
              <th class="w-2/12 py-2 px-3 text-center">Jenjang</th>
            </tr>
          </thead>
          <tbody id="schools-table-body" class="divide-y">
            @include('yayasan.schools.partials.table-rows', ['schools' => $schools, 'lockedIds' => $lockedIds ?? []])
          </tbody>
        </table>
      </div>

      <div id="schools-pagination-links" class="mt-4">
        {{ $schools->links() }}
      </div>
    </div>
  </div>

  {{-- Modal --}}
  <div id="formModal" class="fixed inset-0 bg-black/40 hidden z-50"></div>

  @push('scripts')
<script>
(function(){
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // ====== Elemen utama ======
  const tableBody      = document.getElementById('schools-table-body');
  const paginationWrap = document.getElementById('schools-pagination-links');
  const notificationDiv= document.getElementById('notification');
  const formModal      = document.getElementById('formModal');

  const btnCreate      = document.getElementById('btnCreate');
  const btnEdit        = document.getElementById('btnEdit');
  const btnDelete      = document.getElementById('btnDelete');

  const BASE = '/yayasan/schools';

  // ====== State ======
  let selectedRow = null;

  // ====== Util ======
  function notify(type, message){
    const cls = type === 'success'
      ? 'bg-green-100 border-green-300 text-green-800'
      : 'bg-red-100 border-red-300 text-red-700';
    notificationDiv.className = `p-3 rounded border ${cls}`;
    notificationDiv.textContent = message;
    notificationDiv.classList.remove('hidden');
    clearTimeout(notify._t);
    notify._t = setTimeout(() => notificationDiv.classList.add('hidden'), 4000);
  }

  function buildUrl(url, paramsObj){
    const urlObj = new URL(url, window.location.origin);
    if (paramsObj) {
      Object.entries(paramsObj).forEach(([k,v])=>{
        if (v !== undefined && v !== null && v !== '') urlObj.searchParams.set(k, v);
      });
    }
    return urlObj.pathname + (urlObj.search ? urlObj.search : '');
  }

  function currentQuery(){
    const q = new URLSearchParams(window.location.search);
    const obj = {};
    q.forEach((v,k)=>obj[k]=v);
    return obj;
  }

  function resetSelection(){
    if (selectedRow){
      selectedRow.classList.remove('bg-blue-100','font-semibold');
      selectedRow = null;
    }
    if (btnEdit)   btnEdit.disabled = true;
    if (btnDelete) btnDelete.disabled = true;
  }

  function setBusy(btn, text){
    if (!btn) return ()=>{};
    const old = btn.textContent;
    btn.disabled = true; btn.textContent = text;
    return ()=>{ btn.disabled = false; btn.textContent = old; };
  }

  // ====== AJAX load index ======
  async function fetchAndHydrateIndex(url){
    try{
      const res = await fetch(url, { headers: { 'X-Requested-With':'XMLHttpRequest' }});
      const html = await res.text();
      const dom = new DOMParser().parseFromString(html, 'text/html');

      const newBody = dom.querySelector('#schools-table-body');
      const newPag  = dom.querySelector('#schools-pagination-links');

      if (!newBody || !newPag) {
        window.location.href = url; return;
      }

      tableBody.innerHTML      = newBody.innerHTML;
      paginationWrap.innerHTML = newPag.innerHTML;

      window.history.replaceState({}, '', url);

      attachRowClickHandler();
      attachPaginationHandler();
      resetSelection();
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
      const res = await fetch(url, { headers: { 'Accept':'text/html', 'X-Requested-With': 'XMLHttpRequest' }});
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

  // ====== Submit Form Modal ======
  async function submitModalForm(){
    const form = document.getElementById('schoolForm');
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

  // ====== Delete ======
  async function doDeleteSelected(){
    if (!selectedRow) return;
    if (!confirm('Hapus sekolah ini?')) return;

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
      notify('success', data.message || 'Berhasil menghapus.');
    }catch(e){
      notify('error', e.message);
    }finally{
      freeDel();
    }
  }

  // ====== Handlers ======
  function onRowSelected(row){
    if (selectedRow) selectedRow.classList.remove('bg-blue-100','font-semibold');
    selectedRow = row;
    selectedRow.classList.add('bg-blue-100','font-semibold');

    const locked = selectedRow.dataset.locked === 'true';

    if (btnEdit)   { btnEdit.disabled   = locked; btnEdit.title   = locked ? 'Terkunci: sudah ada data turunan.' : ''; }
    if (btnDelete) { btnDelete.disabled = locked; btnDelete.title = locked ? 'Terkunci: sudah ada data turunan.' : ''; }
  }

  function attachRowClickHandler(){
    tableBody.addEventListener('click', onTBodyClick, { once:true });
  }

  function onTBodyClick(e){
    const row = e.target.closest('.school-row');
    if (row) {
      if (selectedRow === row){
        resetSelection();
      } else {
        onRowSelected(row);
      }
      e.preventDefault();
      e.stopPropagation();
    }
    attachRowClickHandler();
  }

  function attachPaginationHandler(){
    const links = paginationWrap.querySelectorAll('a');
    links.forEach(a=>{
      a.addEventListener('click', function(ev){
        ev.preventDefault();
        const url = this.getAttribute('href');
        if (!url) return;
        fetchAndHydrateIndex(url);
      });
    });
  }

  function attachGlobalClicks(){
    document.body.addEventListener('click', function(e){
      const act = e.target.id || e.target.dataset.action;

      if (act === 'btnCreate'){
        const url = `${BASE}/create${window.location.search || ''}`;
        openModalWith(url, 'Tambah Sekolah');
      }
      else if (act === 'btnEdit'){
        if (!selectedRow) return;
        const url = `${BASE}/${selectedRow.dataset.id}/edit${window.location.search || ''}`;
        openModalWith(url, 'Edit Sekolah');
      }
      else if (act === 'btnDelete'){
        doDeleteSelected();
      }
      else if (act === 'save'){
        submitModalForm();
      }
      else if (act === 'close'){
        closeModal();
      }
    });
  }

  // ====== Init ======
  function init(){
    attachRowClickHandler();
    attachPaginationHandler();
    attachGlobalClicks();
    resetSelection();
  }

  init();
})();
</script>
@endpush

</x-app-layout>

{{-- resources/views/exam-committee/students.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Verifikasi Kelayakan — {{ $exam->name }}
        </h2>
    </x-slot>

    @php
        $listUrl   = route('exam-committee.students', $exam);                             // endpoint GET (JSON kalau ada)
        $checkBase = preg_replace('#/0$#','', route('exam-committee.check', [$exam, 0])); // base URL cek
    @endphp

    <div
        id="ec-container"
        class="space-y-6"
        data-exam-id="{{ $exam->id }}"
        data-list-url="{{ $listUrl }}"
        data-check-base="{{ $checkBase }}"
        data-initial='@json($students ?? [])'   {{-- kirimkan array penuh bila punya; kalau tidak, tetap kosong --}}
    >
        @if(session('success'))
            <div class="p-3 rounded border bg-green-50 border-green-200 text-green-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-3 rounded border bg-red-50 border-red-200 text-red-700">{!! session('error') !!}</div>
        @endif

        {{-- Toolbar --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-4 sticky top-0 z-10 border-b">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('exam-committee.index') }}" class="px-3 py-2 text-sm rounded-md bg-gray-200 hover:bg-gray-300 text-gray-700">
                    &larr; Kembali
                </a>
                <a href="{{ route('exam-committee.agreements', $exam) }}"
                class="px-3 py-2 text-sm rounded-md bg-amber-600 text-white hover:bg-amber-700">
                Daftar Perjanjian
              </a>

                {{-- Tombol PERIKSA: aktif saat ada baris terpilih --}}
                <a id="btnCheck" href="#"
                   class="px-4 py-2 text-sm font-semibold rounded-md bg-indigo-600 text-white opacity-50 pointer-events-none filter grayscale"
                   title="Pilih salah satu siswa untuk memeriksa">
                    Periksa
                </a>

                <div class="hidden md:block w-px self-stretch bg-gray-200 mx-1"></div>

                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Cari:</label>
                    <input id="inputSearch" type="text" placeholder="Nama / NIS"
                           class="rounded-md border-gray-300 text-sm shadow-sm" autocomplete="off">
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Kelas:</label>
                    <select id="selectClass" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua</option>
                        @foreach(($classes ?? []) as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Status:</label>
                    <select id="selectStatus" class="rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">Semua</option>
                        <option value="eligible">Lolos</option>
                        <option value="ineligible">Tidak Lolos</option>
                        <option value="referred">Dirujuk</option>
                        <option value="pending">Belum Diperiksa</option>
                    </select>
                </div>

                <div class="ml-auto text-sm text-gray-500">
                    <span id="countInfo">Menampilkan 0 data</span>
                </div>
            </div>

            {{-- REKAP STATUS (dipengaruhi kelas & status, TIDAK oleh pencarian) --}}
            <div id="rekapBar" class="mt-3 flex flex-wrap items-center gap-2 text-sm"></div>
        </div>

        {{-- Tabel --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-0">
            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-1/12 py-2 px-4 text-left">No</th>
                            <th class="w-4/12 py-2 px-4 text-left">Nama</th>
                            <th class="w-2/12 py-2 px-4 text-left">NIS / NISN</th>
                            <th class="w-3/12 py-2 px-4 text-left">Kelas</th>
                            <th class="w-2/12 py-2 px-4 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="divide-y"></tbody>
                </table>
            </div>
        </div>
    </div>

@push('scripts')
<script>
(function(){
    const el            = document.getElementById('ec-container');
    const examId        = el.dataset.examId;
    const listUrl       = el.dataset.listUrl;
    const checkBase     = el.dataset.checkBase;

    const tableBody     = document.getElementById('tableBody');
    const btnCheck      = document.getElementById('btnCheck');
    const inputSearch   = document.getElementById('inputSearch');
    const selectClass   = document.getElementById('selectClass');
    const selectStatus  = document.getElementById('selectStatus');
    const countInfo     = document.getElementById('countInfo');
    const rekapBar      = document.getElementById('rekapBar');

    const storageKey    = `ec_state_${examId}`;

    // DATA:
    let allData = [];     // hasil fetch berdasar kelas & status (tanpa pencarian)
    let viewData = [];    // hasil penyaringan pencarian (q) dari allData
    let selectedId = null;

    // ===== Helpers =====
    const debounce = (fn, ms=350)=>{ let t; return (...a)=>{ clearTimeout(t); t=setTimeout(()=>fn(...a),ms); }; };

    const escapeHtml = s => String(s ?? '')
        .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
        .replaceAll('"','&quot;').replaceAll("'","&#39;");

    function statusMeta(raw){
        const s = String(raw || '').toLowerCase();
        // normalisasi
        let key = 'pending';
        if (s.includes('lolos') || s === 'eligible') key = 'eligible';
        else if (s.includes('tidak') || s.includes('gagal') || s === 'ineligible') key = 'ineligible';
        else if (s.includes('rujuk') || s === 'referred') key = 'referred';
        else if (s.includes('belum')) key = 'pending';

        const meta = {
            eligible:   {label:'Lolos',           cls:'bg-green-100 text-green-800 border-green-300'},
            ineligible: {label:'Tidak Lolos',     cls:'bg-red-100 text-red-800 border-red-300'},
            referred:   {label:'Dirujuk',         cls:'bg-sky-100 text-sky-800 border-sky-300'},
            pending:    {label:'Belum Diperiksa', cls:'bg-gray-100 text-gray-700 border-gray-300'},
        };
        return { key, ...meta[key] };
    }

    function getId(it){ return it.id ?? it.student_id ?? it.student?.id; }
    function getName(it){ return it.full_name ?? it.name ?? it.student?.full_name ?? '-'; }
    function getNis(it){ return it.nis ?? it.student?.nis ?? ''; }
    function getNisn(it){ return it.nisn ?? it.student?.nisn ?? ''; }
    function getClassId(it){ return it.class_id ?? it.student_class?.id ?? it.class?.id ?? null; }
    function getClassName(it){ return it.class_name ?? it.student_class?.name ?? it.class?.name ?? '-'; }
    function getStatusText(it){ return it.status_text ?? it.status ?? ''; }

    function rowHtml(item, idx){
        const id    = getId(item);
        const name  = getName(item);
        const nis   = getNis(item);
        const nisn  = getNisn(item);
        const cls   = getClassName(item);
        const st    = statusMeta(getStatusText(item));
        return `
        <tr class="student-row hover:bg-blue-50 cursor-pointer" data-id="${id}" id="row-${id}">
            <td class="py-2 px-4">${idx+1}</td>
            <td class="py-2 px-4 font-medium">${escapeHtml(name)}</td>
            <td class="py-2 px-4">${escapeHtml(nis)}${nisn ? ' / ' + escapeHtml(nisn) : ''}</td>
            <td class="py-2 px-4">${escapeHtml(cls)}</td>
            <td class="py-2 px-4">
                <span class="px-2 py-0.5 text-xs rounded-full border ${st.cls}">${st.label}</span>
            </td>
        </tr>`;
    }

    function hookRowClicks(){
        tableBody.querySelectorAll('.student-row').forEach(tr=>{
            tr.addEventListener('click', ()=>{
                if (selectedId && selectedId == tr.dataset.id){ clearSelected(); }
                else { setSelected(tr); }
                saveState();
            });
        });
    }

    function setSelected(row){
        const prev = tableBody.querySelector('.bg-blue-100');
        if (prev) prev.classList.remove('bg-blue-100','font-semibold');
        row.classList.add('bg-blue-100','font-semibold');
        selectedId = row.dataset.id;
        enableCheck(`${el.dataset.checkBase}/${selectedId}`);
    }
    function clearSelected(){
        const prev = tableBody.querySelector('.bg-blue-100');
        if (prev) prev.classList.remove('bg-blue-100','font-semibold');
        selectedId = null; disableCheck();
    }
    function enableCheck(url){
        btnCheck.href = url;
        btnCheck.classList.remove('opacity-50','pointer-events-none','filter','grayscale');
        btnCheck.removeAttribute('title');
    }
    function disableCheck(){
        btnCheck.href = '#';
        btnCheck.classList.add('opacity-50','pointer-events-none','filter','grayscale');
        btnCheck.setAttribute('title','Pilih salah satu siswa untuk memeriksa');
    }

    function renderList(rows){
        tableBody.innerHTML = rows.map((it,i)=>rowHtml(it,i)).join('');
        countInfo.textContent = `Menampilkan ${rows.length} data`;
        hookRowClicks();

        if (selectedId){
            const target = document.getElementById(`row-${selectedId}`);
            if (target){
                setSelected(target);
                setTimeout(()=>target.scrollIntoView({behavior:'smooth', block:'center'}), 50);
            } else {
                clearSelected();
            }
        } else {
            clearSelected();
        }
    }

    // === REKAP ===
    function renderRekap(){
        // hanya dipengaruhi oleh filter kelas & status -> gunakan allData (bukan viewData)
        const stats = {eligible:0,ineligible:0,referred:0,pending:0};
        (allData || []).forEach(it=>{
            const k = statusMeta(getStatusText(it)).key;
            stats[k] = (stats[k]||0)+1;
        });

        const clsId = selectClass.value;
        const clsName = clsId ? (selectClass.options[selectClass.selectedIndex]?.text || '') : '';
        const title = clsId ? `Rekap (${clsName})` : 'Rekap';

        const pill = (text, cls) =>
            `<span class="px-2.5 py-1 rounded-full border text-xs ${cls}">${text}</span>`;

        rekapBar.innerHTML = `
            <span class="text-gray-600 mr-1">${title}:</span>
            ${pill(`Lolos: ${stats.eligible}`,   'bg-green-100 text-green-800 border-green-300')}
            ${pill(`Tidak Lolos: ${stats.ineligible}`, 'bg-red-100 text-red-800 border-red-300')}
            ${pill(`Dirujuk: ${stats.referred}`, 'bg-sky-100 text-sky-800 border-sky-300')}
            ${pill(`Belum Diperiksa: ${stats.pending}`, 'bg-gray-100 text-gray-700 border-gray-300')}
        `;
    }

    // === FILTERING ===
    function getFilters(){
        return {
            q: inputSearch.value.trim(),
            class_id: selectClass.value || '',
            status: selectStatus.value || ''
        };
    }

    function setFilters(f){
        if (!f) return;
        if ('q' in f)        inputSearch.value = f.q || '';
        if ('class_id' in f) selectClass.value = f.class_id || '';
        if ('status' in f)   selectStatus.value = f.status || '';
    }

    function updateUrlQuery(){
        const f = getFilters();
        const url = new URL(window.location.href);
        ['q','class_id','status'].forEach(k=>url.searchParams.delete(k));
        if (f.q) url.searchParams.set('q', f.q);
        if (f.class_id) url.searchParams.set('class_id', f.class_id);
        if (f.status) url.searchParams.set('status', f.status);
        history.replaceState(null,'',url.toString());
    }

    function saveState(){
        const state = {...getFilters(), selected_id: selectedId};
        sessionStorage.setItem(storageKey, JSON.stringify(state));
    }
    function loadState(){
        try{ return JSON.parse(sessionStorage.getItem(storageKey) || 'null'); }catch{ return null; }
    }

    // Klien: filter pencarian dari allData (agar rekap tak terpengaruh q)
    function applySearch(){
        const q = inputSearch.value.trim().toLowerCase();
        if (!q){ viewData = allData.slice(); }
        else{
            viewData = (allData || []).filter(it=>{
                const name = (getName(it) || '').toLowerCase();
                const nis  = (getNis(it) || '').toLowerCase();
                const nisn = (getNisn(it) || '').toLowerCase();
                return name.includes(q) || nis.includes(q) || nisn.includes(q);
            });
        }
        renderList(viewData);
    }

    // Fallback filter lokal utk data-initial jika server tak support JSON
    function localFilter(dataset, classId, statusKey){
        let arr = dataset.slice();
        if (classId){
            arr = arr.filter(it => String(getClassId(it) || '') === String(classId));
        }
        if (statusKey){
            arr = arr.filter(it => statusMeta(getStatusText(it)).key === statusKey);
        }
        return arr;
    }

    async function fetchData(){
        const f = getFilters();
        updateUrlQuery();
        saveState();

        // Penting: fetch TANPA q (pencarian), supaya rekap tidak ikut terfilter oleh q
        const url = new URL(listUrl, window.location.origin);
        if (f.class_id) url.searchParams.set('class_id', f.class_id);
        if (f.status)   url.searchParams.set('status', f.status);

        try{
            const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
            if (res.ok && ((res.headers.get('Content-Type') || '').includes('application/json'))){
                const json = await res.json();
                const base = Array.isArray(json) ? json : (json.data || []);
                allData = base;              // data global utk rekap
            } else {
                // fallback: gunakan initial data, lalu saring lokal
                const initial = JSON.parse(el.dataset.initial || '[]');
                allData = localFilter(initial, f.class_id, f.status);
            }
        }catch{
            const initial = JSON.parse(el.dataset.initial || '[]');
            allData = localFilter(initial, f.class_id, f.status);
        }

        // render
        renderRekap();
        applySearch(); // ini yg memfilter pencarian
    }

    // ===== INIT =====
    (function init(){
        // muat initial (untuk render awal sebelum fetch)
        try{ allData = JSON.parse(el.dataset.initial || '[]'); }catch{ allData = []; }

        // pulihkan state (atau dari URL)
        const st = loadState();
        if (st) { setFilters(st); selectedId = st.selected_id || null; }
        else {
            const u = new URL(window.location.href);
            setFilters({
                q: u.searchParams.get('q') || '',
                class_id: u.searchParams.get('class_id') || '',
                status: u.searchParams.get('status') || ''
            });
        }

        renderRekap();         // rekap sementara dari initial
        applySearch();         // list sementara dari initial
        fetchData();           // segarkan dari server

        // events
        inputSearch.addEventListener('input', debounce(applySearch, 300)); // pencarian tidak fetch
        selectClass.addEventListener('change', fetchData);
        selectStatus.addEventListener('change', fetchData);
        btnCheck.addEventListener('click', saveState);
    })();
})();
</script>
@endpush
</x-app-layout>

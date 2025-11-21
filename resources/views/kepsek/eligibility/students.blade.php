{{-- resources/views/kepsek/eligibility/students.blade.php --}}
<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl leading-tight">
      Dispensasi Keuangan Ujian
    </h2>
    <p class="text-sm text-gray-600">Acara Ujian: {{ $exam->name }}</p>
  </x-slot>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Flash --}}
    @if(session('success'))
      <div class="mt-4 p-3 rounded border bg-green-50 border-green-200 text-green-800">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mt-4 p-3 rounded border bg-red-50 border-red-200 text-red-700">
        {{ session('error') }}
      </div>
    @endif
    @if($errors->has('reason'))
      <div class="mt-4 p-3 rounded border bg-red-50 border-red-200 text-red-700">
        {{ $errors->first('reason') }}
      </div>
    @endif

    {{-- Pencarian --}}
    <form method="GET" class="mt-4 mb-3">
      <div class="flex gap-2 items-center">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau NIS siswa..."
               class="flex-1 rounded-md border-gray-300 shadow-sm">
        <button type="submit"
                class="px-4 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-700">
          Cari
        </button>
      </div>
    </form>
  </div>

  {{-- ===== Sticky Action Bar (muncul saat memilih siswa) ===== --}}
  <div id="sticky-region" class="sticky top-20 z-10">
    <div id="action-bar" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="rounded-lg border bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/70 shadow-sm">
        <div class="p-3 flex flex-wrap items-center gap-3">
          {{-- Info siswa terpilih --}}
          <div class="min-w-[220px]">
            <div class="text-sm">
              <span id="selName" class="font-semibold"></span>
              <span id="selNis" class="text-gray-500"></span>
            </div>
            <div id="selBadges" class="mt-1 flex flex-wrap items-center gap-1 text-xs"></div>
          </div>

          <div class="ml-auto flex flex-wrap items-center gap-2">
            <button id="btnToggleDetail" type="button"
                    class="px-3 py-1.5 text-sm rounded-md border hover:bg-gray-50">
              Tampilkan Detail
            </button>

            {{-- Alasan grant (wajib diisi) --}}
            <input id="reasonInput" type="text" placeholder="Tulis alasan singkat…"
                   class="hidden sm:block w-64 rounded-md border-gray-300 text-sm">

            {{-- Grant --}}
            <form id="formGrant" method="POST" class="contents" action="">
              @csrf
              <input type="hidden" name="action" value="grant">
              <input type="hidden" name="reason" id="grantReason">
              <button id="btnGrant" type="submit"
                      class="px-3 py-1.5 text-sm rounded-md bg-indigo-600 text-white disabled:opacity-50"
                      disabled>
                Beri Dispensasi
              </button>
            </form>

            {{-- Revoke --}}
            <form id="formRevoke" method="POST" class=" hidden" action="">
              @csrf
              <input type="hidden" name="action" value="revoke">
              <button id="btnRevoke" type="submit"
                      class="px-3 py-1.5 text-sm rounded-md bg-red-600 text-white">
                Cabut
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Detail Keuangan (dirender saat toggle, isi dari data baris yang dipilih) ===== --}}
  <div id="detail-wrap" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="rounded-lg border bg-white shadow-sm overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-50 text-sm">
          <tr>
            <th class="px-3 py-2 text-left w-[26%]">Tagihan</th>
            <th class="px-3 py-2 text-left w-[14%]">Jatuh Tempo</th>
            <th class="px-3 py-2 text-left w-[14%]">Harus Bayar</th>
            <th class="px-3 py-2 text-left w-[14%]">Terbayar</th>
            <th class="px-3 py-2 text-left w-[14%]">Sisa</th>
          </tr>
        </thead>
        <tbody id="detail-body" class="divide-y text-sm"></tbody>
        <tfoot>
          <tr class="bg-gray-50 text-sm">
            <td class="px-3 py-2 font-medium" colspan="4">Total Sisa</td>
            <td id="detail-total" class="px-3 py-2 font-semibold"></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  {{-- ===== Daftar Siswa ===== --}}
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="overflow-hidden rounded-lg border bg-white">
      <table class="min-w-full">
        <thead class="bg-gray-50 text-xs font-medium text-gray-600 uppercase">
          <tr>
            <th class="px-4 py-2 text-left">Nama Siswa</th>
            <th class="px-4 py-2 text-left">Ringkasan Tunggakan</th>
            <th class="px-4 py-2 text-left">Status Dispensasi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($students as $s)
            @php
              $overdue = (int) ($s->debt_count ?? 0);
              $remain  = (int) ($s->total_remain ?? 0);
              $lastDue = $s->last_due ?? null;
              $hasDisp = (bool) ($s->has_override ?? false);
            @endphp
            <tr
              class="hover:bg-indigo-50 cursor-pointer"
              data-student-row
              data-id="{{ $s->id }}"
              data-name="{{ $s->full_name }}"
              data-nis="{{ $s->nis }}"
              data-overdue="{{ $overdue }}"
              data-remain="{{ $remain }}"
              data-last-due="{{ $lastDue ?? '-' }}"
              data-disp="{{ $hasDisp ? '1' : '0' }}"
              data-debts='@json($s->debts ?? [])'
            >
              <td class="px-4 py-3">
                <div class="font-medium">{{ $s->full_name }}</div>
                <div class="text-xs text-gray-500">NIS: {{ $s->nis }}</div>
              </td>
              <td class="px-4 py-3 text-sm">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs">
                    {{ $overdue }} tagihan overdue
                  </span>
                  <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 text-xs">
                    Sisa: Rp {{ number_format($remain, 0, ',', '.') }}
                  </span>
                  <span class="px-2 py-0.5 rounded-full bg-gray-50 text-gray-600 text-xs">
                    Terakhir jatuh tempo: {{ $lastDue ? \Carbon\Carbon::parse($lastDue)->isoFormat('D MMM YYYY') : '-' }}
                  </span>
                </div>
              </td>
              <td class="px-4 py-3 whitespace-nowrap text-sm">
                @if($hasDisp)
                  <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs">Diberikan</span>
                @else
                  <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 text-xs">Belum</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                Tidak ada siswa yang dirujuk untuk dispensasi pada ujian ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $students->links() }}
    </div>
  </div>

  @push('scripts')
<script>
(function(){
  const actionBar   = document.getElementById('action-bar');
  const detailWrap  = document.getElementById('detail-wrap');
  const detailBody  = document.getElementById('detail-body');
  const detailTotal = document.getElementById('detail-total');

  const selName   = document.getElementById('selName');
  const selNis    = document.getElementById('selNis');
  const selBadges = document.getElementById('selBadges');

  const btnToggle   = document.getElementById('btnToggleDetail');
  const reasonInput = document.getElementById('reasonInput');
  const grantReason = document.getElementById('grantReason');
  const btnGrant    = document.getElementById('btnGrant');
  const formGrant   = document.getElementById('formGrant');
  const formRevoke  = document.getElementById('formRevoke');

  const EXAM_ID = {{ $exam->id }};
  const rupiah = n => new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(n||0);

  // === FIX: sinkronisasi alasan TANPA mematikan tombol ===
  function syncGrantButton(){
    grantReason.value = (reasonInput?.value || '').trim();
  }
  reasonInput?.addEventListener('input', syncGrantButton);

  // === Validasi saat submit (fallback prompt untuk layar kecil / alasan kosong) ===
  formGrant?.addEventListener('submit', function(e){
    let reason = (reasonInput?.value || '').trim();
    if (reason.length < 3) {
      reason = (prompt('Alasan pemberian dispensasi (min 3 karakter):', reason) || '').trim();
      if (reason.length < 3) {
        e.preventDefault();
        alert('Alasan wajib diisi (minimal 3 karakter).');
        return;
      }
      if (reasonInput) reasonInput.value = reason;
    }
    grantReason.value = reason;
  });

  btnToggle?.addEventListener('click', () => {
    if (!detailWrap) return;
    const hidden = detailWrap.classList.toggle('hidden');
    btnToggle.textContent = hidden ? 'Tampilkan Detail' : 'Sembunyikan Detail';
  });

  function renderDetails(debts){
    if (!detailBody) return;
    let total = 0;
    detailBody.innerHTML = (debts || []).map(d => {
      total += (d.remain || 0);
      const due = d.due_date ? new Date(d.due_date).toLocaleDateString('id-ID',{day:'numeric',month:'short',year:'numeric'}) : '-';
      return `
        <tr>
          <td class="px-3 py-2">${escapeHtml(d.fee || 'Tagihan')}</td>
          <td class="px-3 py-2">${escapeHtml(due)}</td>
          <td class="px-3 py-2">${rupiah(d.amount || 0)}</td>
          <td class="px-3 py-2">${rupiah(d.paid || 0)}</td>
          <td class="px-3 py-2 text-rose-700">${rupiah(d.remain || 0)}</td>
        </tr>
      `;
    }).join('');
    detailTotal.textContent = rupiah(total);
  }

  function escapeHtml(s){
    return String(s ?? '')
      .replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;')
      .replaceAll('"','&quot;').replaceAll("'","&#39;");
  }

  function buildActionUrl(studentId){
    return "{{ route('principal.eligibility.override.store', ['exam' => '__EX__', 'student' => '__ST__']) }}"
      .replace('__EX__', EXAM_ID).replace('__ST__', studentId);
  }

  // === Klik baris siswa ===
  document.addEventListener('click', function(e){
    const row = e.target.closest('[data-student-row]');
    if (!row) return;

    const sid     = row.dataset.id;
    const name    = row.dataset.name || '';
    const nis     = row.dataset.nis  || '';
    const overdue = parseInt(row.dataset.overdue || '0', 10);
    const remain  = parseInt(row.dataset.remain  || '0', 10);
    const lastDue = row.dataset.lastDue || '-';
    const hasDisp = row.dataset.disp === '1';

    selName.textContent = name;
    selNis.textContent  = nis ? `• NIS: ${nis}` : '';
    selBadges.innerHTML = `
      <span class="px-2 py-0.5 rounded-full text-xs bg-amber-50 text-amber-700">${overdue} tagihan overdue</span>
      <span class="px-2 py-0.5 rounded-full text-xs bg-rose-50 text-rose-700">Sisa: ${rupiah(remain)}</span>
      <span class="px-2 py-0.5 rounded-full text-xs bg-gray-50 text-gray-600">Terakhir jatuh tempo: ${escapeHtml(lastDue)}</span>
      <span class="px-2 py-0.5 rounded-full text-xs ${hasDisp ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600'}">
        ${hasDisp ? 'Dispensasi: Diberikan' : 'Dispensasi: Belum'}
      </span>
    `;

    const actUrl = buildActionUrl(sid);
    formGrant.action  = actUrl;
    formRevoke.action = actUrl;

    if (hasDisp){
      formRevoke.classList.remove('hidden');
      formGrant.classList.add('hidden');
    }else{
      formGrant.classList.remove('hidden');
      formRevoke.classList.add('hidden');
      // === FIX: enable tombol setelah pilih siswa ===
      btnGrant.disabled = false;
    }

    // reset alasan on select + sinkron
    if (reasonInput) reasonInput.value = '';
    syncGrantButton();

    // render detail dari dataset
    try { renderDetails(JSON.parse(row.dataset.debts || '[]')); }
    catch { renderDetails([]); }

    actionBar.classList.remove('hidden');

    const region = document.getElementById('sticky-region');
    if (region) window.scrollTo({ top: region.offsetTop - 12, behavior:'smooth' });
  });

})();
</script>
@endpush
</x-app-layout>

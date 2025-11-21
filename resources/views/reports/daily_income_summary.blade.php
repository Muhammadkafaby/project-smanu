<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Pemasukan</h2>
  </x-slot>

  <div class="space-y-8"
       x-data="reportPage('{{ $initialRange }}', '{{ $initialKeyword }}', {{ (int)($selectedSchoolId ?? 0) }})"
       x-init="init()">

    {{-- REKAPITULASI --}}
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">

          {{-- Kiri: title + toggle + (khusus yayasan) sekolah --}}
          <div class="flex items-center gap-3">
            <button @click="openSummary = !openSummary" class="flex items-center text-left">
              <h3 class="text-lg font-semibold">Rekapitulasi per Jenis Biaya</h3>
              <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                   :class="{'rotate-180': openSummary}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            @role('yayasan')
            <div class="flex items-center gap-2">
              <select x-model="schoolId" class="rounded-md border-gray-300 text-sm shadow-sm">
                @foreach($schools as $sch)
                  <option value="{{ $sch->id }}">{{ $sch->name }}</option>
                @endforeach
              </select>
            </div>
            @endrole
          </div>

          {{-- Kanan: tombol range (selalu tampil, tidak ikut x-show) --}}
          <div class="flex items-center border border-gray-200 rounded-lg p-1 space-x-1">
            <button @click="setRange('daily')"      :class="{'bg-blue-600 text-white shadow': activeRange === 'daily'}"      class="px-3 py-1 text-sm rounded-md">Hari Ini</button>
            <button @click="setRange('weekly')"     :class="{'bg-blue-600 text-white shadow': activeRange === 'weekly'}"     class="px-3 py-1 text-sm rounded-md">7 Hari</button>
            <button @click="setRange('monthly')"    :class="{'bg-blue-600 text-white shadow': activeRange === 'monthly'}"    class="px-3 py-1 text-sm rounded-md">Bulan Ini</button>
            <button @click="setRange('six_months')" :class="{'bg-blue-600 text-white shadow': activeRange === 'six_months'}" class="px-3 py-1 text-sm rounded-md">6 Bulan</button>
            <button @click="setRange('yearly')"     :class="{'bg-blue-600 text-white shadow': activeRange === 'yearly'}"     class="px-3 py-1 text-sm rounded-md">Tahun Ini</button>
          </div>
        </div>

        <div x-show="openSummary" x-collapse>
          <div x-show="summaryLoading" class="text-center py-10">Memuat rekapitulasi...</div>
          <div id="summary-container" x-show="!summaryLoading">
            @include('reports.partials._summary_table', ['summary' => $initialSummary, 'grandTotals' => $initialGrandTotals])
          </div>
          <div class="mt-4 text-xs text-gray-500">* Pembayaran Historis adalah data pembayaran manual dari sebelum sistem ini digunakan.</div>
        </div>
      </div>
    </div>

        {{-- RINCIAN TRANSAKSI --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{ open: false }">
            <div class="p-6">
                <div class="flex flex-wrap gap-4 justify-between items-center">
                    <button @click="open = !open" class="flex items-center text-left flex-grow">
                        <h3 class="text-lg font-semibold">Rincian Transaksi (Default Tersembunyi)</h3>
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform duration-300 ml-2"
                             :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div class="w-full sm:w-auto sm:max-w-xs">
                        <input type="text"
                               x-model.debounce.400ms="keyword"
                               placeholder="Cari Nama / NIS / No. Kwitansi…"
                               class="w-full form-input rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                </div>

                <div x-show="open" x-collapse class="mt-4">
                    <div x-show="transactionsLoading" class="text-center py-10">Memuat rincian transaksi...</div>
                    <div id="transactions-container" x-show="!transactionsLoading">
                        @include('reports.partials._transactions_table', [
                            'payments' => $initialPayments,
                            'showActions' => false,
                            'activeAcademicYearId' => $activeAcademicYearId
                        ])
                    </div>
                </div>
            </div>
        </div>

    </div> {{-- /space-y-8 --}}

     @push('scripts')
  <script>
  function reportPage(initialRange, initialKeyword, initialSchoolId) {
    return {
      openSummary: true,
      activeRange: initialRange,
      keyword: initialKeyword,
      schoolId: initialSchoolId || null,
      summaryLoading: false,
      transactionsLoading: false,

      init() {
        this.$watch('keyword', () => this.fetchTransactions(1));
        this.$watch('schoolId', () => { this.fetchSummary(); this.fetchTransactions(1); });

        document.addEventListener('click', (e) => {
          const link = e.target.closest('#transactions-container nav[role="navigation"] a, #transactions-pagination a');
          if (!link) return;
          e.preventDefault(); e.stopPropagation();
          const page = new URL(link.href, window.location.origin).searchParams.get('page') || 1;
          this.fetchTransactions(page);
        });
      },

      setRange(range) {
        if (this.activeRange === range) return;
        this.activeRange = range;
        this.keyword = '';
        this.fetchSummary();
        this.fetchTransactions(1);
      },

      fetchSummary() {
        this.summaryLoading = true;
        const params = this._dateParams();
        if (this.schoolId) params.set('school_id', this.schoolId);

        fetch(`{{ route('ajax.reports.summary') }}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
          .then(r => { if (!r.ok) throw new Error('Gagal memuat rekapitulasi'); return r.text(); })
          .then(html => { document.getElementById('summary-container').innerHTML = html; })
          .catch(err => alert(err.message))
          .finally(() => this.summaryLoading = false);
      },

      fetchTransactions(page = 1) {
        this.transactionsLoading = true;
        const params = new URLSearchParams();
        if (this.keyword) params.set('keyword', this.keyword);
        if (this.schoolId) params.set('school_id', this.schoolId);
        if (page) params.set('page', page);

        fetch(`{{ route('ajax.reports.transactions') }}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
          .then(r => r.text())
          .then(html => { document.getElementById('transactions-container').innerHTML = html; })
          .finally(() => this.transactionsLoading = false);
      },

      _dateParams() {
        const params = new URLSearchParams();
        let startDate = new Date(), endDate = new Date();
        switch(this.activeRange){
          case 'daily': break;
          case 'weekly': startDate.setDate(endDate.getDate() - 6); break;
          case 'monthly': startDate = new Date(endDate.getFullYear(), endDate.getMonth(), 1); break;
          case 'six_months': startDate = new Date(endDate.getFullYear(), endDate.getMonth() - 5, 1); break;
          case 'yearly': startDate = new Date(endDate.getFullYear(), 0, 1); break;
        }
        params.set('startDate', startDate.toISOString().split('T')[0]);
        params.set('endDate', endDate.toISOString().split('T')[0]);
        return params;
      },
    }
  }
  </script>
    @endpush
</x-app-layout>

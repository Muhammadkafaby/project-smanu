<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Riwayat Pembayaran
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900" x-data="historyPage()">
                <div class="mb-4 flex flex-wrap justify-between items-center gap-4">
                    {{-- Tombol Kembali --}}
                    <a href="{{ route('payments.search') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 whitespace-nowrap">
                        ← Kembali ke Halaman Utama
                    </a>

                    {{-- [BARU] Form untuk Cetak Ulang Laporan Harian --}}
                    <div class="bg-gray-50 border rounded-lg p-3 flex items-center gap-2 flex-wrap">
                        <label for="historical_date" class="text-sm font-medium text-gray-700 whitespace-nowrap">Cetak Ulang Laporan Harian:</label>
                        <input type="date" x-model="historical_date" id="historical_date" class="form-input rounded-md border-gray-300 shadow-sm text-sm">
                        <button @click.prevent="printHistoricalReport" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block mr-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" /></svg>
                            Cetak
                        </button>
                    </div>
                </div>

                <hr class="my-6">

                {{-- Filter Riwayat Transaksi --}}
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Transaksi Pembayaran</h3>
                <form @submit.prevent="applyFilter" class="mb-4 flex flex-wrap gap-4 items-end">
                    <div>
                        <label for="start_date" class="block text-sm mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" x-model="start_date" class="form-input rounded-md border-gray-300">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" x-model="end_date" class="form-input rounded-md border-gray-300">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="keyword" class="block text-sm mb-1">Nama / NIS</label>
                        <input type="text" id="keyword" x-model="keyword" placeholder="Cari siswa..." class="w-full form-input rounded-md border-gray-300">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 w-full">
                            Cari
                        </button>
                    </div>
                </form>

                {{-- Container hasil (tabel + pagination) --}}
                <div id="history-container">
                    @include('payments.partials.history_table', ['payments' => $payments])
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function historyPage() {
        const params = new URLSearchParams(window.location.search);
        return {
            start_date: params.get('start_date') || '{{ request("start_date") }}',
            end_date:   params.get('end_date')   || '{{ request("end_date") }}',
            keyword:    params.get('keyword')    || '{{ request("keyword") }}',
            historical_date: '', // [BARU] State untuk tanggal laporan

            // [BARU] Fungsi untuk mencetak laporan
            printHistoricalReport() {
                if (!this.historical_date) {
                    alert('Silakan pilih tanggal terlebih dahulu.');
                    return;
                }
                // Membuat URL ke route yang baru
                let urlTemplate = "{{ route('payments.historicalReport', ['date' => 'DATE_PLACEHOLDER']) }}";
                let finalUrl = urlTemplate.replace('DATE_PLACEHOLDER', this.historical_date);
                
                // Buka di tab baru untuk memulai download
                window.open(finalUrl, '_blank');
            },

            buildQuery(pageUrl = null) {
                const qs = new URLSearchParams();
                if (this.start_date) qs.set('start_date', this.start_date);
                if (this.end_date)   qs.set('end_date', this.end_date);
                if (this.keyword)    qs.set('keyword', this.keyword);
                if (pageUrl) {
                    const url = new URL(pageUrl, window.location.origin);
                    if (url.searchParams.get('page')) {
                        qs.set('page', url.searchParams.get('page'));
                    }
                }
                return qs.toString();
            },

            applyFilter() {
                const qs = this.buildQuery();
                const url = `{{ route('payments.history') }}?${qs}`;
                this.fetchAndRender(url, true);
            },

            fetchAndRender(url, push = false) {
                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(r => r.json())
                    .then(({ html }) => {
                        document.getElementById('history-container').innerHTML = html;
                        this.hijackPagination();
                        if (push) history.pushState(null, '', url);
                    })
                    .catch(console.error);
            },

            hijackPagination() {
                const container = document.getElementById('history-container');
                container.querySelectorAll('a[href*="page="]').forEach(a => {
                    a.addEventListener('click', (e) => {
                        e.preventDefault();
                        const qs = this.buildQuery(a.href);
                        const url = `{{ route('payments.history') }}?${qs}`;
                        this.fetchAndRender(url, true);
                    }, { passive: false });
                });
            },

            init() {
                this.hijackPagination();
                window.addEventListener('popstate', () => {
                    this.fetchAndRender(window.location.href, false);
                    const p = new URLSearchParams(window.location.search);
                    this.start_date = p.get('start_date') || '';
                    this.end_date   = p.get('end_date')   || '';
                    this.keyword    = p.get('keyword')    || '';
                });
            }
        }
    }
    document.addEventListener('alpine:init', () => {
        // Alpine.js akan otomatis menginisialisasi x-data
    });
    </script>
    @endpush
</x-app-layout>
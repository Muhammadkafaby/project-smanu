<x-app-layout>
    {{-- HEADER HALAMAN --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Laporan Keuangan
            </h2>
            {{-- TOMBOL EXPORT EXCEL --}}
            <a id="export-link" href="#"
               class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-800 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </a>
        </div>
    </x-slot>

    {{-- KONTENER UTAMA DENGAN ALPINEJS --}}
    <div class="space-y-6"
         x-data="reportDashboard({
            initialSchoolId: '{{ $schoolId }}',
            initialAcademicYearId: '{{ $selectedYearId }}',
            initialMode: '{{ $mode }}',
            initialMonth: '{{ $month }}',
            initialYearForMonth: '{{ $yearForMonth }}',
            chartData: {{ json_encode($chartData) }}
         })">

        {{-- FILTERS --}}
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    @role('yayasan')
                    <div>
                        <label class="text-sm font-medium text-gray-700">Sekolah</label>
                        <select x-model="filters.school_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($schools as $sch)
                                <option value="{{ $sch->id }}">{{ $sch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endrole
                    <div>
                        <label class="text-sm font-medium text-gray-700">Tahun Ajaran</label>
                        <select x-model="filters.academic_year_id" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @foreach($years as $y)
                                <option value="{{ $y->id }}">{{ $y->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Mode Rentang</label>
                        <select x-model="filters.mode" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="per_bulan">Per Bulan</option>
                            <option value="sd_bulan_ini">Sampai Bulan Ini</option>
                            <option value="sd_semester_ini">Sampai Semester Ini</option>
                            <option value="sd_tahun_ini">Sampai Tahun Ini</option>
                        </select>
                    </div>
                    <div :class="filters.mode !== 'per_bulan' ? 'opacity-50 pointer-events-none' : ''">
                        <label class="text-sm font-medium text-gray-700">Bulan</label>
                        <input type="month" x-model="monthInput" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>
                </div>
            </div>
        </div>

        {{-- GRAND TOTAL SUMMARY CARDS --}}
        <div id="grand-total-wrapper" class="bg-white shadow-sm sm:rounded-lg p-6">
            @include('reports.fee-types._grand_total_summary', ['grandTotal' => $grandTotal, 'selectedYear' => $selectedYear])
        </div>

        {{-- ACTIONABLE INSIGHTS (GRAFIK & TOP PENUNGGAK) --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            <div class="lg:col-span-3 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">5 Tunggakan Terbesar (Biaya Lainnya)</h3>
                <div class="h-64">
                    <canvas id="arrearsChart"></canvas>
                </div>
            </div>
            <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">5 Siswa Penunggak Terbesar</h3>
                <div id="top-arrears-wrapper">
                    @include('reports.fee-types._top_arrears_list', ['topArrears' => $topArrears])
                </div>
            </div>
        </div>

        {{-- AREA KONTEN LAPORAN YANG DI-RELOAD VIA AJAX --}}
        <div class="relative space-y-6">
            <div x-show="loading" x-transition class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-20" style="display: none;">
                <div class="text-center">
                    <svg class="animate-spin h-8 w-8 text-indigo-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <p class="mt-2 text-sm font-medium text-gray-700">Memuat Laporan...</p>
                </div>
            </div>
            <div id="report-content-wrapper">
                @include('reports.fee-types._report_content')
            </div>
        </div>
    </div>

    {{-- SCRIPT UNTUK LIBRARY DAN LOGIKA AJAX --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function reportDashboard(initial) {
            let arrearsChartInstance = null;
            
            return {
                loading: false,
                filters: {
                    school_id: initial.initialSchoolId,
                    academic_year_id: initial.initialAcademicYearId,
                    mode: initial.initialMode,
                    month: initial.initialMonth,
                    year_for_month: initial.initialYearForMonth,
                },
                monthInput: `${initial.initialYearForMonth}-${String(initial.initialMonth).padStart(2, '0')}`,
                
                init() {
                    this.updateExportLink();
                    this.setupChart(initial.chartData);

                    this.$watch('filters', _.debounce(() => {
                        this.fetchReportContent();
                        this.updateExportLink();
                    }, 350));
                    
                    this.$watch('monthInput', (value) => {
                        if (!value) return;
                        const [year, month] = value.split('-');
                        this.filters.year_for_month = year;
                        this.filters.month = parseInt(month, 10);
                    });
                },

                fetchReportContent() {
                    this.loading = true;
                    const params = new URLSearchParams(this.filters);
                    const url = `{{ route('reports.fee-types.index') }}?${params.toString()}`;

                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('report-content-wrapper').innerHTML = data.report_content_html;
                        document.getElementById('grand-total-wrapper').innerHTML = data.grand_total_html;
                        document.getElementById('top-arrears-wrapper').innerHTML = data.top_arrears_html;
                        this.setupChart(data.chartData);
                        history.pushState({}, '', url);
                        this.loading = false;
                    })
                    .catch(() => {
                        alert('Terjadi kesalahan saat memuat data. Silakan coba lagi.');
                        this.loading = false;
                    });
                },

                setupChart(chartData) {
                    if (arrearsChartInstance) {
                        arrearsChartInstance.destroy();
                    }
                    const ctx = document.getElementById('arrearsChart').getContext('2d');
                    arrearsChartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: chartData.labels,
                            datasets: [{
                                label: 'Total Tunggakan (Rp)',
                                data: chartData.data,
                                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                                borderColor: 'rgba(59, 130, 246, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: { y: { beginAtZero: true } },
                            plugins: { legend: { display: false } }
                        }
                    });
                },

                updateExportLink() {
                    const params = new URLSearchParams(this.filters);
                    document.getElementById('export-link').href = `{{ route('reports.fee-types.export') }}?${params.toString()}`;
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
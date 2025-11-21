{{-- File: resources/views/reports/fee-types/_report_content.blade.php --}}

{{-- Ringkasan SPP --}}
<div class="bg-white shadow-sm sm:rounded-lg">
    <div class="p-6 space-y-6">
        <h3 class="text-lg font-semibold">Ringkasan SPP ({{ $selectedYear->name }})</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-center sm:text-left">
            <div class="p-4 rounded bg-gray-50">
                <div class="text-xs text-gray-500">Total Ditagih</div>
                <div class="text-xl font-semibold">Rp {{ number_format($spp['summary']['total_billed'] ?? 0,0,',','.') }}</div>
            </div>
            <div class="p-4 rounded bg-gray-50">
                <div class="text-xs text-gray-500">Total Terbayar</div>
                <div class="text-xl font-semibold">Rp {{ number_format($spp['summary']['total_paid'] ?? 0,0,',','.') }}</div>
            </div>
            <div class="p-4 rounded bg-gray-50">
                <div class="text-xs text-gray-500">Sisa (Tunggakan)</div>
                <div class="text-xl font-semibold">Rp {{ number_format($spp['summary']['total_due'] ?? 0,0,',','.') }}</div>
            </div>
            <div class="p-4 rounded bg-gray-50">
                <div class="text-xs text-gray-500">Siswa Bayar / Belum</div>
                <div class="text-xl font-semibold">
                    {{ $spp['summary']['students_paid'] ?? 0 }} / {{ $spp['summary']['students_unpaid'] ?? 0 }}
                </div>
            </div>
        </div>
        @include('reports.fee-types._spp_table', ['spp' => $spp, 'classes' => $classes])
    </div>
</div>

{{-- Ringkasan Biaya Lainnya --}}
<div class="bg-white shadow-sm sm:rounded-lg">
    <div class="p-6 space-y-4">
        <h3 class="text-lg font-semibold">Ringkasan Biaya Lainnya ({{ $selectedYear->name }})</h3>
        @include('reports.fee-types._non_spp_table', ['nonSpp' => $nonSpp, 'classes' => $classes])
    </div>
</div>
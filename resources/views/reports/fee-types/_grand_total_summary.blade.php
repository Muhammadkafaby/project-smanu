<h3 class="text-lg font-semibold mb-4">Ringkasan Total Keuangan ({{ $selectedYear->name }})</h3>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-4 rounded bg-blue-50 border border-blue-200">
        <div class="text-xs text-blue-700">GRAND TOTAL DITAGIH</div>
        <div class="text-2xl font-bold text-blue-900">Rp {{ number_format($grandTotal['billed'], 0, ',', '.') }}</div>
    </div>
    <div class="p-4 rounded bg-green-50 border border-green-200">
        <div class="text-xs text-green-700">GRAND TOTAL TERBAYAR</div>
        <div class="text-2xl font-bold text-green-900">Rp {{ number_format($grandTotal['paid'], 0, ',', '.') }}</div>
        <div class="text-sm font-semibold text-green-700">{{ number_format($grandTotal['percent'], 1) }}% Lunas</div>
    </div>
    <div class="p-4 rounded bg-red-50 border border-red-200">
        <div class="text-xs text-red-700">GRAND TOTAL TUNGGAKAN</div>
        <div class="text-2xl font-bold text-red-900">Rp {{ number_format($grandTotal['due'], 0, ',', '.') }}</div>
    </div>
</div>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Yayasan
        </h2>
    </x-slot>

    <div class="space-y-8">
            {{-- Statistik Keuangan Utama --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Hari Ini</h4>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">Rp {{ number_format($incomeToday, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Pemasukan Bulan Ini</h4>
                    <p class="mt-1 text-2xl font-semibold text-gray-900">Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Semua Pemasukan</h4>
                    <p class="mt-1 text-2xl font-semibold text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                    <h4 class="text-sm font-medium text-gray-500 truncate">Total Tunggakan (Thn Lalu & Ini)</h4>
                    <p class="mt-1 text-2xl font-semibold text-red-600">Rp {{ number_format($totalArrears, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Rincian Pemasukan & Tunggakan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Rincian Pemasukan & Tunggakan per Sekolah</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white text-sm">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-3 text-left font-semibold">Nama Sekolah</th>
                                    <th class="py-2 px-3 text-right font-semibold">Pemasukan T.A. Lalu</th>
                                    <th class="py-2 px-3 text-right font-semibold">Pemasukan T.A. Ini</th>
                                    <th class="py-2 px-3 text-right font-semibold">Tunggakan T.A. Lalu</th>
                                    <th class="py-2 px-3 text-right font-semibold">Tunggakan T.A. Ini</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($schools as $school)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-2 px-3 font-medium">{{ $school->name }}</td>
                                        <td class="py-2 px-3 text-right">Rp {{ number_format($school->income_previous_year ?? 0, 0, ',', '.') }}</td>
                                        <td class="py-2 px-3 text-right">Rp {{ number_format($school->income_this_academic_year ?? 0, 0, ',', '.') }}</td>
                                        <td class="py-2 px-3 text-right text-red-600">Rp {{ number_format($school->arrears_previous_year ?? 0, 0, ',', '.') }}</td>
                                        <td class="py-2 px-3 text-right text-red-600">Rp {{ number_format($school->arrears_this_academic_year ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4">Tidak ada data sekolah.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-gray-100 font-bold">
                                <tr>
                                    <td class="py-2 px-3">Total</td>
                                    <td class="py-2 px-3 text-right">Rp {{ number_format($totals['income_previous_year'] ?? 0, 0, ',', '.') }}</td>
                                    <td class="py-2 px-3 text-right">Rp {{ number_format($totals['income_this_academic_year'] ?? 0, 0, ',', '.') }}</td>
                                    <td class="py-2 px-3 text-right text-red-600">Rp {{ number_format($totals['arrears_previous_year'] ?? 0, 0, ',', '.') }}</td>
                                    <td class="py-2 px-3 text-right text-red-600">Rp {{ number_format($totals['arrears_this_academic_year'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Pemasukan Harian --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                 <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Pemasukan Harian (7 Hari Terakhir)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white text-sm">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-3 text-left font-semibold">Nama Sekolah</th>
                                    @foreach ($sevenDays as $date)
                                        <th class="py-2 px-3 text-right font-semibold">{{ \Carbon\Carbon::parse($date)->format('d/m') }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                               @foreach ($schools as $school)
                                   <tr class="hover:bg-gray-50">
                                       <td class="py-2 px-3 font-medium">{{ $school->name }}</td>
                                       @php $schoolDailyIncome = $dailyIncomeData->get($school->id); @endphp
                                       @foreach ($sevenDays as $date)
                                           <td class="py-2 px-3 text-right">
                                               @php $incomeOnDate = $schoolDailyIncome ? $schoolDailyIncome->firstWhere('date', $date) : null; @endphp
                                               Rp {{ number_format($incomeOnDate->total ?? 0, 0, ',', '.') }}
                                           </td>
                                       @endforeach
                                   </tr>
                               @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Rekap Statistik Jumlah Siswa Per Sekolah (T.A. Aktif) --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        Rekap Statistik Jumlah Siswa Per Sekolah (T.A. Aktif)
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($schools as $school)
                            @php $stats = $studentStatsBySchool->get($school->id); @endphp
                            <div class="border rounded-lg shadow p-4 bg-gray-50">
                                <h4 class="text-md font-bold text-indigo-700 mb-3">
                                    {{ $school->name }}
                                </h4>
                                <p class="text-sm text-gray-600 mb-2">
                                    Total Aktif: <span class="font-bold text-indigo-600">{{ number_format($stats['total_active'] ?? 0) }}</span>
                                </p>

                                {{-- Per Jurusan --}}
                                @if($stats && isset($stats['major_totals']))
                                    <div class="mb-3">
                                        <h5 class="text-xs font-semibold text-gray-500 uppercase mb-1">Jurusan</h5>
                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach($stats['major_totals'] as $major => $total)
                                                <div class="bg-white border rounded p-2 text-center">
                                                    <p class="text-xs text-gray-600">{{ $major }}</p>
                                                    <p class="text-sm font-bold text-blue-600">{{ $total }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Per Tingkat --}}
                                @if($stats && isset($stats['grade_details']))
                                    <div>
                                        <h5 class="text-xs font-semibold text-gray-500 uppercase mb-1">Tingkat</h5>
                                        <div class="flex space-x-2">
                                            @foreach($stats['grade_details'] as $grade => $detail)
                                                <div class="flex-1 bg-white border rounded p-2 text-center">
                                                    <p class="text-xs text-gray-600">Kelas {{ $grade }}</p>
                                                    <p class="text-sm font-bold text-green-600">{{ $detail['total'] ?? 0 }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Tidak ada data sekolah.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- --- STATISTIK SISWA BARU DENGAN TOGGLE --- --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Jumlah Siswa per Sekolah (T.A. Aktif)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white text-sm">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left font-semibold w-12"></th>
                                    <th class="py-2 px-4 text-left font-semibold">Nama Sekolah</th>
                                    <th class="py-2 px-4 text-right font-semibold">Total Siswa Aktif</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($schools as $school)
                                    @php $stats = $studentStatsBySchool->get($school->id); @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4">
                                            @if($stats)
                                            <button class="toggle-details bg-gray-200 hover:bg-gray-300 rounded-full w-6 h-6 flex items-center justify-center" data-target="details-{{ $school->id }}">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                            </button>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 font-medium">{{ $school->name }}</td>
                                        <td class="py-3 px-4 text-right font-bold text-indigo-600">{{ number_format($stats['total_active'] ?? 0) }}</td>
                                    </tr>
                                    @if($stats)
                                    <tr id="details-{{ $school->id }}" class="hidden bg-gray-50">
                                        <td colspan="3" class="p-4">
                                            <div class="space-y-6">
                                                {{-- Statistik Per Jurusan --}}
                                                <div>
                                                    <h4 class="text-md font-semibold mb-2 text-gray-700">Rincian per Jurusan</h4>
                                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                        @foreach($stats['major_details'] as $majorName => $details)
                                                            <div class="border rounded-lg p-3">
                                                                <h5 class="font-bold text-gray-800 mb-2">Jurusan: {{ $majorName }}</h5>
                                                                <table class="w-full text-xs">
                                                                    <thead><tr class="bg-gray-100"><th class="p-1 text-left">Kelas</th><th class="p-1 text-center">L</th><th class="p-1 text-center">P</th><th class="p-1 text-center">Total</th></tr></thead>
                                                                    <tbody>
                                                                        @foreach($details['classes'] as $className => $counts)
                                                                            <tr><td class="p-1">{{ $className }}</td><td class="p-1 text-center">{{ $counts['L'] }}</td><td class="p-1 text-center">{{ $counts['P'] }}</td><td class="p-1 text-center font-medium">{{ $counts['total'] }}</td></tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                    <tfoot><tr class="font-bold bg-gray-100"><td class="p-1">Jumlah</td><td class="p-1 text-center">{{ $details['total_L'] }}</td><td class="p-1 text-center">{{ $details['total_P'] }}</td><td class="p-1 text-center">{{ $details['total_all'] }}</td></tr></tfoot>
                                                                </table>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                {{-- Statistik Per Tingkat --}}
                                                <div>
                                                    <h4 class="text-md font-semibold mb-2 text-gray-700">Rincian per Tingkat</h4>
                                                    <div class="border rounded-lg p-3 overflow-x-auto">
                                                        <table class="w-full text-xs">
                                                            <thead><tr class="bg-gray-100"><th class="p-1 text-left">Tingkat</th>@foreach($stats['all_majors'] as $major)<th class="p-1 text-center">{{ $major }}</th>@endforeach<th class="p-1 text-center">Jumlah</th></tr></thead>
                                                            <tbody>
                                                                @foreach($stats['grade_details'] as $grade => $details)
                                                                    <tr><td class="p-1 font-medium">{{ $grade }}</td>@foreach($details['majors'] as $count)<td class="p-1 text-center">{{ $count }}</td>@endforeach<td class="p-1 text-center font-bold">{{ $details['total'] }}</td></tr>
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot><tr class="font-bold bg-gray-100"><td class="p-1">Jumlah</td>@foreach($stats['major_totals'] as $total)<td class="p-1 text-center">{{ $total }}</td>@endforeach<td class="p-1 text-center">{{ $stats['grand_total'] }}</td></tr></tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">Tidak ada data sekolah.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleButtons = document.querySelectorAll('.toggle-details');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const targetId = this.dataset.target;
                    const targetRow = document.getElementById(targetId);
                    const isHidden = targetRow.classList.contains('hidden');

                    if (isHidden) {
                        targetRow.classList.remove('hidden');
                        this.innerHTML = `<svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>`; // Minus icon
                    } else {
                        targetRow.classList.add('hidden');
                        this.innerHTML = `<svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>`; // Plus icon
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>

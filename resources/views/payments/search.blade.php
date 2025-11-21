{{-- Path: resources/views/payments/search.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transaksi Pembayaran
        </h2>
    </x-slot>

    <div class="space-y-8">
        
            {{-- Pemasukan Harian --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Pemasukan Harian Anda (7 Hari Terakhir)</h3>
                    <div class="grid grid-cols-7 gap-2 text-center">
                        @foreach($dailyIncome as $date => $income)
                            @php
                                $isToday = $date == now()->format('Y-m-d');
                                $carbonDate = \Carbon\Carbon::parse($date);
                            @endphp
                            <div class="p-3 rounded-lg {{ $isToday ? 'bg-blue-100 ring-2 ring-blue-300' : 'bg-gray-50' }}">
                                <div class="text-sm font-semibold text-gray-700">
                                    {{ $carbonDate->isoFormat('dd, D MMM') }}
                                </div>
                                <div class="mt-2 text-lg font-bold text-gray-800">
                                    Rp {{ number_format($income, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Alert Mode Hanya Lihat --}}
            @if(!$is_accessible)
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4" role="alert">
                    <p class="font-bold">Mode Hanya Lihat</p>
                    <p>Anda sedang melihat data untuk tahun ajaran yang tidak aktif. Semua aksi pembayaran dan perubahan data dinonaktifkan.</p>
                </div>
            @endif

            {{-- Modal Preview Kwitansi --}}
                @php $successData = session('payment_success'); @endphp
                <div x-data="{
                        open: {{ $successData ? 'true' : 'false' }},
                        receiptUrl: '{{ $successData ? route('payments.receipt.preview', ['receiptNumber' => $successData['receipt_number']]) : '' }}',
                        receiptNumber: '{{ $successData['receipt_number'] ?? '' }}',
                        studentName: '{{ $successData['student_name'] ?? '' }}',
                        className: '{{ $successData['class_name'] ?? '' }}',
                        init() { if (this.open) this.$nextTick(() => this.$refs.printBtn?.focus()); },
                        close() { this.open = false; },
                        printFrame() {
                            const iframe = this.$refs.receiptFrame;
                            if (!iframe) return;
                            const doPrint = () => {
                                try { iframe.contentWindow.focus(); iframe.contentWindow.print(); }
                                catch (e) { console.error(e); }
                            };
                            if (iframe.contentDocument?.readyState === 'complete') doPrint();
                            else iframe.addEventListener('load', doPrint, { once: true });
                        }
                    }"
                    x-init="init()">

                    <template x-if="open">
                        <div class="fixed inset-0 z-[100] flex items-center justify-center" role="dialog" aria-modal="true">
                            <!-- Overlay -->
                            <div class="fixed inset-0 bg-black/40 backdrop-blur-[1px]" @click="close()" x-show="open" x-transition.opacity></div>

                            <!-- Panel -->
                            <div class="relative w-full max-w-5xl bg-white rounded-xl shadow-2xl ring-1 ring-black/5 mx-3 overflow-hidden flex flex-col"
                                x-show="open" x-transition @keydown.escape.window="close()" style="max-height: 90vh;">
                                <!-- Header -->
                                <div class="px-5 py-3 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                                    <div class="min-w-0">
                                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 truncate">
                                            Preview Kwitansi — <span class="font-mono" x-text="receiptNumber"></span>
                                        </h3>
                                        <p class="text-xs text-gray-600">
                                            <span class="font-semibold" x-text="studentName"></span>
                                            (<span x-text="className || 'Tanpa Kelas'"></span>)
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-3 rounded-lg" @click="printFrame()" x-ref="printBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 14H5a2 2 0 01-2-2V9a2 2 0 012-2h14a2 2 0 012 2v3a2 2 0 01-2 2h-1m-3 0H9v6h6v-6z"/>
                                            </svg>
                                            Cetak Sekarang
                                        </button>
                                        <button type="button" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-3 rounded-lg" @click="close()">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                                <!-- Body -->
                                <div class="flex-1 min-h-0">
                                    <iframe x-ref="receiptFrame" :src="receiptUrl" class="h-[80vh] w-full max-w-2xl mx-auto bg-white" title="Preview Kwitansi"
                                        referrerpolicy="no-referrer" sandbox="allow-scripts allow-same-origin allow-modals allow-forms allow-popups"></iframe>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

            {{-- Cari Siswa --}}
            <div class="bg-white shadow-sm sm:rounded-lg mb-8 overflow-visible">
                <div class="p-6 text-gray-900 relative">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Cari Siswa</h3>
                    <div x-data="liveSearch()" class="relative">
                        <input type="text" x-model="keyword" @input.debounce.400ms="search"
                            placeholder="Cari berdasarkan NIS atau Nama Siswa..."
                            class="form-input rounded-md shadow-sm w-full @if(!$is_accessible) bg-gray-100 @endif"
                            @if(!$is_accessible) disabled @endif>
                        <template x-if="results.length > 0">
                            <ul class="absolute left-0 right-0 mt-1 z-50 bg-white border border-gray-200 rounded-md shadow-lg max-h-64 overflow-y-auto">
                                <template x-for="student in results" :key="student.id">
                                    <li>
                                        <a :href="student.url" class="block px-4 py-2 hover:bg-gray-100">
                                            <div class="font-semibold" x-html="highlight(student.full_name)"></div>
                                            <div class="text-sm text-gray-500">
                                                NIS: <span x-html="highlight(student.nis)"></span> · 
                                                <span x-html="highlight(student.class_name)"></span>
                                            </div>
                                        </a>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Pemasukan Hari Ini --}}
<div class="bg-white shadow-sm sm:rounded-lg mb-8 overflow-hidden" x-data="{ open: false }">
  <div class="p-6 text-gray-900">
    <button @click="open = !open" class="flex items-center justify-between w-full text-left">
      <h3 class="text-lg font-semibold leading-6 text-gray-900">
        Ringkasan Pemasukan Hari Ini per Jenis Biaya
      </h3>
      <svg xmlns="http://www.w3.org/2000/svg"
           class="h-5 w-5 text-gray-500 transform transition-transform duration-200"
           :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
           stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
      </svg>
    </button>

    <div x-show="open" x-collapse x-transition class="mt-4">
      <div class="overflow-x-auto border rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left  text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Biaya</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Tunai</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Transfer</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-100">Jml. Transaksi</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-yellow-100">Pemb. Historis</th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider bg-blue-100">Jumlah Total</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @forelse($todaysSummaryByFeeType as $row)
              @php
                $totalLangsung = (int)($row->total_tunai) + (int)($row->total_transfer);
                $jumlahTotal   = $totalLangsung + (int)($row->total_historis);
              @endphp
              <tr>
                <td class="px-4 py-3 font-medium text-gray-900">{{ $row->fee_type_name }}</td>
                <td class="px-4 py-3 text-sm text-gray-500 text-right">Rp {{ number_format($row->total_tunai, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-500 text-right">Rp {{ number_format($row->total_transfer, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-800 text-right font-semibold bg-gray-50">Rp {{ number_format($totalLangsung, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-800 text-right font-semibold bg-yellow-50">Rp {{ number_format($row->total_historis, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-sm text-gray-900 text-right font-bold bg-blue-50">Rp {{ number_format($jumlahTotal, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada pemasukan hari ini.</td>
              </tr>
            @endforelse
          </tbody>

          @if(!empty($todaysSummaryByFeeType) && $todaysSummaryByFeeType->isNotEmpty())
            @php
              $totalLangsungGrand = $grandTotals['tunai'] + $grandTotals['transfer'];
              $jumlahTotalGrand   = $totalLangsungGrand + $grandTotals['historis'];
            @endphp
            <tfoot class="bg-gray-100">
              <tr class="font-bold">
                <td class="px-4 py-3 text-right text-sm text-gray-700">TOTAL</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">Rp {{ number_format($grandTotals['tunai'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">Rp {{ number_format($grandTotals['transfer'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-800 bg-gray-200">Rp {{ number_format($totalLangsungGrand, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-800 bg-yellow-200">Rp {{ number_format($grandTotals['historis'], 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-900 bg-blue-200">Rp {{ number_format($jumlahTotalGrand, 0, ',', '.') }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
      </div>
      <div class="mt-3 text-xs text-gray-500">
        * Pembayaran Historis adalah data pembayaran manual dari sebelum sistem ini digunakan.
      </div>
    </div>
  </div>
</div>

            {{-- Notifikasi Sukses Pembayaran --}}
            @if(session('payment_success'))
                @php $successData = session('payment_success'); @endphp
                <div id="payment-success-alert" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p class="font-bold">Pembayaran Berhasil!</p>
                    <p>
                        Pembayaran untuk <strong>{{ $successData['student_name'] }}</strong> ({{ $successData['class_name'] }}) telah disimpan.
                        <a href="{{ route('payments.receipt', ['receiptNumber' => $successData['receipt_number']]) }}" id="print-receipt-link" class="font-bold underline hover:text-green-800">Cetak Kwitansi</a>
                    </p>
                </div>
            @endif

            {{-- Tabel Pembayaran Hari Ini --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('payments.search') }}" id="filter-form">
                        <div class="flex flex-wrap justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold leading-6 text-gray-900">
                                Pembayaran Hari Ini ({{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }})
                            </h3>
                            <div class="flex items-center gap-4 mt-2 sm:mt-0">
                                <a href="{{ route('payments.history') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Lihat Riwayat Pembayaran</a>
                                @php $me = Auth::user(); $isBendahara = $me && (method_exists($me,'hasRole') ? $me->hasRole('bendahara_sekolah') : ($me->role === 'bendahara_sekolah')); @endphp
                                @if($isBendahara)
                                    <div class="w-full sm:w-auto">
                                        <label for="petugas_filter" class="sr-only">Filter Petugas</label>
                                        <select name="petugas_filter" id="petugas_filter" onchange="document.getElementById('filter-form').submit()" class="block w-full rounded-md border-gray-300 shadow-sm">
                                            <option value="semua">Semua Petugas</option>
                                            @foreach($listPetugas as $petugas)
                                                <option value="{{ $petugas->id }}" @if(isset($petugasFilterId) && $petugasFilterId == $petugas->id) selected @endif>
                                                    {{ $petugas->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                @if(!$todaysPaymentsGrouped->isEmpty())
                                    <a href="{{ route('payments.daily-report.pdf', request()->query()) }}" class="flex-shrink-0 bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg text-sm">Cetak Laporan</a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">No. Kwitansi</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Uraian</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
                                    <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($todaysPaymentsGrouped as $receiptNumber => $payments)
                                    @php $firstPayment = $payments->first(); @endphp
                                    @foreach($payments as $index => $payment)
                                        <tr>
                                            @if($index === 0)
                                                <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $payments->count() }}">{{ \Carbon\Carbon::parse($firstPayment->created_at)->format('H:i') }}</td>
                                                <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $payments->count() }}">{{ $receiptNumber }}</td>
                                                <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $payments->count() }}">
                                                    {{ $firstPayment->student->full_name }}
                                                    <p class="text-xs text-gray-500">{{ $firstPayment->student->nis }} | {{ $firstPayment->student->enrollments->first()?->studentClass?->name ?? 'Tanpa Kelas' }}</p>
                                                </td>
                                            @endif
                                            <td class="px-3 py-2 whitespace-nowrap">
    {{ $payment->bill->feeType->name }}

    @if($payment->bill->feeType->type == 'bulanan' && $payment->bill->period_month && $payment->bill->period_year)
        <span class="text-xs text-gray-500">
            ({{ \Carbon\Carbon::create($payment->bill->period_year, $payment->bill->period_month, 1)->isoFormat('MMMM YYYY') }})
        </span>
    @endif

    @if(isset($activeAcademicYearId) && $payment->bill->academic_year_id != $activeAcademicYearId)
        <span class="ml-1 text-xs font-semibold text-red-600">(Tunggakan)</span>
    @endif
</td>
                                            <td class="px-3 py-2 whitespace-nowrap text-right">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                                            @if($index === 0)
                                                <td class="px-3 py-2 whitespace-nowrap align-top" rowspan="{{ $payments->count() }}">{{ $firstPayment->user->name }}</td>
                                                <td class="px-3 py-2 whitespace-nowrap text-center align-top" rowspan="{{ $payments->count() }}">
                                                    <a href="{{ route('payments.receipt', $receiptNumber) }}" class="text-indigo-600 hover:text-indigo-900">Cetak Ulang</a>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3 py-2 text-center">Belum ada pembayaran hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 font-bold">
                                    <td colspan="4" class="px-3 py-2 text-right">
                                        Total Pemasukan Hari Ini 
                                        @php
                                            $petugasText = '';
                                            $user = Auth::user();
                                            if ($user && method_exists($user, 'hasRole') && $user->hasRole('bendahara_sekolah')) {
                                                $petugasName = 'Semua Petugas';
                                                if (isset($petugasFilterId) && $petugasFilterId && $petugasFilterId != 'semua') {
                                                    $petugasObject = $listPetugas->firstWhere('id', $petugasFilterId);
                                                    $petugasName = $petugasObject ? $petugasObject->name : 'Petugas Tidak Ditemukan';
                                                }
                                                $petugasText = "($petugasName)";
                                            }
                                        @endphp
                                        {{ $petugasText }}
                                    </td>
                                    <td class="px-3 py-2 text-right">Rp {{ number_format($totalTodaysPayments, 0, ',', '.') }}</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const printLink = document.getElementById('print-receipt-link');
            const successAlert = document.getElementById('payment-success-alert');
            if (printLink && successAlert) {
                printLink.addEventListener('click', function() {
                    setTimeout(function() {
                        successAlert.style.transition = 'opacity 0.5s ease';
                        successAlert.style.opacity = '0';
                        setTimeout(() => successAlert.style.display = 'none', 500);
                    }, 1000);
                });
            }
        });

        function liveSearch() {
            return {
                keyword: '',
                results: [],
                search() {
                    if (this.keyword.length < 2) {
                        this.results = [];
                        return;
                    }
                    fetch(`{{ route('payments.search') }}?query=${encodeURIComponent(this.keyword)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.results = data.map(s => ({
                            id: s.id,
                            full_name: s.full_name,
                            nis: s.nis,
                            class_name: s.class_name,
                            url: s.url
                        }));
                    });
                },
                highlight(text) {
                    if (!this.keyword) return text;
                    const pattern = new RegExp(`(${this.keyword})`, "gi");
                    return text.replace(pattern, `<mark class="bg-yellow-200">$1</mark>`);
                }
            }
        }
    </script>
    @endpush
</x-app-layout>

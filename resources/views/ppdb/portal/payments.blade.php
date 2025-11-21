<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pembayaran</h2>
    </x-slot>

    @php
        $rupiah = fn($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
        $fmtDate = function ($d) {
            if (!$d) return '-';
            try { return \Carbon\Carbon::parse($d)->isoFormat('D MMM YYYY'); } catch (\Throwable $e) { return $d; }
        };
        $isSPP = function ($bill) {
            $type = strtolower((string)($bill->feeType->type ?? ''));
            $name = strtolower((string)($bill->feeType->name ?? ''));
            return str_contains($type, 'bulan') || str_contains($name, 'spp');
        };
        $labelSPP = function ($bill) {
            $m = (int)($bill->period_month ?? 0);
            $y = (int)($bill->period_year  ?? now()->year);
            if ($m >= 1 && $m <= 12) {
                try { return 'SPP ' . \Carbon\Carbon::create($y, $m, 1)->isoFormat('MMMM'); } catch (\Throwable $e) {}
            }
            return $bill->feeType->name ?? $bill->name ?? '—';
        };
    @endphp

 <div class="space-y-8">

            {{-- Kartu identitas ringkas --}}
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="p-5 grid sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <div class="text-gray-500">Nama Siswa</div>
                        <div class="font-medium">{{ $student->full_name }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Nomor Pendaftaran</div>
                        <div class="font-medium font-mono">
                            {{ $student->ppdbRegistration?->registration_number ?? '—' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-gray-500">Kelas / Status</div>
                        <div class="font-medium">
                            {{ $student->enrollments()->latest()->first()->status ?? 'calon_siswa' }}
                        </div>
                    </div>
                </div>
            </div>
            {{-- Flash messages --}}
            @if (session('success'))
                <div class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('status'))
                <div class="rounded-md bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif
            {{-- Pembatalan Pendaftaran --}}
            @if(empty($enrollment?->end_date))
                <div class="bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold">Pembatalan Pendaftaran</h3>
                            <p class="text-sm text-gray-600">
                                Anda dapat membatalkan pendaftaran. Tindakan ini akan menonaktifkan pendaftaran Anda.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('ppdb.portal.cancel') }}"
                            onsubmit="return confirm('Yakin batalkan pendaftaran? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white text-sm font-medium">
                                Batalkan Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="rounded-md bg-yellow-50 border border-yellow-200 text-yellow-800 p-4">
                    <strong>Info:</strong>
                    Pendaftaran telah dibatalkan pada
                    {{ \Carbon\Carbon::parse($enrollment->end_date)->isoFormat('D MMM Y') }}.
                    Setelah melakukan logout akun anda akan dihapus.
                </div>
            @endif

            {{-- TABEL ATAS: DAFTAR TAGIHAN --}}
            <div class="bg-white shadow-sm rounded-lg border border-gray-200">
                <div class="px-5 pt-5">
                    <h3 class="text-lg font-semibold text-gray-800">Biaya Awal Masuk</h3>
                </div>
                {{-- Pemberitahuan pembayaran langsung --}}
                    <div class="mb-4 rounded-md bg-blue-50 p-4 text-blue-700 text-sm">
                        Silahkan lakukan pembayaran secara langsung melalui
                        <span class="font-semibold">Tenaga Administrasi Sekolah bagian Keuangan</span>
                        atau <span class="font-semibold">Bendahara Sekolah</span>.<br>
                        Setelah melakukan pembayaran, anda akan secara otomatis mendapatkan<span class="font-semibold"> nomor pendaftaran</span>.
                    </div>
                <div class="p-5 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-600 border-b">
                                <th class="py-2 pr-4">Jenis Biaya</th>
                                <th class="py-2 px-4">Tanggal Penetapan</th>
                                <th class="py-2 px-4">Besaran Biaya</th>
                                <th class="py-2 px-4">Sisa</th>
                                <th class="py-2 pl-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($bills as $bill)
                                @php
                                    // Hitung sisa secara defensif
                                    $amount = (float)($bill->amount ?? $bill->nominal ?? 0);
                                    // Kalau controller sudah set, pakai; kalau belum, anggap belum bayar (= amount)
                                    $sisa   = isset($bill->outstanding) ? (float)$bill->outstanding
                                                                        : max(0, $amount - (float)($bill->paid_total ?? 0));
                                @endphp
                                <tr>
                                    <td class="py-3 pr-4">
                                        <div class="font-medium">
                                            {{ $bill->feeType->name ?? $bill->name ?? '—' }}
                                        </div>
                                        @if(!empty($bill->description))
                                            <div class="text-xs text-gray-500">{{ $bill->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        {{ $fmtDate($bill->due_date ?? null) }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        {{ $rupiah($bill->display_amount ?? 0) }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if($sisa > 0)
                                            <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 px-2.5 py-0.5">
                                                {{ $rupiah($sisa) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 px-2.5 py-0.5">
                                                {{ $rupiah(0) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 pl-4">
                                        @if($sisa <= 0)
                                            <span class="inline-flex items-center text-emerald-600 font-medium">
                                                <svg class="w-5 h-5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Lunas
                                            </span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">
                                        Belum ada tagihan yang ditetapkan.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>

                    </table>
                </div>
            </div>

            {{-- TABEL BAWAH: RIWAYAT PEMBAYARAN (kelompok per kwitansi + total) --}}
<div class="bg-white shadow-sm rounded-lg border border-gray-200">
  <div class="px-5 pt-5">
    <h3 class="text-lg font-semibold text-gray-800">Riwayat Pembayaran</h3>
  </div>
  <div class="p-5 overflow-x-auto">
    @php
      // Kelompokkan pembayaran milik siswa ini per nomor kwitansi
      $groups = $payments->groupBy('receipt_number');
    @endphp
    <table class="min-w-full text-sm">
      <thead>
        <tr class="text-left text-gray-600 border-b">
          <th class="py-2 pr-4">Tanggal</th>
          <th class="py-2 px-4">No. Kwitansi</th>
          <th class="py-2 px-4">Uraian</th>
          <th class="py-2 px-4 text-right">Jumlah</th>
          <th class="py-2 pl-4 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @forelse($groups as $receiptNumber => $rows)
          @php
            $first = $rows->first();
            $rowspan = $rows->count();
          @endphp

          {{-- baris-baris item per kwitansi --}}
          @foreach($rows as $i => $p)
            <tr>
              @if($i === 0)
                <td class="py-3 pr-4 whitespace-nowrap align-top" rowspan="{{ $rowspan }}">
                  {{ $fmtDate($first->payment_date ?? $first->created_at) }}
                </td>
                <td class="py-3 px-4 font-mono align-top" rowspan="{{ $rowspan }}">
                  {{ $receiptNumber }}
                </td>
              @endif

              <td class="py-3 px-4">
                {{-- Nama biaya + label bulan bila SPP/bulanan --}}
                {{ $p->bill->feeType->name ?? $p->bill->name ?? '—' }}
                @php
                  $t = strtolower((string)($p->bill->feeType->type ?? ''));
                  $n = strtolower((string)($p->bill->feeType->name ?? ''));
                  $isMonthly = str_contains($t,'bulan') || str_contains($n,'spp');
                @endphp
                @if($isMonthly && $p->bill->period_month && $p->bill->period_year)
                  <span class="text-xs text-gray-500">
                    ({{ \Carbon\Carbon::create($p->bill->period_year, $p->bill->period_month, 1)->isoFormat('MMM YYYY') }})
                  </span>
                @endif
              </td>

              <td class="py-3 px-4 whitespace-nowrap text-right">
                {{ $rupiah($p->amount_paid ?? 0) }}
              </td>

              @if($i === 0)
                <td class="py-3 pl-4 text-center align-top" rowspan="{{ $rowspan }}">
                  <a href="{{ route('payments.receipt', $receiptNumber) }}"
                     class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
                    <svg class="w-5 h-5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v8m4-4H8m12 0a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>
                    Lihat Kwitansi
                  </a>
                </td>
              @endif
            </tr>
          @endforeach

          {{-- total per kwitansi --}}
          <tr class="bg-gray-50 font-semibold">
            <td colspan="2" class="py-2 px-4 text-right">Total</td>
            <td class="py-2 px-4 text-right">
              {{ $rupiah($rows->sum('amount_paid')) }}
            </td>
            <td></td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="py-6 text-center text-gray-500">
              Belum ada pembayaran yang tercatat.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
    </div>
</x-app-layout>

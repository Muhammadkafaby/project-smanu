<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Verifikasi Kelayakan: {{ $student->full_name }}
        </h2>
        <p class="text-sm text-gray-600">Ujian: {{ $exam->name }}</p>
    </x-slot>

    {{-- Inisialisasi Alpine --}}
    <div class="space-y-6"
         x-data="{
            agreementModalOpen: false,
            fromDispensation: false,
            openAgreement(disp=false){ this.fromDispensation = !!disp; this.agreementModalOpen = true; }
         }">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 text-red-800 rounded-lg shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- KOLOM KIRI: FORM & AKSI --}}
            <div class="lg:col-span-2 bg-white p-6 shadow-sm rounded-lg">
                {{-- Form Utama: Non-Keuangan --}}
                <form method="POST" action="{{ route('exam-committee.check.store', ['exam' => $exam, 'student' => $student]) }}">
                    @csrf

                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Syarat Non-Keuangan (Verifikasi Panitia)</h3>

                    @php
                        $nonFinanceReqs = $requirements->where('type', '!=', 'finance');
                    @endphp

                    @forelse($nonFinanceReqs as $req)
                        @php
                            $checked = (bool) old('requirements.'.$req->id, $existingChecks->get($req->id));
                            $notesVal = old('notes.'.$req->id, $existingChecks->firstWhere('requirement_id', $req->id)->notes ?? '');
                        @endphp
                        <div class="p-4 border rounded-md mb-3 bg-gray-50">
                            <label class="font-medium text-gray-800">{{ $req->description }}</label>

                            <div class="mt-2 flex items-center gap-6">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="requirements[{{ $req->id }}]" value="1"
                                           @checked($checked)
                                           class="h-5 w-5 text-green-600 border-gray-300 focus:ring-green-500">
                                    <span class="ml-2 text-green-700 font-semibold">Terpenuhi</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="requirements[{{ $req->id }}]" value="0"
                                           @checked(!$checked)
                                           class="h-5 w-5 text-red-600 border-gray-300 focus:ring-red-500">
                                    <span class="ml-2 text-red-700 font-semibold">Tidak Terpenuhi</span>
                                </label>
                            </div>

                            <div class="mt-2">
                                <label class="text-xs text-gray-600">Catatan (Opsional)</label>
                                <input type="text"
                                       name="notes[{{ $req->id }}]"
                                       value="{{ $notesVal }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Misal: Kehadiran 85%">
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">Tidak ada syarat non-keuangan untuk ujian ini.</p>
                    @endforelse

                    <div class="mt-8 pt-6 border-t flex justify-between items-center">
                        <a href="{{ route('exam-committee.students', $exam) }}" class="text-sm text-gray-600 hover:underline">
                            &larr; Kembali ke Daftar Siswa
                        </a>
                        <button type="submit"
                                class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg shadow hover:bg-indigo-700">
                            Simpan Verifikasi
                        </button>
                    </div>
                </form>

                {{-- Bagian Aksi Syarat Keuangan --}}
                <div class="mt-8">
                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Syarat Keuangan</h3>
                    @php
                        $eligibilityService = app(\App\Services\ExamEligibilityService::class);
                        $financeResult = $eligibilityService->evaluate($student, $exam);
                        $isFinanceOk = $financeResult['details']['finance_ok'] ?? true;

                        $override = \App\Models\ExamEligibilityOverride::where('student_id', $student->id)
                            ->where('exam_type_id', $exam->id)
                            ->first();
                    @endphp

                    @if($isFinanceOk || ($override && $override->type === 'perjanjian_dibuat'))
                        <div class="p-4 bg-green-50 border border-green-200 rounded-md">
                            <p class="font-bold text-green-800">Syarat Keuangan Terpenuhi</p>
                            @if($override && $override->type === 'perjanjian_dibuat')
                                <p class="text-sm mt-1 text-green-700">
                                    <strong>Status:</strong>
                                    @if($override->from_dispensation ?? false)
                                        Perjanjian (Dispensasi Kepsek)
                                    @else
                                        Perjanjian (Langsung Panitia)
                                    @endif
                                    @if(!empty($override->agreement_date))
                                        — Tgl: {{ \Illuminate\Support\Carbon::parse($override->agreement_date)->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            @endif
                        </div>

                    @elseif($override && $override->type === 'dispensasi_disetujui')
                        {{-- Sudah ada dispensasi → harus buat perjanjian --}}
                        <div class="mt-4 p-4 border-l-4 border-blue-400 bg-blue-50 rounded">
                            <p class="font-semibold text-blue-800">Tindak Lanjut Dispensasi</p>
                            <p class="text-sm text-blue-700 mb-3">
                                Siswa ini telah disetujui oleh Kepala Sekolah. Silakan buat surat perjanjian sebagai syarat final.
                            </p>
                            <button type="button"
                                    @click="openAgreement(true)"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700">
                                Buat Surat Perjanjian (Dispensasi)
                            </button>
                        </div>

                    @else
                        {{-- Belum lolos keuangan --}}
                        <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                            <p class="font-bold text-yellow-800 mb-2">
                                @if($override && $override->type === 'rujukan')
                                    Telah Dirujuk ke Kepala Sekolah
                                @else
                                    Syarat Keuangan Belum Terpenuhi
                                @endif
                            </p>

                            @if(!$override)
                                <p class="text-sm mb-4 text-yellow-700">Pilih tindakan untuk siswa ini:</p>
                                <div class="flex items-start gap-4">
                                    <button type="button"
                                            @click="openAgreement(false)"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700">
                                        Buat Surat Perjanjian
                                    </button>

                                    <form method="POST"
                                          action="{{ route('exam-committee.refer.store', ['exam' => $exam, 'student' => $student]) }}"
                                          onsubmit="return confirm('Anda yakin ingin merujuk siswa ini ke Kepala Sekolah?')">
                                        @csrf
                                        <button type="submit"
                                                class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-md border border-indigo-200 hover:bg-indigo-100">
                                            Rujuk ke Kepala Sekolah
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- KOLOM KANAN: RIWAYAT KEUANGAN --}}
            <div class="space-y-4">
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <h3 class="text-lg font-semibold mb-4 border-b pb-2">Referensi: Riwayat Keuangan Siswa</h3>
                    <div class="space-y-3 max-h-[70vh] overflow-y-auto pr-2">
                        @forelse($financialHistory as $bill)
                            <div class="text-sm">
                                <div class="flex justify-between">
                                    <span class="font-medium">{{ $bill->feeType->name }}</span>
                                    <span class="font-semibold">Rp {{ number_format($bill->amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>Jatuh Tempo: {{ \Carbon\Carbon::parse($bill->due_date)->isoFormat('D MMM YYYY') }}</span>
                                    @if($bill->status === 'lunas')
                                        <span class="font-bold text-green-600">LUNAS</span>
                                    @else
                                        <span class="font-bold text-red-600">
                                            Sisa: Rp {{ number_format($bill->remaining_amount, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500">Tidak ada riwayat keuangan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL: Buat Surat Perjanjian (biasa / dispensasi) --}}
        <div x-show="agreementModalOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
             @click.self="agreementModalOpen=false">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-lg mx-4">
                <h3 class="text-lg font-bold mb-4">
                    <span x-show="fromDispensation">Buat Surat Perjanjian (Dispensasi)</span>
                    <span x-show="!fromDispensation">Buat Surat Perjanjian</span>
                </h3>

                <form method="POST" action="{{ route('exam-committee.agreement.store', ['exam' => $exam, 'student' => $student]) }}">
                    @csrf
                    {{-- kunci: kirim flag apakah dari dispensasi --}}
                    <input type="hidden" name="from_dispensation" :value="fromDispensation ? 1 : 0">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm">Tanggal Perjanjian</label>
                            <input type="date" name="agreement_date"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="block text-sm">Nama Orang Tua/Wali</label>
                            <input type="text" name="parent_name"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm">No. HP Orang Tua/Wali</label>
                            <input type="text" name="parent_phone"
                                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm">Isi Perjanjian (Kesanggupan Pembayaran)</label>
                            <textarea name="reason" rows="3"
                                      class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Contoh: Sanggup melunasi sisa tunggakan paling lambat tanggal..." required></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button"
                                @click="agreementModalOpen=false"
                                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                            Simpan Perjanjian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

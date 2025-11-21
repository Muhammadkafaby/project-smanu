<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dispensasi Kelayakan Ujian
        </h2>
    </x-slot>

    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-3 mb-4">
            Pilih Acara Ujian
        </h3>

        <p class="text-sm text-gray-600 mb-6">
            Pilih acara ujian untuk melihat daftar siswa yang memerlukan dispensasi khusus terkait syarat keuangan.
        </p>

        <div class="space-y-3">
            @forelse ($exams as $exam)
                {{-- Seluruh kartu adalah tautan --}}
                <a
                    href="{{ route('principal.eligibility.students', ['exam' => $exam->id, 'ctx' => 'principal']) }}"
                    class="block border rounded-lg p-4 hover:bg-gray-50 focus:bg-gray-50 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold text-indigo-700">
                                {{ $exam->name }}
                            </p>
                            <p class="text-xs text-gray-500">
                                T.A. {{ $exam->academicYear->name ?? '-' }} |
                                Pelaksanaan:
                                {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM') }}
                                –
                                {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMMM YYYY') }}
                            </p>
                        </div>

                        <span class="shrink-0 inline-flex items-center text-indigo-700 text-sm font-semibold">
                            Tinjau Siswa
                            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="text-center p-6 border-dashed border-2 rounded-lg">
                    <p class="text-gray-500">Tidak ada acara ujian yang aktif atau akan datang.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>

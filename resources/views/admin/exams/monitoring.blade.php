<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Monitoring Kelayakan Ujian
        </h2>
        <p class="text-sm text-gray-600">Acara Ujian: {{ $exam->name }}</p>
    </x-slot>

    <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Detail / Alasan</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Orang Tua</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Penanggung Jawab</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-sm">
                    @forelse($overrides as $override)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $override->student->full_name }}</div>
                                <div class="text-xs text-gray-500">
                                    {{ $override->student->currentEnrollment->studentClass->name ?? '' }}
                                </div>
                            </td>

                            {{-- STATUS dengan pembedaan perjanjian --}}
                           <td class="px-4 py-3">
                                @if($override->type === 'perjanjian_dibuat')
                                    @if($override->from_dispensation)
                                        <span class="font-semibold text-indigo-700">Perjanjian (Dispensasi Kepsek)</span>
                                    @else
                                        <span class="font-semibold text-blue-600">Perjanjian (Langsung Panitia)</span>
                                    @endif
                                @elseif($override->type === 'rujukan')
                                    <span class="font-semibold text-yellow-600">Dirujuk ke Kepsek</span>
                                @elseif($override->type === 'dispensasi_disetujui')
                                    <span class="font-semibold text-green-600">Dispensasi Disetujui</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-xs">
                                {{ $override->reason }}
                            </td>

                            {{-- ORANG TUA: nama, HP, dan tanggal perjanjian bila ada --}}
                            <td class="px-4 py-3">
                                <div class="font-medium">
                                    {{ $override->parent_name ?? '-' }}
                                </div>
                                <div class="text-xs text-gray-600">
                                    {{ $override->parent_phone ?? '-' }}
                                </div>
                                @if(!empty($override->agreement_date))
                                    <div class="text-xs text-gray-400">
                                        Tgl Perjanjian: {{ \Illuminate\Support\Carbon::parse($override->agreement_date)->translatedFormat('d M Y') }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                {{ $override->approver->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">
                                Belum ada siswa yang dirujuk atau membuat perjanjian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="{{ $backUrl ?? route('admin.exams.index') }}"
            class="text-sm text-gray-600 hover:underline">
                &larr; Kembali
            </a>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Jenis Biaya per Sekolah
        </h2>
    </x-slot>

    <div class="space-y-8">

        @foreach($schools as $school)
            <div class="bg-white p-6 shadow sm:rounded-lg mb-8">
                <h3 class="text-xl font-semibold mb-2">{{ $school->name }}</h3>
                <p class="text-sm text-gray-500 mb-4">
                    Kepala Sekolah: {{ $school->principal_name ?? '-' }}
                </p>

                {{-- BIAYA MASSAL --}}
                <h4 class="text-lg font-semibold mb-3">Biaya Massal</h4>
                @php
                    $massalFees = $school->feeTypes->where('target_grade_level', '!=', 'individual');
                @endphp
                <div class="overflow-x-auto">
                    <table class="w-full border text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left">Nama Biaya</th>
                                <th class="p-2 text-left">Tipe</th>
                                <th class="p-2 text-right">Nominal</th>
                                <th class="p-2 text-left">Target</th>
                                <th class="p-2 text-left">Tanggal Penetapan</th>
                                <th class="p-2 text-center">Jml. Tagihan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($massalFees as $fee)
                                <tr class="border-t">
                                    <td class="p-2">{{ $fee->name }}</td>
                                    <td class="p-2">{{ ucfirst($fee->type) }}</td>
                                    <td class="p-2 text-right">Rp {{ number_format($fee->amount,0,',','.') }}</td>
                                    <td class="p-2">{{ str_replace(',', ', ', $fee->target_grade_level) }}</td>
                                    <td class="p-2">
                                        @if($fee->type === 'bulanan')
                                            Setiap Bulan
                                        @else
                                            {{ $fee->bills->first() ? \Carbon\Carbon::parse($fee->bills->first()->due_date)->format('d-m-Y') : '-' }}
                                        @endif
                                    </td>
                                    <td class="p-2 text-center">{{ $fee->bills_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-gray-500">Tidak ada biaya massal</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- BIAYA INDIVIDUAL --}}
                <h4 class="text-lg font-semibold mt-6 mb-3">Biaya Individual</h4>
                @php
                    $groupedBills = $school->feeTypes
                        ->where('target_grade_level', 'individual')
                        ->flatMap->bills
                        ->groupBy('student_id');
                @endphp

                @forelse($groupedBills as $studentId => $bills)
                    @php 
                        $student = $bills->first()->student; 
                        $studentName = $student->full_name ?? 'Siswa Tidak Dikenal';
                    @endphp
                    <div x-data="{ open: false }" class="mb-4 border rounded">
                        <button @click="open = !open"
                            class="w-full flex justify-between items-center bg-gray-200 px-3 py-2 font-medium text-left">
                            <span>{{ $studentName }}</span>
                            <span x-text="open ? '-' : '+'"></span>
                        </button>
                        <div x-show="open" x-transition class="overflow-x-auto">
                            <table class="w-full border text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="p-2 text-left">Nama Biaya</th>
                                        <th class="p-2 text-left">Tipe</th>
                                        <th class="p-2 text-right">Nominal</th>
                                        <th class="p-2 text-left">Tanggal Penetapan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bills->unique('fee_type_id') as $bill)
                                        <tr class="border-t">
                                            <td class="p-2">{{ $bill->feeType->name }}</td>
                                            <td class="p-2">{{ ucfirst($bill->feeType->type) }}</td>
                                            <td class="p-2 text-right">Rp {{ number_format($bill->feeType->amount,0,',','.') }}</td>
                                            <td class="p-2">
                                                {{ $bill->due_date ? \Carbon\Carbon::parse($bill->due_date)->format('d-m-Y') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Tidak ada biaya individual</p>
                @endforelse

            </div>
        @endforeach

    </div>
</x-app-layout>
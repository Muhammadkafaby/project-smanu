<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Jenis Biaya
        </h2>
    </x-slot>

    <div class="space-y-8">

        {{-- BIAYA MASSAL --}}
        <div class="bg-white p-6 shadow sm:rounded-lg mb-8">
            <h3 class="text-lg font-semibold mb-4">Biaya Massal</h3>
            <div class="overflow-x-auto">
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left">Nama</th>
                            <th class="p-2 text-left">Tipe</th>
                            <th class="p-2 text-right">Nominal</th>
                            <th class="p-2 text-left">Target Kelas</th>
                            <th class="py-2 px-4 text-left">Tanggal Penetapan</th>
                            <th class="p-2 text-center">Jml. Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($massFeeTypes as $feeType)
                            <tr class="border-t">
                                <td class="p-2">{{ $feeType->name }}</td>
                                <td class="p-2">{{ ucfirst($feeType->type) }}</td>
                                <td class="p-2 text-right">Rp {{ number_format($feeType->amount,0,',','.') }}</td>
                                <td class="p-2">{{ str_replace(',', ', ', $feeType->target_grade_level) }}</td>
                                <td class="py-2 px-4">
                                    @if($feeType->type === 'bulanan')
                                        Setiap Bulan
                                    @else
                                        {{ $feeType->bills->first() ? \Carbon\Carbon::parse($feeType->bills->first()->due_date)->format('d-m-Y') : '-' }}
                                    @endif
                                </td>
                                <td class="p-2 text-center">{{ $feeType->bills_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center p-4">Tidak ada biaya massal</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- BIAYA INDIVIDUAL --}}
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Biaya Individual per Siswa</h3>
            @forelse($individualFeeTypes as $studentName => $feeTypes)
                <div x-data="{ open: false }" class="mb-6 border rounded">
                    <button @click="open = !open" 
                        class="w-full flex justify-between items-center bg-gray-200 px-3 py-2 font-medium text-left">
                        <span>{{ $studentName }}</span>
                        <span x-text="open ? '-' : '+'"></span>
                    </button>
                    <div x-show="open" x-transition class="mt-2 overflow-x-auto">
                        <table class="w-full border text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 text-left">Nama Biaya</th>
                                    <th class="p-2 text-left">Tipe</th>
                                    <th class="p-2 text-right">Nominal</th>
                                    <th class="py-2 px-4 text-left">Tanggal Penetapan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($feeTypes as $feeType)
                                    <tr class="border-t">
                                        <td class="p-2">{{ $feeType->name }}</td>
                                        <td class="p-2">{{ ucfirst($feeType->type) }}</td>
                                        <td class="p-2 text-right">Rp {{ number_format($feeType->amount,0,',','.') }}</td>
                                        <td class="py-2 px-4">
                                            {{ optional($feeType->bills->first())->due_date 
                                                ? \Carbon\Carbon::parse($feeType->bills->first()->due_date)->format('d-m-Y') 
                                                : '-' }}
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
    </div>
</x-app-layout>
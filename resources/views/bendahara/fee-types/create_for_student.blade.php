<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Tagihan Individual (Siswa Pindahan)
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Bagian Pencarian Siswa --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-medium mb-2">1. Cari Siswa</h3>
                        <form action="{{ route('bendahara.fee-types.create-for-student') }}" method="GET">
                            <input type="text" name="query" placeholder="Cari berdasarkan NIS atau Nama Siswa..." class="form-input rounded-md shadow-sm w-full" value="{{ request('query') }}">
                        </form>

                        @if(request()->has('query') && count($students) > 0)
                             <ul class="mt-4 border rounded-md divide-y">
                                @foreach($students as $student)
                                    <li class="p-3 hover:bg-gray-50">
                                        <a href="{{ route('bendahara.fee-types.create-for-student', ['student_id' => $student->id, 'query' => request('query')]) }}" class="flex justify-between items-center">
                                            <span>
                                                <strong>{{ $student->full_name }}</strong> ({{ $student->nis }})
                                            </span>
                                            <span class="text-sm text-gray-600">{{ $student->enrollments->first()?->studentClass?->name ?? 'Tanpa Kelas' }}</span>
                                        </a>
                                    </li>
                                 @endforeach
                            </ul>
                        @elseif(request()->has('query'))
                            <p class="mt-4 text-gray-500">Siswa tidak ditemukan.</p>
                        @endif
                    </div>

                    {{-- Bagian Form Tagihan (Hanya tampil jika siswa sudah dipilih) --}}
                    @if(isset($selectedStudent))
                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-lg font-medium mb-4">2. Buat Tagihan untuk: <span class="font-bold text-blue-600">{{ $selectedStudent->full_name }}</span></h3>
                        
                        <form action="{{ route('bendahara.fee-types.store-for-student') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">

                            {{-- Bagian Biaya Lainnya (Dinamis) --}}
{{-- A. Biaya Lainnya (Dinamis) --}}
@php
    // Rehydrate dari old() bila validasi gagal
    $oldOther = old('other_fees', [['name'=>'','amount'=>'','start_billing_date'=>'','is_optional'=>0]]);
@endphp

<div x-data="{ otherFees: @js($oldOther) }">
    <h4 class="font-semibold mb-2">A. Biaya Lainnya (Uang Gedung, Seragam, dll)</h4>

    <template x-for="(fee, i) in otherFees" :key="i">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end mb-3 p-3 border rounded-md bg-gray-50">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Nama Biaya</label>
                <input type="text"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                       x-model="fee.name"
                       :name="`other_fees[${i}][name]`">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nominal</label>
                <input type="number"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                       x-model="fee.amount"
                       :name="`other_fees[${i}][amount]`">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tgl. Penetapan</label>
                <input type="date"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                       x-model="fee.start_billing_date"
                       :name="`other_fees[${i}][start_billing_date]`">
            </div>

            <div class="flex items-center gap-2">
                <!-- Hidden default agar checkbox selalu terkirim -->
                <input type="hidden" :name="`other_fees[${i}][is_optional]`" value="0">
                <label class="inline-flex items-center">
                    <input type="checkbox"
                           class="rounded border-gray-300 text-indigo-600"
                           :name="`other_fees[${i}][is_optional]`"
                           value="1"
                           x-model="fee.is_optional">
                    <span class="ml-2 text-sm">Opsional?</span>
                </label>
            </div>

            <div class="md:col-span-5 text-right -mt-1">
                <button type="button"
                        class="text-red-500 hover:text-red-700 text-sm font-medium"
                        x-show="otherFees.length > 1"
                        @click="otherFees.splice(i, 1)">
                    Hapus baris
                </button>
            </div>
        </div>
    </template>

    <button type="button"
            @click="otherFees.push({name:'',amount:'',start_billing_date:'',is_optional:0})"
            class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-1 px-3 rounded-md">
        + Tambah Biaya Lain
    </button>
</div>

{{-- B. Biaya SPP Bulanan --}}
@php
    $oldIncludeSpp = old('include_spp') ? true : false;
    $oldSpp        = old('spp', ['amount'=>'','is_optional'=>0,'start_month'=>'']);
@endphp

<div class="mt-6 border-t pt-6" x-data="{ includeSpp: @js($oldIncludeSpp) }">
    <h4 class="font-semibold mb-2">B. Biaya SPP Bulanan</h4>

    <label class="inline-flex items-center">
        <input type="checkbox"
               name="include_spp"
               value="1"
               class="rounded border-gray-300 text-indigo-600 shadow-sm"
               x-model="includeSpp">
        <span class="ml-2 text-sm">Sertakan Tagihan SPP</span>
    </label>

    <div x-show="includeSpp" x-transition class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 p-3 border rounded-md bg-gray-50">
        <div>
            <label class="block text-sm font-medium text-gray-700">Nominal / Bulan</label>
            <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                   type="number"
                   name="spp[amount]"
                   value="{{ $oldSpp['amount'] }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Mulai Bulan (opsional)</label>
            <input class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                   type="month"
                   name="spp[start_month]"
                   value="{{ $oldSpp['start_month'] }}">
            <p class="text-xs text-gray-500 mt-1">
                Jika kosong, otomatis mulai dari bulan masuk siswa.
            </p>
        </div>

        <div class="flex items-end">
            <!-- Hidden default agar checkbox selalu terkirim -->
            <input type="hidden" name="spp[is_optional]" value="0">
            <label class="inline-flex items-center">
                <input type="checkbox"
                       class="rounded border-gray-300 text-indigo-600"
                       name="spp[is_optional]"
                       value="1"
                       {{ !empty($oldSpp['is_optional']) ? 'checked' : '' }}>
                <span class="ml-2 text-sm">SPP Opsional?</span>
            </label>
        </div>

        <p class="md:col-span-3 text-sm text-gray-600">
            * Tagihan dibuat bulanan dari “Mulai Bulan” (atau bulan masuk siswa) hingga akhir tahun ajaran.
        </p>
    </div>
</div>

                            <div class="flex items-center justify-end mt-8 border-t pt-5">
                                <a href="{{ route('bendahara.fee-types.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                    Simpan & Buat Semua Tagihan
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

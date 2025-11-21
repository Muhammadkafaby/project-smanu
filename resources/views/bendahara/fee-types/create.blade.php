<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Jenis Biaya & Tagihan Massal
        </h2>
    </x-slot>

    <div class="space-y-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <strong>Oops!</strong> Pastikan semua data terisi dengan benar.
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            {!! session('error') !!}
                        </div>
                    @endif

                    <form action="{{ route('bendahara.fee-types.store') }}" method="POST" x-data="{ type: '{{ old('type', 'lainnya') }}', isPpdb: {{ old('is_for_ppdb') ? 'true' : 'false' }} }">
                        @csrf
                        <div class="space-y-6">
                            {{-- Tipe Biaya --}}
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Tipe</label>
                                <select name="type" x-model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                    <option value="lainnya">Lainnya (Ujian, Gedung, dll)</option>
                                    <option value="bulanan">Bulanan (SPP)</option>
                                </select>
                            </div>

                            {{-- Opsi PPDB --}}
                            @if($nextYear)
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_for_ppdb" value="1" x-model="isPpdb" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <span class="ml-2 font-semibold text-gray-800">Ini adalah Biaya Khusus untuk PPDB T.A. {{ $nextYear->name }}</span>
                                </label>
                                <p class="text-xs text-gray-500 ml-6">Centang ini untuk biaya (termasuk SPP) yang ditagihkan saat siswa mendaftar PPDB.</p>
                            </div>
                            @endif

                            {{-- Nama Biaya & Nominal --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div x-show="type === 'lainnya'"">
                                    <label for="name" class="block font-medium text-sm text-gray-700">Nama Biaya</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                           placeholder="Contoh: SPP Juli, Uang Gedung">
                                </div>
                                <div :class="(type === 'lainnya' || isPpdb) ? '' : 'md-col-span-2'">
                                    <label for="amount" class="block font-medium text-sm text-gray-700">Nominal (Rp)</label>
                                    <input type="number" name="amount" id="amount" value="{{ old('amount') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                </div>
                            </div>
                            
                            {{-- Tanggal Jatuh Tempo --}}
                            <div x-show="type === 'lainnya'" x-transition>
                                <label for="start_billing_date" class="block font-medium text-sm text-gray-700">Tanggal Jatuh Tempo</label>
                                {{-- PERBAIKAN UTAMA DI SINI: name diubah menjadi "start_billing_date" --}}
                                <input type="date" name="start_billing_date" id="start_billing_date" value="{{ old('start_billing_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>

                            <div x-show="type === 'bulanan'">
                                <label for="due_day" class="block font-medium text-sm text-gray-700">Tanggal Jatuh Tempo Setiap Bulan</label>
                                <input type="number" name="due_day" id="due_day" value="{{ old('due_day', 10) }}" min="1" max="28" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <div class="flex items-start gap-3 p-3 bg-gray-50 border rounded-lg">
                            <input type="checkbox" id="is_optional" name="is_optional" value="1"
                                    class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    {{ old('is_optional') ? 'checked' : '' }}>
                            <label for="is_optional" class="text-sm">
                                <span class="font-semibold text-gray-800">Jadikan biaya ini opsional</span><br>
                                <span class="text-gray-500">Jika dicentang, biaya ini tidak wajib dibayar semua siswa. Cocok untuk item sukarela.</span>
                            </label>
                            </div>

                            {{-- Target Penerima Tagihan (HILANG JIKA PPDB DICENTANG) --}}
                            <div class="border-t pt-6" x-show="!isPpdb" x-transition>
                                <h4 class="text-base font-semibold text-gray-800 mb-2">Target Penerima Tagihan</h4>
                                <div>
                                    <label class="block font-medium text-sm text-gray-700">Target Tingkat Kelas</label>
                                    <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" id="checkAll" name="target_grades[]" value="semua" class="rounded border-gray-300">
                                            <span class="ml-2">Semua Tingkat</span>
                                        </label>
                                        @foreach($gradeLevels as $level)
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="target_grades[]" value="{{ $level }}" class="grade-checkbox rounded border-gray-300">
                                                <span class="ml-2">Tingkat {{ $level }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t pt-5">
                            <a href="{{ route('bendahara.fee-types.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                Simpan Jenis Biaya
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkAll = document.getElementById('checkAll');
                const gradeCheckboxes = document.querySelectorAll('.grade-checkbox');
                checkAll.addEventListener('change', function () {
                    gradeCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });
                gradeCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        if (!this.checked) {
                            checkAll.checked = false;
                        }
                        else if (Array.from(gradeCheckboxes).every(c => c.checked)) {
                            checkAll.checked = true;
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>
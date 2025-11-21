{{-- resources/views/admin/exams/form.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $exam->exists ? 'Edit Acara Ujian' : 'Buat Acara Ujian Baru' }}
        </h2>
    </x-slot>

    @php
        // nilai awal untuk x-data
        $targetGrades = old('target_grade_levels', $exam->target_grade_levels ? explode(',', $exam->target_grade_levels) : []);
        $initialYear  = old('academic_year_id', $exam->academic_year_id);
        // flag kunci dari controller (default false agar aman saat create)
        $locked = ($locked ?? false) && $exam->exists;
    @endphp

    <div
        class="bg-white p-6 shadow-sm sm:rounded-lg"
        x-data="examForm(
            {{ json_encode($exam->requirements ?? []) }},
            {{ json_encode($targetGrades) }},
            {{ json_encode($initialYear) }},
            '{{ route('admin.exams.fee-types') }}'
        )"
    >
        {{-- Banner peringatan saat terkunci --}}
        @if($locked)
            <div class="mb-4 p-3 rounded-md bg-yellow-100 text-yellow-900">
                Ujian ini <b>terkunci</b> karena sudah memiliki data turunan (jadwal/denah/monitoring).
                Perubahan dinonaktifkan. Silakan kembali.
            </div>
        @endif

        <form method="POST" action="{{ $exam->exists ? route('admin.exams.update', $exam) : route('admin.exams.store') }}">
            @csrf
            @if($exam->exists)
                @method('PUT')
            @endif

            {{-- Saat terkunci, seluruh isian dibuat read-only dengan fieldset[disabled] --}}
            <fieldset {{ $locked ? 'disabled' : '' }}>
                <div class="space-y-6">

                    {{-- ========= Data Utama Ujian ========= --}}
                    <div>
                        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Data Utama Ujian</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama Acara Ujian</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $exam->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Tahun Ajaran</label>
                                <select name="academic_year_id" id="academic_year_id" x-model="academicYearId" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                                    @endforeach
                                </select>
                                @error('academic_year_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="is_active" id="is_active" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="1" @selected(old('is_active', (bool)$exam->is_active))>Aktif</option>
                                    <option value="0" @selected(!old('is_active', (bool)$exam->is_active))>Tidak Aktif</option>
                                </select>
                                @error('is_active') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', optional($exam->start_date)->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('start_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', optional($exam->end_date)->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('end_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ========= Target Tingkat Kelas ========= --}}
                    <div class="md:col-span-2 mt-4">
                        <label class="block text-sm font-medium text-gray-700">Target Tingkat Kelas</label>
                        <p class="text-xs text-gray-500 mb-2">Pilih tingkat mana saja yang akan mengikuti ujian ini. Kosongkan untuk menargetkan semua tingkat.</p>

                        <div class="flex flex-wrap gap-x-6 gap-y-2">
                            @foreach($gradeLevels as $level)
                                <label class="inline-flex items-center">
                                    <input type="checkbox"
                                           name="target_grade_levels[]"
                                           value="{{ $level }}"
                                           x-model="selectedGrades"
                                           class="rounded border-gray-300">
                                    <span class="ml-2">Tingkat {{ $level }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('target_grade_levels') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- ========= Persyaratan Kelayakan ========= --}}
                    <div class="mt-6 pt-6 border-t">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Persyaratan Kelayakan</h3>
                            <button type="button"
                                    @click="addRequirement()"
                                    class="px-3 py-1 bg-green-500 text-white text-sm font-semibold rounded-md hover:bg-green-600">
                                + Tambah Syarat
                            </button>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(req, index) in requirements" :key="index">
                                <div class="grid grid-cols-12 gap-4 items-start p-4 border rounded-lg bg-gray-50">

                                    <div class="col-span-12 md:col-span-2">
                                        <label class="block text-xs font-medium text-gray-500">Tipe</label>
                                        <select :name="`requirements[${index}][type]`"
                                                x-model="req.type"
                                                @change="resetFeeType(index)"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                            <option value="finance">Keuangan</option>
                                            <option value="discipline">Disiplin</option>
                                            <option value="academic">Akademik</option>
                                        </select>
                                    </div>

                                    {{-- NON-FINANCE: deskripsi bebas --}}
                                    <div class="col-span-12 md:col-span-9" x-show="req.type !== 'finance'">
                                        <label class="block text-xs font-medium text-gray-500">Deskripsi Syarat</label>
                                        <input type="text"
                                               :name="`requirements[${index}][description]`"
                                               x-model="req.description"
                                               placeholder="Contoh: Kehadiran minimal 90%"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    </div>

                                    {{-- FINANCE: pilih fee type (terfilter) + bulan bila bulanan --}}
                                    <div class="col-span-12 md:col-span-9 grid grid-cols-1 md:grid-cols-2 gap-4" x-show="req.type === 'finance'">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500">Pilih Jenis Tagihan</label>
                                            <select :name="`requirements[${index}][fee_type_id]`"
                                                    x-model="req.fee_type_id"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="">-- Pilih Tagihan --</option>
                                                <template x-for="ft in filteredFeeTypes" :key="ft.id">
                                                    <option :value="ft.id" x-text="ft.name"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div x-show="isMonthly(index)">
                                            <label class="block text-xs font-medium text-gray-500">Harus Lunas Sampai Bulan</label>
                                            <select :name="`requirements[${index}][required_month]`"
                                                    x-model="req.required_month"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                <option value="">-- Pilih Bulan --</option>
                                                @foreach (range(7, 12) as $m)
                                                    <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                                                @endforeach
                                                @foreach (range(1, 6) as $m)
                                                    <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                                        <button type="button" @click="removeRequirement(index)" class="mt-6 px-3 py-2 bg-red-50 text-red-600 rounded-md hover:bg-red-100">&times;</button>
                                    </div>
                                </div>
                            </template>

                            <p x-show="requirements.length === 0" class="text-center text-gray-500 py-4">
                                Belum ada persyaratan. Klik "+ Tambah Syarat" untuk memulai.
                            </p>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div class="mt-8 pt-6 border-t flex justify-between">
                <a href="{{ route('admin.exams.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300">Kembali</a>

                @unless($locked)
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg shadow hover:bg-indigo-700">
                        {{ $exam->exists ? 'Perbarui Ujian' : 'Simpan Ujian' }}
                    </button>
                @endunless
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
    function examForm(existingRequirements, initialGrades, initialYear, feeTypesEndpoint) {
        return {
            // STATE
            requirements: (existingRequirements || []).map(r => ({
                type: r.type || 'finance',
                description: r.description || '',
                fee_type_id: r.fee_type_id || '',
                required_month: r.required_month || ''
            })),
            selectedGrades: initialGrades || [],
            academicYearId: initialYear || '',
            filteredFeeTypes: [],
            feeTypesMap: {},

            // INIT
            init() {
                this.loadFeeTypes();
                this.$watch('academicYearId', () => this.loadFeeTypes());
                this.$watch('selectedGrades', () => this.loadFeeTypes());
            },

            // ACTIONS
            addRequirement() {
                this.requirements.push({ type: 'finance', description: '', fee_type_id: '', required_month: '' });
            },
            removeRequirement(i) {
                this.requirements.splice(i, 1);
            },
            resetFeeType(i) {
                this.requirements[i].fee_type_id = '';
                this.requirements[i].required_month = '';
            },
            isMonthly(i) {
                const id = this.requirements[i]?.fee_type_id;
                const t  = (this.feeTypesMap[String(id)]?.type || '').toLowerCase();
                return t === 'bulanan';
            },

            // LOAD FEE TYPES (FILTERED)
            async loadFeeTypes() {
                if (!this.academicYearId) {
                    this.filteredFeeTypes = [];
                    this.feeTypesMap = {};
                    return;
                }
                try {
                    const params = new URLSearchParams();
                    params.set('academic_year_id', this.academicYearId);
                    (this.selectedGrades || []).forEach(g => params.append('grades[]', g));

                    const res  = await fetch(`${feeTypesEndpoint}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
                    const json = await res.json();

                    this.filteredFeeTypes = json?.data || [];
                    this.feeTypesMap = Object.fromEntries(this.filteredFeeTypes.map(ft => [String(ft.id), ft]));

                    // Bersihkan pilihan fee type yang tak lagi valid setelah filter berubah
                    this.requirements.forEach(r => {
                        if (r.type === 'finance' && r.fee_type_id && !this.feeTypesMap[String(r.fee_type_id)]) {
                            r.fee_type_id = '';
                            r.required_month = '';
                        }
                    });
                } catch (e) {
                    console.warn('Gagal memuat fee types:', e);
                    this.filteredFeeTypes = [];
                    this.feeTypesMap = {};
                }
            }
        }
    }
    </script>
    @endpush
</x-app-layout>

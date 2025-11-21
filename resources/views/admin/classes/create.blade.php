<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Kelas Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.
                        </div>
                    @endif

                    <form action="{{ route('admin.classes.store') }}" method="POST">
                        @csrf
                        <div class="space-y-6">
                            {{-- Dropdown Jurusan (Tampil Kondisional) --}}
                            @if($requiresMajor || $isMajorOptional)
                                <div>
                                    <label for="major_id" class="block text-sm font-medium text-gray-700">
                                        Langkah 1: Pilih Jurusan
                                        @if($requiresMajor)
                                            <span class="text-red-600">*</span>
                                        @else
                                            <span class="text-xs text-gray-500">(Opsional)</span>
                                        @endif
                                    </label>
                                    <select name="major_id" id="major_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" @if($requiresMajor) required @endif>
                                        <option value="">-- Pilih Jurusan --</option>
                                        @foreach($majors as $major)
                                            <option value="{{ $major->id }}" data-is-4years="{{ $major->is_4years ? 'true' : 'false' }}" @selected(old('major_id') == $major->id)>
                                                {{ $major->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            {{-- Wrapper untuk detail kelas, awalnya tersembunyi --}}
                            <div id="class-details-wrapper" class="space-y-6 @if($requiresMajor || $isMajorOptional) hidden @endif">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {{-- Dropdown Tingkat --}}
                                    <div>
                                        <label for="grade_level" class="block text-sm font-medium text-gray-700">Tingkat</label>
                                        <select name="grade_level" id="grade_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                            <option value="">-- Pilih Tingkat --</option>
                                            @foreach($gradeOptions as $grade)
                                                <option value="{{ $grade }}" @selected(old('grade_level') == $grade)>{{ $grade }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Input Nama Kelas --}}
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: X TKR 1">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Simpan & Batal (Awalnya tersembunyi jika jurusan wajib dipilih) --}}
                       <div id="form-actions-wrapper" class="@if($requiresMajor) hidden @endif">
                            <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Simpan
                            </button>
                            <a href="{{ route('admin.classes.index') }}" class="ml-2 bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil informasi dari PHP
            const schoolUsesMajors = {{ ($requiresMajor || $isMajorOptional) ? 'true' : 'false' }};
            const isSmk = {{ $requiresMajor ? 'true' : 'false' }};

            // Ambil elemen-elemen form
            const majorSelect = document.getElementById('major_id');
            const classDetailsWrapper = document.getElementById('class-details-wrapper');
            const gradeSelect = document.getElementById('grade_level');
            const formActionsWrapper = document.getElementById('form-actions-wrapper');

            function updateFormState() {
                const selectedMajorId = majorSelect ? majorSelect.value : null;

                if (schoolUsesMajors) {
                    // Tampilkan/sembunyikan detail kelas berdasarkan pilihan jurusan
                    if (selectedMajorId) {
                        classDetailsWrapper.classList.remove('hidden');
                        formActionsWrapper.classList.remove('hidden');
                    } else {
                        classDetailsWrapper.classList.add('hidden');
                        if(isSmk) formActionsWrapper.classList.add('hidden');
                    }

                    // Logika khusus untuk tingkat SMK/MAK
                    if (isSmk && selectedMajorId) {
                        const selectedOption = majorSelect.options[majorSelect.selectedIndex];
                        const is4Years = selectedOption.getAttribute('data-is-4years') === 'true';
                        
                        let grades = [10, 11, 12];
                        if (is4Years) {
                            grades.push(13);
                        }
                        
                        // Simpan nilai yang sedang dipilih
                        const currentGrade = gradeSelect.value;
                        // Hapus opsi lama
                        gradeSelect.innerHTML = '<option value="">-- Pilih Tingkat --</option>';
                        // Tambahkan opsi baru
                        grades.forEach(grade => {
                            const option = document.createElement('option');
                            option.value = grade;
                            option.textContent = grade;
                            gradeSelect.appendChild(option);
                        });

                        if (grades.includes(parseInt(currentGrade))) {
                            gradeSelect.value = currentGrade;
                        }
                    }
                }
            }
            
            // Tambahkan event listener jika ada pilihan jurusan
            if (majorSelect) {
                majorSelect.addEventListener('change', updateFormState);
            }
            
            // Panggil sekali saat halaman dimuat untuk inisialisasi
            updateFormState();
        });
    </script>
    @endpush
</x-app-layout>
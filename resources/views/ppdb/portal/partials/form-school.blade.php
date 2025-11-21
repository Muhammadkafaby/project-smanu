<div class="space-y-8">
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Data Asal Sekolah</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="school-select" class="block text-sm font-medium text-gray-700">Cari Sekolah Asal</label>
                <p class="text-xs text-gray-500 mb-2">Mulai ketik nama sekolah. Jika tidak ditemukan, Anda bisa menambahkannya langsung dari pencarian.</p>
                <select id="school-select" placeholder="Ketik nama sekolah..."></select>
                <input type="hidden" name="source_school_ref_id" id="source_school_ref_id" value="{{ old('source_school_ref_id', $student->source_school_ref_id) }}">
            </div>

            <div>
                <label for="source_school_name" class="block text-sm font-medium text-gray-700">Nama Sekolah <span class="text-red-600">*</span></label>
                <input type="text" id="source_school_name" name="source_school_name"
                    value="{{ old('source_school_name', $student->source_school_name) }}"
                    class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
                @error('source_school_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                <input type="hidden" id="source_school_ref_id" name="source_school_ref_id"
                value="{{ old('source_school_ref_id', $student->source_school_ref_id) }}">
            </div>
            
            <div>
                <label for="source_school_npsn" class="block text-sm font-medium text-gray-700">NPSN</label>
                <input type="text" name="source_school_npsn" id="source_school_npsn" value="{{ old('source_school_npsn', $student->source_school_npsn) }}" class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
                 @error('source_school_npsn') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
            
            <div>
                <label for="nisn" class="block text-sm font-medium text-gray-700">NISN</label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $student->nisn) }}" class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
                @error('nisn') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="no_ijazah" class="block text-sm font-medium text-gray-700">Nomor Ijazah (jika sudah ada)</label>
                <input type="text" name="no_ijazah" id="no_ijazah" value="{{ old('no_ijazah', $student->no_ijazah) }}" class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
                 @error('no_ijazah') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Pilihan Jurusan</h3>
        <div>
            <label for="major_id" class="block text-sm font-medium text-gray-700">Pilih Jurusan yang Diinginkan <span class="text-red-600">*</span></label>
            <select name="major_id" id="major_id" class="mt-1 form-select w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="">-- Pilih Jurusan --</option>
                @foreach($majors as $major)
                    <option value="{{ $major->id }}"
                            @selected(old('major_id', $student->ppdbRegistration?->major_id) == $major->id)>
                        {{ $major->name }}
                    </option>
                @endforeach
            </select>
            @error('major_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
    </div>
</div>
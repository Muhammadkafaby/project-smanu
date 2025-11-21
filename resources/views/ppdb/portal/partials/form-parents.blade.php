@php
  $edu = ['Tidak Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','D1','D2','D3','S1/D4','S2','S3'];
@endphp
<div class="space-y-6">
  {{-- AYAH --}}
  <div x-data="{ open: true }" class="bg-white rounded-lg shadow-sm border border-gray-200">
    <button type="button" @click="open = !open" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-t-lg">
      <h3 class="text-lg font-semibold text-gray-800">Data Ayah Kandung</h3>
      <svg class="w-5 h-5 transform transition-transform text-gray-500" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div x-show="open" x-collapse class="p-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Ayah</label>
          <input name="father_name" value="{{ old('father_name', $student->father_name) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">NIK Ayah</label>
          <input type="text" id="father_nik" name="father_nik"
                value="{{ old('father_nik', $student->father_nik) }}"
                maxlength="16" inputmode="numeric" pattern="\d*"
                x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
          @error('father_nik') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror

        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Tahun Lahir</label>
          <input type="number" name="father_birth_date" placeholder="Contoh: 1980"
                 value="{{ old('father_birth_date', $student->father_birth_date ? $student->father_birth_date->format('Y') : '') }}"
                 class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
          <select id="father_education" name="father_education"
                class="mt-1 form-select w-full rounded-md border-gray-300 shadow-sm">
          <option value="">-- pilih --</option>
            @foreach($edu as $opt)
              <option value="{{ $opt }}" @selected(old('father_education', $student->father_education) == $opt)>{{ $opt }}</option>
            @endforeach
          </select>
          @error('father_education') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Pekerjaan</label>
          <input name="father_occupation" value="{{ old('father_occupation', $student->father_occupation) }}" class="mt-1 w-full rounded-md border-gray-300">
          <p class="text-xs text-gray-500 mt-1">Isi "Sudah Meninggal" jika berlaku.</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Penghasilan</label>
          <input name="father_income" value="{{ old('father_income', $student->father_income) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div class="lg:col-span-3">
          <label class="block text-sm font-medium text-gray-700">No. HP Ayah</label>
          <input type="text" id="phone_father" name="phone_father"
                value="{{ old('phone_father', $student->phone_father) }}"
                maxlength="14" inputmode="numeric" pattern="\d*"
                x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,14)"
                class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
          @error('phone_father') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
      </div>
    </div>
  </div>

  {{-- IBU --}}
  <div x-data="{ open: true }" class="bg-white rounded-lg shadow-sm border border-gray-200">
    <button type="button" @click="open = !open" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-t-lg">
      <h3 class="text-lg font-semibold text-gray-800">Data Ibu Kandung</h3>
      <svg class="w-5 h-5 transform transition-transform text-gray-500" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div x-show="open" x-collapse class="p-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Ibu</label>
          <input name="mother_name" value="{{ old('mother_name', $student->mother_name) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">NIK Ibu</label>
          <input type="text" id="mother_nik" name="mother_nik"
                value="{{ old('mother_nik', $student->mother_nik) }}"
                maxlength="16" inputmode="numeric" pattern="\d*"
                x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,16)"
                class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
          @error('mother_nik') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Tahun Lahir</label>
          <input type="number" name="mother_birth_date" placeholder="Contoh: 1982"
                 value="{{ old('mother_birth_date', $student->mother_birth_date ? $student->mother_birth_date->format('Y') : '') }}"
                 class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Pendidikan Terakhir</label>
          <select id="mother_education" name="mother_education"
                class="mt-1 form-select w-full rounded-md border-gray-300 shadow-sm">
          <option value="">-- pilih --</option>
          @foreach($edu as $opt)
            <option value="{{ $opt }}" @selected(old('mother_education', $student->mother_education) == $opt)>{{ $opt }}</option>
          @endforeach
          </select>
          @error('mother_education') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Pekerjaan</label>
          <input name="mother_occupation" value="{{ old('mother_occupation', $student->mother_occupation) }}" class="mt-1 w-full rounded-md border-gray-300">
          <p class="text-xs text-gray-500 mt-1">Isi "Sudah Meninggal" jika berlaku.</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Penghasilan</label>
          <input name="mother_income" value="{{ old('mother_income', $student->mother_income) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div class="lg:col-span-3">
          <label class="block text-sm font-medium text-gray-700">No. HP Ibu</label>
          <input type="text" id="phone_mother" name="phone_mother"
                value="{{ old('phone_mother', $student->phone_mother) }}"
                maxlength="14" inputmode="numeric" pattern="\d*"
                x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,14)"
                class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
          @error('phone_mother') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>
      </div>
    </div>
  </div>

  {{-- WALI (opsional) --}}
  <div x-data="{ open: {{ old('guardian_name', $student->guardian_name) ? 'true' : 'false' }} }" class="bg-white rounded-lg shadow-sm border border-gray-200">
    <button type="button" @click="open = !open" class="w-full flex justify-between items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-t-lg">
      <h3 class="text-lg font-semibold text-gray-800">Data Wali (Isi jika tinggal bersama wali)</h3>
      <svg class="w-5 h-5 transform transition-transform text-gray-500" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>
    <div x-show="open" x-collapse class="p-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Wali</label>
          <input type="text" id="guardian_nik" name="guardian_nik"
            value="{{ old('guardian_nik', $student->guardian_nik) }}"
            maxlength="16" inputmode="numeric" pattern="\d*"
            x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,16)"
            class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">NIK Wali</label>
          <input name="guardian_nik" value="{{ old('guardian_nik', $student->guardian_nik) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">No. HP Wali</label>
          <input type="text" id="guardian_phone" name="guardian_phone"
            value="{{ old('guardian_phone', $student->guardian_phone) }}"
            maxlength="14" inputmode="numeric" pattern="\d*"
            x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,14)"
            class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        </div>
      </div>
    </div>
  </div>

  {{-- ALAMAT ORANG TUA / WALI --}}
  <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Alamat Orang Tua / Wali</h3>

    <label class="flex items-center mb-4">
      <input id="parent_address_same_as_student" type="checkbox" class="h-4 w-4 text-indigo-600 border-gray-300 rounded"
             name="parent_address_same_as_student" x-model="parentAddressSameAsStudent" value="1"
             @checked(old('parent_address_same_as_student', $student->parent_address_same_as_student))>
      <span class="ml-2 text-sm text-gray-900">Alamat orang tua sama dengan alamat siswa</span>
    </label>

    <div x-show="!parentAddressSameAsStudent" x-transition class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-4">
          <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
          <textarea name="parent_address" rows="1" class="mt-1 w-full rounded-md border-gray-300">{{ old('parent_address', $student->parent_address) }}</textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">RT</label>
          <input name="parent_rt" value="{{ old('parent_rt', $student->parent_rt) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">RW</label>
          <input name="parent_rw" value="{{ old('parent_rw', $student->parent_rw) }}" class="mt-1 w-full rounded-md border-gray-300">
        </div>
        <div class="lg:col-span-2"></div>

        {{-- ID + NAME diselaraskan dengan kolom DB --}}
        <div>
          <label class="block text-sm font-medium text-gray-700">Provinsi</label>
          <select id="parent_province_id" name="parent_province_id" placeholder="Cari provinsi..."></select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Kabupaten/Kota</label>
          <select id="parent_regency_id" name="parent_regency_id" placeholder="Pilih kab/kota..."></select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
          <select id="parent_district_id" name="parent_district_id" placeholder="Pilih kecamatan..."></select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Desa/Kelurahan</label>
          <select id="parent_village_id" name="parent_village_id" placeholder="Pilih desa/kelurahan..."></select>
        </div>
      </div>
    </div>
  </div>
</div>

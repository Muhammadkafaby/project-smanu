<div class="space-y-8">
  {{-- DATA DIRI --}}
  <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Data Diri Calon Siswa</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="md:col-span-2">
        <label for="full_name" class="block text-sm font-medium text-gray-700">Nama Lengkap <span class="text-red-600">*</span></label>
        <input id="full_name" name="full_name" type="text" required autocomplete="name"
               value="{{ old('full_name', $student->full_name) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        @error('full_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="gender" class="block text-sm font-medium text-gray-700">Jenis Kelamin <span class="text-red-600">*</span></label>
        <select id="gender" name="gender" required class="mt-1 form-select w-full rounded-md border-gray-300 shadow-sm">
          <option value="L" @selected(old('gender', $student->gender) == 'L')>Laki-laki</option>
          <option value="P" @selected(old('gender', $student->gender) == 'P')>Perempuan</option>
        </select>
        @error('gender') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        {{-- NIK (16 digit) --}}
        <label for="nik" class="block text-sm font-medium text-gray-700">
          NIK (Nomor Induk Kependudukan) <span class="text-red-600">*</span>
        </label>
        <input type="text" id="nik" name="nik"
              value="{{ old('nik', $student->nik) }}" required
              maxlength="16" inputmode="numeric" pattern="\d*"
              x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,16)"
              class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        <small class="text-xs text-gray-500">Harus 16 digit angka</small>
        @error('nik') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        {{-- Nomor KK (16 digit) --}}
<label for="kk_number" class="block text-sm font-medium text-gray-700 mt-4">
  Nomor Kartu Keluarga (KK) <span class="text-red-600">*</span>
</label>
<input type="text" id="kk_number" name="kk_number"
       value="{{ old('kk_number', $student->kk_number) }}" required
       maxlength="16" inputmode="numeric" pattern="\d*"
       x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,16)"
       class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      <small class="text-xs text-gray-500">Harus 16 digit angka</small>
      @error('kk_number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="no_akte" class="block text-sm font-medium text-gray-700">Nomor Akta Kelahiran</label>
        <input id="no_akte" name="no_akte" type="text"
               value="{{ old('no_akte', $student->no_akte) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        @error('no_akte') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="birth_place" class="block text-sm font-medium text-gray-700">Tempat Lahir <span class="text-red-600">*</span></label>
        <input id="birth_place" name="birth_place" type="text" required
               value="{{ old('birth_place', $student->birth_place) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        @error('birth_place') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="birth_date" class="block text-sm font-medium text-gray-700">Tanggal Lahir <span class="text-red-600">*</span></label>
        <input id="birth_date" name="birth_date" type="date" required
               value="{{ old('birth_date', $student->birth_date ? $student->birth_date->format('Y-m-d') : '') }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        @error('birth_date') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="religion" class="block text-sm font-medium text-gray-700">Agama <span class="text-red-600">*</span></label>
        <select id="religion" name="religion" required class="mt-1 form-select w-full rounded-md border-gray-300 shadow-sm">
          @foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu'] as $agama)
            <option value="{{ $agama }}" @selected(old('religion', $student->religion) == $agama)>{{ $agama }}</option>
          @endforeach
        </select>
        @error('religion') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div class="md:col-span-3">
        {{-- Nomor HP siswa (maks 14 digit) --}}
        <label for="phone_student" class="block text-sm font-medium text-gray-700 mt-4">
          Nomor HP/Whatsapp Siswa (jika ada)
        </label>
        <input type="text" id="phone_student" name="phone_student"
              value="{{ old('phone_student', $student->phone_student) }}"
              maxlength="14" inputmode="numeric" pattern="\d*"
              x-on:input="this.value=this.value.replace(/\D/g,'').slice(0,14)"
              class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
        @error('phone_student') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>
    </div>
  </div>

  {{-- ALAMAT SISWA --}}
  <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Alamat Tinggal Sesuai Kartu Keluarga (KK)</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="lg:col-span-4">
        <div class="grid grid-cols-1 lg:grid-cols-6 gap-6">
          <div class="lg:col-span-4">
            <label for="address" class="block text-sm font-medium text-gray-700">Nama Jalan, Blok, Nomor Rumah <span class="text-red-600">*</span></label>
            <textarea id="address" name="address" rows="2" required
                      class="mt-1 form-textarea w-full rounded-md border-gray-300 shadow-sm">{{ old('address', $student->address) }}</textarea>
            @error('address') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="rt" class="block text-sm font-medium text-gray-700">RT</label>
            <input id="rt" name="rt" type="text" inputmode="numeric" pattern="[0-9]*"
                   value="{{ old('rt', $student->rt) }}"
                   class="mt-1 form-input w-24 md:w-28 rounded-md border-gray-300 shadow-sm">
            @error('rt') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
          </div>

          <div>
            <label for="rw" class="block text-sm font-medium text-gray-700">RW</label>
            <input id="rw" name="rw" type="text" inputmode="numeric" pattern="[0-9]*"
                   value="{{ old('rw', $student->rw) }}"
                   class="mt-1 form-input w-24 md:w-28 rounded-md border-gray-300 shadow-sm">
            @error('rw') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
          </div>
        </div>
      </div>

      <div>
        <label for="province_id" class="block text-sm font-medium text-gray-700">Provinsi <span class="text-red-600">*</span></label>
        <select id="province_id" name="province_id" required placeholder="Cari Provinsi…"></select>
        @error('province_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="regency_id" class="block text-sm font-medium text-gray-700">Kabupaten/Kota <span class="text-red-600">*</span></label>
        <select id="regency_id" name="regency_id" required placeholder="Pilih Kabupaten/Kota…"></select>
        @error('regency_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="district_id" class="block text-sm font-medium text-gray-700">Kecamatan <span class="text-red-600">*</span></label>
        <select id="district_id" name="district_id" required placeholder="Pilih Kecamatan…"></select>
        @error('district_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>

      <div>
        <label for="village_id" class="block text-sm font-medium text-gray-700">Desa/Kelurahan <span class="text-red-600">*</span></label>
        <select id="village_id" name="village_id" required placeholder="Pilih Desa/Kelurahan…"></select>
        @error('village_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
      </div>
    </div>
  </div>

  {{-- DATA RINCI --}}
  <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Data Rinci</h3>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
      <div>
        <label for="height" class="block text-sm font-medium text-gray-700">Tinggi (cm)</label>
        <input id="height" name="height" type="number" value="{{ old('height', $student->height) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <label for="weight" class="block text-sm font-medium text-gray-700">Berat (kg)</label>
        <input id="weight" name="weight" type="number" value="{{ old('weight', $student->weight) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <label for="head_circumference" class="block text-sm font-medium text-gray-700">Lingkar Kepala (cm)</label>
        <input id="head_circumference" name="head_circumference" type="number"
               value="{{ old('head_circumference', $student->head_circumference) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <label for="birth_order" class="block text-sm font-medium text-gray-700">Anak Ke-</label>
        <input id="birth_order" name="birth_order" type="number" value="{{ old('birth_order', $student->birth_order) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <label for="siblings_count" class="block text-sm font-medium text-gray-700">Jumlah Saudara</label>
        <input id="siblings_count" name="siblings_count" type="number"
               value="{{ old('siblings_count', $student->siblings_count) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div class="col-span-2 md:col-span-2">
        <label for="hobby" class="block text-sm font-medium text-gray-700">Hobi</label>
        <input id="hobby" name="hobby" type="text" value="{{ old('hobby', $student->hobby) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div class="col-span-2 md:col-span-3">
        <label for="ambition" class="block text-sm font-medium text-gray-700">Cita-cita</label>
        <input id="ambition" name="ambition" type="text" value="{{ old('ambition', $student->ambition) }}"
               class="mt-1 form-input w-full rounded-md border-gray-300 shadow-sm">
      </div>
    </div>
  </div>
</div>
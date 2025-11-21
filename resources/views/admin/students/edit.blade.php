@php
// Variabel untuk pilihan yang digunakan berulang kali
$periodics = $periodics ?? collect();
$educations = ['Tidak Sekolah', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'];
$residence_options = ['Dengan Orang Tua', 'Dengan Wali', 'Pesantren', 'Panti Asuhan', 'Lainnya'];
$transport_options = ['Jalan Kaki', 'Ojek', 'Angkutan Umum', 'Sepeda Motor', 'Sepeda', 'Ikut Teman','Lainnya'];
@endphp
<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Data Siswa</h2></x-slot>

<div x-data="editStudent()" class="space-y-6">

    @if(session('success'))
      <div class="bg-green-100 text-green-800 border border-green-400 rounded px-4 py-3">{!! session('success') !!}</div>
    @endif

    {{-- NAVIGASI TAB --}}
    <div class="bg-white shadow sm:rounded-lg">
      <div class="border-b px-6 pt-4">
        <nav class="-mb-px flex space-x-6 overflow-x-auto">
          <button type="button" @click="tab='bio'"      :class="cls('bio')"      class="py-3 border-b-2">Biodata</button>
          <button type="button" @click="tab='parents'"  :class="cls('parents')"  class="py-3 border-b-2">Data Orang Tua</button>
          <button type="button" @click="tab='school'"   :class="cls('school')"   class="py-3 border-b-2">Sekolah Asal</button>
          <button type="button" @click="tab='upload'"   :class="cls('upload')"   class="py-3 border-b-2">Upload Berkas</button>
          <button type="button" @click="tab='periodic'" :class="cls('periodic')" class="py-3 border-b-2">Data Periodik</button>
        </nav>
      </div>

      <div class="p-6">
        {{-- ================= FORM BIODATA (Tata Letak Baru) ================= --}}
        <form x-show="tab==='bio'" method="POST" action="{{ route('admin.students.update', $student) }}">
            @csrf @method('PUT')
            <input type="hidden" name="tab" value="bio">
            <input type="hidden" name="back" value="{{ request('back') }}">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-6 gap-y-5">
            
                {{-- Baris 1: Kelas, NIS, NISN, No Akte --}}
                <div class="lg:col-span-3">
                    <label class="block text-sm font-medium text-gray-700">Kelas (TA {{ $activeYear?->name }})</label>
                    <input type="text" value="{{ $activeEnrollment?->studentClass?->name ?? '-' }}" class="mt-0 w-full rounded-md border-gray-200 bg-gray-50" disabled>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">NIS</label>
                    <input name="nis" value="{{ old('nis', $student->nis) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">NISN</label>
                    <input name="nisn" value="{{ old('nisn', $student->nisn) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">No Akte</label>
                    <input name="no_akte" value="{{ old('no_akte', $student->no_akte) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>

                {{-- Baris 2: NIK, No KK, Nama Lengkap --}}
                <div class="lg:col-span-6">
                    <label class="block text-sm">Nama Lengkap</label>
                    <input name="full_name" @input="capitalizeWords($event)" value="{{ old('full_name', $student->full_name) }}" class="mt-0 w-full rounded-md border-gray-300" required>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">NIK (max 16)</label>
                    <input name="nik" maxlength="16" inputmode="numeric" pattern="\d*" x-on:input="limitNum($event,16)" value="{{ old('nik', $student->nik) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">No KK (max 16)</label>
                    <input name="kk_number" maxlength="16" inputmode="numeric" pattern="\d*" x-on:input="limitNum($event,16)" value="{{ old('kk_number', $student->kk_number) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>


                {{-- Baris 3: Tempat Lahir, Tgl Lahir, Agama, Jenis Kelamin --}}
                <div class="lg:col-span-3">
                    <label class="block text-sm">Tempat Lahir</label>
                    <input name="birth_place" value="{{ old('birth_place', $student->birth_place) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', optional($student->birth_date)->format('Y-m-d')) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">Agama</label>
                    <select name="religion" class="mt-0 w-full rounded-md border-gray-300">
                        @foreach(['Islam','Kristen','Katolik','Hindu','Budha','Konghucu'] as $a)
                        <option value="{{ $a }}" @selected(old('religion', $student->religion)==$a)>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <label class="block text-sm">Jenis Kelamin</label>
                    <select name="gender" class="mt-0 w-full rounded-md border-gray-300">
                        <option value="">--</option>
                        <option value="L" @selected(old('gender', $student->gender)=='L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $student->gender)=='P')>Perempuan</option>
                    </select>
                </div>
                
                {{-- Baris 4: Blok Alamat (Struktur Baru yang Lebih Rapi) --}}
                <div class="lg:col-span-12 mt-4 pt-4 border-t">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-6 gap-y-5">
                        
                        {{-- KOLOM KIRI: Alamat Jalan & Koordinat --}}
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm">Alamat (Jl./Kp.)</label>
                                <textarea name="address" rows="1" class="mt-0 w-full rounded-md border-gray-300">{{ old('address', $student->address) }}</textarea>
                          

                            {{-- Koordinat Rumah --}}
                            <div class="grid grid-cols-3 gap-x-4  items-end">
                                  <div>
                                      <label class="block text-sm font-medium text-gray-700">Latitude</label>
                                      <input x-ref="lat" name="lat" value="{{ old('lat', $student->lat) }}" class="mt-0 w-full rounded-md border-gray-300 bg-gray-50" placeholder="-6.9xxxxx" readonly>
                                  </div>
                                  <div>
                                      <label class="block text-sm font-medium text-gray-700">Longitude</label>
                                      <input x-ref="lng" name="lng" value="{{ old('lng', $student->lng) }}" class="mt-0 w-full rounded-md border-gray-300 bg-gray-50" placeholder="107.6xxxxx" readonly>
                                  </div>
                                  <div>
                                      <button type="button" @click="getGeo" :disabled="geoLoading" class="w-full px-4 py-2 rounded-md text-white whitespace-nowrap" :class="geoLoading ? 'bg-gray-400' : 'bg-teal-600 hover:bg-teal-700'">
                                          <span x-show="!geoLoading">Ambil Lokasi</span>
                                          <span x-show="geoLoading">Memuat...</span>
                                      </button>
                                  </div>
                              </div>
                              <div class="mt-0 text-xs">
                                  <p :class="geoError ? 'text-red-600' : 'text-gray-500'" x-text="geoMsg || 'Catatan: Klik Ambil Lokasi saat kamu berada di rumah, dan izinkan akses lokasi di perangkatmu.'"></p>
                              </div>
                        </div>
                        </div>

                        {{-- KOLOM KANAN: RT/RW/KODEPOS & PENCARIAN WILAYAH --}}
                        <div class="space-y-3">
                            {{-- Baris RT/RW/Kode Pos --}}
                            <div class="grid grid-cols-3 gap-x-4">
                                <div>
                                    <label class="block text-sm">RT</label>
                                    <input name="rt" value="{{ old('rt', $student->rt) }}" maxlength="3" class="mt-0 w-full rounded-md border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm">RW</label>
                                    <input name="rw" value="{{ old('rw', $student->rw) }}" maxlength="3" class="mt-0 w-full rounded-md border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm">Kode POS</label>
                                    <input name="postal_code" value="{{ old('postal_code', $student->postal_code) }}" maxlength="5" class="mt-0 w-full rounded-md border-gray-300">
                                </div>
                            </div>
                            
                            {{-- Pencarian Desa/Kecamatan --}}
                            <div>
                                <label class="block text-sm">Cari Desa/Kecamatan/Kabupaten</label>
                                <select id="address_combo" placeholder="Ketik nama desa/kecamatan..."></select>
                                <p class="text-xs text-gray-500 mt-0">Pilih salah satu. Kolom ID akan terisi otomatis.</p>
                                {{-- Hidden inputs for region IDs --}}
                                <input type="hidden" name="province_id" id="province_id" value="{{ old('province_id',$student->province_id) }}">
                                <input type="hidden" name="regency_id"  id="regency_id"  value="{{ old('regency_id',$student->regency_id) }}">
                                <input type="hidden" name="district_id" id="district_id" value="{{ old('district_id',$student->district_id) }}">
                                <input type="hidden" name="village_id" id="village_id" value="{{ old('village_id', $student->village_id) }}">
                                {{-- Add other hidden inputs for district, regency, province if needed --}}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Baris 5: Anak Ke, Jenis Tinggal, Transportasi --}}
                <div class="lg:col-span-2">
                    <label class="block text-sm">Anak Ke</label>
                    <input name="birth_order" type="number" value="{{ old('birth_order', $student->birth_order) }}" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                <div class="lg:col-span-5">
                    <label class="block text-sm">Jenis Tinggal</label>
                    <select name="residence_type" class="mt-0 w-full rounded-md border-gray-300">
                        @foreach ($residence_options as $option)
                        <option value="{{ $option }}" @selected(old('residence_type', $student->residence_type) == $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-5">
                    <label class="block text-sm">Transportasi</label>
                    <select name="transport_mode" class="mt-0 w-full rounded-md border-gray-300">
                         @foreach ($transport_options as $option)
                        <option value="{{ $option }}" @selected(old('transport_mode', $student->transport_mode) == $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Baris 6: Email & No HP --}}
                <div class="lg:col-span-6">
                    <label class="block text-sm">Alamat Email</label>
                    <input name="email" type="email" value="{{ old('email', $student->email) }}" class="mt-0 w-full rounded-md border-gray-300" placeholder="nama@domain.com">
                </div>
                <div class="lg:col-span-6">
                    <label class="block text-sm">Nomor HP (max 14)</label>
                    <input name="phone_number" value="{{ old('phone_number', $student->phone_number) }}" maxlength="14" class="mt-0 w-full rounded-md border-gray-300">
                </div>
                
                {{-- Tombol Aksi --}}
                <div class="lg:col-span-12 flex justify-between items-center mt-6 pt-6 border-t">
                    <a href="{{ url(request('back') ?? route('admin.students.index')) }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm"> &larr; Ke Halaman Data Siswa</a>
                    <div class="flex items-center space-x-3">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md shadow-sm">
                            Simpan Biodata
                        </button>
                        <button type="button" @click="tab='parents'" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md shadow-sm flex items-center">
                            Selanjutnya &rarr;
                        </button>
                    </div>
                </div>

            </div>
        </form>

        {{-- ================= FORM ORANG TUA (Tata Letak Baru) ================= --}}
<form x-show="tab==='parents'" method="POST" action="{{ route('admin.students.update',$student) }}" class="space-y-6">
    @csrf @method('PUT') <input type="hidden" name="tab" value="parents">
    {{-- Input tersembunyi untuk memperbaiki link 'Kembali' --}}
    <input type="hidden" name="back" value="{{ request('back') }}">

    <p class="text-sm text-gray-500">Isi “Sudah Meninggal” pada pekerjaan bila orang tua wafat.</p>

    {{-- Data Ayah --}}
    <div class="space-y-4">
        <div class="font-semibold text-gray-700 border-b pb-2">Data Ayah</div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-6 gap-y-4">
            {{-- Baris 1: Nama, NIK, Thn Lahir, Pendidikan --}}
            <div class="lg:col-span-4"><label class="block text-sm">Nama Ayah</label><input @input="capitalizeWords($event)" name="father_name" value="{{ old('father_name',$student->father_name) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-3"><label class="block text-sm">NIK Ayah</label><input name="father_nik" maxlength="16" inputmode="numeric" x-on:input="limitNum($event,16)" value="{{ old('father_nik',$student->father_nik) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-2"><label class="block text-sm">Thn Lahir Ayah</label><input name="father_birth_year" inputmode="numeric" maxlength="4" x-on:input="limitNum($event,4)" value="{{ old('father_birth_year',$student->father_birth_year) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-3"><label class="block text-sm">Pendidikan Ayah</label>
                <select name="father_education" class="mt-0 w-full rounded-md border-gray-300">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)<option value="{{ $edu }}" @selected(old('father_education', $student->father_education) == $edu)>{{ $edu }}</option>@endforeach
                </select>
            </div>
            {{-- Baris 2: Pekerjaan, Penghasilan, No HP --}}
            <div class="lg:col-span-4"><label class="block text-sm">Pekerjaan Ayah</label><input @input="capitalizeWords($event)" name="father_occupation" value="{{ old('father_occupation',$student->father_occupation) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-4"><label class="block text-sm">Penghasilan Ayah</label><input @input="formatIncome($event)" name="father_income" maxlength="15" value="{{ old('father_income',$student->father_income) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-4"><label class="block text-sm">No HP Ayah (max 14)</label><input name="father_phone" maxlength="14" inputmode="numeric" x-on:input="limitNum($event,14)" value="{{ old('father_phone',$student->father_phone) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
        </div>
    </div>
    
    {{-- Data Ibu --}}
    <div class="space-y-4 pt-6 border-t">
        <div class="font-semibold text-gray-700 border-b pb-2">Data Ibu</div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-6 gap-y-4">
            <div class="lg:col-span-4"><label class="block text-sm">Nama Ibu</label><input @input="capitalizeWords($event)" name="mother_name" value="{{ old('mother_name',$student->mother_name) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-3"><label class="block text-sm">NIK Ibu</label><input name="mother_nik" maxlength="16" inputmode="numeric" x-on:input="limitNum($event,16)" value="{{ old('mother_nik',$student->mother_nik) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-2"><label class="block text-sm">Thn Lahir Ibu</label><input name="mother_birth_year" maxlength="4" inputmode="numeric" x-on:input="limitNum($event,4)" value="{{ old('mother_birth_year',$student->mother_birth_year) }}" class="mt-0 w-full rounded-md border-ray-300"></div>
            <div class="lg:col-span-3"><label class="block text-sm">Pendidikan Ibu</label>
                <select name="mother_education" class="mt-0 w-full rounded-md border-gray-300">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)<option value="{{ $edu }}" @selected(old('mother_education', $student->mother_education) == $edu)>{{ $edu }}</option>@endforeach
                </select>
            </div>
            <div class="lg:col-span-4"><label class="block text-sm">Pekerjaan Ibu</label><input @input="capitalizeWords($event)" name="mother_occupation" value="{{ old('mother_occupation',$student->mother_occupation) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-4"><label class="block text-sm">Penghasilan Ibu</label><input @input="formatIncome($event)" name="mother_income" maxlength="15" value="{{ old('mother_income',$student->mother_income) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div class="lg:col-span-4"><label class="block text-sm">No HP Ibu (max 14)</label><input name="mother_phone" maxlength="14" inputmode="numeric" x-on:input="limitNum($event,14)" value="{{ old('mother_phone',$student->mother_phone) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
        </div>
    </div>
    
    {{-- Data Wali --}}
    <div x-data="{ showGuardian: {{ old('guardian_name', $student->guardian_name) ? 'true' : 'false' }} }" class="mt-6 pt-6 border-t">
        <label class="inline-flex items-center space-x-2">
            <input type="checkbox" x-model="showGuardian" class="rounded border-gray-300">
            <span class="text-sm">Isi data Wali (opsional)</span>
        </label>
        <div x-show="showGuardian" x-cloak class="mt-4 space-y-4">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-x-6 gap-y-4">
                <div class="lg:col-span-4"><label class="block text-sm">Nama Wali</label><input @input="capitalizeWords($event)" name="guardian_name" value="{{ old('guardian_name',$student->guardian_name) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-3"><label class="block text-sm">NIK Wali</label><input name="guardian_nik" maxlength="16" inputmode="numeric" x-on:input="limitNum($event,16)" value="{{ old('guardian_nik',$student->guardian_nik) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-2"><label class="block text-sm">Thn Lahir Wali</label><input name="guardian_birth_year" maxlength="4" inputmode="numeric" x-on:input="limitNum($event,4)" value="{{ old('guardian_birth_year',$student->guardian_birth_year) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-3"><label class="block text-sm">Pendidikan Wali</label>
                    <select name="guardian_education" class="mt-0 w-full rounded-md border-gray-300">
                        <option value="">-- Pilih --</option>
                        @foreach($educations as $edu)<option value="{{ $edu }}" @selected(old('guardian_education', $student->guardian_education) == $edu)>{{ $edu }}</option>@endforeach
                    </select>
                </div>
                <div class="lg:col-span-4"><label class="block text-sm">Pekerjaan Wali</label><input @input="capitalizeWords($event)" name="guardian_occupation" value="{{ old('guardian_occupation',$student->guardian_occupation) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-4"><label class="block text-sm">Penghasilan Wali</label><input @input="formatIncome($event)" name="guardian_income" maxlength="15" value="{{ old('guardian_income',$student->guardian_income) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-4"><label class="block text-sm">No HP Wali (max 14)</label><input name="guardian_phone" maxlength="14" inputmode="numeric" x-on:input="limitNum($event,14)" value="{{ old('guardian_phone',$student->guardian_phone) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
                <div class="lg:col-span-12"><label class="block text-sm">Hubungan dg Wali</label><input name="guardian_relation" value="{{ old('guardian_relation',$student->guardian_relation) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            </div>
        </div>
    </div>
    
    {{-- Alamat Orang Tua --}}
    <div class="mt-6 pt-6 border-t">
        <label class="inline-flex items-center"><input type="checkbox" x-model="parentSame" name="parent_address_same_as_student" value="1" class="rounded border-gray-300"><span class="ml-2 text-sm">Alamat Orang Tua sama dengan alamat siswa</span></label>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-4" x-show="!parentSame" x-cloak>
        <div class="col-span-full"><label class="block text-sm">Alamat (Jl./Kp.)</label><textarea name="parent_address" rows="2" class="mt-0 w-full rounded-md border-gray-300">{{ old('parent_address',$student->parent_address) }}</textarea></div>
        <div><label class="block text-sm">RT</label><input name="parent_rt" maxlength="2" value="{{ old('parent_rt',$student->parent_rt) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
        <div><label class="block text-sm">RW</label><input name="parent_rw" maxlength="2" value="{{ old('parent_rw',$student->parent_rw) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
        <div class="md:col-span-2">
            <label class="block text-sm">Cari Desa/Kecamatan/Kabupaten</label>
            <select id="parent_address_combo" placeholder="Ketik..."></select>
            <input type="hidden" name="parent_province_id" id="parent_province_id" value="{{ old('parent_province_id',$student->parent_province_id) }}">
            <input type="hidden" name="parent_regency_id"  id="parent_regency_id"  value="{{ old('parent_regency_id',$student->parent_regency_id) }}">
            <input type="hidden" name="parent_district_id" id="parent_district_id" value="{{ old('parent_district_id',$student->parent_district_id) }}">
            <input type="hidden" name="parent_village_id"  id="parent_village_id"  value="{{ old('parent_village_id',$student->parent_village_id) }}">
        </div>
    </div>

    {{-- Tombol Navigasi Form --}}
    <div class="flex items-center justify-between mt-8 border-t pt-6">
        <div class="flex items-center gap-3">
            <button type="button" @click="tab='bio'" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800">⬅ Kembali</button>
            <a href="{{ request('back') ?? url()->previous() ?? route('admin.students.index') }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm">Ke Halaman Data Siswa</a>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white">Simpan Data Ortu</button>
            <button type="button" @click="tab='school'" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white">Selanjutnya ➡</button>
        </div>
    </div>
</form>

        {{-- ================= FORM SEKOLAH ASAL ================= --}}
        <form x-show="tab==='school'" method="POST" action="{{ route('admin.students.update',$student) }}" class="space-y-6">
          @csrf @method('PUT') <input type="hidden" name="tab" value="school">
          <input type="hidden" name="back" value="{{ request('back') }}">
          <div>
            <label class="block text-sm">Cari Sekolah Asal</label>
            <select id="school_select" placeholder="Ketik nama sekolah (min. 3 huruf)"></select>
            <input type="hidden" name="source_school_ref_id" id="source_school_ref_id" value="{{ old('source_school_ref_id',$student->source_school_ref_id) }}">
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2"><label class="block text-sm">Nama Sekolah</label><input id="source_school_name" name="source_school_name" value="{{ old('source_school_name',$student->source_school_name) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm">NPSN</label><input id="source_school_npsn" name="source_school_npsn" value="{{ old('source_school_npsn',$student->source_school_npsn) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
            <div><label class="block text-sm">Nomor Ijazah</label><input name="no_ijazah" value="{{ old('no_ijazah',$student->no_ijazah) }}" class="mt-0 w-full rounded-md border-gray-300"></div>
          </div>

          {{-- Tombol Navigasi Form --}}
          <div class="flex items-center justify-between mt-8 border-t pt-6">
            <div class="flex items-center gap-3">
                <button type="button" @click="tab='parents'" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800">⬅ Kembali</button>
                <a href="{{ request('back') ?? route('admin.students.index') }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm">Ke Halaman Data Siswa</a>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white">Simpan Sekolah Asal</button>
                <button type="button" @click="tab='upload'" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white">Selanjutnya ➡</button>
            </div>
          </div>
        </form>

        {{-- ================= UPLOAD BERKAS ================= --}}
        <div x-show="tab==='upload'">
          @include('admin.students.partials.upload-partial',['student'=>$student])
          <input type="hidden" name="back" value="{{ request('back') }}">
          {{-- Tombol Navigasi --}}
           <div class="flex items-center justify-between mt-8 border-t pt-6">
            <div class="flex items-center gap-3">
                <button type="button" @click="tab='school'" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800">⬅ Kembali</button>
                <a href="{{ request('back') ?? route('admin.students.index') }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm">Ke Halaman Data Siswa</a>
            </div>
            <button type="button" @click="tab='periodic'" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white">Selanjutnya ➡</button>
          </div>
        </div>

        {{-- ================= DATA PERIODIK ================= --}}
        <div x-show="tab==='periodic'">
          <form method="POST" action="{{ route('admin.students.periodic.store',$student) }}" class="space-y-4">
            <input type="hidden" name="tab" value="periodic">
            <input type="hidden" name="back" value="{{ request('back') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
              <div>
                <label class="block text-sm">Tahun Ajaran</label>
                <select name="academic_year_id" class="mt-0 w-full rounded-md border-gray-300">
                  @foreach(\App\Models\AcademicYear::orderByDesc('start_date')->get() as $y)
                    <option value="{{ $y->id }}" @selected(optional($activeYear)->id==$y->id)>{{ $y->name }}</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="block text-sm">Semester</label>
                <select name="semester" class="mt-0 w-full rounded-md border-gray-300">
                  <option value="1">1</option><option value="2">2</option>
                </select>
              </div>
              <div>
                <label class="block text-sm">Tanggal Pengisian</label>
                <input type="date" name="fill_date" value="{{ now()->toDateString() }}" class="mt-0 w-full rounded-md border-gray-300">
              </div>
              <div><label class="block text-sm">Tinggi (cm)</label><input type="number" name="height" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Berat (kg)</label><input type="number" name="weight" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Lingkar Kepala</label><input type="number" name="head_circumference" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Jumlah Saudara</label><input type="number" name="siblings_count" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Jarak Rumah–Sekolah</label><input type="text" name="distance_to_school" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Hobi</label><input type="text" name="hobby" class="mt-0 w-full rounded-md border-gray-300"></div>
              <div><label class="block text-sm">Cita-cita</label><input type="text" name="ambition" class="mt-0 w-full rounded-md border-gray-300"></div>
            </div>
            <div class="flex justify-end">
              <button class="px-5 py-2 rounded bg-teal-600 text-white">+ Tambah/Perbarui</button>
            </div>
          </form>

          <div class="mt-6 overflow-x-auto border rounded">
            <table class="min-w-full text-sm">
              <thead class="bg-gray-100">
                 <tr><th class="px-3 py-2 text-left">TA</th><th class="px-3 py-2">Smt</th><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2">Tinggi</th><th class="px-3 py-2">Berat</th><th class="px-3 py-2">Lingkar</th><th class="px-3 py-2">Saudara</th><th class="px-3 py-2">Jarak</th><th class="px-3 py-2">Hobi</th><th class="px-3 py-2">Cita-cita</th><th class="px-3 py-2">Aksi</th></tr>
              </thead>
              <tbody class="divide-y">
                @forelse($periodics as $p)
                <tr>
                   <td class="px-3 py-1">{{ $p->academicYear->name }}</td>
                  <td class="px-3 py-1 text-center">{{ $p->semester }}</td>
                  <td class="px-3 py-1">{{ \Carbon\Carbon::parse($p->fill_date)->format('d/m/Y') }}</td>
                  <td class="px-3 py-1 text-center">{{ $p->height }}</td>
                  <td class="px-3 py-1 text-center">{{ $p->weight }}</td>
                  <td class="px-3 py-1 text-center">{{ $p->head_circumference }}</td>
                  <td class="px-3 py-1 text-center">{{ $p->siblings_count }}</td>
                  <td class="px-3 py-1">{{ $p->distance_to_school }}</td>
                  <td class="px-3 py-1">{{ $p->hobby }}</td>
                  <td class="px-3 py-1">{{ $p->ambition }}</td>
                  <td class="px-3 py-1">
                    <form method="POST" action="{{ route('admin.students.periodic.destroy',[$student,$p]) }}" onsubmit="return confirm('Hapus data ini?')">
                      @csrf @method('DELETE')
                      <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                  </td>
                </tr>
                @empty
                <tr><td colspan="11" class="px-3 py-3 text-center text-gray-500">Belum ada data periodik.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          {{-- Tombol Navigasi --}}
           <div class="flex items-center justify-between mt-8 border-t pt-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="tab='upload'" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800">⬅ Kembali</button>
                    <a href="{{ request('back') ?? route('admin.students.index') }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm">Ke Halaman Data Siswa</a>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('editStudent', () => ({
    tab: @json(session('keep_tab','bio')),
    parentSame: {{ old('parent_address_same_as_student', $student->parent_address_same_as_student) ? 'true' : 'false' }},

    // Properti & method untuk geolokasi yang ditambahkan
    geoLoading: false,
    geoMsg: '',
    geoError: false,
    getGeo() {
      if (!('geolocation' in navigator)) {
        this.geoError = true;
        this.geoMsg = 'Peramban tidak mendukung geolokasi.';
        return;
      }
      this.geoLoading = true;
      this.geoError = false;
      this.geoMsg = 'Meminta izin & mengambil posisi…';

      navigator.geolocation.getCurrentPosition(
        pos => {
          const { latitude, longitude, accuracy } = pos.coords;
          if (this.$refs.lat) this.$refs.lat.value = latitude.toFixed(6);
          if (this.$refs.lng) this.$refs.lng.value = longitude.toFixed(6);
          this.geoMsg = `✔ Lokasi terdeteksi (akurasi ±${Math.round(accuracy)} m)`;
          this.geoLoading = false;
        },
        err => {
          this.geoLoading = false;
          this.geoError = true;
          this.geoMsg = 'Gagal mendapatkan lokasi: ' + (err?.message || 'izin ditolak / timeout');
        },
        { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 }
      );
    },

    cls(t){ return this.tab===t ? 'text-indigo-700 border-b-2 border-indigo-600' : 'text-gray-600'; },
    limitNum(e, len){ e.target.value = (e.target.value || '').replace(/\D/g,'').slice(0, len); },
    
    // Fungsi untuk membuat setiap kata berawalan huruf kapital
    capitalizeWords(e) {
      const words = (e.target.value || '').toLowerCase().split(' ');
      for (let i = 0; i < words.length; i++) {
        if (words[i]) {
          words[i] = words[i][0].toUpperCase() + words[i].substr(1);
        }
      }
      e.target.value = words.join(' ');
    },
    
    // Fungsi untuk memformat input penghasilan dengan titik ribuan
    formatIncome(e) {
      let value = e.target.value.replace(/\D/g, '');
      if (!value) {
        e.target.value = '';
        return;
      }
      e.target.value = new Intl.NumberFormat('id-ID').format(value);
    },

    init(){
      if (!['bio','parents','school','upload','periodic'].includes(this.tab)) this.tab='bio';
      
      this.initAddressCombo('#address_combo', { prov:'#province_id', reg:'#regency_id', dist:'#district_id', vill:'#village_id' }, @json($addressInitial));
      this.initAddressCombo('#parent_address_combo', { prov:'#parent_province_id', reg:'#parent_regency_id', dist:'#parent_district_id', vill:'#parent_village_id' }, @json($parentAddressInitial));
      this.initSchoolSelect();
      
      this.$watch('parentSame', (v) => {
        const tsParent = document.querySelector('#parent_address_combo')?.tomselect;
        if (!tsParent) return;
        if (v) {
          ['province','regency','district','village'].forEach((k)=>{
            const sid = document.querySelector(`#${k}_id`)?.value || '';
            const pid = document.querySelector(`#parent_${k}_id`);
            if (pid) pid.value = sid;
          });
          const studentOption = document.querySelector('#address_combo')?.tomselect?.options[document.querySelector('#village_id')?.value];
          tsParent.addOption({ id: 'same', text: 'Mengikuti alamat siswa' });
          tsParent.setValue('same', true);
          tsParent.disable();
        } else {
          tsParent.enable();
          tsParent.clear();
          tsParent.clearOptions();
        }
      });
    },

    initAddressCombo(selectId, hidden, initial){
      const el = document.querySelector(selectId);
      if (!el) return;
      const ts = new TomSelect(el, {
        valueField:'id', labelField:'text', searchField:'text', maxOptions: 200,
        load:(q,cb)=>{
          if (!q || q.length < 2) return cb();
          fetch('{{ route('api.regions.combo') }}?q='+encodeURIComponent(q), {headers:{'Accept':'application/json'}})
            .then(r=>r.ok?r.json():[])
            .then(cb)
            .catch(()=>cb());
        },
        onChange:(val)=>{
          const opt = ts.options[val]; if (!opt?.meta) return;
          document.querySelector(hidden.prov).value = opt.meta.province_id || '';
          document.querySelector(hidden.reg ).value = opt.meta.regency_id  || '';
          document.querySelector(hidden.dist).value = opt.meta.district_id || '';
          document.querySelector(hidden.vill).value = opt.meta.village_id  || '';
        }
      });
      if (initial && initial.id && initial.text) {
        ts.addOption(initial);
        ts.setValue(initial.id, true);
      }
    },
    
    initSchoolSelect(){
      const el = document.querySelector('#school_select');
      if (!el || el.dataset.tsReady === '1') return;
      if (el.tomselect) { try { el.tomselect.destroy(); } catch(_){} }

      const ts = new TomSelect(el, {
        valueField: 'id', labelField: 'text', searchField: 'text', maxOptions: 200, allowEmptyOption: true,
        placeholder: el.getAttribute('placeholder') || 'Ketik nama sekolah (min. 3 huruf)',
        load: (query, callback) => {
          if (!query || query.length < 3) return callback();
          fetch(`{{ route('api.schools.search') }}?q=${encodeURIComponent(query)}`, { headers: { 'Accept':'application/json' } })
            .then(r => r.ok ? r.json() : [])
            .then(rows => callback(rows))
            .catch(() => callback());
        },
        onChange: (val) => {
          const opt = ts.options[val] || null;
          document.getElementById('source_school_name').value = opt ? (opt.text || '') : '';
          document.getElementById('source_school_npsn').value  = opt ? (opt.npsn || '') : '';
          document.getElementById('source_school_ref_id').value   = val || '';
        }
      });

      const oldRef  = document.getElementById('source_school_ref_id')?.value || '';
      const oldName = document.getElementById('source_school_name')?.value || '';
      const oldNpsn = document.getElementById('source_school_npsn')?.value || '';
      if (oldRef && oldName) {
        ts.addOption({ id: oldRef, text: oldName, npsn: oldNpsn });
        ts.setValue(oldRef, true);
      }
      el.dataset.tsReady = '1';
    },
  }));
});
</script>

</x-app-layout>
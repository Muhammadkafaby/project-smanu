{{-- Sisipkan partial ini ke formulir PPDB admin/panitia untuk menyimpan ke tabel students --}}
<div class="space-y-6">
    <h3 class="text-lg font-semibold">Data Utama (PPDB)</h3>
    <div class="grid md:grid-cols-3 gap-4">
        <x-input label="Sekolah Asal" name="source_school_name" :value="$student->source_school_name ?? old('source_school_name')" />
        <x-input label="NPSN" name="source_school_npsn" :value="$student->source_school_npsn ?? old('source_school_npsn')" />
        <x-input label="NIK" name="nik" :value="$student->nik ?? old('nik')" required />
        <x-input label="NISN" name="nisn" :value="$student->nisn ?? old('nisn')" />
        <x-input label="Nomor KK" name="kk_number" :value="$student->kk_number ?? old('kk_number')" required />
        <x-input label="Agama" name="religion" :value="$student->religion ?? old('religion')" />
    </div>
    <div class="grid md:grid-cols-3 gap-4">
        <x-input label="Nama Lengkap" name="full_name" :value="$student->full_name ?? old('full_name')" required />
        <x-select label="Jenis Kelamin" name="gender" :options="['L'=>'Laki-laki','P'=>'Perempuan']" :value="$student->gender ?? old('gender')" />
        <x-input label="HP Siswa" name="phone_student" :value="$student->phone_student ?? old('phone_student')" />
    </div>
    <div class="grid md:grid-cols-3 gap-4">
        <x-input label="Tempat Lahir" name="birth_place" :value="$student->birth_place ?? old('birth_place')" />
        <x-input label="Tanggal Lahir" type="date" name="birth_date" :value="optional($student->birth_date)->format('Y-m-d') ?? old('birth_date')" />
        <x-input label="Alamat Lengkap" name="address" :value="$student->address ?? old('address')" />
    </div>
    <div class="grid md:grid-cols-2 gap-4">
        <x-input label="Nama Ayah" name="father_name" :value="$student->father_name ?? old('father_name')" />
        <x-input label="Nama Ibu" name="mother_name" :value="$student->mother_name ?? old('mother_name')" />
        <x-input label="HP Ayah" name="phone_father" :value="$student->phone_father ?? old('phone_father')" />
        <x-input label="HP Ibu" name="phone_mother" :value="$student->phone_mother ?? old('phone_mother')" />
    </div>

    <h3 class="text-lg font-semibold pt-4">Alamat Detail</h3>
    <div class="grid md:grid-cols-3 gap-4">
        <x-input label="RT" name="rt" :value="$student->rt ?? old('rt')" />
        <x-input label="RW" name="rw" :value="$student->rw ?? old('rw')" />
        <x-input label="Dusun" name="hamlet" :value="$student->hamlet ?? old('hamlet')" />
        <x-input label="Desa/Kelurahan" name="village" :value="$student->village ?? old('village')" />
        <x-input label="Kecamatan" name="subdistrict" :value="$student->subdistrict ?? old('subdistrict')" />
        <x-input label="Kode Pos" name="postal_code" :value="$student->postal_code ?? old('postal_code')" />
        <x-input label="Lintang" name="lat" :value="$student->lat ?? old('lat')" />
        <x-input label="Bujur" name="lng" :value="$student->lng ?? old('lng')" />
    </div>
    <div class="grid md:grid-cols-3 gap-4">
        <x-input label="Tempat Tinggal" name="residence" :value="$student->residence ?? old('residence')" />
        <x-input label="Moda Transportasi" name="transport_mode" :value="$student->transport_mode ?? old('transport_mode')" />
        <x-input label="Anak ke-" name="birth_order" :value="$student->birth_order ?? old('birth_order')" />
    </div>
    <div class="grid md:grid-cols-3 gap-4">
        <x-checkbox label="Penerima KPS/PKH" name="kps_recipient" :checked="$student->kps_recipient ?? old('kps_recipient')" />
        <x-checkbox label="Punya KIP" name="has_kip" :checked="$student->has_kip ?? old('has_kip')" />
        <x-checkbox label="Tetap menerima PIP?" name="will_receive_pip" :checked="$student->will_receive_pip ?? old('will_receive_pip')" />
    </div>
</div>

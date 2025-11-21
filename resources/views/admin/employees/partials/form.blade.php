@php
    /** @var \App\Models\Employee|null $employee */
    $isEdit = isset($employee) && $employee?->exists;
    $schoolId = current_school_id();
    $myEmployment = $isEdit
        ? $employee->activeEmployments()->where('school_id',$schoolId)->first()
        : null;
    $primary = $isEdit ? $employee->primaryEmployment()->first() : null;
    $hasPrimaryElsewhere = $primary && (int)$primary->school_id !== (int)$schoolId;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    {{-- Identitas --}}
    <div>
        <label class="block text-sm font-medium">Gelar Depan</label>
        <input type="text" name="title_prefix" value="{{ old('title_prefix', $employee->title_prefix ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('title_prefix')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium">Nama Lengkap <span class="text-red-600">*</span></label>
        <input type="text" name="full_name" required
               value="{{ old('full_name', $employee->full_name ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('full_name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Gelar Belakang</label>
        <input type="text" name="title_suffix" value="{{ old('title_suffix', $employee->title_suffix ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('title_suffix')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Identitas unik --}}
    <div>
        <label class="block text-sm font-medium">NIK <span class="text-gray-400 text-xs">(wajib saat tambah)</span></label>
        <input type="text" name="nik" {{ $isEdit ? 'readonly' : '' }}
               value="{{ old('nik', $employee->nik ?? '') }}"
               class="mt-1 w-full rounded border-gray-300 {{ $isEdit ? 'bg-gray-100' : '' }}">
        @error('nik')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">NUPTK</label>
        <input type="text" name="nuptk" value="{{ old('nuptk', $employee->nuptk ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('nuptk')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Jenis GTK</label>
        <select name="position" class="mt-1 w-full rounded border-gray-300">
            <option value="">-- Pilih Jenis GTK --</option>
            <option value="Kepala Sekolah" @selected(old('position', $employee->position ?? '') == 'Kepala Sekolah')>Kepala Sekolah</option>
            <option value="Guru" @selected(old('position', $employee->position ?? '') == 'Guru')>Guru</option>
            <option value="Tenaga Administrasi Sekolah" @selected(old('position', $employee->position ?? '') == 'Tenaga Administrasi Sekolah')>Tenaga Administrasi Sekolah</option>
        </select>
        @error('position')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Lahir & Kontak --}}
    <div>
        <label class="block text-sm font-medium">Tempat Lahir</label>
        <input type="text" name="birth_place" value="{{ old('birth_place', $employee->birth_place ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('birth_place')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Tanggal Lahir</label>
        <input type="date" name="birth_date"
               value="{{ old('birth_date', optional($employee->birth_date ?? null)->toDateString()) }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('birth_date')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    @php
        $religions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Khonghucu'];
    @endphp
    <div>
        <label class="block text-sm font-medium">Agama</label>
        <select name="religion" class="mt-1 w-full rounded border-gray-300">
            <option value="">-- Pilih Agama --</option>
            @foreach($religions as $religion)
                <option value="{{ $religion }}" @selected(old('religion', $employee->religion ?? '') == $religion)>{{ $religion }}</option>
            @endforeach
        </select>
        @error('religion')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">Jenis Kelamin</label>
        <select name="gender" class="mt-1 w-full rounded border-gray-300">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('gender', $employee->gender ?? '')==='L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $employee->gender ?? '')==='P')>Perempuan</option>
        </select>
        @error('gender')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium">No. HP</label>
        <input type="text" name="phone_number" value="{{ old('phone_number', $employee->phone_number ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('phone_number')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    {{-- Alamat --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium">Nama Jalan / Dusun</label>
        <input type="text" name="street_name" value="{{ old('street_name', $employee->street_name ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('street_name')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">RT</label>
        <input type="text" name="rt" value="{{ old('rt', $employee->rt ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('rt')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium">RW</label>
        <input type="text" name="rw" value="{{ old('rw', $employee->rw ?? '') }}"
               class="mt-1 w-full rounded border-gray-300">
        @error('rw')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
    </div>


    {{-- ================= ALAMAT (TomSelect bertingkat) ================= --}}
<div class="md:col-span-2">
    <label class="block text-sm font-medium mb-2">Alamat (sesuai KK)</label>

    {{-- Hidden inputs: inilah yang DIKIRIM ke server sebagai TEKS --}}
    <input type="hidden" name="province" id="emp_province_name" value="{{ old('province', $employee->province ?? '') }}">
    <input type="hidden" name="regency"  id="emp_regency_name"  value="{{ old('regency',  $employee->regency ?? '') }}">
    <input type="hidden" name="district" id="emp_district_name" value="{{ old('district', $employee->district ?? '') }}">
    <input type="hidden" name="village"  id="emp_village_name"  value="{{ old('village',  $employee->village ?? '') }}">

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm text-gray-700">Provinsi <span class="text-red-600">*</span></label>
            <select id="emp_province_id" placeholder="Cari provinsi…"></select>
            <small class="text-xs text-gray-500">
                Tersimpan sebagai teks: <span id="emp_province_hint">{{ old('province',$employee->province ?? '-') }}</span>
            </small>
            @error('province')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-700">Kabupaten/Kota <span class="text-red-600">*</span></label>
            <select id="emp_regency_id" placeholder="Pilih kab/kota…"></select>
            <small class="text-xs text-gray-500">
                Tersimpan sebagai teks: <span id="emp_regency_hint">{{ old('regency',$employee->regency ?? '-') }}</span>
            </small>
            @error('regency')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-700">Kecamatan <span class="text-red-600">*</span></label>
            <select id="emp_district_id" placeholder="Pilih kecamatan…"></select>
            <small class="text-xs text-gray-500">
                Tersimpan sebagai teks: <span id="emp_district_hint">{{ old('district',$employee->district ?? '-') }}</span>
            </small>
            @error('district')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm text-gray-700">Desa/Kelurahan <span class="text-red-600">*</span></label>
            <select id="emp_village_id" placeholder="Pilih desa/kelurahan…"></select>
            <small class="text-xs text-gray-500">
                Tersimpan sebagai teks: <span id="emp_village_hint">{{ old('village',$employee->village ?? '-') }}</span>
            </small>
            @error('village')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
</div>

    {{-- Foto --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium">Foto</label>
        <input type="file" name="photo" accept="image/*" class="mt-1">
        @error('photo')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        @if($isEdit && $employee->photo_path)
            <div class="mt-2">
                <img src="{{ Storage::disk('public')->url($employee->photo_path) }}" class="h-20 rounded">
            </div>
        @endif
    </div>

    {{-- Penempatan di SEKOLAH INI --}}
    <div class="md:col-span-2 border-t pt-4 mt-2">
        <h3 class="font-semibold">Penempatan di Sekolah Ini</h3>

        @if($hasPrimaryElsewhere)
            <div class="mt-2 p-3 rounded bg-yellow-100 text-yellow-900 text-sm">
                Pegawai ini sudah memiliki <strong>Sekolah Induk</strong> di tempat lain.
                Status Induk tidak dapat diambil alih dari sekolah ini.
            </div>
        @endif

        <div class="mt-2 flex items-center gap-6">
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="is_primary" value="1"
                    @disabled($hasPrimaryElsewhere)
                    @checked(old('is_primary',
                        ($myEmployment?->is_primary ?? false))==true)>
                <span>Induk</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="is_primary" value="0"
                    @checked(old('is_primary',
                        ($myEmployment?->is_primary ?? false))==false)>
                <span>Non-Induk</span>
            </label>
        </div>

        <div class="mt-3">
            <label class="block text-sm font-medium">Tanggal Mulai Tugas</label>
            <input type="date" name="start_date"
                   value="{{ old('start_date',
                        $myEmployment?->start_date ? \Illuminate\Support\Carbon::parse($myEmployment->start_date)->toDateString() : now()->toDateString()
                   ) }}"
                   class="mt-1 rounded border-gray-300"
                   @disabled($myEmployment)>
            <p class="text-xs text-gray-500 mt-1">
                @if($myEmployment)
                    Sudah ada penempatan aktif sejak {{ \Illuminate\Support\Carbon::parse($myEmployment->start_date)->format('d/m/Y') }}.
                    Ubah tanggal mulai tidak tersedia; akhiri penempatan jika diperlukan.
                @else
                    Kosongkan untuk memakai tanggal hari ini.
                @endif
            </p>
        </div>
    </div>
</div>

<div class="mt-6 flex justify-end gap-2">
    @php
        // Siapkan parameter query untuk tombol Batal
        $cancelParams = [];
        if (request('page')) $cancelParams['page'] = request('page');
        if (request('q')) $cancelParams['q'] = request('q');
    @endphp
    <a href="{{ route('admin.employees.index', $cancelParams) }}" class="px-4 py-2 rounded border">Batal</a>
    <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Simpan</button>
</div>


@push('scripts')
<script>
// --- util umum ---
const _json = (u,q='') => fetch(q?`${u}?q=${encodeURIComponent(q)}`:u,{headers:{'Accept':'application/json'}}).then(r=>r.ok?r.json():[]);
const _toOptions = (arr)=> (arr||[]).map(o=>({ id: String(o.id ?? o.value ?? o.code ?? ''), text: (o.text ?? o.name ?? o.label ?? '').trim() }));
const _norm = s => (s||'').toString().trim().toLowerCase();

const _ts = (selector, cfg={})=>{
  const el = document.querySelector(selector);
  if (!el) return null;
  if (el.tomselect) return el.tomselect;
  return new TomSelect(el, Object.assign({
    valueField:'id', labelField:'text', searchField:'text',
    allowEmptyOption:true, maxOptions:200,
    placeholder: el.getAttribute('placeholder') || '-- pilih --'
  }, cfg));
};

const _setName = (hiddenId, hintId, ts, val)=>{
  const opt = ts?.options?.[val] || null;
  const label = opt ? (opt.text || '') : '';
  const hid = document.getElementById(hiddenId);
  if (hid) hid.value = label || '';
  const hint = document.getElementById(hintId);
  if (hint) hint.textContent = label || '-';
};

document.addEventListener('DOMContentLoaded', async () => {
  // Inisialisasi-ke-4 select
  const prov = _ts('#emp_province_id', {
    load: async (q, cb) => {
      try { cb(_toOptions(await _json('{{ route('api.regions.provinces') }}', q))); }
      catch(e){ console.error(e); cb(); }
    }
  });

  const reg  = _ts('#emp_regency_id', {
    load: async (q, cb) => {
      const pid = prov?.getValue(); if (!pid) return cb();
      try { cb(_toOptions(await _json(`/api/regions/regencies/${pid}`, q))); }
      catch(e){ console.error(e); cb(); }
    }
  });

  const dist = _ts('#emp_district_id', {
    load: async (q, cb) => {
      const rid = reg?.getValue(); if (!rid) return cb();
      try { cb(_toOptions(await _json(`/api/regions/districts/${rid}`, q))); }
      catch(e){ console.error(e); cb(); }
    }
  });

  const vill = _ts('#emp_village_id', {
    load: async (q, cb) => {
      const did = dist?.getValue(); if (!did) return cb();
      try { cb(_toOptions(await _json(`/api/regions/villages/${did}`, q))); }
      catch(e){ console.error(e); cb(); }
    }
  });

  // Chain disable/enabled
  [reg,dist,vill].forEach(t=>t?.disable());
  const seq = [prov,reg,dist,vill];
  const clearDown = (from) => {
    const i = seq.indexOf(from);
    for (let k=i+1; k<seq.length; k++){
      const t = seq[k]; t?.clear(); t?.clearOptions(); t?.disable();
    }
  };

  prov?.on('change', v=>{ clearDown(prov); if (v) reg?.enable(); _setName('emp_province_name','emp_province_hint',prov,v); });
  reg ?.on('change', v=>{ clearDown(reg ); if (v) dist?.enable(); _setName('emp_regency_name' ,'emp_regency_hint' ,reg ,v); });
  dist?.on('change', v=>{ clearDown(dist); if (v) vill?.enable(); _setName('emp_district_name','emp_district_hint',dist,v); });
  vill?.on('change', v=>{ _setName('emp_village_name','emp_village_hint',vill,v); });

  // ======== PREFILL BERDASARKAN TEKS TERSIMPAN (MODE EDIT) ========
  // Kita ambil teks lama dari hidden inputs lalu resolve ke ID secara berantai.
  const saved = {
    prov: document.getElementById('emp_province_name')?.value || '',
    reg : document.getElementById('emp_regency_name') ?.value || '',
    dist: document.getElementById('emp_district_name')?.value || '',
    vill: document.getElementById('emp_village_name') ?.value || '',
  };

  const hasAny = Object.values(saved).some(v => (v||'').trim() !== '');
  if (hasAny) {
    try {
      // 1) Province
      if (saved.prov) {
        const provList = _toOptions(await _json('{{ route('api.regions.provinces') }}'));
        const foundProv = provList.find(x => _norm(x.text) === _norm(saved.prov));
        if (foundProv) {
          prov.addOption(foundProv);
          prov.setValue(foundProv.id, true);
          reg?.enable();
          _setName('emp_province_name','emp_province_hint',prov,foundProv.id);

          // 2) Regency
          if (saved.reg) {
            const regList = _toOptions(await _json(`/api/regions/regencies/${foundProv.id}`));
            const foundReg = regList.find(x => _norm(x.text) === _norm(saved.reg));
            if (foundReg) {
              reg.addOption(foundReg);
              reg.setValue(foundReg.id, true);
              dist?.enable();
              _setName('emp_regency_name','emp_regency_hint',reg,foundReg.id);

              // 3) District
              if (saved.dist) {
                const distList = _toOptions(await _json(`/api/regions/districts/${foundReg.id}`));
                const foundDist = distList.find(x => _norm(x.text) === _norm(saved.dist));
                if (foundDist) {
                  dist.addOption(foundDist);
                  dist.setValue(foundDist.id, true);
                  vill?.enable();
                  _setName('emp_district_name','emp_district_hint',dist,foundDist.id);

                  // 4) Village
                  if (saved.vill) {
                    const villList = _toOptions(await _json(`/api/regions/villages/${foundDist.id}`));
                    const foundVill = villList.find(x => _norm(x.text) === _norm(saved.vill));
                    if (foundVill) {
                      vill.addOption(foundVill);
                      vill.setValue(foundVill.id, true);
                      _setName('emp_village_name','emp_village_hint',vill,foundVill.id);
                    }
                  }
                }
              }
            }
          }
        }
      }
    } catch (e) {
      console.warn('Prefill alamat gagal (akan dibiarkan kosong):', e);
    }
  }
});
</script>
@endpush



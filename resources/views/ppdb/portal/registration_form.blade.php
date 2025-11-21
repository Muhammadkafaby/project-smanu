<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Biodata & Formulir Pendaftaran</h2>
    </x-slot>

    <div class="space-y-8">
            {{-- BAGIAN 1: HEADER DATA SISWA --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                 <div class="p-6 text-gray-900 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <p class="text-xs text-gray-500">Nama Lengkap</p>
                        <p class="font-semibold">{{ $student->full_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Tempat, Tgl Lahir</p>
                        <p class="font-semibold">{{ $student->birth_place ?? '-' }}, {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->isoFormat('D MMM YYYY') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Jenis Kelamin</p>
                        <p class="font-semibold">{{ $student->gender == 'L' ? 'Laki-laki' : ($student->gender == 'P' ? 'Perempuan' : '-') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Agama</p>
                        <p class="font-semibold">{{ $student->religion ?? '-' }}</p>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <p class="text-xs text-gray-500">Nomor Pendaftaran</p>
                        <p class="font-semibold font-mono">{{ $student->ppdbRegistration?->registration_number ?? '(Belum Ada)' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-semibold">{{ $student->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Nomor Whatsapp</p>
                        <p class="font-semibold">{{ $student->phone_student ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Pilihan Jurusan</p>
                        <p class="font-semibold">{{ $student->ppdbRegistration?->major?->name ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- BAGIAN 2: FORMULIR DENGAN SATU x-data UTAMA --}}
            <div x-data="formHandler()">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        @if (session('success'))
                            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                                <strong class="font-bold">Sukses!</strong> <span class="block sm:inline">{!! session('success') !!}</span>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                                <strong class="font-bold">Oops! Terjadi kesalahan.</strong> <span class="block sm:inline">Silakan periksa kembali isian Anda pada semua tab.</span>
                            </div>
                        @endif

                        <div class="border-b border-gray-200 mb-6">
                            <nav class="-mb-px flex space-x-8 overflow-x-auto" aria-label="Tabs">
                                <button type="button" @click="currentStep = 1" :class="{'border-indigo-500 text-indigo-600': currentStep === 1, 'border-transparent text-gray-500': currentStep !== 1}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">1. Biodata & Alamat<span class="text-red-600">*</span></button>
                                <button type="button" @click="currentStep = 2" :class="{'border-indigo-500 text-indigo-600': currentStep === 2, 'border-transparent text-gray-500': currentStep !== 2}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">2. Asal Sekolah<span class="text-red-600">*</span></button>
                                <button type="button" @click="currentStep = 3" :class="{'border-indigo-500 text-indigo-600': currentStep === 3, 'border-transparent text-gray-500': currentStep !== 3}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">3. Data Orang Tua<span class="text-red-600">*</span></button>
                                <button type="button" @click="currentStep = 4" :class="{'border-indigo-500 text-indigo-600': currentStep === 4, 'border-transparent text-gray-500': currentStep !== 4}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">4. Unggah Dokumen</button>
                            </nav>
                        </div>

                        {{-- Tambah x-ref agar bisa di-submit dari Alpine dengan action berbeda --}}
                        <form x-ref="theForm" @submit.prevent="submitting = true; $el.submit()" action="{{ route('ppdb.portal.form.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="active_step" x-model="currentStep">
                            <div x-show="currentStep === 1">@include('ppdb.portal.partials.form-bio-data')</div>
                            <div x-show="currentStep === 2">@include('ppdb.portal.partials.form-school')</div>
                            <div x-show="currentStep === 3">@include('ppdb.portal.partials.form-parents')</div>
                            <div x-show="currentStep === 4">@include('ppdb.portal.partials.form-upload')</div>

                            <div class="flex justify-between items-center pt-8 mt-8 border-t">
                                <button type="button" x-show="currentStep > 1" @click="currentStep--" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Kembali</button>
                                <div class="flex items-center space-x-4">
                                    <span x-text="`Langkah ${currentStep} dari 4`" class="text-sm text-gray-500"></span>
                                    <button type="button" x-show="currentStep < 4" @click="currentStep++" class="px-6 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">Lanjut</button>

                                    {{-- === Dua tombol submit terpisah (tidak mengubah skrip tom-select) === --}}
                                    <button
                                        type="button"
                                        :disabled="submitting"
                                        @click="submitAs('draft')"
                                        class="px-6 py-2 text-sm font-medium text-white bg-gray-700 rounded-md hover:bg-gray-800 disabled:bg-gray-400">
                                        <span x-show="!submitting">Simpan sebagai Draf</span>
                                        <span x-show="submitting">Memproses…</span>
                                    </button>

                                    <button
                                        type="button"
                                        x-show="currentStep === 4"
                                        :disabled="submitting"
                                        @click="submitAs('submit')"
                                        class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 disabled:bg-blue-400">
                                        <span x-show="!submitting">Konfirmasi Pendaftaran</span>
                                        <span x-show="submitting">Memproses…</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('formHandler', () => ({

    // STATE
    _inited: false,
    currentStep: 1,
    submitting: false,
    parentAddressSameAsStudent: {{ old('parent_address_same_as_student', $student->parent_address_same_as_student) ? 'true':'false' }},

    // >>>> METHOD BARU: switch action form & submit (tanpa mengubah skrip tom-select)
    submitAs(mode) {
      this.submitting = true;
      const f = this.$refs.theForm;
      // pilih route berdasarkan tombol
      f.action = (mode === 'submit')
        ? @json(route('ppdb.portal.form.submit'))
        : @json(route('ppdb.portal.form.store'));
      // submit native agar tidak bentrok dengan @submit.prevent
      f.submit();
    },

    // DATA AWAL DARI SERVER (ID + TEXT kalau ada)
    initialData: {
      // siswa
      prov_id : '{{ old('province_id',  $student->province_id) }}',
      prov_txt: '{{ optional($student->province)->name }}',
      reg_id  : '{{ old('regency_id',  $student->regency_id) }}',
      reg_txt : '{{ optional($student->regency)->name }}',
      dist_id : '{{ old('district_id',  $student->district_id) }}',
      dist_txt: '{{ optional($student->district)->name }}',
      vill_id : '{{ old('village_id',  $student->village_id) }}',
      vill_txt: '{{ optional($student->village)->name }}',

      // orang tua (perhatikan *_id)
      p_prov_id : '{{ old('parent_province_id',  $student->parent_province_id) }}',
      p_prov_txt: '{{ optional($student->parentProvince)->name }}',
      p_reg_id  : '{{ old('parent_regency_id',   $student->parent_regency_id) }}',
      p_reg_txt : '{{ optional($student->parentRegency)->name }}',
      p_dist_id : '{{ old('parent_district_id',  $student->parent_district_id) }}',
      p_dist_txt: '{{ optional($student->parentDistrict)->name }}',
      p_vill_id : '{{ old('parent_village_id',   $student->parent_village_id) }}',
      p_vill_txt: '{{ optional($student->parentVillage)->name }}',
    },

    async init () {
      if (this._inited) return; this._inited = true;

      // pindah tab saat error validasi
      const err = @json($errors->keys());
      const eParents = ['father_name','mother_name','guardian_name','parent_province_id','parent_address'];
      const eSchool  = ['source_school_ref_id','source_school_name','major_id'];
      const eBio     = ['full_name','gender','nik','kk_number','birth_place','birth_date','religion','address','province_id','regency_id','district_id','village_id'];
      if (err.some(k=>eParents.includes(k))) this.currentStep=3;
      else if (err.some(k=>eSchool.includes(k))) this.currentStep=2;
      else if (err.some(k=>eBio.includes(k))) this.currentStep=1;
      else {
    // ⬇️ jika tidak ada error, kembalikan ke step terakhir yang disimpan
        const keep = @json(session('keep_step'));
        if (keep && Number(keep)>=1 && Number(keep)<=4) this.currentStep = Number(keep);
      }

      this.initSchoolSelect();
      await this.initAddressChain('student');
      await this.initAddressChain('parent');
    },

    // -------- helpers
    createTomSelect(selector, config){
      const el = document.querySelector(selector);
      if (!el) return null;
      if (el.tomselect) return el.tomselect;
      return new TomSelect(el, Object.assign({
        allowEmptyOption: true,
        valueField: 'id', labelField: 'text', searchField: 'text',
        placeholder: el.getAttribute('placeholder') || '-- pilih --',
        maxOptions: 200
      }, config||{}));
    },
    fetchJson(url, q=''){
      const u = q ? `${url}?q=${encodeURIComponent(q)}` : url;
      return fetch(u, {headers:{'Accept':'application/json'}}).then(r=>r.ok?r.json():[]);
    },
    // jika text kosong tapi id ada → ambil label per-ID
    async ensureLabel(kind, data){
      if (!data?.id || data.text) return data;
      const map = {
        prov: '/api/regions/province/{id}',
        reg : '/api/regions/regency/{id}',
        dist: '/api/regions/district/{id}',
        vill: '/api/regions/village/{id}',
      };
      const res = await this.fetchJson(map[kind].replace('{id}', data.id));
      return { id: data.id, text: (res?.name || res?.text || data.id) };
    },

    // -------- sekolah (TIDAK DIUBAH)
    initSchoolSelect() {
      const el = document.querySelector('#school-select');
      if (!el) return;

      let ts;
      try {
        ts = new TomSelect(el, {
          valueField: 'id',
          labelField: 'text',
          searchField: 'text',
          create: true,
          load: async (query, callback) => {
            try {
              if (!query || query.length < 3) return callback();
              const res = await fetch(`{{ route('api.schools.search') }}?q=${encodeURIComponent(query)}`);
              callback(await res.json());
            } catch (e) {
              console.error('School search failed:', e);
              callback();
            }
          },
          onChange: (value) => {
            const selected  = ts?.options?.[value];
            const inputName = document.getElementById('source_school_name');
            const inputRef  = document.getElementById('source_school_ref_id');
            const inputNpsn = document.getElementById('source_school_npsn');

            if (inputName) inputName.value = selected ? selected.text : (value || '');
            if (inputRef)  inputRef.value  = selected ? value : '';
            if (inputNpsn) inputNpsn.value = selected?.npsn || '';
          }
        });
      } catch (e) {
        console.error('TomSelect init failed:', e);
        return;
      }

      // Preload nilai lama (kalau ada)
      const oldRef  = document.getElementById('source_school_ref_id')?.value;
      const oldName = document.getElementById('source_school_name')?.value;
      if (oldRef && oldName) {
        ts.addOption({ id: oldRef, text: oldName });
        ts.setValue(oldRef, true);
      }
    },

    // -------- alamat bertingkat (TIDAK DIUBAH)
    async initAddressChain(who){
      const isParent = (who==='parent');

      const sel = isParent ? {
        prov:'#parent_province_id', reg:'#parent_regency_id', dist:'#parent_district_id', vill:'#parent_village_id'
      } : {
        prov:'#province_id', reg:'#regency_id', dist:'#district_id', vill:'#village_id'
      };

      const init = isParent ? {
        prov: {id:this.initialData.p_prov_id , text:this.initialData.p_prov_txt },
        reg : {id:this.initialData.p_reg_id  , text:this.initialData.p_reg_txt  },
        dist: {id:this.initialData.p_dist_id , text:this.initialData.p_dist_txt },
        vill: {id:this.initialData.p_vill_id , text:this.initialData.p_vill_txt },
      } : {
        prov: {id:this.initialData.prov_id , text:this.initialData.prov_txt },
        reg : {id:this.initialData.reg_id  , text:this.initialData.reg_txt  },
        dist: {id:this.initialData.dist_id , text:this.initialData.dist_txt },
        vill: {id:this.initialData.vill_id , text:this.initialData.vill_txt },
      };

      // pastikan label ada
      init.prov = await this.ensureLabel('prov', init.prov);
      init.reg  = await this.ensureLabel('reg',  init.reg);
      init.dist = await this.ensureLabel('dist', init.dist);
      init.vill = await this.ensureLabel('vill', init.vill);

      const provTs = this.createTomSelect(sel.prov, {
        load: (q, cb)=> this.fetchJson('{{ route('api.regions.provinces') }}', q).then(cb)
      });
      const regTs  = this.createTomSelect(sel.reg, {
        load: (q, cb)=> this.fetchJson(`/api/regions/regencies/${provTs.getValue()}`, q).then(cb)
      });
      const distTs = this.createTomSelect(sel.dist, {
        load: (q, cb)=> this.fetchJson(`/api/regions/districts/${regTs.getValue()}`, q).then(cb)
      });
      const villTs = this.createTomSelect(sel.vill, {
        load: (q, cb)=> this.fetchJson(`/api/regions/villages/${distTs.getValue()}`, q).then(cb)
      });

      [regTs, distTs, villTs].forEach(ts=>ts.disable());

      const clearDown = (fromTs) => {
        const seq = [provTs, regTs, distTs, villTs];
        const idx = seq.indexOf(fromTs);
        for (let i=idx+1; i<seq.length; i++){
          const ts = seq[i]; ts.clear(); ts.clearOptions(); ts.disable();
        }
      };

      provTs.on('change', v=>{ clearDown(provTs); if (v) regTs.enable(); });
      regTs.on('change',  v=>{ clearDown(regTs ); if (v) distTs.enable(); });
      distTs.on('change', v=>{ clearDown(distTs); if (v) villTs.enable(); });

      const setIfAny = (ts, data) => {
        if (!data?.id) return;
        ts.addOption({id:data.id, text:data.text || data.id});
        ts.setValue(data.id, true);
        ts.enable();
      };
      setIfAny(provTs, init.prov);
      if (init.prov?.id)   setIfAny(regTs,  init.reg);
      if (init.reg?.id)    setIfAny(distTs, init.dist);
      if (init.dist?.id)   setIfAny(villTs, init.vill);

      if (isParent){
        const toggle = (on) => [provTs,regTs,distTs,villTs].forEach(ts => ts?.setDisabled(on));
        const copyFromStudent = ()=>{
          const S = {
            prov: document.querySelector('#province_id')?.tomselect,
            reg : document.querySelector('#regency_id')?.tomselect,
            dist: document.querySelector('#district_id')?.tomselect,
            vill: document.querySelector('#village_id')?.tomselect,
          };
          if (!S.prov) return;
          const copy = (src, dst) => {
            const val = src.getValue();
            if (!val) return;
            const opt = src.options[val] || {id:val, text:val};
            dst.addOption({id:opt.id, text:opt.text});
            dst.setValue(opt.id, true);
          };
          copy(S.prov, provTs);
          copy(S.reg , regTs );
          copy(S.dist, distTs);
          copy(S.vill, villTs);
        };
        toggle(this.parentAddressSameAsStudent);
        if (this.parentAddressSameAsStudent) copyFromStudent();
        this.$watch('parentAddressSameAsStudent', (v)=>{
          toggle(v);
          if (v) copyFromStudent();
        });
      }
    },

  }));
});
</script>
@endpush
</x-app-layout>

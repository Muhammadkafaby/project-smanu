<x-guest-layout>
    @php
      // Mengambil data yang sudah disiapkan oleh controller
      $schools = $schools ?? collect();
      $selectedId = $selectedId ?? $schools->first()?->id;
      $ppdbYearName = $ppdbYear?->name ?? '';

      // Mengubah data ke format array yang mudah dibaca oleh JavaScript
      $schoolsJsArr = $schools->map(function ($school) use ($ppdbYear) {
          $info = null;
          $media = collect();

          if ($ppdbYear) {
              $info = DB::table('school_admissions')
                  ->where('school_id', $school->id)
                  ->where('academic_year_id', $ppdbYear->id)
                  ->where('is_active', true)
                  ->value('info_html');
          }
          if (!$info) {
              $info = $school->admission_info;
          }

          if ($ppdbYear) {
              $media = DB::table('school_admission_media')
                  ->where('school_id', $school->id)
                  ->where('academic_year_id', $ppdbYear->id)
                  ->where('is_active', true)
                  ->orderBy('sort_order')->orderBy('id')
                  ->get();
          }
          if ($media->isEmpty()) {
              $media = DB::table('school_admission_media')
                  ->where('school_id', $school->id)
                  ->whereNull('academic_year_id')
                  ->where('is_active', true)
                  ->orderBy('sort_order')->orderBy('id')
                  ->get();
          }

          return [
              'id' => $school->id,
              'name' => $school->name,
              'info' => $info,
              'media' => $media->map(fn($m) => ['url' => asset(ltrim($m->file_path, '/'))])
          ];
      })->values();
    @endphp

    <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div 
        class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:items-start"
        x-data="{
            schools: {{ Js::from($schoolsJsArr) }},
            sel: '{{ $selectedId }}',
            idx: 0,
            timer: null,
            get currentSchool() { return this.schools.find(s => s.id == this.sel) || { media: [], info: '' }; },
            get media() { return this.currentSchool.media || []; },
            startSlider() {
                this.stopSlider();
                if (this.media.length > 1) {
                    this.timer = setInterval(() => { this.idx = (this.idx + 1) % this.media.length; }, 4000);
                }
            },
            stopSlider() {
                if(this.timer) clearInterval(this.timer);
            }
        }"
        x-init="startSlider(); $watch('sel', () => { idx = 0; startSlider(); })"
      >
        {{-- PANEL INFORMASI (Kiri) --}}
        <div class="bg-white rounded-xl shadow p-5 lg:p-6 lg:col-span-8">
          
          <template x-if="!currentSchool.info">
            <div>
              <h2 class="text-xl font-semibold mb-1">
                Informasi Pendaftaran Calon Siswa Baru
                @if($ppdbYearName)
                  Tahun Ajaran {{ $ppdbYearName }}
                @endif
              </h2>
              <p class="text-sm text-gray-600 mb-3" x-text="currentSchool.name || '—'"></p>
            </div>
          </template>
          
          {{-- INFORMASI HTML --}}
          <div class="prose max-w-none" x-html="currentSchool.info || '<p class=\'text-sm text-gray-500\'>Informasi pendaftaran belum tersedia.</p>'">
          </div>
        </div>

        {{-- Kolom Kanan: Wrapper untuk Form dan Slider --}}
        <div class="lg:col-span-4 space-y-8">
            {{-- PANEL FORM --}}
            <div class="bg-white rounded-xl shadow p-5 lg:p-6">
              <h2 class="text-xl font-semibold mb-4">Formulir Pendaftaran Akun</h2>
              
              <form method="POST" action="{{ route('ppdb.register.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="school_id" :value="sel">

                <div>
                  <label class="block text-sm font-medium mb-1">Sekolah Tujuan</label>
                  <select x-model="sel" class="w-full border rounded-md px-3 py-2 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                    @foreach($schools as $s)
                      <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div>
                  <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                  <input type="text" name="name" class="w-full border rounded-md px-3 py-2 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('name') }}" required>
                  @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                  <label class="block text-sm font-medium mb-1">Email</label>
                  <input type="email" name="email" class="w-full border rounded-md px-3 py-2 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" value="{{ old('email') }}" required>
                  @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded-md px-3 py-2 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <p class="text-xs text-gray-500 mt-1">Min. 8 karakter.</p>
                    @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                  </div>
                  <div>
                    <label class="block text-sm font-medium mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded-md px-3 py-2 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
                  </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg px-4 py-2.5">
                  Daftar
                </button>

                <p class="text-center text-sm text-gray-600">
                  Sudah punya akun?
                  <a class="text-indigo-600 hover:underline" href="{{ route('login') }}">Masuk di sini</a>
                </p>
              </form>
            </div>

            {{-- Panel Slider --}}
            <div class="bg-white rounded-xl shadow p-5 lg:p-6">
                <h3 class="text-lg font-semibold mb-3">Galeri Sekolah</h3>
                {{-- ✅ PERBAIKAN DI SINI:
                     - Logika slidernya dipindahkan ke dalam div ini.
                     - Kotak abu-abu akan selalu tampil.
                --}}
                <div class="relative overflow-hidden rounded-lg bg-gray-100 h-48">
                    {{-- Pesan "Belum ada media" akan tampil jika array media kosong --}}
                    <template x-if="media.length === 0">
                        <div class="absolute inset-0 flex items-center justify-center text-sm text-gray-500">
                            Belum ada media
                        </div>
                    </template>
                    
                    {{-- Gambar slider hanya akan dibuat jika array media ada isinya --}}
                    <template x-for="(m, i) in media" :key="i">
                        <div 
                            x-show="idx === i" 
                            class="absolute inset-0 w-full h-full"
                            x-transition:enter="transition ease-in-out duration-500"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in-out duration-500"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                        >
                            <img :src="m.url" class="w-full h-full object-cover">
                        </div>
                    </template>
                </div>
            </div>
        </div>

      </div>
    </div>
</x-guest-layout>
<div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
  <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-6">Unggah Dokumen Persyaratan</h3>

  @php
    $documents = [
      'path_pas_foto'   => 'Pas Foto 3x4',
      'path_akte'       => 'Akta Kelahiran',
      'path_kk'         => 'Kartu Keluarga',
      'path_kelulusan'  => 'Surat Keterangan Lulus/Ijazah',
      'path_ket_sehat'  => 'Surat Keterangan Sehat',
      'path_kip'        => 'Kartu Indonesia Pintar (jika ada)',
    ];
  @endphp

  <div class="space-y-6">
    @foreach ($documents as $field => $label)
      @php
        $fileUrl = $student->$field ? Storage::url($student->$field) : '';
      @endphp

      <div
        x-data="docUploader('{{ $field }}', @js($fileUrl))"
        class="border rounded-lg p-4"
      >
        <div class="flex items-start gap-4 flex-wrap">
          <div class="grow min-w-[260px]">
            <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>

            <input
              type="file"
              accept=".pdf,.jpg,.jpeg,.png"
              x-ref="file"
              @change="fileChosen"
              class="mt-2 block w-full text-sm text-gray-600
                     file:mr-4 file:py-2 file:px-4
                     file:rounded-md file:border-0
                     file:text-sm file:font-semibold
                     file:bg-indigo-50 file:text-indigo-700
                     hover:file:bg-indigo-100"
            />

            <p class="text-xs text-gray-500 mt-2">
              Format: PDF/JPG/PNG &middot; Maks. 2&nbsp;MB
            </p>

            <template x-if="error">
              <p class="text-xs text-red-600 mt-2" x-text="error"></p>
            </template>

            <!-- progress -->
            <div class="h-2 w-full bg-gray-100 rounded mt-3 overflow-hidden" x-show="progress > 0 && progress < 100">
              <div class="h-2 bg-indigo-600" :style="`width:${progress}%;`"></div>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    @click="upload"
                    :disabled="!pendingFile || uploading"
                    class="px-4 py-2 rounded-md text-sm font-medium text-white
                           bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-300">
              <span x-show="!uploading">Unggah</span>
              <span x-show="uploading">Mengunggah…</span>
            </button>

            <template x-if="url">
              <a :href="url" target="_blank"
                 class="px-3 py-2 rounded-md text-sm font-medium text-blue-700 bg-blue-50 hover:bg-blue-100">
                Lihat File
              </a>
            </template>

            <template x-if="url">
              <button type="button"
                      @click="remove"
                      :disabled="uploading"
                      class="px-3 py-2 rounded-md text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100">
                Hapus
              </button>
            </template>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  @once
@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
  Alpine.data('docUploader', (field, initialUrl) => ({
    field, url: initialUrl || '', error: '', uploading: false, pendingFile: null, progress: 0,
    fileChosen(e) {
      this.error=''; this.pendingFile=this.$refs.file?.files?.[0]||null;
      if(!this.pendingFile) return;
      const ok=['application/pdf','image/jpeg','image/png'];
      if(!ok.includes(this.pendingFile.type)){ this.error='Format harus PDF/JPG/PNG.'; this.pendingFile=null; this.$refs.file.value=''; return; }
      if(this.pendingFile.size>2*1024*1024){ this.error='Ukuran maksimal 2 MB.'; this.pendingFile=null; this.$refs.file.value=''; return; }
    },
    upload() {
      if(!this.pendingFile||this.uploading) return;
      this.error=''; this.progress=0; this.uploading=true;
      const form=new FormData(); form.append('field',this.field); form.append('file',this.pendingFile);
      const csrf=(document.querySelector('meta[name="csrf-token"]')?.content)||'{{ csrf_token() }}';
      const xhr=new XMLHttpRequest(); xhr.open('POST',"{{ route('ppdb.portal.form.document.upload') }}"); xhr.setRequestHeader('X-CSRF-TOKEN',csrf);
      xhr.upload.addEventListener('progress',(e)=>{ if(e.lengthComputable) this.progress=Math.round((e.loaded/e.total)*100); });
      xhr.onload=()=>{ this.uploading=false; if(xhr.status>=200&&xhr.status<300){ try{ const r=JSON.parse(xhr.responseText);
        if(r.status==='ok'){ this.url=r.url||''; this.pendingFile=null; this.$refs.file.value=''; this.progress=100; } else { this.error=r.message||'Gagal mengunggah.'; }
      }catch{ this.error='Respon server tidak valid.'; } } else { this.error='Gagal mengunggah. Coba lagi.'; } };
      xhr.onerror=()=>{ this.uploading=false; this.error='Jaringan bermasalah.'; };
      xhr.send(form);
    },
    async remove() {
      if(!this.url) return; if(!confirm('Hapus dokumen ini?')) return;
      const csrf=(document.querySelector('meta[name="csrf-token"]')?.content)||'{{ csrf_token() }}';
      try{
        const res=await fetch("{{ route('ppdb.portal.form.document.delete') }}",{method:'POST',headers:{'X-CSRF-TOKEN':csrf,'Accept':'application/json'},body:new URLSearchParams({field:this.field})});
        if(res.ok){ this.url=''; this.error=''; } else { this.error='Gagal menghapus.'; }
      }catch{ this.error='Jaringan bermasalah.'; }
    }
  }));
});
</script>
@endpush
@endonce
</div>

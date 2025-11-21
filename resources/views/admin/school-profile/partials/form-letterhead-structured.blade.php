{{-- Menggunakan Alpine.js untuk form dinamis --}}
<script src="//unpkg.com/alpinejs" defer></script>

<h3 class="text-lg font-medium">Pengaturan Kop Surat</h3>
<p class="text-sm text-gray-600 mt-1 mb-4">Atur logo dan baris teks yang akan tampil di kop surat laporan.</p>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Input Logo Kiri --}}
    <div>
        <label for="logo_kiri" class="block text-sm font-medium text-gray-700">Logo Kiri</label>
        @if($school->logo_kiri)
            <div class="my-2"><img src="{{ asset('storage/' . $school->logo_kiri) }}" alt="Logo Kiri" class="h-16 border p-1 rounded"></div>
        @endif
        <input type="file" name="logo_kiri" id="logo_kiri" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah.</p>
    </div>
    {{-- Input Logo Kanan --}}
    <div>
        <label for="logo_kanan" class="block text-sm font-medium text-gray-700">Logo Kanan</label>
        @if($school->logo_kanan)
            <div class="my-2"><img src="{{ asset('storage/' . $school->logo_kanan) }}" alt="Logo Kanan" class="h-16 border p-1 rounded"></div>
        @endif
        <input type="file" name="logo_kanan" id="logo_kanan" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah atau jika hanya menggunakan satu logo.</p>
    </div>
</div>

{{-- Editor Baris Identitas Dinamis --}}
<div class="mt-6" x-data="{ 
    lines: {{ json_encode(old('identitas_sekolah', $school->identityLines->isNotEmpty() ? $school->identityLines->toArray() : [['text' => '']])) }},
    addLine() { this.lines.push({text: ''}); },
    removeLine(index) { 
        if(tinymce.get(`editor-${index}`)) {
            tinymce.get(`editor-${index}`).remove();
        }
        this.lines.splice(index, 1);
    }
}">
    <label class="block text-sm font-medium text-gray-700">Baris Teks Identitas</label>
    <p class="text-sm text-gray-600 mt-1">Gunakan editor di bawah untuk setiap baris teks di kop surat. Gunakan tombol (+) untuk menambah baris baru.</p>
    
    <div class="mt-3 space-y-3">
        <template x-for="(line, index) in lines" :key="index">
            <div class="flex items-center space-x-2">
                <div class="flex-grow">
                    <input type="hidden" :name="'identitas_sekolah[' + index + '][id]'" x-model="line.id">
                    <textarea 
                        :id="`editor-${index}`"
                        :name="'identitas_sekolah[' + index + '][text]'" 
                        x-model="line.text" 
                        x-init="initEditor($el)"
                        class="w-full"
                        rows="1"
                        style="visibility: hidden;">
                    </textarea>
                </div>
                <button type="button" @click="removeLine(index)" class="p-2 text-gray-500 hover:text-red-600" title="Hapus baris">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        </template>
    </div>

    <button type="button" @click="addLine()" class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold">
        + Tambah Baris Baru
    </button>
</div>


{{-- Script untuk TinyMCE (diintegrasikan dengan Alpine.js) --}}
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
<script>
    function initEditor(element) {
        tinymce.init({
            target: element,
            menubar: false,
            height: 65,
            plugins: 'autoresize',
            
            // =========================================================
            // PERBAIKAN DI SINI: Nama tombol yang benar adalah 'fontfamily' dan 'fontsize'
            toolbar: 'bold italic underline | fontfamily fontsize | alignleft aligncenter alignright',
            // =========================================================
            
            fontsize_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt',
            font_family_formats: 'Times New Roman=Times New Roman,Times,serif;' +
        'Cambria=Cambria,Georgia,serif;' +
        'Garamond=Garamond,Times New Roman,serif;' +
        'Georgia=Georgia,Times New Roman,serif;' +
        'Bookman Old Style=Bookman Old Style,Bookman,serif;' +
        'Palatino Linotype=Palatino Linotype,Palatino,serif;' +
        'Calibri=Calibri,Helvetica,Arial,sans-serif;' +
        'Arial=Arial,Helvetica,sans-serif;' +
        'Roboto=Roboto,Arial,Helvetica,sans-serif',
            
            license_key: 'gpl', 
            branding: false,
            promotion: false,

            content_style: 'body { font-family: Times New Roman, serif; font-size: 12pt; margin: 5px 8px; }',
            autoresize_bottom_margin: 10,

            setup: function (editor) {
                editor.on('init', function () {
                    editor.setContent(element.value);
                });
                editor.on('change blur', function () {
                    element.value = editor.getContent();
                    element.dispatchEvent(new Event('input'));
                });
            }
        });
    }
</script>
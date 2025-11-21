{{-- Editor kop surat berbasis teks (TinyMCE 8 self-hosted) --}}
<div class="md:col-span-2 space-y-3" id="letterhead-editor-area">
    <h3 class="font-semibold text-gray-800">Kop Surat (Teks / HTML)</h3>
    <p class="text-sm text-gray-600">
        Gunakan editor di bawah untuk menulis kop surat seperti Microsoft Word. Simpan sebagai HTML agar fleksibel di berbagai ukuran kertas.
    </p>

    <label for="letterhead_html" class="block text-sm font-medium text-gray-700">Konten Kop Surat</label>
    <textarea id="letterhead_html" name="letterhead_html" rows="10"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{!! old('letterhead_html', $school->letterhead_html) !!}</textarea>

    <label for="letterhead_css" class="block text-sm font-medium text-gray-700 mt-4">
        CSS Khusus (opsional, hanya untuk cetak)
    </label>
    <textarea id="letterhead_css" name="letterhead_css" rows="4"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
        placeholder=".kop-surat{ text-align:center; font-weight:bold; line-height:1.3; }">{{ old('letterhead_css', $school->letterhead_css) }}</textarea>

    <div class="mt-4">
        <button type="button" id="btn-preview-letterhead"
            class="px-3 py-2 rounded bg-gray-100 border hover:bg-gray-200 text-sm">
            Preview Kop Surat
        </button>
        <div id="letterhead-preview" class="mt-3 border rounded p-4 bg-white overflow-auto" style="max-height:320px;"></div>
        <p class="text-xs text-gray-500 mt-2">Preview ini menampilkan HTML + CSS Anda. Pada halaman cetak, kop ini bisa diletakkan di header.</p>
    </div>
</div>

{{-- =======================  SCRIPTS (SELF-HOSTED)  ======================= --}}
{{-- Pastikan folder berikut ada: public/vendor/tinymce/ (berisi tinymce.min.js, plugins/, skins/, themes/, icons/, models/, langs/) --}}
<script>
  // base path ke folder self-hosted di public/
  window.__TINYMCE_BASE__ = @json(asset('vendor/tinymce'));
</script>
<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
<script>
(function () {
  function initEditor() {
    if (!document.getElementById('letterhead_html')) return;
    if (window.tinymce?.get('letterhead_html')) return;

    tinymce.init({
      selector: '#letterhead_html',

      // self-hosted v8
      base_url: @json(asset('vendor/tinymce')),
      suffix: '.min',
      license_key: 'gpl',
      branding: false,
      promotion: false,

      // ✨ TAMBAH plugin image
      plugins: 'advlist lists link table code preview charmap ' +
               'searchreplace visualblocks fullscreen anchor insertdatetime ' +
               'nonbreaking directionality wordcount image',

      // ✨ tombol Image + format lain
      toolbar: [
        'undo redo | blocks fontfamily fontsize |',
        'bold italic underline strikethrough | superscript subscript |',
        'forecolor backcolor removeformat |',
        'alignleft aligncenter alignright alignjustify | outdent indent |',
        'bullist numlist | lineheight |',
        'link anchor | table image | charmap |',
        'searchreplace visualblocks code preview fullscreen'
      ].join(' '),

      block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4',
      font_family_formats:
        'Times New Roman=Times New Roman,Times,serif;' +
        'Cambria=Cambria,Georgia,serif;' +
        'Garamond=Garamond,Times New Roman,serif;' +
        'Georgia=Georgia,Times New Roman,serif;' +
        'Bookman Old Style=Bookman Old Style,Bookman,serif;' +
        'Palatino Linotype=Palatino Linotype,Palatino,serif;' +
        'Calibri=Calibri,Helvetica,Arial,sans-serif;' +
        'Arial=Arial,Helvetica,sans-serif;' +
        'Roboto=Roboto,Arial,Helvetica,sans-serif',
      fontsize_formats: '8pt 9pt 10pt 11pt 12pt 13pt 14pt 16pt 18pt 20pt 22pt 24pt 28pt 32pt 36pt',
      lineheight_formats: '1 1.1 1.2 1.3 1.4 1.5 1.6 1.8 2',

      height: 420,
      convert_urls: false,
      content_style:
        'body{font-family:Times New Roman,serif;font-size:12pt;line-height:1.25}' +
        'table,th,td{border:1px solid #ddd;border-collapse:collapse;padding:4px;}',

      /* ====== Upload image ke Laravel ====== */
      automatic_uploads: true,
      images_reuse_filename: false,
      // upload via fetch ke route Laravel
      images_upload_handler: (blobInfo, success, failure) => {
        const formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());

        fetch(@json(route('admin.tiny.upload')), {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': @json(csrf_token()),
          },
          body: formData,
          credentials: 'same-origin',
        })
        .then(r => r.ok ? r.json() : Promise.reject('Upload gagal'))
        .then(json => json?.location ? success(json.location) : failure('Respon tidak valid'))
        .catch(err => failure(err?.toString?.() || 'Upload error'));
      },

      // opsional: izinkan paste gambar dan Tiny akan mengupload otomatis via handler di atas
      paste_data_images: true,

      // opsional: file picker manual
      file_picker_types: 'image',
      file_picker_callback: (cb) => {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = () => {
          const file = input.files[0];
          const reader = new FileReader();
          reader.onload = () => {
            // kirim file ke server (supaya tidak base64 di HTML)
            const formData = new FormData();
            formData.append('file', file, file.name);
            fetch(@json(route('admin.tiny.upload')), {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': @json(csrf_token()) },
              body: formData,
              credentials: 'same-origin',
            })
            .then(r => r.json())
            .then(json => cb(json.location, { title: file.name }))
            .catch(() => alert('Upload gagal'));
          };
          reader.readAsDataURL(file);
        };
        input.click();
      },
    });
  }

  function bindPreview() {
    const btn = document.getElementById('btn-preview-letterhead');
    if (!btn) return;
    btn.addEventListener('click', () => {
      const previewEl = document.getElementById('letterhead-preview');
      const html = tinymce.get('letterhead_html')?.getContent() || '';
      const css  = document.getElementById('letterhead_css')?.value || '';
      previewEl.innerHTML = `<style>${css}</style>` + html;
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => { initEditor(); bindPreview(); });
  } else { initEditor(); bindPreview(); }
})();
</script>

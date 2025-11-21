<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Buat Surat</h2>
    </x-slot>

    <form action="{{ route('surat.store') }}" method="post" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf
        <div>
            <label class="block mb-1">Divisi</label>
            <select name="letter_division_id" class="border rounded px-3 py-2 w-full">
                <option value="">Umum</option>
                @foreach($divisions as $d)
                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block mb-1">Subjek</label>
            <input name="subject" class="border rounded px-3 py-2 w-full" required>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" id="use_letterhead" name="use_letterhead" value="1" checked>
            <label for="use_letterhead">Gunakan Kop Surat Dinamis</label>
        </div>
        <div>
            <label class="block mb-1">Isi Surat</label>
            <textarea id="editor" name="body_html" class="w-full border rounded min-h-[320px]"></textarea>
        </div>
        <div>
            <label class="block mb-1">Lampiran (scan/pendukung, opsional, pdf/jpg/png, ≤5MB)</label>
            <input type="file" name="attachments[]" multiple>
        </div>
        <div class="flex gap-2">
            <button class="btn btn-primary px-4 py-2">Simpan Draft</button>
            <a href="{{ route('surat.index') }}" class="btn px-4 py-2">Batal</a>
        </div>
    </form>

    @push('scripts')
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function(){
        tinymce.init({
          selector: '#editor',
          plugins: 'lists table link code print',
          menubar: 'file edit view insert format tools table',
          toolbar: 'undo redo | styles | bold italic underline | numlist bullist | alignleft aligncenter alignright | table | link | code | print',
          height: 420,
          branding: false,
          content_style: 'body { font-family: Figtree, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; }'
        });
      });
    </script>
    @endpush
</x-app-layout>

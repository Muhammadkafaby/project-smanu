<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Surat</h2>
    </x-slot>

    <form action="{{ route('surat.update',$letter) }}" method="post" enctype="multipart/form-data" class="p-6 space-y-4">
        @csrf @method('PUT')

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1">Divisi</label>
                <select name="letter_division_id" class="border rounded px-3 py-2 w-full">
                    <option value="">Umum</option>
                    @foreach($divisions as $d)
                        <option value="{{ $d->id }}" @selected($letter->letter_division_id===$d->id)>{{ $d->name }} ({{ $d->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1">Status</label>
                <input class="border rounded px-3 py-2 w-full bg-gray-50" value="{{ strtoupper($letter->status) }}" disabled>
            </div>
        </div>

        <div>
            <label class="block mb-1">Subjek</label>
            <input name="subject" class="border rounded px-3 py-2 w-full" required value="{{ $letter->subject }}">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="use_letterhead" name="use_letterhead" value="1" @checked($letter->use_letterhead)>
            <label for="use_letterhead">Gunakan Kop Surat Dinamis</label>
        </div>

        <div>
            <label class="block mb-1">Isi Surat</label>
            <textarea id="editor" name="body_html" class="w-full border rounded min-h-[320px]">{!! $letter->body_html !!}</textarea>
        </div>

        <div class="space-y-2">
            <label class="block mb-1">Lampiran Baru (opsional)</label>
            <input type="file" name="attachments[]" multiple>
            @if($letter->attachments->count())
                <div class="text-sm text-gray-600">Lampiran saat ini:</div>
                <ul class="list-disc ml-6">
                    @foreach($letter->attachments as $a)
                        <li><a class="text-blue-600" href="{{ asset('storage/'.$a->path) }}" target="_blank">{{ $a->original_name ?? basename($a->path) }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex gap-2">
            <button class="btn btn-primary px-4 py-2">Simpan</button>
            <a href="{{ route('surat.index') }}" class="btn px-4 py-2">Kembali</a>
            @can('archive', $letter)
                <form action="{{ route('admin.surat.archive',$letter) }}" method="post"
                      onsubmit="return confirm('Arsipkan surat ini? Nomor akan digenerate jika belum ada.');">
                    @csrf
                    <button class="btn bg-green-600 text-white px-4 py-2">Arsipkan</button>
                </form>
            @endcan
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
          height: 480,
          branding: false
        });
      });
    </script>
    @endpush
</x-app-layout>

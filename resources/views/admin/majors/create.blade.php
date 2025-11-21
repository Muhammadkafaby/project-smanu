<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Tambah Jurusan Baru
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <form method="POST" action="{{ route('admin.majors.store') }}" class="space-y-6">
                    @csrf
                    
                    {{-- Input tersembunyi untuk menyimpan ID referensi --}}
                    <input type="hidden" name="ref_major_id" id="ref_major_id">

                    <div>
                        <label for="major-select" class="block font-medium text-sm text-gray-700">Nama Jurusan</label>
                        <p class="text-xs text-gray-500 mb-2">Ketik untuk mencari dari referensi. Jika tidak ada, ketik nama jurusan baru lalu tekan Enter.</p>
                        <select id="major-select" name="name" placeholder="Cari atau ketik jurusan baru..." required></select>
                        @error('name') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="short_name" class="block font-medium text-sm text-gray-700">Singkatan <span class="text-red-600">*</span></label>
                        <input id="short_name" name="short_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('short_name') }}" required placeholder="Contoh: TKR, AKL">
                        @error('short_name') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>

                    @if($isVocational)
                        <div class="block">
                            <label for="is_4years" class="flex items-center">
                                <input id="is_4years" name="is_4years" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" value="1" @checked(old('is_4years'))>
                                <span class="ml-2 text-sm text-gray-600">Program Keahlian 4 Tahun</span>
                            </label>
                        </div>
                    @endif

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Simpan</button>
                        <a href="{{ route('admin.majors.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    @push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const refIdInput     = document.getElementById('ref_major_id');
    const shortNameInput = document.getElementById('short_name');

    const tom = new TomSelect('#major-select', {
        // NOTE:
        // - Kita tetap kirim nilai 'name' ke server (select bernama name),
        //   jadi valueField pakai 'text' agar yang terkirim adalah nama jurusan.
        valueField : 'text',
        labelField : 'text',
        searchField: ['text', 'name', 'code'],
        create     : true, // boleh ketik jurusan manual
        persist    : false,
        maxOptions : 50,
        preload    : false,
        load: async (query, callback) => {
            try {
                if (!query || query.length < 2) return callback();
                const res = await fetch(`{{ route('api.ref-majors.search') }}?q=${encodeURIComponent(query)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return callback();
                const data = await res.json();
                callback(data);
            } catch (e) {
                console.error('Pencarian jurusan gagal:', e);
                callback();
            }
        },
        render: {
            option: (item, escape) => {
                const code = item.code ? `<span class="text-xs text-gray-500 ml-2">[${escape(item.code)}]</span>` : '';
                return `<div>${escape(item.text)} ${code}</div>`;
            },
            item: (item, escape) => {
                return `<div>${escape(item.text)}</div>`;
            }
        },
        onChange(value) {
            // Ambil objek option terpilih dari cache TomSelect
            const selected = this.options[value];

            if (selected && selected.id) {
                // Dipilih dari referensi
                refIdInput.value = selected.id;

                // Optional: auto isi singkatan kalau backend kirim 'short_name'
                if (selected.short_name && !shortNameInput.value) {
                    shortNameInput.value = selected.short_name;
                }
            } else {
                // Input manual
                refIdInput.value = '';
            }
        },
        // Ketika user mengetik jurusan baru dan tekan Enter (create)
        // pastikan hidden ref_major_id dikosongkan
        onItemAdd(value, item) {
            const selected = this.options[value];
            if (!selected || !selected.id) {
                refIdInput.value = '';
            }
        }
    });
});
</script>
@endpush

</x-app-layout>
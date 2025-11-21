<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Edit Jurusan: {{ $major->name }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                @if ($errors->any())
                    <div class="mb-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">
                        Terjadi kesalahan validasi. Silakan periksa kembali isian Anda.
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.majors.update', $major) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Hidden: simpan ID referensi jika user memilih dari ref_majors --}}
                    <input type="hidden" name="ref_major_id" id="ref_major_id" value="{{ old('ref_major_id', $major->ref_major_id) }}">

                    {{-- Pilih/Ketik Nama Jurusan (TomSelect + async search ke ref_majors) --}}
                    <div>
                        <label for="major-select" class="block font-medium text-sm text-gray-700">
                            Nama Jurusan <span class="text-red-600">*</span>
                        </label>

                        <p class="text-xs text-gray-500 mb-2">
                            Ketik untuk mencari dari referensi. Jika tidak ada, ketik nama jurusan baru lalu tekan Enter.
                        </p>

                        {{-- NOTE: name="name" agar nilai yang terkirim adalah teks jurusan (final) --}}
                        <select id="major-select" name="name" placeholder="Cari atau ketik jurusan..."></select>

                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Singkatan --}}
                    <div>
                        <label for="short_name" class="block font-medium text-sm text-gray-700">
                            Singkatan <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="short_name"
                            name="short_name"
                            type="text"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            value="{{ old('short_name', $major->short_name) }}"
                            required
                            placeholder="Contoh: TKR, AKL"
                        >
                        @error('short_name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Program 4 Tahun (khusus sekolah kejuruan) --}}
                    @if($isVocational)
                        <div class="block">
                            <label for="is_4years" class="flex items-center">
                                <input
                                    id="is_4years"
                                    name="is_4years"
                                    type="checkbox"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm"
                                    value="1"
                                    @checked(old('is_4years', $major->is_4years))
                                >
                                <span class="ml-2 text-sm text-gray-600">Program Keahlian 4 Tahun</span>
                            </label>
                        </div>
                    @endif

                    <div class="flex items-center gap-4 pt-4 border-t">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.majors.index') }}" class="text-sm text-gray-600 hover:underline">
                            Batal
                        </a>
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

        // Siapkan data awal dari server (old() saat validasi gagal, atau dari $major)
        const initial = @json((function () {
            $oldName  = old('name');
            $oldRefId = old('ref_major_id');

            // Prioritas: old() jika ada
            if (!is_null($oldName)) {
                return [
                    'id'         => $oldRefId ?: $oldName, // jika oldRefId kosong, jadikan text sebagai id (mode manual)
                    'text'       => $oldName,
                    'name'       => $oldName,
                    'code'       => '',
                    'short_name' => '',
                    'from_ref'   => !empty($oldRefId),
                ];
            }

            // Kalau tidak ada old(), pakai data dari $major
            if ($major->ref_major_id) {
                return [
                    'id'         => (string) $major->ref_major_id,
                    'text'       => $major->refMajor->display_name ?? $major->name,
                    'name'       => $major->name,
                    'code'       => (string) ($major->refMajor->code ?? ''),
                    'short_name' => '',
                    'from_ref'   => true,
                ];
            }

            // Mode manual: tidak punya ref_major_id
            return [
                'id'         => $major->name,
                'text'       => $major->name,
                'name'       => $major->name,
                'code'       => '',
                'short_name' => '',
                'from_ref'   => false,
            ];
        })());
        // -- akhir initial --

        const tom = new TomSelect('#major-select', {
            valueField : 'text',                 // nilai yang dikirim ke server → name
            labelField : 'text',
            searchField: ['text','name','code'], // fleksibel cari di text/name/code
            create     : true,                   // boleh input manual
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
                option(item, escape) {
                    const code = item.code ? `<span class="text-xs text-gray-500 ml-2">[${escape(item.code)}]</span>` : '';
                    return `<div>${escape(item.text)} ${code}</div>`;
                },
                item(item, escape) {
                    return `<div>${escape(item.text)}</div>`;
                }
            },
            onChange(value) {
                const selected = this.options[value];

                if (selected && selected.id && /^\d+$/.test(String(selected.id))) {
                    // Dipilih dari referensi (id numerik)
                    refIdInput.value = selected.id;
                    if (selected.short_name && !shortNameInput.value) {
                        shortNameInput.value = selected.short_name;
                    }
                } else {
                    // Input manual
                    refIdInput.value = '';
                }
            },
            onItemAdd(value, item) {
                // Jika user membuat item baru (create), kosongkan ref_major_id
                const selected = this.options[value];
                if (!selected || !(/^\d+$/).test(String(selected.id))) {
                    refIdInput.value = '';
                }
            }
        });

        // PRESELECT nilai awal
        if (initial && initial.text) {
            tom.addOption(initial);           // masukkan sebagai pilihan valid
            tom.setValue(initial.text, true); // set item aktif

            // Set hidden ref_major_id sesuai sumber
            if (initial.from_ref && /^\d+$/.test(String(initial.id))) {
                refIdInput.value = initial.id;
            } else {
                refIdInput.value = '';
            }
        }
    });
    </script>
    @endpush
</x-app-layout>

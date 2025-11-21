@php
    $isEdit = isset($major);
    $actionUrl = $isEdit ? route('admin.majors.update', $major) : route('admin.majors.store');
@endphp

<form id="majorForm" method="POST" action="{{ $actionUrl }}" class="space-y-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- Input tersembunyi untuk menyimpan ID dari ref_majors --}}
    <input type="hidden" name="ref_major_id" id="ref_major_id" value="{{ old('ref_major_id', $major->ref_major_id ?? '') }}">

    <div>
        <label for="major-select" class="block font-medium text-sm text-gray-700">Nama Jurusan</label>
        <p class="text-xs text-gray-500 mb-2">Ketik untuk mencari dari referensi. Jika tidak ditemukan, ketik nama jurusan baru lalu tekan Enter.</p>
        <select id="major-select" 
        name="name" 
        placeholder="Cari atau ketik jurusan baru..."
        @if($isEdit)
            data-edit-ref-id="{{ $major->ref_major_id }}"
            data-edit-name="{{ old('name', $major->name) }}"
            data-edit-short-name="{{ old('short_name', $major->short_name) }}"
        @endif
        required></select>
        @error('name') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="short_name" class="block font-medium text-sm text-gray-700">Singkatan <span class="text-red-600">*</span></label>
        <input id="short_name" name="short_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('short_name', $major->short_name ?? '') }}" required placeholder="Contoh: TKR, AKL">
        @error('short_name') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
    </div>

    @if($isVocational)
        <div class="block">
            <label for="is_4years" class="flex items-center">
                <input id="is_4years" name="is_4years" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm" value="1" @checked(old('is_4years', $major->is_4years ?? false))>
                <span class="ml-2 text-sm text-gray-600">Program Keahlian 4 Tahun</span>
            </label>
        </div>
    @endif

    <div id="form-error" class="text-sm text-red-600 hidden"></div>
</form>

{{-- Skrip untuk Tom-Select, diletakkan di sini agar dieksekusi saat modal dimuat --}}
<script>
    (function() {
        const refIdInput = document.getElementById('ref_major_id');
        const shortNameInput = document.getElementById('short_name');

        const tomselect = new TomSelect('#major-select', {
            valueField: 'text',
            labelField: 'text',
            searchField: 'text',
            create: true,
            
            // Opsi ini untuk memuat data awal saat mode edit
            @if($isEdit)
            options: [{
                id: '{{ $major->ref_major_id }}',
                text: '{{ old('name', $major->name) }}',
                short_name: '{{ old('short_name', $major->short_name) }}'
            }],
            items: ['{{ old('name', $major->name) }}'],
            @endif

            load: async (query, callback) => {
                try {
                    if (!query || query.length < 2) return callback();
                    const res = await fetch(`{{ route('api.ref-majors.search') }}?q=${encodeURIComponent(query)}`);
                    callback(await res.json());
                } catch (e) {
                    console.error('Pencarian jurusan gagal:', e);
                    callback();
                }
            },
            onChange: (value) => {
                const selected = tomselect.options[value];
                if (selected && selected.id) {
                    refIdInput.value = selected.id;
                    if (selected.short_name) {
                        shortNameInput.value = selected.short_name;
                    }
                } else {
                    refIdInput.value = '';
                }
            }
        });
    })();
</script>
@php
// Daftar dokumen dibagi menjadi dua untuk kolom kiri dan kanan
$docs_kiri = [
    'path_pas_foto'  => 'Pas Foto 3x4',
    'path_akte'      => 'Akta Kelahiran',
    'path_kk'        => 'Kartu Keluarga',
    'path_kelulusan' => 'Kelulusan/Ijazah',
    'path_ket_sehat' => 'Keterangan Sehat',
];
$docs_kanan = [
    'path_kip'       => 'Kartu Indonesia Pintar (KIP)',
    'path_sktm'      => 'SKTM',
    'path_kis'       => 'Kartu Indonesia Sehat (KIS)',
    'path_bansos'    => 'Bansos Lain',
];
@endphp

{{-- Menggunakan grid 2 kolom untuk tampilan desktop --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">

    {{-- Kolom Kiri --}}
    <div class="space-y-4">
        @foreach($docs_kiri as $field => $label)
            @php $url = $student->$field ? Storage::url($student->$field) : null; @endphp
            <div x-data="up('{{ $field }}','{{ $url }}')" class="border rounded p-4 flex items-center justify-between gap-4 flex-wrap">
                <div class="grow">
                    <div class="font-medium">{{ $label }}</div>
                    <input type="file" x-ref="f" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 text-sm w-full">
                    <div class="text-xs text-gray-500">PDF/JPG/PNG maks 2MB</div>
                    <div class="h-2 bg-gray-100 rounded mt-2 overflow-hidden" x-show="p>0&&p<100"><div class="h-2 bg-indigo-600" :style="`width:${p}%`"></div></div>
                    <template x-if="err"><div class="text-xs text-red-600" x-text="err"></div></template>
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    <button type="button" @click="upload" :disabled="loading" class="px-3 py-1.5 bg-indigo-600 text-white rounded text-sm">Unggah</button>
                    <template x-if="url">
                        <div class="flex items-center gap-1">
                            <a :href="url" target="_blank" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-l text-sm">Lihat</a>
                            <button type="button" @click="hapus" class="px-3 py-1.5 bg-red-50 text-red-700 rounded-r text-sm">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Kolom Kanan --}}
    <div class="space-y-4">
        @foreach($docs_kanan as $field => $label)
            @php $url = $student->$field ? Storage::url($student->$field) : null; @endphp
            <div x-data="up('{{ $field }}','{{ $url }}')" class="border rounded p-4 flex items-center justify-between gap-4 flex-wrap">
                <div class="grow">
                    <div class="font-medium">{{ $label }}</div>
                    <input type="file" x-ref="f" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 text-sm w-full">
                    <div class="text-xs text-gray-500">PDF/JPG/PNG maks 2MB</div>
                    <div class="h-2 bg-gray-100 rounded mt-2 overflow-hidden" x-show="p>0&&p<100"><div class="h-2 bg-indigo-600" :style="`width:${p}%`"></div></div>
                    <template x-if="err"><div class="text-xs text-red-600" x-text="err"></div></template>
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    <button type="button" @click="upload" :disabled="loading" class="px-3 py-1.5 bg-indigo-600 text-white rounded text-sm">Unggah</button>
                    <template x-if="url">
                        <div class="flex items-center gap-1">
                            <a :href="url" target="_blank" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-l text-sm">Lihat</a>
                            <button type="button" @click="hapus" class="px-3 py-1.5 bg-red-50 text-red-700 rounded-r text-sm">Hapus</button>
                        </div>
                    </template>
                </div>
            </div>
        @endforeach
    </div>

</div>

@once
@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    // ## PERBAIKAN DI SINI ##
    // Tentukan URL yang benar berdasarkan peran pengguna saat ini
    let uploadUrl, deleteUrl;

    @if (auth()->user()->hasRole('admin_sekolah'))
        uploadUrl = @json(route('admin.students.document.upload', $student));
        deleteUrl = @json(route('admin.students.document.delete', $student));
    @elseif (auth()->user()->hasRole('siswa'))
        uploadUrl = @json(route('portal.document.upload'));
        deleteUrl = @json(route('portal.document.delete'));
    @endif
    
    Alpine.data('up', (field, initialUrl) => ({
        field: field,
        url: initialUrl || '',
        loading: false,
        err: '',
        upload() {
            const f = this.$refs.f?.files?.[0];
            if (!f) { this.err = 'Pilih file.'; return; }
            if (f.size > 2 * 1024 * 1024) { this.err = 'Maksimal ukuran file adalah 2MB.'; return; }
            
            this.err = ''; this.loading = true;
            const fd = new FormData();
            fd.append('field', this.field);
            fd.append('file', f);

            // Gunakan URL yang sudah kita tentukan di atas
            fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
                body: fd
            })
            .then(async r => {
                this.loading = false;
                if (!r.ok) {
                    const errorData = await r.json();
                    throw new Error(errorData.message || 'Gagal unggah.');
                }
                const j = await r.json();
                this.url = j.url;
                this.$refs.f.value = '';
            })
            .catch((error) => {
                this.err = error.message || 'Terjadi kesalahan.';
                this.loading = false;
            });
        },
        hapus() {
            if (!confirm('Anda yakin ingin menghapus berkas ini?')) return;
            
            // Gunakan URL yang sudah kita tentukan di atas
            fetch(deleteUrl, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ field: this.field })
            })
            .then(r => {
                if (!r.ok) throw new Error();
                this.url = '';
            })
            .catch(() => this.err = 'Gagal menghapus berkas.');
        }
    }));
});
</script>
@endpush
@endonce
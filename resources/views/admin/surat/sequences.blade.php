<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manajemen Penomoran Surat</h2>
    </x-slot>

    <div class="p-6 grid md:grid-cols-2 gap-6">
        {{-- FORM UNTUK MENGATUR FORMAT --}}
        <div class="bg-white p-4 rounded shadow">
            <h3 id="formTitle" class="font-semibold mb-4">Atur Format Baru</h3>
            <form id="sequenceForm" method="post" action="{{ route('admin.surat.sequences.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div>
                    <label class="block mb-1 text-sm">Divisi</label>
                    <select name="letter_division_id" id="formDivision" class="border rounded px-3 py-2 w-full text-sm">
                        <option value="">Umum (Tanpa Divisi)</option>
                        @foreach($divs as $d)
                            <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm">Tahun Ajaran</label>
                    {{-- Ganti input 'year' menjadi dropdown 'academic_year_id' --}}
                    <select name="academic_year_id" id="formAcademicYear" class="border rounded px-3 py-2 w-full text-sm">
                        @foreach(\App\Models\AcademicYear::orderBy('name','desc')->get() as $year)
                            <option value="{{ $year->id }}" @selected(session('selected_academic_year_id') == $year->id)>{{ $year->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block mb-1 text-sm">Format Nomor</label>
                    <input name="format" id="formFormat" class="border rounded px-3 py-2 w-full font-mono text-sm" value="{DIV}/{NNN}/{ROMAN_MONTH}/{YEAR}" required>
                    <div class="text-xs text-gray-600 mt-1">
                        Placeholder: <code class="bg-gray-100 p-0.5 rounded">{DIV}</code>, <code class="bg-gray-100 p-0.5 rounded">{NNN}</code>, <code class="bg-gray-100 p-0.5 rounded">{ROMAN_MONTH}</code>, <code class="bg-gray-100 p-0.5 rounded">{MONTH}</code>, <code class="bg-gray-100 p-0.5 rounded">{YEAR}</code>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan</button>
                    <button type="button" id="btnCancelEdit" class="hidden btn px-4 py-2">Batal Edit</button>
                </div>
            </form>
        </div>

        {{-- TABEL FORMAT YANG SUDAH ADA --}}
        <div class="bg-white p-4 rounded shadow overflow-x-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold">Format Tersimpan</h3>
                <div id="actionBar" class="inline-flex rounded-md shadow-sm" role="group">
                    <button id="btnDelete" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:bg-gray-400">
                        Hapus
                    </button>
                </div>
            </div>
            
            <form id="deleteForm" method="POST" class="hidden">@csrf @method('DELETE')</form>

            <table class="min-w-full text-sm">
    <thead class="bg-gray-50">
        <tr>
            <th class="p-2 text-left">Divisi</th>
            <th class="p-2">Tahun Ajaran</th>  {{-- Ganti header --}}
            <th class="p-2 text-left">Format</th>
            <th class="p-2">Nomor Terakhir</th>
        </tr>
    </thead>
    <tbody>
        @forelse($seqs as $s)
            <tr class="sequence-row border-t hover:bg-blue-50 cursor-pointer"
                data-id="{{ $s->id }}"
                data-division-id="{{ $s->letter_division_id }}"
                data-academic-year-id="{{ $s->academic_year_id }}" {{-- Ganti data attribute --}}
                data-format="{{ $s->format }}"
                data-current-number="{{ $s->current_number }}">
                <td class="p-2">{{ $s->letterDivision->name ?? 'Umum' }}</td>
                <td class="p-2 text-center">{{ $s->academicYear->name ?? '-' }}</td> {{-- Tampilkan nama tahun ajaran --}}
                <td class="p-2 font-mono">{{ $s->format }}</td>
                <td class="p-2 text-center">{{ $s->current_number }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-3 text-center">Belum ada format yang disimpan.</td></tr>
        @endforelse
    </tbody>
</table>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let selectedRow = null;
    const rows = document.querySelectorAll('.sequence-row');
    const btnDelete = document.getElementById('btnDelete');
    const btnCancelEdit = document.getElementById('btnCancelEdit');
    const deleteForm = document.getElementById('deleteForm');

    // Form elements
    const form = document.getElementById('sequenceForm');
    const formTitle = document.getElementById('formTitle');
    const formMethod = document.getElementById('formMethod');
    const formDivision = document.getElementById('formDivision');
    const formYear = document.getElementById('formYear');
    const formFormat = document.getElementById('formFormat');

    const resetButtons = () => {
        btnDelete.disabled = true;
    };

    const resetForm = () => {
        formTitle.textContent = 'Atur Format Baru';
        form.action = '{{ route("admin.surat.sequences.store") }}';
        formMethod.value = 'POST';
        form.reset();
        formYear.value = '{{ now()->year }}';
        formFormat.value = '{DIV}/{NNN}/{ROMAN_MONTH}/{YEAR}';
        btnCancelEdit.classList.add('hidden');
    };

    rows.forEach(row => {
        row.addEventListener('click', () => {
            if (selectedRow) {
                selectedRow.classList.remove('bg-blue-100', 'font-semibold');
            }
            if (selectedRow === row) {
                selectedRow = null;
                resetButtons();
                resetForm();
                return;
            }
            
            selectedRow = row;
            selectedRow.classList.add('bg-blue-100', 'font-semibold');

            const isUsed = parseInt(selectedRow.dataset.currentNumber) > 0;
            
            // Atur tombol hapus
            btnDelete.disabled = isUsed;

            // Jika belum dipakai, izinkan edit dan hapus
            if (!isUsed) {
                // Populate form for editing
                formTitle.textContent = 'Edit Format Tersimpan';
                // Kita gunakan route store yang sama karena logic controller-nya updateOrCreate
                form.action = '{{ route("admin.surat.sequences.store") }}'; 
                formMethod.value = 'POST'; // method tetap POST
                
                formDivision.value = selectedRow.dataset.divisionId || '';
                formYear.value = selectedRow.dataset.year;
                formFormat.value = selectedRow.dataset.format;
                
                btnCancelEdit.classList.remove('hidden');

            } else {
                // Jika sudah dipakai, reset form dan jangan izinkan edit
                resetForm();
                alert('Format yang sudah digunakan tidak dapat diubah atau dihapus.');
            }
        });
    });

    btnDelete.addEventListener('click', () => {
        if (selectedRow && !btnDelete.disabled) {
            if (confirm('Anda yakin ingin menghapus format ini?')) {
                const id = selectedRow.dataset.id;
                deleteForm.action = `{{ url('admin/surat/penomoran') }}/${id}`;
                deleteForm.submit();
            }
        }
    });

    btnCancelEdit.addEventListener('click', () => {
        if (selectedRow) {
            selectedRow.classList.remove('bg-blue-100', 'font-semibold');
            selectedRow = null;
        }
        resetButtons();
        resetForm();
    });

    // Inisialisasi
    resetButtons();
});
</script>
@endpush
</x-app-layout>
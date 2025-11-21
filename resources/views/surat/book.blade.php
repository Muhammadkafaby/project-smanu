<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Pesan Nomor Surat Keluar</h2>
    </x-slot>
    <form action="{{ route('surat.book.process') }}" method="post" class="p-6 space-y-4">
        @csrf
        <div class="bg-white p-4 rounded shadow">
            
            {{-- Dropdown untuk Admin --}}
            @can('surat.full')
            <div class="mb-4">
                <label for="divisionSelector" class="block mb-1 text-sm font-medium">Tampilkan Nomor Untuk Divisi:</label>
                <select id="divisionSelector" class="rounded-md border-gray-300 shadow-sm w-full md:w-1/2">
                    @foreach($divisions as $div)
                        <option value="{{ $div->id }}">{{ $div->name }}</option>
                    @endforeach
                </select>
            </div>
            @endcan

            <p class="mb-4 text-sm text-gray-600">Gunakan tombol +/- untuk menambah atau mengurangi baris nomor surat. Centang nomor untuk digunakan, lalu isi kolom perihal.</p>
            
            {{-- Wadah untuk baris pemesanan nomor --}}
            <div id="booking-rows" class="space-y-3">
                {{-- Baris akan dibuat oleh JavaScript --}}
            </div>

            <div class="flex items-center gap-4 mt-6">
                <button type="submit" class="btn btn-primary px-4 py-2">Pesan Nomor Terpilih</button>
                <div class="flex items-center gap-1">
                    <button type="button" id="addRow" class="bg-green-500 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold">+</button>
                    <button type="button" id="removeRow" class="bg-red-500 text-white rounded-full w-7 h-7 flex items-center justify-center text-lg font-bold">-</button>
                </div>
            </div>
        </div>
    </form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sequencesData = @json($sequencesData);
    const container = document.getElementById('booking-rows');
    const addBtn = document.getElementById('addRow');
    const removeBtn = document.getElementById('removeRow');
    const divisionSelector = document.getElementById('divisionSelector');

    // Jika tidak ada selector (untuk non-admin), gunakan divisi pertama yang tersedia
    const defaultDivisionId = divisionSelector ? divisionSelector.value : '{{ $divisions->first()->id ?? '' }}';

    // Objek untuk melacak berapa banyak nomor yang sudah ditambahkan per divisi
    let counters = {};
    Object.keys(sequencesData).forEach(id => counters[id] = 0);

    const getSelectedDivisionId = () => divisionSelector ? divisionSelector.value : defaultDivisionId;

    const generateNumber = (sequence, offset) => {
        const n = sequence.current_number + 1 + offset;
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth() + 1;
        const roman = ['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][month];
        
        return sequence.format
            .replace('{DIV}', sequence.code)
            .replace('{NNN}', String(n).padStart(3, '0'))
            .replace('{ROMAN_MONTH}', roman)
            .replace('{MONTH}', String(month).padStart(2, '0'))
            .replace('{YEAR}', year);
    };

    const createRow = () => {
        const selectedDivisionId = getSelectedDivisionId();
        if (!selectedDivisionId || !sequencesData[selectedDivisionId]) {
            alert('Pilih divisi yang valid.');
            return;
        }

        const sequence = sequencesData[selectedDivisionId];
        const offset = counters[selectedDivisionId];
        const newNumber = generateNumber(sequence, offset);
        const index = Date.now(); // Indeks unik untuk form array

        const rowHtml = `
            <div class="flex items-start gap-4 p-2 border-b" data-division-id="${selectedDivisionId}">
                <input type="checkbox" name="bookings[${index}][number]" value="${newNumber}" class="mt-1 booking-checkbox">
                <input type="hidden" name="bookings[${index}][division_id]" value="${sequence.division_id}">
                <div class="flex-grow">
                    <label class="font-mono font-semibold">${newNumber}</label>
                    <div class="text-xs text-gray-500">${sequence.name}</div>
                    <div class="grid md:grid-cols-2 gap-2 mt-2">
                        <input name="bookings[${index}][subject]" placeholder="Perihal Surat..." class="text-sm border-gray-300 rounded-md w-full subject-input" disabled>
                        <input name="bookings[${index}][recipient]" placeholder="Ditujukan Kepada (opsional)..." class="text-sm border-gray-300 rounded-md w-full" disabled>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', rowHtml);
        counters[selectedDivisionId]++;
    };
    if (divisionSelector) {
        divisionSelector.addEventListener('change', function() {
            // 1. Hapus semua baris yang ada
            container.innerHTML = '';
            // 2. Reset semua counter
            Object.keys(counters).forEach(id => counters[id] = 0);
            // 3. Buat satu baris baru untuk divisi yang baru dipilih
            createRow();
        });
    }
    addBtn.addEventListener('click', createRow);

    removeBtn.addEventListener('click', () => {
        if (container.children.length > 0) {
            const lastRow = container.lastElementChild;
            const divisionId = lastRow.dataset.divisionId;
            if (counters[divisionId] > 0) {
                counters[divisionId]--;
            }
            lastRow.remove();
        }
    });

    container.addEventListener('change', function(e) {
        if (e.target.classList.contains('booking-checkbox')) {
            const row = e.target.closest('.flex');
            const inputs = row.querySelectorAll('.subject-input, input[name*="[recipient]"]');
            
            inputs.forEach(input => {
                input.disabled = !e.target.checked;
                if (input.classList.contains('subject-input')) {
                    input.required = e.target.checked;
                }
            });
        }
    });

    // Buat satu baris saat halaman pertama kali dimuat
    createRow();
});
</script>
@endpush
</x-app-layout>
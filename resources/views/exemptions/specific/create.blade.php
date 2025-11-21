<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Pembebasan Tagihan Spesifik
        </h2>
    </x-slot>

    <div class="py-6" x-data="exemptionForm()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form @submit.prevent="submitForm">
                    {{-- Bagian Isi Form --}}
                    <div class="p-6 bg-white border-b border-gray-200 space-y-6">
                        
                        {{-- 1. Pencarian & Pemilihan Siswa --}}
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700">Cari Siswa</label>
                            <input type="text" x-model="searchQuery" @input.debounce.500ms="searchStudents()"
                                   :disabled="selectedStudent" :class="{'bg-gray-100' : selectedStudent}"
                                   placeholder="Ketik NIS atau Nama Siswa..."
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <div x-show="searchResults.length > 0 && !selectedStudent" x-transition class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 ring-1 ring-black ring-opacity-5">
                                <template x-for="student in searchResults" :key="student.id">
                                    <div @click="selectStudent(student)" class="cursor-pointer hover:bg-gray-100 p-3">
                                        <p class="font-semibold" x-text="student.full_name"></p>
                                        <p class="text-sm text-gray-500" x-text="`NIS: ${student.nis}`"></p>
                                    </div>
                                </template>
                            </div>
                            <div x-show="isLoadingSearch" class="absolute top-0 right-0 mt-3 mr-3">
                                <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            </div>
                        </div>

                        {{-- Siswa yang Terpilih --}}
                        <div x-show="selectedStudent" x-transition class="p-4 bg-indigo-50 rounded-md flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-indigo-800" x-text="selectedStudent?.full_name"></p>
                                <p class="text-sm text-indigo-600" x-text="`NIS: ${selectedStudent?.nis}`"></p>
                            </div>
                            <button @click="resetStudent()" type="button" class="text-sm text-red-600 hover:underline font-semibold">Ganti Siswa</button>
                        </div>

                        {{-- 2. Tambah Item Pembebasan --}}
                        <div x-show="selectedStudent" x-transition class="border-t pt-6 space-y-4">
                            <h3 class="font-medium text-gray-800">Item Pembebasan</h3>
                            <div class="p-4 border rounded-md bg-gray-50">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">Jenis Biaya</label>
                                        <select x-model="newItem.fee_type_id" class="mt-1 block w-full rounded-md border-gray-300" :disabled="feeTypes.length === 0">
                                            <option value="">-- Pilih --</option>
                                            <template x-for="ft in feeTypes" :key="ft.id">
                                                <option :value="ft.id" x-text="`${ft.name} (${ft.type})`"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <button @click="addToCart()" type="button" :disabled="!newItem.fee_type_id" class="px-4 py-2 bg-blue-600 text-white rounded-md disabled:bg-gray-400">Tambah</button>
                                </div>
                                <div x-show="isSppSelected()" x-transition class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700">Pilih Bulan SPP yang Dibebaskan</label>
                                    <div class="mt-2 space-y-2 max-h-40 overflow-y-auto border rounded-md p-3 bg-white">
                                        <template x-if="sppBills.length === 0"><p class="text-sm text-gray-500">Tidak ada tunggakan SPP untuk siswa ini.</p></template>
                                        <template x-for="bill in sppBills" :key="bill.id">
                                            <label class="flex items-center">
                                                <input type="checkbox" :value="bill.id" x-model="newItem.bill_ids" class="rounded border-gray-300">
                                                <span class="ml-2 text-sm text-gray-700" x-text="`${bill.text} (Rp ${new Intl.NumberFormat('id-ID').format(bill.amount)})`"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Daftar Item Pembebasan (Keranjang) --}}
                        <div x-show="cart.length > 0" x-transition class="border-t pt-6">
                            <h3 class="font-medium text-gray-800 mb-2">Daftar Biaya yang Akan Dibebaskan</h3>
                            <ul class="divide-y border rounded-md">
                                <template x-for="(item, index) in cart" :key="index">
                                    <li class="px-4 py-3 flex justify-between items-center">
                                        <div>
                                            <p class="font-semibold" x-text="item.fee_type_name"></p>
                                            <p class="text-sm text-gray-500" x-text="item.description"></p>
                                        </div>
                                        <button @click="cart.splice(index, 1)" type="button" class="text-red-500 hover:text-red-700 font-bold text-xl">&times;</button>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        {{-- 4. Info Tambahan --}}
                        <div x-show="selectedStudent" x-transition class="border-t pt-6 space-y-4">
                            <div>
                                <label for="responsible_person" class="block text-sm font-medium text-gray-700">Penanggung Jawab</label>
                                <select x-model="responsiblePerson" id="responsible_person" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">-- Pilih Penanggung Jawab --</option>
                                    <option value="Yayasan">Yayasan</option>
                                    @foreach($principals as $principal)
                                        <option value="{{ $principal->id }}">{{ $principal->name }} (Kepala Sekolah)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Catatan/Alasan</label>
                                <textarea x-model="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi Form --}}
                    <div class="p-6 bg-gray-50 flex justify-end space-x-4">
                        <a href="{{ route('exemptions.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</a>
                        <button type="submit" :disabled="!selectedStudent || cart.length === 0 || !responsiblePerson.trim() || isSubmitting" class="px-4 py-2 bg-indigo-600 text-white rounded-md disabled:bg-gray-400 flex items-center">
                            <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Pembebasan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        {{-- Modal Preview Berita Acara --}}
        <div x-show="isModalOpen" x-transition.opacity class="fixed z-20 inset-0 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen p-4 text-center">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="closeModalAndRedirect()"></div>
                <div class="inline-block bg-white rounded-lg text-left overflow-hidden shadow-xl transform my-8 align-middle max-w-4xl w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 flex justify-between items-center">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Berhasil! Preview Berita Acara</h3>
                        <button @click="closeModalAndRedirect()" class="text-gray-400 hover:text-gray-600">&times;</button>
                    </div>
                    <div class="p-2 bg-gray-200">
                        <iframe x-ref="previewFrame" :src="previewUrl" class="w-full" style="height: 70vh;" frameborder="0"></iframe>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button @click="printIframe()" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                            Cetak
                        </button>
                        <button @click="closeModalAndRedirect()" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function exemptionForm() {
        return {
            searchQuery: '', searchResults: [], isLoadingSearch: false,
            selectedStudent: null, feeTypes: [], sppBills: [],
            newItem: { fee_type_id: '', bill_ids: [] },
            cart: [],
            responsiblePerson: '', notes: '',
            isSubmitting: false, isModalOpen: false, previewUrl: '',
            
            searchStudents() {
                if (this.searchQuery.length < 2) { this.searchResults = []; return; }
                this.isLoadingSearch = true;
                fetch(`{{ route('exemptions.specific.searchStudent') }}?q=${this.searchQuery}`)
                    .then(res => res.json()).then(data => this.searchResults = data)
                    .finally(() => this.isLoadingSearch = false);
            },
            selectStudent(student) {
                this.selectedStudent = student; this.searchResults = [];
                fetch(`{{ url('exemptions/specific/student') }}/${student.id}/fee-types`)
                    .then(res => res.json()).then(data => this.feeTypes = data);
            },
            resetStudent() {
                this.selectedStudent = null; this.feeTypes = []; this.cart = []; this.searchQuery = '';
                this.responsiblePerson = ''; this.notes = '';
            },
            isSppSelected() {
                const feeType = this.feeTypes.find(ft => ft.id == this.newItem.fee_type_id);
                return feeType && feeType.type === 'bulanan';
            },
            addToCart() {
                const feeType = this.feeTypes.find(ft => ft.id == this.newItem.fee_type_id);
                if (!feeType) return;
                
                if (this.cart.some(item => item.fee_type_id == feeType.id)) {
                    alert('Jenis biaya ini sudah ada di daftar.');
                    return;
                }

                let description = 'Tagihan terkait';
                if (this.isSppSelected()) {
                    if (this.newItem.bill_ids.length === 0) { alert('Pilih minimal satu bulan SPP.'); return; }
                    description = `${this.newItem.bill_ids.length} bulan SPP terpilih`;
                }
                
                this.cart.push({
                    fee_type_id: feeType.id,
                    fee_type_name: `${feeType.name} (${feeType.type})`,
                    bill_ids: [...this.newItem.bill_ids],
                    description: description
                });
                this.newItem = { fee_type_id: '', bill_ids: [] };
            },
            submitForm() {
                this.isSubmitting = true;
                const formData = {
                    _token: '{{ csrf_token() }}',
                    student_id: this.selectedStudent.id,
                    responsible_person: this.responsiblePerson,
                    notes: this.notes,
                    exemptions: this.cart
                };
                
                fetch('{{ route('exemptions.specific.store') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(formData)
                })
                .then(res => res.ok ? res.json() : Promise.reject(res.statusText))
                .then(data => {
                    this.previewUrl = data.preview_url;
                    this.isModalOpen = true;
                })
                .catch(err => alert('Gagal menyimpan: ' + err))
                .finally(() => this.isSubmitting = false);
            },

            // ▼▼▼ BAGIAN INI YANG DIPERBAIKI ▼▼▼
            printIframe() {
                const iframe = this.$refs.previewFrame;
                if (iframe) {
                    const doPrint = () => {
                        try {
                            iframe.contentWindow.focus();
                            iframe.contentWindow.print();
                        } catch (e) {
                            console.error("Gagal mencetak iframe:", e);
                            alert("Gagal memulai proses cetak. Silakan coba lagi.");
                        }
                    };
                    
                    if (iframe.contentDocument?.readyState === 'complete') {
                        doPrint();
                    } else {
                        iframe.addEventListener('load', doPrint, { once: true });
                    }
                }
            },
            // ▲▲▲ AKHIR DARI PERBAIKAN ▲▲▲

            closeModalAndRedirect() {
                this.isModalOpen = false;
                window.location.href = '{{ route('exemptions.index', ['tab' => 'specific']) }}';
            },
            init() {
                this.$watch('newItem.fee_type_id', (value) => {
                    this.newItem.bill_ids = [];
                    if (this.isSppSelected()) {
                        this.sppBills = [];
                        fetch(`{{ url('exemptions/specific/student') }}/${this.selectedStudent.id}/spp-bills`)
                            .then(res => res.json()).then(data => this.sppBills = data);
                    } else {
                        this.sppBills = [];
                    }
                });
            }
        }
    }
</script>
</x-app-layout>
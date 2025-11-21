<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg"
     x-data="arrearsTab({
        initialExemptEnrollments: {{ $enrollments->toJson() }}
     })">
    <div class="p-6 bg-white border-b border-gray-200 space-y-6">
        
        {{-- Header & Form Pencarian --}}
        <div>
            <h3 class="text-lg leading-6 font-medium text-gray-900">Siswa Bebas Tunggakan</h3>
            <p class="mt-1 text-sm text-gray-500">Cari dan tambahkan siswa yang akan dibebaskan dari perhitungan tunggakan.</p>
            
            <div class="mt-4 relative">
                <input type="text" x-model="searchQuery" @input.debounce.500ms="searchStudents()"
                       class="block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm"
                       placeholder="Ketik nama atau NIS siswa untuk ditambahkan...">
                
                {{-- Hasil Pencarian --}}
                <div x-show="searchResults.length > 0" x-transition class="absolute z-10 mt-1 w-full md:w-1/2 bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto">
                    <template x-for="result in searchResults" :key="result.id">
                        <div @click="selectStudent(result)" class="cursor-pointer hover:bg-gray-100 p-3">
                            <p class="text-sm font-medium text-gray-900" x-text="result.student.full_name"></p>
                            <p class="text-sm text-gray-500" x-text="`${result.student.nis} - ${result.student_class.name}`"></p>
                        </div>
                    </template>
                </div>
                <div x-show="isLoadingSearch" class="absolute top-0 right-0 mt-2 mr-3">
                    <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Siswa yang Sudah Dibebaskan --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alasan Pembebasan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-if="exemptEnrollments.length === 0">
                        <tr><td colspan="3" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada siswa yang dibebaskan dari tunggakan.</td></tr>
                    </template>
                    <template x-for="enrollment in exemptEnrollments" :key="enrollment.id">
                        <tr @click="cancelExemption(enrollment.id)" class="cursor-pointer hover:bg-red-50" title="Klik untuk membatalkan pembebasan">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900" x-text="enrollment.student.full_name"></div>
                                <div class="text-sm text-gray-500" x-text="enrollment.student.nis"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700" x-text="enrollment.student_class.name"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="enrollment.arrears_exemption_reason"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal untuk Input Alasan --}}
    {{-- ▼▼▼ MODAL UNTUK INPUT ALASAN (YANG TERLEWAT) ▼▼▼ --}}
    <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed z-20 inset-0 overflow-y-auto" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            {{-- Latar belakang overlay --}}
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="isModalOpen = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            {{-- Panel Modal --}}
            <div @click.away="isModalOpen = false" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Bebaskan Tunggakan Siswa
                    </h3>
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 mb-2">
                            Anda akan membebaskan siswa: <strong x-text="selectedStudent?.student.full_name"></strong>
                        </p>
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700">Alasan Pembebasan (Wajib Diisi)</label>
                            <div class="mt-1">
                                <textarea x-model="reason" id="reason" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Cth: Siswa titipan pemerintah daerah"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button @click="saveExemption()" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan
                    </button>
                    <button @click="isModalOpen = false" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- ▲▲▲ AKHIR DARI KODE MODAL ▲▲▲ --}}
</div>

<script>
    function arrearsTab(config) {
        return {
            searchQuery: '',
            searchResults: [],
            exemptEnrollments: config.initialExemptEnrollments,
            isLoadingSearch: false,
            isModalOpen: false,
            selectedStudent: null,
            reason: '',

            searchStudents() {
                if (this.searchQuery.length < 2) {
                    this.searchResults = [];
                    return;
                }
                this.isLoadingSearch = true;
                fetch(`{{ route('exemptions.arrears.search') }}?q=${this.searchQuery}`)
                    .then(res => res.json())
                    .then(data => { this.searchResults = data; })
                    .finally(() => this.isLoadingSearch = false);
            },

            selectStudent(enrollment) {
                this.selectedStudent = enrollment;
                this.isModalOpen = true;
                this.searchResults = [];
                this.searchQuery = '';
            },

            saveExemption() {
                if (!this.reason.trim()) {
                    alert('Alasan pembebasan wajib diisi.');
                    return;
                }
                const url = `{{ url('exemptions/arrears') }}/${this.selectedStudent.id}/toggle`;
                this.submitToggle(url, true, this.reason.trim(), (updatedEnrollment) => {
                    this.exemptEnrollments.push(updatedEnrollment); // Tambahkan ke daftar
                    this.isModalOpen = false;
                    this.reason = '';
                });
            },

            cancelExemption(enrollmentId) {
                if (!confirm('Anda yakin ingin membatalkan pembebasan tunggakan untuk siswa ini? Mereka akan kembali masuk ke dalam perhitungan tunggakan.')) return;
                
                const url = `{{ url('exemptions/arrears') }}/${enrollmentId}/toggle`;
                this.submitToggle(url, false, null, () => {
                    // Hapus dari daftar
                    const index = this.exemptEnrollments.findIndex(e => e.id === enrollmentId);
                    if (index > -1) this.exemptEnrollments.splice(index, 1);
                });
            },

            submitToggle(url, newState, newReason, callback) {
                fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ is_exempt: newState, reason: newReason })
                })
                .then(res => res.ok ? res.json() : Promise.reject('Gagal mengubah status.'))
                .then(data => {
                    if (data.enrollment) callback(data.enrollment);
                })
                .catch(err => alert('Terjadi kesalahan: ' + err));
            }
        }
    }
</script>
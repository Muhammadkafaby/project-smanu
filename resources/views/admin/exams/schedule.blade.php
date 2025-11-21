<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Jadwal Ujian
        </h2>
        <p class="text-sm text-gray-600">Untuk Acara Ujian: {{ $exam->name }}</p>
    </x-slot>

    @php
        $isCurriculumContext = request()->routeIs('curriculum.*');
        $routePrefix = $isCurriculumContext ? 'curriculum' : 'admin';
        $destroyOneUrlBase = $isCurriculumContext ? '' : rtrim(route('admin.exams.schedule.destroyOne', [$exam, 0]), '0');
        
        // ▼▼▼ BACA STATE DARI URL SAAT HALAMAN DILOAD ▼▼▼
        $initialDay = request('day', '');
        $initialPage = request('page', 1);
    @endphp

    @unless($isCurriculumContext)
        <form id="deleteScheduleForm" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endunless

    <div
        class="bg-white p-6 shadow-sm sm:rounded-lg"
        x-data="scheduleFilter('{{ $filterUrl }}', {{ json_encode($schedules) }}, '{{ $destroyOneUrlBase }}', '{{ $initialDay }}', {{ $initialPage }})"
    >
        @if(session('success_html'))
            <div class="p-4 mb-4 bg-green-50 text-green-800 rounded-lg shadow-sm">
                {!! session('success_html') !!}
            </div>
        @elseif(session('success'))
            <div class="p-4 mb-4 bg-green-100 text-green-800 rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error_html'))
            <div class="p-4 mb-4 bg-red-50 text-red-800 rounded-lg shadow-sm">
                {!! session('error_html') !!}
            </div>
        @elseif(session('error'))
            <div class="p-4 mb-4 bg-red-100 text-red-800 rounded-lg shadow-sm">
                {!! session('error') !!}
            </div>
        @endif

        {{-- BAGIAN ATAS: TOMBOL AKSI & IMPOR --}}
        <div class="bg-white p-4 -mx-6 -mt-6 mb-6 border-b">
            <div class="flex flex-wrap justify-between items-center gap-4">
                <a href="{{ route($routePrefix.'.exams.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300">
                    &larr; Kembali
                </a>

                {{-- Tombol-tombol di sisi kanan --}}
                <div class="flex items-center gap-4">
                    <div x-data="{ showImport: false }" class="relative">
                        <button @click="showImport = !showImport"
                                class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700">
                            Impor Jadwal dari Excel
                        </button>

                        <div x-show="showImport" @click.away="showImport = false" x-cloak
                             class="absolute right-0 mt-2 bg-white border p-4 rounded-lg shadow-lg w-80 z-20">
                            <form action="{{ route($routePrefix.'.exams.schedule.import', $exam) }}"
                                  method="POST" enctype="multipart/form-data">
                                @csrf
                                <label class="block text-sm font-medium mb-2">Unggah File Jadwal</label>
                                <input type="file" name="schedule_file" required class="block w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                                <button type="submit"
                                        class="mt-3 w-full px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold">
                                    Proses Impor
                                </button>
                                <p class="text-xs mt-2 text-gray-500">
    <a href="{{ route($routePrefix.'.exams.schedule.export', $exam) }}"  // <-- PASTIKAN MEMANGGIL .export
       class="text-indigo-600 font-bold hover:underline">
        Unduh template
    </a> untuk format yang benar.
</p>
                                </p>
                            </form>
                        </div>
                    </div>

                    @unless($isCurriculumContext)
                    <form action="{{ route('admin.exams.schedule.destroyAll', $exam) }}" method="POST" onsubmit="return confirm('Anda yakin ingin menghapus SEMUA jadwal untuk acara ujian ini? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-md hover:bg-red-700" title="Hapus semua jadwal yang sudah ada">
                            Hapus Semua Jadwal
                        </button>
                    </form>
                    @endunless
                </div>
            </div>
        </div>

        {{-- BAGIAN JADWAL SAAT INI --}}
        <div class="mt-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Jadwal Saat Ini</h3>
                <div class="flex items-center gap-2">
                    <label for="day_filter" class="text-sm font-medium">Filter Hari:</label>
                    <select id="day_filter" x-model="selectedDay" class="rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Semua Hari</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
            </div>
            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hari</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            @unless($isCurriculumContext)
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            @endunless
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm">
                        <template x-if="isLoading">
                            <tr><td colspan="{{ $isCurriculumContext ? 5 : 6 }}" class="p-4 text-center text-gray-500">Memuat data...</td></tr>
                        </template>
                        <template x-if="!isLoading && schedules.length === 0">
                            <tr><td colspan="{{ $isCurriculumContext ? 5 : 6 }}" class="p-4 text-center text-gray-500">Tidak ada jadwal untuk kriteria ini.</td></tr>
                        </template>
                        <template x-for="schedule in paginatedSchedules" :key="schedule.id">
                            <tr>
                                <td class="px-4 py-3" x-text="schedule.day"></td>
                                <td class="px-4 py-3" x-text="formatDate(schedule.date)"></td>
                                <td class="px-4 py-3" x-text="`${formatTime(schedule.start_time)} - ${formatTime(schedule.end_time)}`"></td>
                                <td class="px-4 py-3 font-medium" x-text="schedule.subject_name"></td>
                                <td class="px-4 py-3" x-text="schedule.student_class ? schedule.student_class.name : 'Semua Kelas'"></td>
                                @unless($isCurriculumContext)
                                    <td class="px-4 py-3">
                                        <button @click="confirmDelete(schedule.id)"
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Hapus
                                        </button>
                                    </td>
                                @endunless
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="mt-4" x-show="!isLoading && totalPages > 1">
                <nav class="flex items-center justify-between">
                    <p class="text-sm text-gray-700">
                        Menampilkan <span x-text="firstItem"></span> sampai <span x-text="lastItem"></span> dari <span x-text="schedules.length"></span> hasil
                    </p>
                    <div class="flex items-center gap-2">
                        <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border rounded-md disabled:opacity-50">&laquo; Sebelumnya</button>
                        <span x-text="`Halaman ${currentPage} dari ${totalPages}`" class="text-sm"></span>
                        <button @click="nextPage" :disabled="currentPage === totalPages" class="px-3 py-1 border rounded-md disabled:opacity-50">Berikutnya &raquo;</button>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function scheduleFilter(baseUrl, initialSchedules, destroyUrlBase, initialDay, initialPage) {
        return {
            schedules: Array.isArray(initialSchedules) ? initialSchedules : [],
            destroyUrlBase: destroyUrlBase,
            selectedDay: '',
            isLoading: false,
            currentPage: 1,
            perPage: 15,
            
            init() {
                // Set state awal dari parameter yang dikirim dari Blade
                this.selectedDay = initialDay || '';
                this.currentPage = parseInt(initialPage) || 1;

                // Jika halaman dimuat dengan filter hari aktif (misal setelah redirect),
                // langsung panggil fetchSchedules untuk memuat data yang sesuai.
                if (this.selectedDay) {
                    this.fetchSchedules();
                }

                // Monitor perubahan filter oleh pengguna
                this.$watch('selectedDay', (newValue) => {
                    this.currentPage = 1; // Selalu reset ke halaman 1 jika filter diubah manual
                    this.fetchSchedules();
                });
            },

            async fetchSchedules() {
                this.isLoading = true;
                try {
                    const url = new URL(baseUrl, window.location.origin);
                    if (this.selectedDay) url.searchParams.set('day', this.selectedDay);
                    const response = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
                    if (!response.ok) {
                        let serverMsg = '';
                        const ct = response.headers.get('Content-Type') || '';
                        if (ct.includes('application/json')) {
                            const errJson = await response.json().catch(() => null);
                            serverMsg = errJson?.message || JSON.stringify(errJson || {});
                        } else {
                            serverMsg = (await response.text()).slice(0, 500);
                        }
                        throw new Error(`Server error ${response.status}. ${serverMsg}`);
                    }
                    const data = await response.json();
                    if (!Array.isArray(data)) throw new Error('Format respons tidak valid. Diharapkan array jadwal.');
                    this.schedules = data;
                    this.currentPage = 1;
                } catch (error) {
                    console.error('Kesalahan AJAX jadwal:', error);
                    this.schedules = [];
                    alert('Gagal memuat data jadwal.\n' + (error?.message || 'Cek Console (F12) untuk detail.'));
                } finally {
                    this.isLoading = false;
                }
            },
            
            confirmDelete(scheduleId) {
                if (confirm('Anda yakin ingin menghapus jadwal ini?')) {
                    const form = document.getElementById('deleteScheduleForm');
                    if (form && this.destroyUrlBase) {
                        // Hapus input lama jika ada, untuk menghindari duplikasi
                        form.querySelector('input[name=redirect_day]')?.remove();
                        form.querySelector('input[name=redirect_page]')?.remove();
                        
                        // Buat hidden input untuk mengirim filter hari saat ini
                        const dayInput = document.createElement('input');
                        dayInput.type = 'hidden';
                        dayInput.name = 'redirect_day';
                        dayInput.value = this.selectedDay;
                        form.appendChild(dayInput);

                        // Buat hidden input untuk mengirim halaman paginasi saat ini
                        const pageInput = document.createElement('input');
                        pageInput.type = 'hidden';
                        pageInput.name = 'redirect_page';
                        pageInput.value = this.currentPage;
                        form.appendChild(pageInput);

                        // Set action dan submit form
                        form.action = this.destroyUrlBase + scheduleId;
                        form.submit();
                    } else {
                        console.error('Formulir hapus (#deleteScheduleForm) tidak ditemukan.');
                        alert('Terjadi kesalahan. Tidak bisa menghapus jadwal.');
                    }
                }
            },

            get totalPages() { return Math.max(1, Math.ceil((this.schedules?.length || 0) / this.perPage)); },
            get paginatedSchedules() {
                const start = (this.currentPage - 1) * this.perPage;
                return (this.schedules || []).slice(start, start + this.perPage);
            },
            get firstItem() { const t = (this.schedules || []).length; return t === 0 ? 0 : (this.currentPage - 1) * this.perPage + 1; },
            get lastItem() { const t = (this.schedules || []).length; const l = this.currentPage * this.perPage; return l > t ? t : l; },
            nextPage() { if (this.currentPage < this.totalPages) this.currentPage++; },
            prevPage() { if (this.currentPage > 1) this.currentPage--; },
            formatDate(d) { return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); },
            formatTime(t) { return (t || '').substring(0, 5); }
        }
    }
    </script>
    @endpush
</x-app-layout>
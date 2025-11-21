<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Pengaturan Ruangan & Kursi Ujian</h2>
    <p class="text-sm text-gray-600">Untuk Acara Ujian: {{ $exam->name }}</p>
  </x-slot>

  <div
    x-data="seatingArrangement()"
    x-init="setup($el.dataset)"
    {{-- kirim semua config via data-* biar aman dari parsing --}}
    data-filter-url="{{ route('admin.exams.seating', $exam) }}"
    data-save-url="{{ route('admin.exams.seating.autosave', $exam) }}"
    data-csrf="{{ csrf_token() }}"
    data-print-base="{{ route('admin.exams.cards.print', $exam) }}"
    data-download-base="{{ route('admin.exams.seating.download', $exam) }}"
    data-enrollments='@json($enrollments)'
  >
    <div class="bg-white p-4 shadow-sm sm:rounded-lg mb-6 sticky top-0 z-10">
      <div class="flex flex-wrap justify-between items-center gap-4">
        <a href="{{ route('admin.exams.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300">
          &larr; Kembali ke Daftar Ujian
        </a>

        <div class="flex items-center gap-2">
          <label for="class_filter" class="text-sm font-medium">Filter Kelas:</label>
          <select x-model="selectedClass" @change="filterStudents"
                  id="class_filter" class="form-select rounded-md text-sm">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
              <option value="{{ $class->id }}">{{ $class->name }}</option>
            @endforeach
          </select>
        </div>

        {{-- Impor denah --}}
        <div x-data="{ showImport: false }" class="relative">
          <button @click="showImport = !showImport"
                  class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700">
            Impor Denah
          </button>
          <div x-show="showImport" @click.away="showImport = false" x-cloak
               class="absolute right-0 mt-2 bg-white border p-4 rounded-lg shadow-lg w-72 z-20">
            <form action="{{ route('admin.exams.seating.import', $exam) }}" method="POST" enctype="multipart/form-data">
              @csrf
              <label class="block text-sm font-medium mb-2">Unggah File Denah (XLSX, XLS)</label>
              <input type="file" name="seating_file" required
                     class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
              <button type="submit" class="mt-3 w-full px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold">
                Proses Impor
              </button>
              <p class="text-xs mt-2 text-gray-500">
                <a href="{{ route('admin.exams.seating.export_template', $exam) }}"
                   class="text-indigo-600 font-bold hover:underline">
                  Unduh template yang sudah terisi data siswa di sini.
                </a>
              </p>
            </form>
          </div>
        </div>

        {{-- Unduh denah per ruang --}}
        <div class="flex items-center gap-2">
          <label for="room_download" class="text-sm font-medium">Unduh Denah:</label>
          <select x-model="selectedRoom" id="room_download" class="form-select rounded-md text-sm">
            <template x-for="room in rooms" :key="room">
              <option :value="room" x-text="`Ruang ${room}`"></option>
            </template>
          </select>
          <a :href="downloadUrl()"
             :class="selectedRoom ? 'bg-red-600 hover:bg-red-700' : 'bg-red-300 cursor-not-allowed'"
             class="px-4 py-2 text-white text-sm font-semibold rounded-md">
            Download PDF
          </a>
        </div>
        {{-- Cetak Label Kursi (PDF) --}}
        <a href="{{ route('admin.exams.seating.labels_all', $exam) }}"
          class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-md hover:bg-red-700">
          Download Label (Semua Ruang)
        </a>
        {{-- Cetak semua kartu (HTML) --}}
        <a :href="selectedClass ? (printBase + '?class_id=' + selectedClass) : printBase"
           target="_blank"
           class="px-4 py-2 bg-teal-600 text-white text-sm font-semibold rounded-md hover:bg-teal-700">
          Cetak Semua Kartu (HTML)
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

      <template x-if="isLoading">
        <p class="text-gray-500 col-span-full text-center">Memuat data siswa...</p>
      </template>

      <template x-if="!isLoading">
        <template x-for="enrollment in students" :key="enrollment.id">
          <div class="border rounded-lg shadow-sm p-3 bg-white">
            <div class="font-bold text-sm" x-text="enrollment.student.full_name"></div>
            <div class="text-xs text-gray-500" x-text="enrollment.student_class?.name || '-'"></div>

            <div class="mt-2 grid grid-cols-2 gap-2">
              <input type="text"
                     x-model="enrollment.student.exam_seat_assignment.room_number"
                     @input.debounce.600ms="autosave(
                       enrollment.student_id,
                       enrollment.student.exam_seat_assignment.room_number,
                       enrollment.student.exam_seat_assignment.seat_number
                     )"
                     placeholder="Ruang" class="form-input text-xs">
              <input type="text"
                     x-model="enrollment.student.exam_seat_assignment.seat_number"
                     @input.debounce.600ms="autosave(
                       enrollment.student_id,
                       enrollment.student.exam_seat_assignment.room_number,
                       enrollment.student.exam_seat_assignment.seat_number
                     )"
                     placeholder="Kursi" class="form-input text-xs">
            </div>

            <div class="text-right text-xs mt-1 h-4">
              <span x-show="getStatus(enrollment.student_id) === 'saving'" class="text-gray-400">Menyimpan...</span>
              <span x-show="getStatus(enrollment.student_id) === 'saved'" class="text-green-500">Tersimpan ✓</span>
              <span x-show="getStatus(enrollment.student_id) === 'error'" class="text-red-500">Gagal!</span>
            </div>
          </div>
        </template>
      </template>

    </div>
  </div>

  @push('scripts')
  <script>
    function seatingArrangement() {
      return {
        // state
        students: [],
        selectedClass: '',
        selectedRoom: '',
        isLoading: false,
        saveStatus: {},
        // config
        filterUrl: '',
        saveUrl: '',
        csrf: '',
        printBase: '',
        downloadBase: '',

        setup(ds) {
          this.filterUrl   = ds.filterUrl;
          this.saveUrl     = ds.saveUrl;
          this.csrf        = ds.csrf;
          this.printBase   = ds.printBase;
          this.downloadBase= ds.downloadBase;

          // parse enrollments aman
          let arr = [];
          try { arr = JSON.parse(ds.enrollments || '[]'); } catch (e) { arr = []; }
          this.students = arr.map(e => this.normalize(e));

          // set ruang default
          this.$nextTick(() => this.ensureSelectedRoom());
          this.$watch('students', () => this.ensureSelectedRoom());
        },

        normalize(e) {
          e = e || {};
          e.student = e.student || {};
          e.student_class = e.student_class || { name: '' };
          e.student.exam_seat_assignment = e.student.exam_seat_assignment || { room_number: '', seat_number: '' };
          return e;
        },

        get rooms() {
          const set = new Set();
          (this.students || []).forEach(e => {
            const r = e.student?.exam_seat_assignment?.room_number;
            if (r) set.add(String(r));
          });
          return Array.from(set).sort((a,b)=> a.localeCompare(b, 'id', { numeric:true }));
        },

        ensureSelectedRoom() {
          if (!this.selectedRoom && this.rooms.length) this.selectedRoom = this.rooms[0];
          if (this.selectedRoom && !this.rooms.includes(this.selectedRoom)) {
            this.selectedRoom = this.rooms[0] || '';
          }
        },

        downloadUrl() {
          return this.selectedRoom ? (this.downloadBase + '?room=' + encodeURIComponent(this.selectedRoom)) : '#';
        },

        getStatus(id) { return this.saveStatus[id] || ''; },

        async filterStudents() {
          this.isLoading = true;
          try {
            const url = new URL(this.filterUrl, window.location.origin);
            if (this.selectedClass) url.searchParams.set('class_id', this.selectedClass);
            const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            this.students = (data || []).map(e => this.normalize(e));
          } catch (e) {
            alert('Gagal memfilter data.');
          } finally {
            this.isLoading = false;
          }
        },

        async autosave(studentId, room, seat) {
          this.saveStatus[studentId] = 'saving';
          try {
            const res = await fetch(this.saveUrl, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.csrf,
                'Accept': 'application/json'
              },
              body: JSON.stringify({
                student_id: studentId,
                room: room || '',
                seat: seat || ''
              })
            });
            if (!res.ok) throw new Error('network');
            await res.json();
            this.saveStatus[studentId] = 'saved';
            setTimeout(() => { this.saveStatus[studentId] = '' }, 1500);
          } catch (e) {
            this.saveStatus[studentId] = 'error';
          }
        }
      }
    }
  </script>
  @endpush
</x-app-layout>

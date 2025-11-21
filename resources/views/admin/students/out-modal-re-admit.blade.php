<div id="reAdmitModal"
     class="fixed inset-0 z-50 bg-gray-600/50 hidden"
     aria-modal="true" role="dialog">
  <!-- wrapper untuk posisi (hindari sticky) -->
  <div class="min-h-screen w-full flex items-start md:items-center justify-center p-4">
    <!-- kartu modal -->
    <div class="w-full max-w-md bg-white rounded-md shadow-lg">
      <div class="px-5 py-4 border-b">
        <h3 class="text-lg leading-6 font-medium text-gray-900 text-center" id="reAdmitModalTitle">
          Masukan Siswa Kembali
        </h3>
      </div>

      <form id="reAdmitForm" method="POST" action="" class="px-5 pt-4 pb-2 space-y-4">
        @csrf

        <div>
          <label for="academic_year_id" class="block text-sm font-medium text-gray-700">Tahun Ajaran</label>
          <select id="academic_year_id" name="academic_year_id"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @foreach($academicYears as $year)
              <option value="{{ $year->id }}" {{ $year->id == $activeYearId ? 'selected' : '' }}>
                {{ $year->name }} {{ $year->is_active ? '(Aktif)' : '' }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="new_class_id" class="block text-sm font-medium text-gray-700">Masukkan ke Kelas</label>
          <select id="new_class_id" name="new_class_id"
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">-- Pilih Kelas --</option>
          </select>
        </div>

        <div>
          <label for="re_admission_date" class="block text-sm font-medium text-gray-700">Tanggal Masuk Kembali</label>
          <input type="date" id="re_admission_date" name="re_admission_date"
                 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>
      </form>

      <div class="px-5 pb-5 space-y-2">
        <button id="submitReAdmit"
                class="w-full px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md shadow hover:bg-green-700">
          Simpan dan Aktifkan Kembali
        </button>
        <button id="closeReAdmitModal"
                class="w-full px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow hover:bg-gray-300">
          Batal
        </button>
      </div>
    </div>
  </div>
</div>

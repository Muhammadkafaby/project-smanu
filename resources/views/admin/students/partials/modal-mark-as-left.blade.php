{{-- Modal untuk Tandai Siswa Keluar --}}
<div id="markAsLeftModal" class="fixed inset-0 z-50 hidden">
  {{-- backdrop --}}
  <div class="absolute inset-0 bg-gray-600/50"></div>

  {{-- kotak modal --}}
  <div id="markAsLeftDialog"
       class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
    <div class="mt-3 text-center">
      <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">Tandai Siswa Keluar</h3>
      <div class="mt-2 px-7 py-3">
        <p class="text-sm text-gray-500 mb-4">
          Anda akan mengubah status siswa ini menjadi 'Keluar'. Semua tagihan yang belum lunas setelah tanggal keluar akan dihapus.
        </p>
        <form id="markAsLeftForm" method="POST" action="">
            @csrf
            <div class="text-left space-y-4">
                {{-- ✅ TAMBAHAN: Pilihan Status Keluar --}}
                <div>
                    <label for="status_keluar" class="block text-sm font-medium text-gray-700">Status Keluar</label>
                    <select name="status_keluar" id="status_keluar" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        <option value="keluar">Keluar (Pindah/Berhenti)</option>
                        <option value="lulus">Lulus</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700">Tanggal Keluar / Lulus</label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
            </div>
        </form>
      </div>

      <div class="items-center px-4 py-3">
        <button id="submitModal"
                class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
          Simpan dan Proses
        </button>
        <button id="closeModal"
                class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300">
          Batal
        </button>
      </div>
    </div>
  </div>
</div>

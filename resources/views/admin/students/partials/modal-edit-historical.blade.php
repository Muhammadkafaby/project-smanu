{{-- Modal untuk Edit Data Historis --}}
<div id="editHistoricalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            [cite_start]<h3 class="text-lg leading-6 font-medium text-gray-900" id="editHistoricalModalTitle">Edit Detail Pendaftaran</h3> [cite: 55]
            <div class="mt-2 px-7 py-3">
                <form id="editHistoricalForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="text-left space-y-4">
                        <div>
                            <label for="start_date_input" class="block text-sm font-medium text-gray-700">Tanggal Mulai Aktif</label>
                            [cite_start]<input type="date" name="start_date" id="start_date_input" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required> [cite: 57]
                        </div>
                        <div>
                            <label for="end_date_input" class="block text-sm font-medium text-gray-700">Tanggal Keluar (Kosongkan jika masih aktif)</label>
                            [cite_start]<input type="date" name="end_date" id="end_date_input" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"> [cite: 58]
                        </div>
                        <div>
                            <label for="status_input" class="block text-sm font-medium text-gray-700">Status Pendaftaran</label>
                            [cite_start]<select name="status" id="status_input" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required> [cite: 59, 60]
                                <option value="naik_kelas">Naik Kelas</option>
                                <option value="aktif">Aktif</option>
                                [cite_start]<option value="aktif_pindahan">Aktif Pindahan</option> [cite: 61]
                                <option value="aktif_kembali">Aktif Kembali</option>
                                <option value="mengulang">Mengulang</option>
                                [cite_start]<option value="lulus">Lulus</option> [cite: 62]
                                <option value="keluar">Keluar</option>
                            [cite_start]</select> [cite: 63]
                        </div>
                    </div>
                </form>
            </div>
            <div class="items-center px-4 py-3">
                <button id="submitEditHistorical" class="px-4 py-2 bg-teal-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-teal-700">
                    Simpan Perubahan
                </button>
                <button id="closeEditHistoricalModal" class="mt-2 px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-300">
                    Batal
                [cite_start]</button> [cite: 65]
            </div>
        </div>
    </div>
</div>
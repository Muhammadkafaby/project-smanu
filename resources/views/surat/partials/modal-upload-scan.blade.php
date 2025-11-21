{{-- Modal untuk Upload Scan --}}
<div id="uploadModal" class="fixed inset-0 bg-black/40 hidden z-50 flex items-center justify-center">
    <div class="bg-white max-w-lg w-full rounded shadow-lg p-6">
        <h3 class="font-semibold text-lg mb-4">Upload Scan Surat Terarsip</h3>
        <form id="uploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-4">
                <p class="text-sm">Pilih file (PDF/JPG/PNG, max 5MB) untuk surat: <br><b id="uploadLetterSubject" class="font-medium"></b>.</p>
                <div>
                    <label for="attachmentFile" class="block mb-1 text-sm">File Scan</label>
                    <input type="file" name="attachment" id="attachmentFile" required class="w-full text-sm">
                </div>
                <div class="flex gap-2 justify-end pt-4">
                    <button type="button" onclick="closeUploadModal()" class="btn px-4 py-2">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2">Upload dan Arsipkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const uploadModal = document.getElementById('uploadModal');
    const uploadForm = document.getElementById('uploadForm');
    const uploadLetterSubject = document.getElementById('uploadLetterSubject');

    function openUploadModal(actionUrl, subject) {
        uploadForm.action = actionUrl;
        uploadLetterSubject.textContent = subject;
        uploadModal.classList.remove('hidden');
    }

    function closeUploadModal() {
        uploadModal.classList.add('hidden');
    }
</script>
@endpush
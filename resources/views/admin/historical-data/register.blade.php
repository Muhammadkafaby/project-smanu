<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lengkapi Data Historis (Tahap 3): Registrasi Siswa untuk T.A. {{ $historicalYear->name }}
        </h2>
    </x-slot>

     <div class="space-y-8">
            @if(!$is_active_year)
            <div class="p-4 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50" role="alert">
              <span class="font-medium">Mode Hanya Lihat!</span> Anda harus berada di tahun ajaran aktif untuk bisa mengubah data historis.
            </div>
            <div id="page-metadata" data-is-active-year="false"></div>
            @else
            <div id="page-metadata" data-is-active-year="true"></div>
            @endif
            {{-- Menampilkan semua jenis notifikasi --}}
            @if (session('success_enrollment')) <div class="bg-green-100 border-green-400 text-green-700 p-4 rounded-md" role="alert">{!! session('success_enrollment') !!}</div> @endif
            @if (session('error_enrollment')) <div class="bg-red-100 border-red-400 text-red-700 p-4 rounded-md" role="alert">{!! session('error_enrollment') !!}</div> @endif
            @if (session('success_alumni')) <div class="bg-green-100 border-green-400 text-green-700 p-4 rounded-md" role="alert">{!! session('success_alumni') !!}</div> @endif
            @if (session('error_alumni')) <div class="bg-red-100 border-red-400 text-red-700 p-4 rounded-md" role="alert">{!! session('error_alumni') !!}</div> @endif
            @if (session('success_cancel')) <div class="bg-green-100 border-green-400 text-green-700 p-4 rounded-md" role="alert">{!! session('success_cancel') !!}</div> @endif
            @if (session('error_cancel')) <div class="bg-red-100 border-red-400 text-red-700 p-4 rounded-md" role="alert">{!! session('error_cancel') !!}</div> @endif

            <div class="flex justify-start">
                 <a href="{{ route('admin.historical-data.setup.show', ['academic_year_id' => $historicalYear->id]) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg text-sm">&larr; Kembali ke Tahap 2</a>
            </div>

            {{-- BAGIAN 3.A: Registrasi Siswa Naik Kelas (Mundur) --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Langkah 3.A: Registrasikan Siswa Naik Kelas</h3>
                    
                    @if(!$sourceYear)
                        <p class="text-red-500">Data tahun ajaran setelah {{ $historicalYear->name }} tidak ditemukan. Tidak dapat mengambil data siswa untuk proses naik kelas mundur.</p>
                    @else
                    <form action="{{ route('admin.historical-data.register.process') }}" method="POST">
                        @csrf
                        <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
                        
                        {{-- Pemilihan Siswa --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Pilih Siswa (Berdasarkan data T.A. {{ $sourceYear->name }})</label>
                            <p class="text-xs text-gray-500 mb-2">Contoh: Pilih siswa kelas XI di T.A. {{ $sourceYear->name }} untuk didaftarkan ke kelas X di T.A. {{ $historicalYear->name }}.</p>
                            <div class="mt-2 h-60 border rounded-md p-2 overflow-y-auto space-y-2">
                                @forelse($unenrolledStudentsByClass as $className => $enrollments)
                                    <details class="border rounded-md">
                                        <summary class="p-2 cursor-pointer font-semibold bg-gray-50 hover:bg-gray-100">
                                            {{ $className }} ({{ $enrollments->count() }} siswa)
                                        </summary>
                                        <div class="p-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                            <div class="col-span-full mb-2 border-b pb-2">
                                                <input type="checkbox" class="select-all-class" data-class-group="{{ Str::slug($className) }}">
                                                <label class="font-medium">Pilih Semua di Kelas Ini</label>
                                            </div>
                                            @foreach($enrollments as $enrollment)
                                                <div class="flex items-center">
                                                    <input type="checkbox" name="student_ids[]" value="{{ $enrollment->student->id }}" id="student_{{ $enrollment->student->id }}" class="mr-2 rounded student-checkbox-{{ Str::slug($className) }}">
                                                    <label for="student_{{ $enrollment->student->id }}">{{ $enrollment->student->nis }} - {{ $enrollment->student->full_name }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </details>
                                @empty
                                    <p class="text-gray-500 p-2">Semua siswa dari T.A. {{ $sourceYear->name }} sudah terdaftar di tahun ajaran ini.</p>
                                @endforelse
                            </div>
                        </div>
                        
                        {{-- Pemilihan Kelas Tujuan --}}
                        <div class="mb-4">
                            <label for="class_id" class="block text-sm font-medium text-gray-700">Daftarkan ke Kelas (di T.A. {{ $historicalYear->name }})</label>
                            <select name="class_id" id="class_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Pilih Kelas Tujuan --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg" @if(!$is_active_year) disabled @endif>Daftarkan Siswa Terpilih</button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
            {{-- ✅ [BAGIAN BARU] Tabel Siswa yang Sudah Terdaftar --}}
            {{-- ✅ [PERBAIKAN] Tampilan Siswa yang Sudah Terdaftar --}}
<div id="enrolled-students-container" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <h3 class="text-lg font-semibold border-b pb-2 mb-4">Siswa yang Sudah Terdaftar di T.A. {{ $historicalYear->name }}</h3>
        
        @if($enrolledStudentsByClass->isEmpty())
            <p class="text-gray-500">Belum ada siswa yang didaftarkan untuk tahun ajaran ini.</p>
        @else
            <div class="space-y-2">
                @foreach($enrolledStudentsByClass as $className => $enrollments)
                    <details class="border rounded-md">
                        <summary class="p-2 cursor-pointer font-semibold bg-gray-50 hover:bg-gray-100">
                            {{ $className }} ({{ $enrollments->count() }} siswa)
                        </summary>
                        <div class="p-3">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b">
                                        <th class="py-2 px-2 text-left">NIS</th>
                                        <th class="py-2 px-2 text-left">Nama Siswa</th>
                                        <th class="py-2 px-2 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($enrollments as $enrollment)
                                        {{-- ✅ [PERBAIKAN] Beri ID unik pada setiap baris --}}
                                        <tr id="enrollment-row-{{ $enrollment->id }}">
                                            <td class="py-2 px-2 w-1/4">{{ $enrollment->student->nis }}</td>
                                            <td class="py-2 px-2 w-1/2">{{ $enrollment->student->full_name }}</td>
                                            <td class="py-2 px-2 w-1/4 text-center">
                                                {{-- ✅ [PERBAIKAN] Ubah dari form menjadi button dengan data-attributes --}}
                                                <button type="button" 
                                                        class="text-red-600 hover:text-red-900 text-sm font-medium cancel-enrollment-btn"
                                                        data-url="{{ route('admin.historical-data.enrollment.cancel', $enrollment) }}"
                                                        data-name="{{ $enrollment->student->full_name }}">
                                                    Batalkan
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                @endforeach
            </div>
        @endif
    </div>
</div>
            {{-- BAGIAN 3.B: Impor Alumni --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold border-b pb-2 mb-4">Langkah 3.B: Impor Alumni (Lulusan Tingkat XII)</h3>
                    <p class="text-sm text-gray-600 mb-4">Gunakan fitur ini untuk mengimpor data siswa yang status terakhirnya adalah 'lulus' dari tingkat XII pada tahun ajaran <strong>{{ $historicalYear->name }}</strong>. Sistem akan membuat data siswa (jika belum ada) dan pendaftaran historis dengan status "lulus".</p>
                    
                    <form action="{{ route('admin.historical-data.register.import-alumni') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="academic_year_id" value="{{ $historicalYear->id }}">
                        
                        <div class="mb-4">
                            <label for="alumni_file" class="block text-sm font-medium text-gray-700">Pilih File Excel Alumni</label>
                            <input type="file" name="alumni_file" id="alumni_file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            <p class="mt-1 text-xs text-gray-500">Format kolom: `nis`, `nama_lengkap`, `nama_kelas_terakhir` (Contoh: XII TKR 1).</p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg" @if(!$is_active_year) disabled @endif>Impor Data Alumni</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Script untuk checkbox "Pilih Semua" --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.select-all-class').forEach(function(selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    const classGroup = this.dataset.classGroup;
                    const isChecked = this.checked;
                    document.querySelectorAll(`.student-checkbox-${classGroup}`).forEach(function(studentCheckbox) {
                        studentCheckbox.checked = isChecked;
                    });
                });
            });
        });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const enrolledContainer = document.getElementById('enrolled-students-container');
        const IS_ACTIVE_YEAR = document.getElementById('page-metadata').dataset.isActiveYear === 'true';
        const notificationContainer = document.querySelector('.max-w-7xl.mx-auto');

        if (!enrolledContainer) return;

        function showNotification(type, message) {
            const colorClasses = type === 'success' 
                ? 'bg-green-100 border-green-400 text-green-700' 
                : 'bg-red-100 border-red-400 text-red-700';
            
            const notification = document.createElement('div');
            notification.className = `${colorClasses} p-4 rounded-md mb-4`;
            notification.setAttribute('role', 'alert');
            notification.innerHTML = message;

            notificationContainer.insertBefore(notification, notificationContainer.firstChild);

            setTimeout(() => {
                notification.style.transition = 'opacity 0.5s ease';
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 500);
            }, 5000);
        }

        enrolledContainer.addEventListener('click', async function(e) {
            if (!e.target.classList.contains('cancel-enrollment-btn')) {
                return;
            }
                if (!IS_ACTIVE_YEAR) {
                alert('Aksi ini hanya bisa dilakukan di tahun ajaran aktif.');
                return;
            }

            const button = e.target;
            const studentName = button.dataset.name;
            const url = button.dataset.url;
            
            if (!confirm(`Anda yakin ingin membatalkan registrasi untuk ${studentName}?`)) {
                return;
            }

            try {
                const response = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan.');
                }

                // ✅ [PERBAIKAN KUNCI] Logika untuk mengambil ID dari URL diperbaiki
                const urlParts = url.split('/');
                const enrollmentId = urlParts[urlParts.length - 2]; // Ambil bagian sebelum 'cancel'
                const row = document.getElementById(`enrollment-row-${enrollmentId}`);

                if (row) {
                    row.style.transition = 'opacity 0.5s ease';
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 500);
                }
                showNotification('success', data.message);

            } catch (error) {
                showNotification('error', error.message);
            }
        });
    });
    </script>
    @endpush
</x-app-layout>
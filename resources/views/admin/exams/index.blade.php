<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Manajemen Acara Ujian</h2>
    </x-slot>

    @php
        // true jika halaman ini dibuka via prefix /curriculum
        $isCurriculumContext = request()->routeIs('curriculum.*');
        // pilih prefix rute dinamis
        $routePrefix = $isCurriculumContext ? 'curriculum' : 'admin';
    @endphp
    <style>
    .btn-action { transition: opacity .15s ease, filter .15s ease, transform .15s ease; }
    .btn-inactive { opacity:.45; filter:grayscale(1); pointer-events:none; }
    </style>

    <div class="space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @if(session('success'))
                <div id="notification" class="mb-4 p-3 rounded border bg-green-100 border-green-300 text-green-700">
                    {{ session('success') }}
                </div>
            @else
                <div id="notification" class="mb-4 hidden"></div>
            @endif

            {{-- Toolbar seperti halaman majors --}}
            <div class="sticky top-0 z-5 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-4 pb-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="inline-flex rounded-md shadow-sm" role="group">
                        @unless($isCurriculumContext)
                            <a id="btnCreate" href="{{ route('admin.exams.create') }}"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-gray-200 rounded-l-lg hover:bg-blue-700">
                            Buat Ujian
                            </a>
                        @endunless

                        {{-- tombol2 yang menunggu pilihan baris --}}
                        <a id="btnStudents" href="#"
                        class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-slate-600 border-t border-b border-gray-200 hover:bg-slate-700 -ml-px"
                        aria-disabled="true">Peserta</a>

                        <a id="btnSchedule" href="#"
                        class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-cyan-600 border-t border-b border-gray-200 hover:bg-cyan-700 -ml-px"
                        aria-disabled="true">Jadwal</a>

                        @unless($isCurriculumContext)
                            <a id="btnSeating" href="#"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-emerald-600 border-t border-b border-gray-200 hover:bg-emerald-700 -ml-px"
                            aria-disabled="true">Atur Kursi</a>

                            <a id="btnPrintCards" href="#" target="_blank"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-teal-600 border-t border-b border-gray-200 hover:bg-teal-700 -ml-px"
                            aria-disabled="true">Cetak Kartu</a>
                            
                            {{-- ▼▼▼ TOMBOL BARU DITAMBAHKAN DI SINI ▼▼▼ --}}
                            <a id="btnPrintEnvelopes" href="#" target="_blank"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-orange-600 border-t border-b border-gray-200 hover:bg-orange-700 -ml-px"
                            aria-disabled="true">Cetak Kop Map Soal</a>
                            {{-- ▲▲▲ AKHIR TOMBOL BARU ▲▲▲ --}}
                            {{-- ▼▼▼ TOMBOL BARU ▼▼▼ --}}
                            <a id="btnPrintReports" href="#" target="_blank"
                                class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-gray-600 border-t border-b border-gray-200 hover:bg-gray-700 -ml-px"
                                aria-disabled="true">Cetak Berita Acara</a>
                            <a id="btnPrintAttendanceGrid" href="#" target="_blank"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-blue-800 border-t border-b border-gray-200 hover:bg-blue-900 -ml-px"
                            aria-disabled="true">Cetak Daftar Hadir (Grid)</a>
                            {{-- ▲▲▲ AKHIR TOMBOL BARU ▲▲▲ --}}
                            <a id="btnPrintAttendances" href="#" target="_blank"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-blue-800 border-t border-b border-gray-200 hover:bg-blue-900 -ml-px"
                            aria-disabled="true">Cetak Daftar Hadir</a>

                            <a id="btnEdit" href="#"
                            class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-purple-600 border-t border-b border-gray-200 hover:bg-purple-700 -ml-px"
                            aria-disabled="true">Edit</a>

                            <button id="btnDelete" type="button"
                                    class="btn-action btn-inactive px-4 py-2 text-sm font-medium text-white bg-red-600 border border-gray-200 rounded-r-lg hover:bg-red-700 -ml-px"
                                    disabled>Hapus</button>
                        @endunless
                    </div>

                    <a href="{{ route('dashboard') }}"
                        class="ml-auto bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 text-sm">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

            {{-- Tabel daftar ujian --}}
            <div class="mt-4 overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="w-1/12 py-2 px-4 text-left">No</th>
                            <th class="w-4/12 py-2 px-4 text-left">Nama Ujian</th>
                            <th class="w-2/12 py-2 px-4 text-left">Tahun Ajaran</th>
                            <th class="w-3/12 py-2 px-4 text-left">Tanggal</th>
                            <th class="w-2/12 py-2 px-4 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody id="exams-table-body" class="divide-y">
                        @php $start = ($exams->currentPage() - 1) * $exams->perPage(); @endphp
                        @forelse($exams as $i => $exam)
                            @php
                                $locked = (($exam->schedules_count ?? 0) > 0)
                                        || (($exam->seat_assignments_count ?? 0) > 0)
                                        || (($exam->eligibility_overrides_count ?? 0) > 0);
                            @endphp
                            @php
                                $ctxForParticipants = $isCurriculumContext ? 'curriculum' : 'admin';
                            @endphp
                            <tr class="exam-row hover:bg-blue-50 cursor-pointer"
                                data-id="{{ $exam->id }}"
                                data-name="{{ $exam->name }}"
                                data-locked="{{ $locked ? '1':'0' }}"
                                {{-- ▼ gunakan prefix dinamis --}}
                                data-students-url="{{ $isCurriculumContext ? route('curriculum.exams.students.ro', $exam) : route('admin.exams.students.ro', $exam) }}"
                                data-schedule-url="{{ route($routePrefix.'.exams.schedule', $exam) }}"
                                {{-- ▼ admin-only urls tetap ada; elemen tombolnya tidak dirender saat kurikulum --}}
                                data-seating-url="{{ route('admin.exams.seating', $exam) }}"
                                data-cards-url="{{ route('admin.exams.cards.print', $exam) }}"
                                data-edit-url="{{ route('admin.exams.edit', $exam) }}"
                                data-destroy-url="{{ route('admin.exams.destroy', $exam) }}"
                                data-participants-url="{{ route('exam-committee.students', ['exam' => $exam->id, 'ctx' => $ctxForParticipants]) }}"
                                {{-- ▼▼▼ DATA-URL BARU DITAMBAHKAN DI SINI ▼▼▼ --}}
                                data-envelopes-url="{{ route('admin.exams.print.envelopes', $exam) }}"
                                {{-- ▲▲▲ AKHIR DATA-URL BARU ▲▲▲ --}}
                                data-reports-url="{{ route('admin.exams.print.reports', $exam) }}"
                                data-attendances-url="{{ route('admin.exams.print.attendances', $exam) }}"
                                data-attendance-grid-url="{{ route('admin.exams.attendance.grid', $exam) }}"
                                {{-- ► Tambahkan ini --}}
                                data-attendance-grid-pdf-url="{{ route('admin.exams.attendance.grid.pdf', $exam) }}"
                                
                            >
                                <td class="py-2 px-4">{{ $start + $i + 1 }}</td>
                                <td class="py-2 px-4 font-medium">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $exam->name }}</span>
                                        @if($locked)
                                            <span class="px-2 py-0.5 text-[10px] rounded-full bg-yellow-100 text-yellow-800 border border-yellow-300"
                                                    title="Ujian ini memiliki data turunan (jadwal/denah/override) sehingga tidak bisa diedit/hapus.">
                                                Terkunci
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-2 px-4">{{ $exam->academicYear->name }}</td>
                                <td class="py-2 px-4">
                                    {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }}
                                    – {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
                                </td>
                                <td class="py-2 px-4">
                                    @if($exam->is_active)
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    Belum ada acara ujian yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $exams->links() }}
            </div>
        </div>
    </div>

    {{-- Form hapus dinamis --}}
    <form id="deleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <meta name="csrf-token" content="{{ csrf_token() }}">

@push('scripts')
<script>
(function(){
    const tableBody      = document.getElementById('exams-table-body');
    const notification   = document.getElementById('notification');
    const deleteForm     = document.getElementById('deleteForm');

    const btnMonitoring       = document.getElementById('btnMonitoring');
    const btnSeating          = document.getElementById('btnSeating');
    const btnSchedule         = document.getElementById('btnSchedule');
    const btnPrintCards       = document.getElementById('btnPrintCards');
    const btnPrintEnvelopes   = document.getElementById('btnPrintEnvelopes');
    const btnPrintReports     = document.getElementById('btnPrintReports');

    // ✅ tombol baru (GRID)
    const btnPrintAttendanceGrid = document.getElementById('btnPrintAttendanceGrid');

    // tombol lama (MAP SOAL)
    const btnPrintAttendances    = document.getElementById('btnPrintAttendances');

    const btnEdit           = document.getElementById('btnEdit');
    const btnDelete         = document.getElementById('btnDelete');
    const btnStudents       = document.getElementById('btnStudents');

    let selectedRow = null;

    function enableLink(el, href){
        if(!el) return;
        el.classList.remove('btn-inactive','pointer-events-none');
        el.removeAttribute('aria-disabled'); el.removeAttribute('title');
        el.setAttribute('href', href || '#');
    }
    function disableLink(el, title){
        if(!el) return;
        el.setAttribute('href', '#');
        el.classList.add('btn-inactive','pointer-events-none');
        el.setAttribute('aria-disabled','true');
        if (title) el.setAttribute('title', title);
    }
    function enableBtn(el){ if(el){ el.disabled=false; el.classList.remove('btn-inactive'); el.removeAttribute('title'); } }
    function disableBtn(el,title){ if(el){ el.disabled=true; el.classList.add('btn-inactive'); if(title) el.setAttribute('title',title); } }

    function resetSelection(){
        if(selectedRow){ selectedRow.classList.remove('bg-blue-100','font-semibold'); }
        selectedRow = null;

        disableLink(btnMonitoring);
        disableLink(btnSeating);
        disableLink(btnSchedule);
        disableLink(btnPrintCards);
        disableLink(btnPrintEnvelopes);
        disableLink(btnPrintReports);

        // ✅ reset kedua tombol daftar hadir
        disableLink(btnPrintAttendanceGrid);   // GRID (baru)
        disableLink(btnPrintAttendances);      // MAP SOAL (lama)

        disableLink(btnStudents);
        disableLink(btnEdit,'Pilih baris terlebih dahulu');
        disableBtn(btnDelete,'Pilih baris terlebih dahulu');
    }

    function setSelection(row){
        if(selectedRow) selectedRow.classList.remove('bg-blue-100','font-semibold');
        selectedRow = row;
        selectedRow.classList.add('bg-blue-100','font-semibold');

        const ds = row.dataset;
        const locked = String(ds.locked) === '1';

        enableLink(btnMonitoring, ds.monitoringUrl);
        enableLink(btnSchedule,   ds.scheduleUrl);
        enableLink(btnSeating,    ds.seatingUrl);
        enableLink(btnPrintCards, ds.cardsUrl);
        enableLink(btnPrintEnvelopes, ds.envelopesUrl);
        enableLink(btnPrintReports, ds.reportsUrl);
        enableLink(btnStudents, ds.studentsUrl);

        // ✅ aktifkan GRID (PDF) – langsung ke semua ruang; untuk 1 ruang bisa tambah ?room=RX dari tempat lain
        if (btnPrintAttendanceGrid) {
            const gridPdfUrl = ds.attendanceGridPdfUrl || '#';
            enableLink(btnPrintAttendanceGrid, gridPdfUrl);
            btnPrintAttendanceGrid.setAttribute('target','_blank');
        }

        // aktifkan MAP SOAL (lama)
        if (btnPrintAttendances) {
            const mapUrl = ds.attendancesUrl || '#';
            enableLink(btnPrintAttendances, mapUrl);
            btnPrintAttendances.setAttribute('target','_blank');
        }

        if(locked){
            disableLink(btnEdit, 'Terkunci karena sudah memiliki data turunan');
            disableBtn(btnDelete, 'Terkunci karena sudah memiliki data turunan');
        } else {
            enableLink(btnEdit, ds.editUrl);
            enableBtn(btnDelete);
            if(btnDelete){
                btnDelete.onclick = function(){
                    if(confirm('Anda yakin ingin menghapus acara ujian ini beserta semua jadwal dan datanya?')){
                        deleteForm.setAttribute('action', ds.destroyUrl);
                        deleteForm.submit();
                    }
                };
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function(){
        resetSelection();
        tableBody.addEventListener('click', function(e){
            const row = e.target.closest('.exam-row');
            if(!row) return;
            if(selectedRow === row){ resetSelection(); } else { setSelection(row); }
        });
    });
})();
</script>
@endpush
</x-app-layout>
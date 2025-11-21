@extends('portal.layout')

@section('content')
    <style>
        /* CSS Baru untuk Kartu Peserta yang Mewah */
        .exam-card-container {
            width: 500px; /* Lebar kartu agar lebih leluasa di layar */
            font-family: 'Times New Roman', Times, serif;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            padding: 1.5rem; /* 24px */
            position: relative; /* Diperlukan untuk watermark */
            overflow: hidden; /* Agar watermark tidak keluar dari border-radius */
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem; /* 16px */
            border-bottom: 1.5px solid #000;
            padding-bottom: 0.75rem; /* 12px */
        }
        .card-header img {
            width: 50px;
            height: 50px;
        }
        .card-header .school-info {
            text-align: center;
            line-height: 1.2;
            flex-grow: 1;
        }
        .school-info .foundation { font-size: 11px; }
        .school-info .school-name { font-size: 15px; font-weight: bold; }
        .school-info .details { font-size: 9px; }

        .card-title-section {
            text-align: center;
            margin-top: 1rem;
            margin-bottom: 1.5rem;
        }
        .card-title {
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }
        .card-subtitle {
            font-size: 12px;
        }

        .card-main {
            display: flex;
            justify-content: space-between;
            align-items: center; /* Vertikal di tengah */
        }

        .student-info {
            display: grid;
            grid-template-columns: auto 1fr; /* Kolom label & kolom isi */
            gap: 0.5rem 1rem; /* Jarak baris & kolom */
            font-size: 13px;
        }
        .student-info .label {
            color: #4a5568; /* gray-600 */
        }
        .student-info .value {
            font-weight: 600; /* semibold */
        }

        .qr-section {
            text-align: center;
        }
        .qr-section img {
            width: 100px; /* Ukuran QR Code */
            height: 100px;
        }
        .qr-section .date-stamp {
            font-size: 11px;
            color: #4a5568; /* gray-600 */
            margin-top: 0.25rem;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.08; /* Transparansi watermark */
            width: 60%;
            z-index: 0;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 20mm;
            }
            .no-print, .sidebar, header { /* Menyembunyikan elemen yang tidak perlu saat print */
                display: none !important;
            }
            body { background-color: white; }
            .content-wrapper { padding: 0 !important; }
            .exam-card-container {
                box-shadow: none;
                border: 1px solid #ccc;
                width: 100%;
                height: auto;
                margin: 0 auto;
            }
        }
    </style>

    {{-- HEADER INFO UJIAN --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight">{{ $exam->name }}</h2>
        <p class="text-gray-600">
            Tahun Ajaran: <span class="font-medium">{{ $exam->academicYear->name ?? '-' }}</span>
        </p>
        <p class="text-gray-600">
            Waktu Pelaksanaan:
            <span class="font-medium">
                {{ \Carbon\Carbon::parse($exam->start_date)->translatedFormat('d M Y') }}
                – {{ \Carbon\Carbon::parse($exam->end_date)->translatedFormat('d M Y') }}
            </span>
        </p>
    </div>

    {{-- RINGKASAN STATUS KEIKUTSERTAAN --}}
    @if($eligibility['is_eligible'])
        <div class="p-4 bg-green-50 border border-green-300 rounded-lg mb-6">
            <p class="font-bold text-green-800">Status: LOLOS VERIFIKASI</p>
            <p class="text-sm text-green-700">Anda memenuhi syarat untuk mengikuti ujian ini.</p>
            @if($eligibility['has_override'])
                <p class="text-xs text-blue-600 mt-1">(Lolos via dispensasi/perjanjian yang disahkan)</p>
            @endif
        </div>
    @else
        <div class="p-4 bg-red-50 border border-red-300 rounded-lg mb-6">
            <p class="font-bold text-red-700">Status: BELUM MEMENUHI SYARAT</p>
            <p class="text-sm text-red-700">Selesaikan syarat berikut agar dapat mengikuti ujian:</p>
            <ul class="list-disc ml-5 mt-2 text-sm space-y-1">
                @forelse($eligibility['notes'] as $note)
                    <li>{{ $note }}</li>
                @empty
                    <li>Segera hubungi panitia ujian.</li>
                @endforelse
            </ul>
        </div>
    @endif

    {{-- PERSYARATAN UJIAN --}}
    <div class="mb-8">
        <h3 class="text-lg font-semibold mb-2">Persyaratan Ujian</h3>
        <div class="grid sm:grid-cols-2 gap-3">
            @forelse(($requirements ?? collect()) as $req)
                <div class="p-3 border rounded-md flex items-start gap-3">
                    @php
                        // tandai terpenuhi kasar: jika deskripsi tidak muncul sebagai catatan unmet
                        $notOk = collect($eligibility['notes'] ?? [])->first(function($n) use ($req){
                            return str_contains(Str::lower($n), Str::lower($req->description)) || str_contains(Str::lower($n), Str::lower($req->feeType->name ?? ''));
                        });
                    @endphp
                    <span class="mt-0.5 inline-block w-2.5 h-2.5 rounded-full {{ $notOk ? 'bg-red-500' : 'bg-emerald-500' }}"></span>
                    <div>
                        <div class="font-medium">{{ $req->description }} @if($req->feeType) ({{ $req->feeType->name }}) @endif</div>
                        <div class="text-xs text-gray-500">Tipe: {{ strtoupper($req->type) }}</div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Belum ada persyaratan yang ditentukan.</p>
            @endforelse
        </div>
    </div>

    {{-- JADWAL RELEVAN UNTUK SISWA --}}
    <div class="mb-10">
        <h3 class="text-lg font-semibold mb-3">Jadwal Ujian Anda</h3>
        <div class="overflow-hidden border rounded-lg">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Hari</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                        <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($relevantSchedules ?? [] as $sch)
                        <tr>
                            <td class="px-4 py-2">{{ $sch->day }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($sch->date)->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-2">{{ \Illuminate\Support\Str::of($sch->start_time)->substr(0,5) }}–{{ \Illuminate\Support\Str::of($sch->end_time)->substr(0,5) }}</td>
                            <td class="px-4 py-2 font-medium">{{ $sch->subject_name }}</td>
                            <td class="px-4 py-2">{{ $sch->studentClass->name ?? 'Semua Kelas' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada jadwal yang relevan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

   {{-- HEADER HALAMAN (TETAP ADA, TAPI DISEMBUNYIKAN SAAT PRINT) --}}
    <div class="mb-6 no-print">
        <h2 class="text-2xl font-bold tracking-tight">{{ $exam->name }}</h2>
        <p class="text-gray-600">
            Tahun Ajaran: <span class="font-medium">{{ $exam->academicYear->name ?? '-' }}</span>
        </p>
    </div>

    {{-- KARTU PESERTA (hanya jika eligible dan punya penempatan kursi) --}}
    @if($eligibility['is_eligible'] && isset($assignment) && $assignment)
        <h3 class="text-lg font-semibold mb-3 no-print">Kartu Peserta</h3>

        <div class="exam-card-container">
            <img src="{{ $school->logo ? \Storage::url($school->logo) : asset('images/school-logo.png') }}"
                 alt="Watermark" class="watermark">

            <div style="position: relative; z-index: 1;">
                <div class="card-header">
                    <img src="{{ $school->logo ? \Storage::url($school->logo) : asset('images/school-logo.png') }}" alt="Logo">
                    <div class="school-info">
                        <div class="foundation">YAYASAN PENDIDIKAN KEJURUAN SANTANA HARIS</div>
                        <div class="school-name">{{ $school->name ?? 'SMK SANTANA 1 CIBATU GARUT' }}</div>
                        <div class="details">BIDANG KEAHLIAN TEKNOLOGI & REKAYASA - <b>TERAKREDITASI A</b></div>
                        <div class="details">{{ $school->address_line_1 ?? 'Alamat Sekolah' }}</div>
                    </div>
                </div>

                <div class="card-title-section">
                    <div class="card-title">KARTU PESERTA {{ strtoupper($exam->name) }}</div>
                    <div class="card-subtitle">TAHUN AJARAN {{ $exam->academicYear->name ?? '-' }}</div>
                </div>

                <div class="card-main">
                    <div class="student-info">
                        <div class="label">Nama</div>
                        <div class="value">: {{ $student->full_name }}</div>

                        <div class="label">Tempat, Tgl. Lahir</div>
                        <div class="value">: {{ $student->birth_place ?? '' }}, {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->translatedFormat('d F Y') : '' }}</div>

                        <div class="label">NIS / NISN</div>
                        <div class="value">: {{ $student->nis }} @if($student->nisn) / {{ $student->nisn }} @endif</div>

                        <div class="label">Kelas</div>
                        <div class="value">: {{ $student->currentEnrollment->studentClass->name ?? '-' }}</div>

                        <div class="label">No. Ruang</div>
                        <div class="value">: {{ $assignment->room_number ?? '-' }}</div>

                        <div class="label">No. Kursi / Peserta</div>
                        <div class="value">: {{ $assignment->seat_number ?? '-' }}</div>
                    </div>

                    <div class="qr-section">
                        @php
                            $qrContent = sprintf(
                                "Ujian: %s\nSiswa: %s\nNISN: %s",
                                $exam->name,
                                $student->full_name,
                                $student->nisn ?? $student->nis
                            );
                        @endphp
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($qrContent) }}" alt="QR Code">
                        <div class="date-stamp">{{ now()->translatedFormat('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tombol unduh & Cetak --}}
        <div class="mt-6 no-print flex items-center gap-4">
            <a href="{{ route('portal.exam.card.download', $exam) }}"
               class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white rounded-md font-semibold hover:bg-indigo-700">
                Unduh PDF
            </a>
            <button onclick="window.print()" 
               class="inline-flex items-center px-5 py-2.5 bg-gray-600 text-white rounded-md font-semibold hover:bg-gray-700">
                Cetak Halaman
            </button>
        </div>

    @else
        {{-- Jika belum eligible, tampilkan pesan seperti biasa --}}
        <div class="p-4 bg-gray-50 border rounded-md text-sm">
            <p class="text-gray-700">
                Kartu peserta akan tampil setelah Anda lolos verifikasi dan panitia menetapkan nomor ruang & kursi.
            </p>
        </div>
    @endif
@endsection

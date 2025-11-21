@extends('portal.layout')

@section('content')
<div class="space-y-6"
     x-data="{
        selectedDay: '',
        schedules: @js($schedules->map(function($s){
            return [
                'day'   => $s->day,
                'date'  => \Carbon\Carbon::parse($s->date)->isoFormat('D MMM YYYY'),
                'start' => substr($s->start_time,0,5),
                'end'   => substr($s->end_time,0,5),
                'subject' => $s->subject_name,
                'class'   => optional($s->studentClass)->name ?? 'Semua Kelas',
            ];
        })),
        get days(){ return [...new Set(this.schedules.map(s=>s.day))]; },
        get filtered(){ return this.selectedDay ? this.schedules.filter(s=>s.day===this.selectedDay) : this.schedules; },
        init(){ if(this.schedules.length){ this.selectedDay = this.schedules[0].day } }
     }">

    {{-- Header Ujian --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <h2 class="text-2xl font-semibold">{{ $exam->name }}</h2>
        <p class="text-sm text-gray-600">
            Tahun Ajaran: {{ $exam->academicYear->name ?? '-' }}<br>
            Waktu Pelaksanaan:
            {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }} –
            {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
        </p>

        {{-- Status Kelayakan --}}
        <div class="mt-4 p-4 rounded-lg {{ $eligibility['is_eligible'] ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
            @if($eligibility['is_eligible'])
                <p class="font-bold text-green-800">Status: LOLOS VERIFIKASI</p>
                @if($eligibility['has_override'])
                    <p class="text-xs text-blue-700 mt-1">(Lolos via dispensasi/perjanjian yang disahkan)</p>
                @endif
            @else
                <p class="font-bold text-red-800">Status: BELUM MEMENUHI SYARAT</p>
                @if(!empty($eligibility['notes']))
                    <ul class="mt-2 list-disc ml-5 text-sm">
                        @foreach($eligibility['notes'] as $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                @endif
            @endif
        </div>
    </div>

    {{-- Persyaratan --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <h3 class="font-semibold mb-3">Persyaratan Ujian</h3>
        <div class="grid md:grid-cols-2 gap-3">
            @foreach($requirements as $req)
                <div class="border rounded-lg p-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $req->type==='finance' ? 'bg-emerald-500' : 'bg-sky-500' }}"></span>
                        <span class="font-medium">{{ $req->description }}</span>
                    </div>
                    <div class="text-[11px] text-gray-500 mt-1">
                        Type: {{ strtoupper($req->type) }}
                        @if($req->type==='finance' && $req->feeType)
                            – {{ $req->feeType->name }}
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Jadwal + Filter Hari --}}
    <div class="bg-white p-6 shadow-sm rounded-lg">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold">Jadwal Ujian Anda</h3>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Hari:</label>
                <select x-model="selectedDay" class="form-select rounded-md text-sm">
                    <template x-for="d in days" :key="d">
                        <option x-text="d"></option>
                    </template>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-50">
                    <tr class="text-xs text-gray-500">
                        <th class="px-4 py-2 text-left">Hari</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                        <th class="px-4 py-2 text-left">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left">Kelas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y text-sm">
                    <template x-for="(s, idx) in filtered" :key="idx">
                        <tr>
                            <td class="px-4 py-3" x-text="s.day"></td>
                            <td class="px-4 py-3" x-text="s.date"></td>
                            <td class="px-4 py-3" x-text="`${s.start}–${s.end}`"></td>
                            <td class="px-4 py-3" x-text="s.subject"></td>
                            <td class="px-4 py-3" x-text="s.class"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kartu Peserta (tampil hanya jika lolos) --}}
@if($eligibility['is_eligible'])
@php
    // sumber gambar
    $letterhead = $school->letterhead_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($school->letterhead_path)
        : null;
    $logoUrl = $school->logo
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($school->logo)
        : null;

    // data untuk QR (validasi)
    $qrPayload = json_encode([
        'school'        => $school->name,
        'exam'          => $exam->name,
        'academic_year' => $exam->academicYear->name ?? null,
        'student_name'  => $student->full_name,
        'nis'           => $student->nis,
        'nisn'          => $student->nisn,
        'class'         => optional($student->currentEnrollment->studentClass)->name,
        'room'          => $assignment->room_number ?? null,
        'seat'          => $assignment->seat_number ?? null,
        'issued_at'     => now()->toIso8601String(),
    ], JSON_UNESCAPED_UNICODE);
@endphp

<div class="bg-white p-6 shadow-sm rounded-lg">
    <h3 class="font-semibold mb-3">Kartu Peserta</h3>

    <div class="max-w-[520px]">
        <div class="relative rounded-2xl shadow-lg border overflow-hidden bg-white"
             style="width:100%; aspect-ratio: 54 / 85.6;"> {{-- ID card portrait --}}

            {{-- Watermark logo transparan --}}
            @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="Logo"
                 class="pointer-events-none select-none"
                 style="position:absolute; inset:0; margin:auto; width:70%; height:auto; opacity:.07; filter:grayscale(100%); transform:translateY(6%);">
            @endif

            {{-- Header letterhead + garis --}}
            <div class="w-full">
                <div class="w-full h-[18%] flex items-center justify-center px-4 pt-2">
                    @if($letterhead)
                        <img src="{{ $letterhead }}" alt="Kop Sekolah"
                             class="max-h-full w-auto object-contain">
                    @else
                        <div class="w-full h-8 bg-gradient-to-r from-sky-500 to-indigo-600 rounded-b"></div>
                    @endif
                </div>
                <div class="border-b border-gray-300" style="margin:2px 16px 0;"></div>
            </div>

            {{-- Isi kartu --}}
            <div class="px-5 py-4">
                <div class="text-center leading-tight mb-3">
                    <div class="text-[14px] tracking-wide font-semibold">KARTU PESERTA</div>
                    <div class="text-[13px] font-medium">{{ $exam->name }}</div>
                    <div class="text-[11px] text-gray-600">Tahun Ajaran {{ $exam->academicYear->name ?? '-' }}</div>
                </div>

                <div class="grid grid-cols-[110px_1fr] gap-x-4 gap-y-1 text-[12px]">
                    <div class="text-gray-500">Nama</div>
                    <div class="font-medium truncate">{{ $student->full_name }}</div>

                    <div class="text-gray-500">NIS / NISN</div>
                    <div class="font-medium">{{ $student->nis ?? '-' }}{{ $student->nisn ? ' / '.$student->nisn : '' }}</div>

                    <div class="text-gray-500">Kelas</div>
                    <div class="font-medium">{{ optional($student->currentEnrollment->studentClass)->name ?? '-' }}</div>

                    <div class="text-gray-500">No. Ruang</div>
                    <div class="font-medium">{{ $assignment->room_number ?? '-' }}</div>

                    <div class="text-gray-500">No. Kursi / Peserta</div>
                    <div class="font-medium">{{ $assignment->seat_number ?? '-' }}</div>
                </div>

                <div class="mt-4 flex items-end justify-between">
                    <div class="text-[10px] text-gray-500">
                        {{-- (permintaan: tidak perlu nama sekolah di kiri bawah) --}}
                    </div>

                    {{-- QR Code validasi --}}
                    <div class="shrink-0">
                        {!! QrCode::size(110)->margin(0)->generate($qrPayload) !!}
                    </div>
                </div>

                <div class="mt-1 text-right text-[10px] text-gray-500">
                    {{ now()->isoFormat('D MMM YYYY') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif
</div>
@endsection

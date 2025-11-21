@extends('portal.layout')

@section('content')
<h2 class="text-xl font-semibold mb-4">Daftar Ujian</h2>

@if($exams->isEmpty())
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
        Belum ada ujian yang aktif atau relevan untuk Anda.
    </div>
@else
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($exams as $exam)
            @php
                $el = $eligibilities[$exam->id] ?? ['is_eligible'=>false,'has_override'=>false];
            @endphp
            <div class="border rounded-lg p-4 bg-white shadow-sm flex flex-col">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-bold">{{ $exam->name }}</h3>
                    @if($el['is_eligible'])
                        <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-700">Lolos</span>
                    @else
                        <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-700">Belum</span>
                    @endif
                </div>
                <p class="text-xs text-gray-500">
                    Tahun Ajaran: {{ $exam->academicYear->name ?? '-' }}<br>
                    Pelaksanaan: {{ \Carbon\Carbon::parse($exam->start_date)->isoFormat('D MMM YYYY') }}
                    – {{ \Carbon\Carbon::parse($exam->end_date)->isoFormat('D MMM YYYY') }}
                </p>
                <div class="mt-4">
                    <a href="{{ route('portal.exams.show', $exam) }}"
                       class="inline-block px-3 py-2 text-sm bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

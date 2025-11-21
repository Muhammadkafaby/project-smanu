@extends('portal.layout')

@section('content')
  <div class="flex items-center gap-6">
    <img src="{{ $student->path_pas_foto ? Storage::url($student->path_pas_foto) : asset('img/avatar-student.png') }}"
         class="w-24 h-24 rounded-full object-cover border">
    <div>
      <div class="text-xl font-semibold">{{ $student->full_name }}</div>
      <div class="text-sm text-gray-500">{{ $student->nis }} · {{ $student->email ?? '—' }}</div>
    </div>
  </div>
@endsection
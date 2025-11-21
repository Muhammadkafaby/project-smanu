@php
  /** @var \App\Models\School|null $school */
  $method = $method ?? 'POST';
@endphp

<form id="schoolForm" method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4">
  @csrf
  @if (strtoupper($method) === 'PUT')
    @method('PUT')
  @endif

  {{-- muat field, tapi sembunyikan tombol inline di partial --}}
  @include('yayasan.schools.partials.form', [
      'school'       => $school ?? null,
      'levels'       => $levels ?? \App\Models\EducationLevel::orderBy('name')->get(),
      'hide_actions' => true,  // << penting
  ])

  <div id="form-error" class="text-sm text-red-600 hidden mt-2"></div>
</form>

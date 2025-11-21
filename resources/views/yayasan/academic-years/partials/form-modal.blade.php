@php
    $isEdit = isset($academicYear);
    $actionUrl = $isEdit ? route('yayasan.academic-years.update', $academicYear) : route('yayasan.academic-years.store');
@endphp

{{-- Form ini hanya berisi field, tombol "Simpan" & "Batal" di-handle oleh JavaScript di view index --}}
<form id="academicYearForm" method="POST" action="{{ $actionUrl }}" class="space-y-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label for="name" class="block text-sm font-medium text-gray-700">Nama Tahun Ajaran <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $academicYear->name ?? '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: 2024/2025">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" id="start_date"
                   value="{{ old('start_date', isset($academicYear) ? \Carbon\Carbon::parse($academicYear->start_date)->format('Y-m-d') : '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" id="end_date"
                   value="{{ old('end_date', isset($academicYear) ? \Carbon\Carbon::parse($academicYear->end_date)->format('Y-m-d') : '') }}"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div id="form-error" class="text-sm text-red-600 hidden mt-4"></div>
</form>
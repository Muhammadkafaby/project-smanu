@php
    // Baris ini adalah kuncinya.
    // Jika $school tidak dikirim (saat 'create'), maka buat variabel $school dengan nilai null.
    $school = $school ?? null;

    $levels = $levels ?? \App\Models\EducationLevel::orderBy('name')->get();
    $hide_actions = $hide_actions ?? false;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nama Sekolah <span class="text-red-500">*</span>
        </label>
        {{-- Gunakan operator ?? untuk memberikan nilai default jika $school null --}}
        <input type="text" name="name" id="name"
               value="{{ old('name', $school->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="education_level_id" class="block text-sm font-medium text-gray-700">
            Jenjang <span class="text-red-500">*</span>
        </label>
        <select name="education_level_id" id="education_level_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">-- Pilih Jenjang --</option>
            @foreach($levels as $level)
                <option value="{{ $level->id }}"
                    {{-- Logika @selected yang sudah aman --}}
                    @selected(old('education_level_id', $school->education_level_id ?? '') == $level->id)>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>
        @error('education_level_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

        <p class="text-xs text-gray-500 mt-1">
            Jenjang menentukan apakah sekolah **wajib** memiliki jurusan (mis. SMK/MAK) atau tidak (mis. SMP).
        </p>
    </div>
</div>

@if (!$hide_actions)   {{-- << hanya tampil di halaman non-modal --}}
<div class="flex justify-end mt-6">
    <a href="{{ route('yayasan.schools.index') }}"
       class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-2">
        Batal
    </a>
    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Simpan
    </button>
</div>
@endif

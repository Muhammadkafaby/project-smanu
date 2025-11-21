<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Tahun Ajaran <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" value="{{ old('name', $academicYear->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: 2024/2025">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="start_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai <span class="text-red-500">*</span></label>
        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', isset($academicYear) ? \Carbon\Carbon::parse($academicYear->start_date)->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="end_date" class="block text-sm font-medium text-gray-700">Tanggal Selesai <span class="text-red-500">*</span></label>
        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', isset($academicYear) ? \Carbon\Carbon::parse($academicYear->end_date)->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex justify-end mt-6">
    <a href="{{ route('yayasan.academic-years.index') }}" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded mr-2">Batal</a>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Simpan
    </button>
</div>
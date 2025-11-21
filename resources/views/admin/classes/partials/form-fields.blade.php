<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
        <input type="text" name="name" id="name" value="{{ old('name', $class->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: 10-A atau 7B">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="grade_level" class="block text-sm font-medium text-gray-700">Tingkat</label>
        <input type="text" name="grade_level" id="grade_level" value="{{ old('grade_level', $class->grade_level ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: 7, 10, 12">
        @error('grade_level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex justify-end mt-6">
    <a href="{{ route('admin.classes.index') }}" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded mr-2">Batal</a>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
</div>
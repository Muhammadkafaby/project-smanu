<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kelas
        </h2>
    </x-slot>

    <div class="space-y-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Kelas:</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $class->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: X IPA 1">
                            @error('name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label for="grade_level" class="block text-gray-700 text-sm font-bold mb-2">Tingkat:</label>
                            <select name="grade_level" id="grade_level" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                                <option value="7" @selected(old('grade_level', $class->grade_level) == 7)>7</option>
                                <option value="8" @selected(old('grade_level', $class->grade_level) == 8)>8</option>
                                <option value="9" @selected(old('grade_level', $class->grade_level) == 9)>9</option>
                                <option value="10" @selected(old('grade_level', $class->grade_level) == 10)>10</option>
                                <option value="11" @selected(old('grade_level', $class->grade_level) == 11)>11</option>
                                <option value="12" @selected(old('grade_level', $class->grade_level) == 12)>12</option>
                            </select>
                            {{-- ✅ FIXED: Removed stray </select> tag that was here --}}
                            @error('grade_level') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>
                        @if($requiresMajor)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Jurusan <span class="text-red-600">*</span></label>
                                <select name="major_id" class="mt-1 block w-full border rounded p-2" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    @foreach($majors as $major)
                                        <option value="{{ $major->id }}">{{ $major->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">
                                    Jika jurusan tidak ada, silakan tambahkan di menu <a href="{{ route('admin.majors.index') }}" class="underline text-blue-600">Kelola Jurusan</a>.
                                </p>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Perbarui
                            </button>
                            <a href="{{ route('admin.classes.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                                Batal
                            </a>
                        </div>
                    </form></div>
        </div>
    </div>
</x-app-layout>
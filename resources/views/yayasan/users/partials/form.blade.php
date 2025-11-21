<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $user->name ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $user->email ?? '') }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Sekolah (WAJIB, karena akun yang dibuat cuma admin_sekolah) --}}
    <div class="mb-4 md:col-span-2">
        <label for="school_id" class="block text-sm font-medium text-gray-700">Sekolah</label>
        <select name="school_id" id="school_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            <option value="">Pilih Sekolah</option>
            @foreach ($schools as $school)
                <option value="{{ $school->id }}"
                    @selected(old('school_id', $user->school_id ?? '') == $school->id)>
                    {{ $school->name }}
                </option>
            @endforeach
        </select>
        @error('school_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label for="password" class="block text-sm font-medium text-gray-700">
            Password {{ isset($user) ? '(opsional)' : '' }}
        </label>
        <input type="password" name="password" id="password"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               {{ isset($user) ? '' : 'required' }}>
        @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
            Konfirmasi Password {{ isset($user) ? '(opsional)' : '' }}
        </label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
               {{ isset($user) ? '' : 'required' }}>
    </div>
</div>
<input type="hidden" name="role" value="admin_sekolah">
<div class="flex justify-end mt-6">
    <a href="{{ route('yayasan.users.index') }}"
       class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
        Batal
    </a>
    <button type="submit"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Simpan
    </button>
</div>

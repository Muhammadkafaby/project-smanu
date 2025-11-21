<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Tambah Role Baru
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700">Nama Role</label>
                        <input id="name" name="name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('name') }}" required autofocus>
                        <p class="mt-2 text-sm text-gray-500">
                            Gunakan format <strong>snake_case</strong> (huruf kecil dan garis bawah), contoh: <code>kepala_perpustakaan</code>. Terjemahan akan dibuat otomatis.
                        </p>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Simpan</button>
                        <a href="{{ route('admin.roles.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
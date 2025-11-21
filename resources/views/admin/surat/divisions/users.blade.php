<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Atur Anggota Divisi: {{ $division->name }}
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('admin.surat.divisions.users.update', $division) }}" method="post">
            @csrf
            @method('PUT')

            <div class="bg-white p-4 rounded shadow">
                <div class="mb-4">
                    <p class="text-gray-700">Pilih GTK yang akan menjadi anggota divisi surat ini.</p>
                </div>

                <div class="border rounded p-4 grid grid-cols-2 md:grid-cols-4 gap-4 max-h-96 overflow-y-auto">
                    @foreach($users as $user)
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                                    {{ in_array($user->id, $memberIds) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm">{{ $user->name }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-4 mt-6">
                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                    <a href="{{ route('admin.surat.divisions') }}" class="btn px-4 py-2">Kembali</a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
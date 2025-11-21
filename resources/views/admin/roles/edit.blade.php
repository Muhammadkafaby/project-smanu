<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Atur Hak Akses untuk Role: {{ $role->name }}</h2>
    </x-slot>
    <div class="p-6">
        <form action="{{ route('admin.roles.update', $role) }}" method="post">
            @csrf
            @method('PUT')
            <div class="bg-white p-4 rounded shadow space-y-6">
                @foreach($permissions as $groupName => $perms)
                    <div class="border rounded p-4">
                        <h3 class="font-semibold text-lg capitalize mb-3">{{ $groupName }}</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($perms as $permission)
                                <div>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        <span class="ml-2 text-sm">{{ $permission->name }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="flex items-center gap-4 mt-4">
                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn px-4 py-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
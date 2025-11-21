<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Manajemen Role & Hak Akses</h2>
    </x-slot>
    <div class="p-6">
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Nama Role</th>
                        <th class="p-3 text-left">Jumlah Hak Akses</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr class="border-t">
                            <td class="p-3">{{ $role->name }}</td>
                            <td class="p-3">{{ $role->permissions_count }}</td>
                            <td class="p-3">
                                <a href="{{ route('admin.roles.edit', $role) }}" class="text-blue-600 hover:underline">
                                    Atur Hak Akses
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
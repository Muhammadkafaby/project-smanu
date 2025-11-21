<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Pengguna
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Daftar Pengguna</h3>
                    {{-- Flash messages --}}
                        @if (session('success'))
                        <div class="mb-4 p-3 rounded border border-green-300 bg-green-50 text-green-700">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if (session('status'))
                        <div class="mb-4 p-3 rounded border border-green-300 bg-green-50 text-green-700">
                            {{ session('status') }}
                        </div>
                        @endif

                        @if (session('error'))
                        <div class="mb-4 p-3 rounded border border-red-300 bg-red-50 text-red-700">
                            {{ session('error') }}
                        </div>
                        @endif

                        @if (session('info'))
                        <div class="mb-4 p-3 rounded border border-blue-300 bg-blue-50 text-blue-700">
                            {{ session('info') }}
                        </div>
@endif
                    <a href="{{ route('yayasan.users.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Tambah Pengguna
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">Nama</th>
                                <th class="py-2 px-4 text-left">Email</th>
                                <th class="py-2 px-4 text-left">Peran</th>
                                <th class="py-2 px-4 text-left">Sekolah</th>
                                <th class="py-2 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($users as $user)
                            <tr>
                                <td class="py-2 px-3 font-medium">{{ $user->name }}</td>
                                <td class="py-2 px-3">{{ $user->email }}</td>
                                <td class="py-2 px-3">admin_sekolah</td>
                                <td class="py-2 px-3">{{ $user->school?->name ?? '-' }}</td>
                                <td class="py-2 px-3 text-center">
                                <a href="{{ route('yayasan.users.edit',$user) }}" class="text-indigo-600">Edit</a>
                                <form action="{{ route('yayasan.users.destroy',$user) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 ml-2">Hapus</button>
                                </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4">Belum ada akun admin sekolah.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
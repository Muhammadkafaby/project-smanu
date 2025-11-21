<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Informasi PPDB per Tahun Ajaran</h2>
           
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @if (session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

                 <a href="{{ route('admin.ppdb.infos.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">+ Tambah</a>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-100 text-sm">
                        <tr>
                            <th class="py-2 px-3 text-left">Tahun Ajaran</th>
                            <th class="py-2 px-3 text-left">Headline</th>
                            <th class="py-2 px-3 text-left">Aktif</th>
                            <th class="py-2 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                    @forelse($rows as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-3">{{ $r->year_name }}</td>
                            <td class="py-2 px-3">{{ $r->headline ?: '—' }}</td>
                            <td class="py-2 px-3">
                                @if($r->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="py-2 px-3">
                                <div class="flex items-center gap-2 justify-center">
                                    <a href="{{ route('admin.ppdb.infos.edit',$r->id) }}"
                                       class="px-2 py-1 text-indigo-600 hover:underline">Edit</a>

                                    <form action="{{ route('admin.ppdb.infos.duplicate.prev',$r->id) }}" method="POST"
                                          onsubmit="return confirm('Duplikasi dari tahun sebelumnya?')">
                                        @csrf
                                        <button class="px-2 py-1 text-blue-600 hover:underline" type="submit">
                                            Duplikasi
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.ppdb.infos.destroy',$r->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus informasi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="px-2 py-1 text-red-600 hover:underline" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $rows->links() }}</div>
        </div>
    </div>
</x-app-layout>

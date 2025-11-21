<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Divisi Surat</h2></x-slot>

    <div class="p-6 grid md:grid-cols-2 gap-6">
        <div class="bg-white p-4 rounded shadow">
            <form method="post" action="{{ route('admin.surat.divisions.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block mb-1">Nama Divisi</label>
                    <input name="name" class="border rounded px-3 py-2 w-full" required>
                </div>
                <div>
                    <label class="block mb-1">Kode (untuk nomor)</label>
                    <input name="code" class="border rounded px-3 py-2 w-full" required placeholder="misal: HUMAS">
                </div>
                <button class="btn btn-primary px-4 py-2">Simpan</button>
            </form>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <table class="min-w-full text-sm">
    <thead>
        <tr>
            <th class="p-2 text-left">Divisi</th>
            <th class="p-2">Kode</th>
            <th class="p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($divs as $d)
            <tr class="border-t">
                <td class="p-2">{{ $d->name }}</td>
                <td class="p-2 text-center">{{ $d->code }}</td>
                <td class="p-2 text-center space-x-2"> <a href="{{ route('admin.surat.divisions.users', $d) }}" class="text-blue-600">
                        Atur Anggota
                    </a>

                    <form action="{{ route('admin.surat.divisions.destroy',$d) }}" method="post" class="inline" onsubmit="return confirm('Hapus?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        @unless($divs->count())
            <tr><td colspan="3" class="p-3">Belum ada data.</td></tr>
        @endunless
    </tbody>
</table>
        </div>
    </div>
</x-app-layout>

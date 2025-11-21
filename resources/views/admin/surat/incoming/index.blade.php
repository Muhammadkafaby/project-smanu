<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Arsip Surat Masuk</h2></x-slot>

    <div class="p-6 space-y-6">
        <form action="{{ route('admin.surat.incoming.store') }}" method="post" enctype="multipart/form-data" class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block mb-1">Divisi Tujuan</label>
                <select name="letter_division_id" class="border rounded px-3 py-2 w-full">
                    <option value="">Umum</option>
                    @foreach($divs as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block mb-1">Dari (Pengirim)</label>
                <input name="from_name" class="border rounded px-3 py-2 w-full" required>
            </div>
            <div>
                <label class="block mb-1">Nomor Eksternal</label>
                <input name="external_number" class="border rounded px-3 py-2 w-full">
            </div>
            <div>
                <label class="block mb-1">Tanggal Diterima</label>
                <input name="received_date" type="date" class="border rounded px-3 py-2 w-full">
            </div>
            <div class="md:col-span-2">
                <label class="block mb-1">Perihal</label>
                <input name="subject" class="border rounded px-3 py-2 w-full" required>
            </div>
            <div class="md:col-span-2">
                <label class="block mb-1">Upload Scan (PDF/JPG/PNG, ≤5MB)</label>
                <input type="file" name="scan" class="">
            </div>
            <div class="md:col-span-2">
                <button class="btn btn-primary px-4 py-2">Simpan Arsip</button>
            </div>
        </form>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">No. Eksternal</th>
                        <th class="p-3 text-left">Dari</th>
                        <th class="p-3 text-left">Tujuan</th>
                        <th class="p-3 text-left">Perihal</th>
                        <th class="p-3 text-left">Scan</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $it)
                        <tr class="border-t">
                            <td class="p-3">{{ $it->received_date?->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $it->external_number }}</td>
                            <td class="p-3">{{ $it->from_name }}</td>
                            <td class="p-3">{{ $it->division?->name ?? 'Umum' }}</td>
                            <td class="p-3">{{ $it->subject }}</td>
                            <td class="p-3">
                                @if($it->scan_path)
                                <a class="text-blue-600" target="_blank" href="{{ asset('storage/'.$it->scan_path) }}">Lihat</a>
                                @else —
                                @endif
                            </td>
                            <td class="p-3">
                                <form method="post" action="{{ route('admin.surat.incoming.destroy',$it) }}" onsubmit="return confirm('Hapus arsip ini?');">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="p-3" colspan="7">Belum ada arsip.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

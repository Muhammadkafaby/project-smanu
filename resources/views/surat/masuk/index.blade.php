<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Surat Masuk</h2>
    </x-slot>
    <div class="p-6 space-y-4">
        <form method="get" class="flex gap-2">
            <input name="s" value="{{ request('s') }}" placeholder="Cari perihal, pengirim, atau no. surat..." class="border rounded px-3 py-2 w-full">
            <button class="btn btn-primary px-4 py-2">Cari</button>
        </form>
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Tgl. Diterima</th>
                        <th class="p-3 text-left">No. Surat</th>
                        <th class="p-3 text-left">Pengirim</th>
                        <th class="p-3 text-left">Perihal</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($letters as $letter)
                    <tr class="border-t">
                        <td class="p-3">{{ $letter->received_date?->format('d/m/Y') ?? '-' }}</td>
                        <td class="p-3">{{ $letter->external_number ?? '-' }}</td>
                        <td class="p-3">{{ $letter->from_name }}</td>
                        <td class="p-3">{{ $letter->subject }}</td>
                        <td class="p-3">
                            @if($letter->scan_path)
                            <a href="{{ asset('storage/'.$letter->scan_path) }}" target="_blank" class="text-blue-600 hover:underline">
                                Lihat Scan
                            </a>
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td class="p-3 text-center" colspan="5">Belum ada surat masuk untuk divisi Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $letters->withQueryString()->links() }}
    </div>
</x-app-layout>
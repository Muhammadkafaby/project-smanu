<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Laporan Surat Menyurat</h2>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- Form Filter --}}
        <form method="get" class="bg-white p-4 rounded shadow grid md:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $from }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $to }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Divisi</label>
                <select name="division_id" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $d)
                        <option value="{{ $d->id }}" @selected($division_id == $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Terapkan
                </button>
                <a href="{{ route('admin.surat.reports') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel Laporan --}}
        <div class="grid md:grid-cols-2 gap-6">
            {{-- Surat Keluar --}}
            <div class="bg-white p-4 rounded shadow overflow-x-auto">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-semibold">Laporan Surat Keluar</h3>
                    <a href="{{ route('admin.surat.reports.export', array_filter(['type'=>'outgoing','from'=>$from,'to'=>$to,'division_id'=>$division_id])) }}" class="text-sm text-blue-600 hover:underline">
                        Export CSV
                    </a>
                </div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 text-left">Tanggal</th>
                            <th class="p-2 text-left">Nomor</th>
                            <th class="p-2 text-left">Perihal</th>
                            <th class="p-2 text-left">Pembuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outgoing as $o)
                        <tr class="border-t">
                            <td class="p-2 align-top">{{ $o->created_at->format('d/m/Y') }}</td>
                            <td class="p-2 align-top">{{ $o->number ?? '—' }}</td>
                            <td class="p-2 align-top">{{ $o->subject }}</td>
                            <td class="p-2 align-top">{{ $o->creator->name ?? '' }}</td>
                        </tr>
                        @empty
                        <tr><td class="p-2" colspan="4">Tidak ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Surat Masuk --}}
            <div class="bg-white p-4 rounded shadow overflow-x-auto">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-semibold">Laporan Surat Masuk</h3>
                    <a href="{{ route('admin.surat.reports.export', array_filter(['type'=>'incoming','from'=>$from,'to'=>$to,'division_id'=>$division_id])) }}" class="text-sm text-blue-600 hover:underline">
                        Export CSV
                    </a>
                </div>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-2 text-left">Tgl Terima</th>
                            <th class="p-2 text-left">No. Surat</th>
                            <th class="p-2 text-left">Pengirim</th>
                            <th class="p-2 text-left">Perihal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($incoming as $i)
                        <tr class="border-t">
                            <td class="p-2 align-top">{{ $i->received_date?->format('d/m/Y') }}</td>
                            <td class="p-2 align-top">{{ $i->external_number }}</td>
                            <td class="p-2 align-top">{{ $i->from_name }}</td>
                            <td class="p-2 align-top">{{ $i->subject }}</td>
                        </tr>
                        @empty
                        <tr><td class="p-2" colspan="4">Tidak ada data untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
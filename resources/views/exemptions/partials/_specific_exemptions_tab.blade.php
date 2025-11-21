<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200 space-y-6">

        {{-- Header & Tombol Aksi --}}
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Riwayat Pembebasan Tagihan Spesifik
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar ini berisi semua tagihan yang dibebaskan secara manual (tidak akan dibuatkan tagihan oleh sistem).
                </p>
            </div>
            <div>
                <a href="{{ route('exemptions.specific.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-indigo-700">
                    Tambah Pembebasan Baru
                </a>
            </div>
        </div>

        {{-- Tabel Riwayat Pembebasan --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Biaya</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penanggung Jawab</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($exemptions as $exemption)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $exemption->student->full_name ?? 'N/A' }}</div>
                                <div class="text-sm text-gray-500">{{ $exemption->student->nis ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $exemption->feeType->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{-- Tampilkan periode hanya jika ada (untuk SPP) --}}
                                @if ($exemption->start_period && $exemption->end_period)
                                    {{ $exemption->start_period->format('d M Y') }} - {{ $exemption->end_period->format('d M Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $exemption->responsible_person }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $exemption->creator->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                {{-- Tombol Batalkan AJAX --}}
                                <a href="{{ route('exemptions.specific.print', $exemption) }}" target="_blank" class="text-gray-600 hover:text-gray-900" title="Cetak Ulang Berita Acara">
        Cetak
    </a>
                                <button @click.prevent="
                                    if (confirm('Anda yakin ingin MEMBATALKAN pembebasan ini? Semua tagihan terkait akan dikembalikan ke status semula.')) {
                                        fetch('{{ route('exemptions.specific.destroy', $exemption) }}', {
                                            method: 'POST',
                                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                            body: new URLSearchParams({ '_method': 'DELETE' })
                                        })
                                        .then(res => res.json())
                                        .then(data => {
                                            if(data.message) {
                                                $el.closest('tr').remove();
                                                alert(data.message); // Notifikasi simpel
                                            }
                                        });
                                    }
                                " class="text-red-600 hover:text-red-900">Batalkan</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">
                                Belum ada data pembebasan spesifik yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $exemptions->appends(request()->query())->links() }}
        </div>
    </div>
</div>
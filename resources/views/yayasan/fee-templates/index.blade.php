<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Template Biaya</h2>
            
        </div>
    </x-slot>

    <div class="space-y-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama Biaya</th>
                            <th class="py-2 px-4 text-left">Jumlah</th>
                            <th class="py-2 px-4 text-left">Tipe</th>
                            <th class="py-2 px-4 text-left">Target Kelas</th>
                            <th class="py-2 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($feeTemplates as $template)
                        <tr>
                            <td class="py-2 px-4">{{ $template->name }}</td>
                            <td class="py-2 px-4">Rp {{ number_format($template->amount, 0, ',', '.') }}</td>
                            <td class="py-2 px-4">{{ ucfirst($template->type) }}</td>
                            <td class="py-2 px-4">{{ $template->target_grade_level == 'semua' ? 'Semua Kelas' : 'Kelas ' . $template->target_grade_level }}</td>
                            <td class="py-2 px-4 text-center">
                                <a href="{{ route('yayasan.fee-templates.edit', $template->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada template biaya.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <div class="mt-4">
    {{-- ⬇️ PERBAIKI NAMA VARIABEL DI SINI JUGA ⬇️ --}}
    {{ $feeTemplates->links() }}
</div>
                </table></div>
    </div>
</x-app-layout>
@push('menu_actions')
<!-- Migrated header actions into sidebar submenu -->
<ul class="space-y-1">
<li><a href="{{ route('yayasan.fee-templates.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Template
            </a></li>
</ul>
@endpush

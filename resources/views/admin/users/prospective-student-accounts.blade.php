<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-600 leading-tight">
            Kelola Akun Calon Siswa (Pendaftar PPDB)
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                {{-- ✅ TAMBAHKAN BLOK KODE INI --}}
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                        <p class="font-bold">Berhasil!</p>
                        <p>{!! session('success') !!}</p>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                        {!! session('error') !!}
                    </div>
                @endif
                {{-- AKHIR DARI BLOK KODE TAMBAHAN --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-4 text-left">Nama</th>
                                <th class="py-2 px-4 text-left">Email / Password Default</th>
                                <th class="py-2 px-4 text-left">NIS Sementara</th>
                                <th class="py-2 px-4 text-left">Peran</th>
                                <th class="py-2 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="dark:text-gray-200">
                            @forelse ($studentUsers as $user)
                            <tr class="border-b">
                                <td class="py-2 px-4">{{ $user->name }}</td>
                                <td class="py-2 px-4">
                                    {{ $user->email }}
                                    {{-- ✅ PERBAIKAN: Tampilkan password default hanya jika ada tanggal lahir/NIS --}}
                                    @php
                                        $defaultPassword = !empty($user->student?->birth_date) 
                                            ? \Carbon\Carbon::parse($user->student->birth_date)->format('dmY') 
                                            : $user->student?->nis;
                                    @endphp
                                    <p class="text-xs text-gray-500">
                                        @if($defaultPassword)
                                            Pass Default (jika direset): {{ $defaultPassword }}
                                        @else
                                            (Akun dibuat mandiri)
                                        @endif
                                    </p>
                                </td>
                                <td class="py-2 px-4">{{ $user->student->nis ?? '-' }}</td>
                                <td class="py-2 px-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ str_replace('_', ' ', $user->role) }}
                                    </span>
                                </td>
                                <td class="py-2 px-4 text-center">
                                    <form action="{{ route('admin.student-accounts.reset-password', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin reset password calon siswa ini ke default?')">
                                        @csrf
                                        <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-900 hover:underline">Reset Password</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada data akun calon siswa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 p-6 border-t">
                    {{ $studentUsers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
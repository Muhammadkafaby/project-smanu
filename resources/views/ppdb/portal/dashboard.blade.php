<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Calon Siswa</h2>
    </x-slot>

    <div class="space-y-8">
        {{-- Pesan Selamat Datang --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ $student->full_name ?? Auth::user()->name }}!</h3>
                <p class="mt-1 text-gray-600">Untuk mendaftar sebagai siswa di {{ $school->name }}, silakan lengkapi setiap tahapan berikut:</p>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-6">Progres Pendaftaran Anda</h3>
                @php
                    // Logika untuk menentukan status setiap langkah
                    $formFilled = !empty($student->source_school_name) && !empty($student->nik);
                    $isConfirmed = $student->enrollments->where('status', 'calon_siswa')->isNotEmpty();
                    $hasPaid = $student->ppdbRegistration?->registration_number !== null;

                    $steps = [
                        ['name' => 'Mengisi Formulir', 'completed' => $formFilled],
                        ['name' => 'Konfirmasi Pendaftaran', 'completed' => $isConfirmed],
                        ['name' => 'Melakukan Pembayaran', 'completed' => $hasPaid],
                        ['name' => 'Cek Nomor Pendaftaran', 'completed' => $hasPaid],
                    ];
                @endphp

                <div class="w-full">
                    <div class="flex items-center">
                        @foreach ($steps as $index => $step)
                            <div class="flex items-center {{ $step['completed'] ? 'text-blue-600' : 'text-gray-500' }}">
                                <div class="flex-shrink-0 w-10 h-10 rounded-full {{ $step['completed'] ? 'bg-blue-600' : 'bg-gray-300' }} flex items-center justify-center text-white font-bold">
                                    @if($step['completed'])
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </div>
                                <div class="ml-4 text-sm font-medium">{{ $step['name'] }}</div>
                            </div>
                            @if (!$loop->last)
                                <div class="flex-auto border-t-2 transition duration-500 ease-in-out {{ $step['completed'] ? 'border-blue-600' : 'border-gray-300' }}"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 text-center">
                    @if(!$isConfirmed)
                        <p class="mb-4">Anda belum melengkapi atau mengkonfirmasi formulir pendaftaran.</p>
                        <a href="{{ route('ppdb.portal.form') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                            Lanjutkan Mengisi Formulir
                        </a>
                    @elseif(!$hasPaid)
                        <p class="mb-4">Pendaftaran Anda sudah dikonfirmasi. Silakan lakukan pembayaran biaya PPDB.</p>
                        <a href="{{ route('ppdb.portal.payments') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                            Lihat Rincian Pembayaran
                        </a>
                    @else
                        <p class="mb-4 text-lg">Selamat! Pendaftaran Anda sudah lengkap.</p>
                        <div class="bg-gray-100 p-4 rounded-lg inline-block">
                            <p class="text-sm text-gray-600">Nomor Pendaftaran Anda:</p>
                            <p class="text-2xl font-mono font-bold text-gray-800">{{ $student->ppdbRegistration->registration_number }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
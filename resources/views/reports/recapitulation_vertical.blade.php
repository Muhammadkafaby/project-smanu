{{-- File baru: resources/views/reports/recapitulation_vertical.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Keuangan (Tampilan Vertikal)
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h3 class="text-lg font-semibold mb-4">Pilih Kriteria Laporan</h3>
                {{-- Form filter (sama seperti laporan sebelumnya) --}}
                <form method="GET" action="{{ route('reports.recapitulation.vertical.preview') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                        @if(Auth::user()->hasRole('yayasan'))
                        <div>
                            <label for="school_id" class="block text-sm font-medium text-gray-700">1. Pilih Sekolah</label>
                            <select name="school_id" id="school_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" {{ $selectedSchool && $selectedSchool->id == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div>
                            <label for="class_id" class="block text-sm font-medium text-gray-700">
                                {{ Auth::user()->hasRole('yayasan') ? '2. Pilih Kelas' : 'Pilih Kelas' }}
                            </label>
                            <select name="class_id" id="class_id" onchange="this.form.submit()" class="mt-1 block w-full form-select rounded-md shadow-sm" @if(Auth::user()->hasRole('yayasan') && !$selectedSchool) disabled @endif>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClass && $selectedClass->id == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedClass && $reportData)
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Preview Laporan Kelas: {{ $selectedClass->name }}
                        </h3>

                        {{-- ========================================================== --}}
                        {{-- MODIFIKASI AREA TOMBOL --}}
                        {{-- ========================================================== --}}
                        <div class="flex items-center space-x-2">
                            {{-- Tombol untuk kembali ke versi 1 (Lebar) --}}
                            <a href="{{ route('reports.index', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Tampilan Lebar (A3)
                            </a>

                            {{-- Tombol Cetak PDF Versi 2 (Vertikal) --}}
                            @php $user = auth()->user(); @endphp
                            @if($user->hasAnyRole(['bendahara_sekolah', 'staf_keuangan', 'admin_sekolah']))
                            <a href="{{ route('reports.recapitulation.vertical.pdf', request()->query()) }}" download class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                                Cetak PDF (A4 Portrait)
                            </a>
                            @endif
                        </div>
                        {{-- ========================================================== --}}

                    </div>

                    <div class="overflow-x-auto border rounded-lg">
                        @include('reports.partials._report_table_vertical', ['data' => $reportData])
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Data Sekolah: {{ $school->name }}
                </h2>
                
                {{-- INI BARIS KUNCINYA --}}
                <p class="text-sm text-gray-500">
                    Jenjang: {{ data_get($school, 'educationLevel.name', '—') }}
                </p>

            </div>
            <a href="{{ route('yayasan.schools.index') }}" class="px-3 py-2 rounded border">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    <form action="{{ route('yayasan.schools.update', $school->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('yayasan.schools.partials.form', ['school' => $school, 'levels' => $levels])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
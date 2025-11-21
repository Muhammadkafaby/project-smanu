<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Sekolah Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    <form action="{{ route('yayasan.schools.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- Memanggil file partial form --}}
                        @include('yayasan.schools.partials.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
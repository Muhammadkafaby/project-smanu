<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Pegawai</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded p-6">
                @if(session('error'))<div class="mb-4 text-red-700 bg-red-100 p-3 rounded">{{ session('error') }}</div>@endif
                <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.employees.partials.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

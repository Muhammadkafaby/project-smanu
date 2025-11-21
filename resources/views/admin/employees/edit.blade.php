<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Pegawai: {{ $employee->full_name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded p-6">
                @if(session('error'))<div class="mb-4 text-red-700 bg-red-100 p-3 rounded">{{ session('error') }}</div>@endif
                <form action="{{ route('admin.employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" name="page" value="{{ request('page') }}">
                    
                    {{-- TAMBAHKAN INPUT TERSEMBUNYI UNTUK PENCARIAN --}}
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    
                    @include('admin.employees.partials.form', ['employee'=>$employee])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

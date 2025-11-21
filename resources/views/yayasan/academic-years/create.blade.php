<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Tahun Ajaran Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    <form action="{{ route('yayasan.academic-years.store') }}" method="POST">
                        @csrf
                        @include('yayasan.academic-years.partials.form-fields')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
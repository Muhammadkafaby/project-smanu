<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pembebasan Tagihan Spesifik
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    {{-- Sertakan file form --}}
                    @include('exemptions.specific._form', [
                        'exemption' => $specific,
                        'action' => route('exemptions.specific.update', $specific),
                        'method' => 'PUT',
                    ])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
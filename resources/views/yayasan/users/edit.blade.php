<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pengguna: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="space-y-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('yayasan.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('yayasan.users.partials.form', ['user' => $user])
                    </form></div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-8"><div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    Selamat datang di Aplikasi Pembayaran Sekolah! Anda login sebagai <strong>{{ ucfirst(Auth::user()->role) }}</strong>.</div>
        </div>
    </div>
</x-app-layout>
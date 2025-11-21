@php
    // Cek izin sekali saja di atas
    $canRead = auth()->user()->can('surat.read') || auth()->user()->can('surat.full');
    $canAdmin = auth()->user()->can('surat.full') || auth()->user()->can('surat.manage_codes');

    // Variabel untuk menentukan apakah menu harus terbuka (aktif)
    $suratMenuActive = request()->routeIs('surat.*') || request()->routeIs('admin.surat.*');
@endphp

@if($canRead)
<div x-data="{ open: {{ $suratMenuActive ? 'true' : 'false' }} }" class="w-full">
    {{-- Tombol Utama Menu --}}
    <button type="button" @click="open = !open"
            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
        
        {{-- Ikon Surat --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        
        <span>Pengelolaan Surat</span>
        
        {{-- Ikon Panah Lipat --}}
        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- Daftar Sub-Menu --}}
    <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
        <div class="mt-1 space-y-1 rounded-lg">
            <a href="{{ route('surat.index') }}"
               class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('surat.index','surat.edit') ? 'font-semibold bg-gray-50' : '' }}">
                Daftar Surat Keluar
            </a>
            @php
                // Tentukan URL tujuan berdasarkan izin pengguna
                $incomingLetterUrl = auth()->user()->can('surat.full') 
                    ? route('admin.surat.incoming') 
                    : route('surat.masuk.index');
            @endphp
            <a href="{{ $incomingLetterUrl }}"
                class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('admin.surat.incoming','surat.masuk.index') ? 'font-semibold bg-gray-50' : '' }}">
                    Daftar Surat Masuk
                </a>
            <a href="{{ route('surat.book.form') }}"
               class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('surat.create') ? 'font-semibold bg-gray-50' : '' }}">
                Buat Surat Baru
            </a>

            @if($canAdmin)
                
                <a href="{{ route('admin.surat.divisions') }}"
                   class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('admin.surat.divisions*') ? 'font-semibold bg-gray-50' : '' }}">
                    Manajemen Divisi
                </a>
                <a href="{{ route('admin.surat.sequences') }}"
                   class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('admin.surat.sequences') ? 'font-semibold bg-gray-50' : '' }}">
                    Manajemen Penomoran
                </a>
                <a href="{{ route('admin.surat.reports') }}"
                   class="block rounded px-3 py-2 text-sm hover:bg-gray-100 {{ request()->routeIs('admin.surat.reports') ? 'font-semibold bg-gray-50' : '' }}">
                    Laporan
                </a>
            @endif
        </div>
    </div>
</div>
@endif
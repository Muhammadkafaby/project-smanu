<x-guest-layout>
    <div class="flex flex-col items-center min-h-screen pt-6 sm:pt-12 bg-background-light">
        
        {{-- Grup Logo --}}
        <div class="flex items-center justify-center space-x-4">
            <a href="/">
                <img src="{{ asset('images/logo SPR.png') }}" alt="Logo SPR" class="w-20 h-20">
            </a>
            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
        </div>

        {{-- Judul --}}
        <div class="text-center mt-4">
            <h1 class="text-2xl font-bold text-text-primary-light">
                Sistem Informasi Sekolah Swasta
            </h1>
        </div>

        {{-- Form Login --}}
        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-surface-light shadow-md overflow-hidden sm:rounded-lg">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            {{-- Menampilkan notifikasi error dari redirect --}}
            @if(session('error'))
                <div class="mb-4 font-medium text-sm text-red-600">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500" name="remember">
                        <span class="ms-2 text-sm text-text-secondary-light">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-text-secondary-light hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500" href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif

                    <x-primary-button class="ms-3">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>

            {{-- ✅ PERBAIKAN UTAMA: Tombol pendaftaran siswa baru --}}
            @if (\App\Models\AcademicYear::isPpdbOpen())
            <div class="mt-6 border-t border-gray-200 pt-4">
                <a href="{{ route('ppdb.register') }}" class="block w-full text-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Daftar Calon Siswa Baru
                </a>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>SPR Foundation</p>
            <p>Created 2025</p>
        </div>
    </div>
</x-guest-layout>
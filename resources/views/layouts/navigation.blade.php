@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();

    // --- Flags Peran ---
    $isYayasan = $user?->hasRole('yayasan');
    $isAdminSekolah = $user?->hasRole('admin_sekolah');
    $isKepalaSekolah = $user?->hasRole('kepala_sekolah');
    $isBendahara = $user?->hasRole('bendahara_sekolah');
    $isStafKeuangan = $user?->hasRole('staf_keuangan');
    $isPanitiaUjian = $user?->hasRole('panitia_ujian');
    $isCalonSiswa = $user?->hasRole('calon_siswa');
    $isSiswa = $user?->hasRole('siswa');
    $isKurikulum = $user?->hasRole('kurikulum');
    $isTas = $user?->hasRole('tas');
    

    // --- Flags untuk State Aktif Menu (PENTING) ---
    $openUserPanel = request()->routeIs('profile.*');
    $reportsFeeTypeActive = request()->routeIs('reports.fee-types.*');
    $tasGtkActive = request()->routeIs('admin.employees.*');

    $reportsOnlyActive      = request()->routeIs('reports.index');          // khusus menu "Laporan" umum
    $reportsDailyIncomeActive = request()->routeIs('reports.daily_income');


    // Active states untuk Admin
    $adminPpdbActive = request()->routeIs('admin.ppdb.*')||request()->routeIs('admin.prospective-student-accounts.*');
    $adminGtkActive = request()->routeIs('admin.employees.*') || request()->routeIs('admin.employee-accounts.*');
    $manajemenSiswaActive = request()->routeIs('admin.students.*') || request()->routeIs('admin.student-accounts.*')|| request()->routeIs('admin.attendance.reports');
    $adminExamsActive = request()->routeIs('admin.exams.*');
    
    // Active states untuk Bendahara
    $bendaharaPpdbActive = request()->routeIs('bendahara.ppdb.*');

    // Active states untuk Panitia & Kepsek
    $committeeActive = request()->routeIs('exam-committee.*');
    $principalEligibilityActive = request()->routeIs('principal.eligibility.*');

    // Active states untuk Siswa
    $keuanganSiswaActive = request()->routeIs('portal.finance.*');
    
    // Active states untuk Monitoring (dipakai bersama)
    $monitoringCommonActive = request()->routeIs('arrears.*') || request()->routeIs('reports.*') || request()->routeIs('reports.fee-types.*');
    $monitoringYayasanActive = request()->routeIs('yayasan.reports.*') || $monitoringCommonActive;

    $kurikulumExamsActive = request()->routeIs('curriculum.exams.*');
    // Helper x-cloak
    if (!function_exists('xcloakIfClosed')) {
        function xcloakIfClosed($isOpen) { return $isOpen ? '' : 'x-cloak'; }
    }

    // Variabel opsional
    $selectedAcademicYear = $selectedAcademicYear ?? null;
    $allAcademicYears = $allAcademicYears ?? [];
@endphp

<aside class="w-72 shrink-0 border-r bg-white">
    {{-- HEADER LOGO --}}
    <div class="flex h-16 items-center justify-center border-b">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2">
            <img src="{{ asset('images/logo SPR.png') }}" alt="Logo SPR"
                 class="block h-9 w-auto" width="160" height="40"
                 loading="eager" fetchpriority="high" decoding="sync">
        </a>
    </div>

    <div class="h-[calc(100vh-4rem)] overflow-y-auto">
        <nav class="space-y-2 p-2">

            {{-- ============ PANEL PENGGUNA ============ --}}
            <div x-data="{ open: {{ $openUserPanel ? 'true' : 'false' }} }" class="space-y-1">
                <button type="button" @click="open = !open"
                        class="flex w-full items-center justify-between rounded-lg bg-gray-100 p-3 text-left text-sm hover:bg-gray-200 focus:outline-none">
                    <span class="truncate">
                        <span class="block font-semibold text-gray-900">{{ $user?->name ?? 'Pengguna' }}</span>
                        <span class="block text-xs text-gray-500">
                            TA: {{ $selectedAcademicYear?->name ?? 'Pilih Tahun' }}
                        </span>
                    </span>
                    <svg class="h-5 w-5 text-gray-500 transition-transform" :class="{'rotate-180': open}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="rounded-b-lg border bg-white"
                     {!! xcloakIfClosed($openUserPanel) !!} :class="open ? 'block' : 'hidden'">
                    <div class="space-y-4 p-3">
                        @if(!$isSiswa && !$isCalonSiswa)
                            <form method="POST" action="{{ route('academic-year.set') }}" class="w-full">
                                @csrf
                                <label class="mb-2 block text-xs font-semibold text-gray-600">Ganti Tahun Ajaran</label>
                                <select name="academic_year_id" onchange="this.form.submit()"
                                        class="w-full rounded-md border border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach($allAcademicYears as $year)
                                        <option value="{{ $year->id }}" @selected($selectedAcademicYear?->id == $year->id)>
                                            TA: {{ $year->name }} @if(!empty($year->is_active)) (Aktif) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif

                        <div class="flex items-center justify-around border-t border-gray-200 pt-2">
                            <a href="{{ route('profile.edit') }}"
                               class="rounded-md px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-800">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="rounded-md px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-800">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4 border-gray-200">

            {{-- ===================== MENU PER ROLE ===================== --}}
            @if($isTas)
                <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">TENAGA ADMINISTRASI</h3>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('tas.dashboard')" :active="request()->routeIs('tas.dashboard')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">

                {{-- ▼ Grup Menu: Manajemen Siswa (Sama seperti Admin) --}}
                <div x-data="{ open: {{ $manajemenSiswaActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.122-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M12 14a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                        <span>Manajemen Siswa</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">Data Siswa</x-nav-link>
                            <x-nav-link :href="route('admin.student-accounts.index')" :active="request()->routeIs('admin.student-accounts.*')">Akun Siswa</x-nav-link>
                            <x-nav-link :href="route('admin.attendance.reports')" :active="request()->routeIs('admin.attendance.reports')">Laporan Absensi</x-nav-link>
                        </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">

                {{-- ▼ Manajemen GTK (Hanya 1 Sub-menu) --}}
                <div x-data="{ open: {{ $tasGtkActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
                        </svg>
                        <span>Manajemen GTK</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="pl-8" {!! xcloakIfClosed($tasGtkActive) !!} :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link :href="route('admin.employees.index')" :active="request()->routeIs('admin.employees.*')">Data GTK</x-nav-link>
                        </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')
            @endif
            {{-- YAYASAN --}}
            @if($isYayasan)
                <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Yayasan</h3>
                <x-nav-link :href="route('yayasan.dashboard')" :active="request()->routeIs('yayasan.dashboard')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('yayasan.academic-years.index')" :active="request()->routeIs('yayasan.academic-years.*')">Tahun Ajaran</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('yayasan.schools.index')" :active="request()->routeIs('yayasan.schools.*')">Kelola Sekolah</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('yayasan.users.index')" :active="request()->routeIs('yayasan.users.*')">Kelola User</x-nav-link>
                <hr class="my-4 border-gray-200">

                {{-- ▼ Monitoring Keuangan (Yayasan) --}}
                    <div x-data="{ open: {{ $monitoringYayasanActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
                        </svg>
                        <span>Monitoring Keuangan</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($monitoringYayasanActive) !!} :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link :href="route('reports.daily_income')" :active="$reportsDailyIncomeActive">
                                Laporan Pemasukan
                            </x-nav-link>

                            <x-nav-link :href="route('arrears.index')" :active="request()->routeIs('arrears.*')">
                            Tunggakan
                            </x-nav-link>

                            <x-nav-link :href="route('reports.fee-types.index')" :active="$reportsFeeTypeActive">
                            Laporan Jenis Biaya
                            </x-nav-link>

                            <x-nav-link :href="route('reports.index')" :active="$reportsOnlyActive">
                            Laporan
                            </x-nav-link>

                            <x-nav-link :href="route('yayasan.reports.consolidated')" :active="request()->routeIs('yayasan.reports.*')">
                            Laporan Konsolidasi
                            </x-nav-link>
                        </div>
                        </div>
                    </div>
            @endif

            {{-- KEPALA SEKOLAH --}}
            @if($isKepalaSekolah)
                <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Kepala Sekolah</h3>
                <x-nav-link :href="route('kepsek.dashboard')" :active="request()->routeIs('kepsek.dashboard.*')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('kepsek.fee-types.index')" :active="request()->routeIs('kepsek.fee-types.*')">Jenis Biaya</x-nav-link>
                <hr class="my-4 border-gray-200">
                {{-- ▼ BARU: Menu Dispensasi Ujian --}}
                <x-nav-link :href="route('principal.eligibility.index')" :active="$principalEligibilityActive">Dispensasi Ujian</x-nav-link>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')
            @endif

            {{-- ADMIN SEKOLAH --}}
            @if($isAdminSekolah)
                <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Admin Sekolah</h3>

                <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('admin.school-profile.edit')" :active="request()->routeIs('admin.school-profile.edit')">Profil Sekolah</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('admin.classes.index')" :active="request()->routeIs('admin.classes.*')">Manajemen Kelas</x-nav-link>
                <hr class="my-4 border-gray-200">


                {{-- ▼ Manajemen GTK --}}
                <div x-data="{ open: {{ $adminGtkActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        {{-- Icon users --}}
                        <svg class="h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6z"/>
                        </svg>
                        <span>Manajemen GTK</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($adminGtkActive) !!} :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link :href="route('admin.employees.index')" :active="request()->routeIs('admin.employees.*')">Data GTK</x-nav-link>
                            <x-nav-link :href="route('admin.employee-accounts.index')" :active="request()->routeIs('admin.employee-accounts.*')">Akun & Employment GTK</x-nav-link>
                            <li><a href="{{ route('admin.roles.index') }}" class="block px-3 py-2 hover:bg-gray-100 rounded">Role & Hak Akses</a></li>
                        </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">

                {{-- ▼ PPDB (tanpa "Daftarkan Siswa") --}}
                <div x-data="{ open: {{ $adminPpdbActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        {{-- Icon folder --}}
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9.5a1 1 0 00-1-1H12l-2-2H4a1 1 0 00-1 1z"/>
                        </svg>
                        <span>PPDB</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($adminPpdbActive) !!} :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link href="{{ route('admin.ppdb.infos.index') }}"
                                class="{{ request()->routeIs('admin.ppdb.infos.*') ? 'bg-gray-100 text-indigo-700' : '' }} block rounded px-3 py-2">
                                Informasi PPDB
                            </x-nav-link>
                            <x-nav-link :href="route('admin.prospective-student-accounts.index')" :active="request()->routeIs('admin.prospective-student-accounts.*')">Akun Calon Siswa</x-nav-link>
                            {{-- <x-nav-link :href="route('admin.ppdb.register')">Daftarkan Siswa</x-nav-link> --}}
                            <x-nav-link :href="route('admin.ppdb.management')" :active="request()->routeIs('admin.ppdb.management')">Manajemen Siswa</x-nav-link>
                            <x-nav-link :href="route('admin.ppdb.placement.form')" :active="request()->routeIs('admin.ppdb.placement.form')">Penempatan Kelas</x-nav-link>
                        </div>
                    </div>
                </div>


                <hr class="my-4 border-gray-200">
                {{-- ▼ Grup Menu: Manajemen Siswa --}}
                    <div x-data="{ open: {{ $manajemenSiswaActive ? 'true' : 'false' }} }" class="w-full">
                        <button type="button" @click="open = !open"
                                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                            {{-- Ikon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.653-.122-1.28-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.653.122-1.28.356-1.857m0 0a5.002 5.002 0 019.288 0M12 14a4 4 0 100-8 4 4 0 000 8z" />
                            </svg>
                            <span>Manajemen Siswa</span>
                            <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="pl-8" x-cloak :class="open ? 'block' : 'hidden'">
                            <div class="mt-1 space-y-1 rounded-lg">
                                <x-nav-link :href="route('admin.students.index')" :active="request()->routeIs('admin.students.*')">Data Siswa</x-nav-link>
                                <x-nav-link :href="route('admin.student-accounts.index')" :active="request()->routeIs('admin.student-accounts.*')">Akun Siswa</x-nav-link>
                                
                                {{-- ## TAMBAHKAN LINK-NYA DI SINI ## --}}
                                <x-nav-link :href="route('admin.attendance.reports')" :active="request()->routeIs('admin.attendance.reports')">Laporan Absensi</x-nav-link>

                            </div>
                        </div>
                    </div>
                
                <hr class="my-4 border-gray-200">
                {{-- ▼ Monitoring Keuangan (Admin Sekolah) --}}
                <div x-data="{ open: {{ $monitoringCommonActive ? 'true' : 'false' }} }" class="w-full">
                <button type="button" @click="open = !open"
                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
                    </svg>
                    <span>Monitoring Keuangan</span>
                    <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="pl-8" {!! xcloakIfClosed($monitoringCommonActive) !!} :class="open ? 'block' : 'hidden'">
                    <div class="mt-1 space-y-1 rounded-lg">

                        <x-nav-link :href="route('reports.daily_income')" :active="$reportsDailyIncomeActive">
                            Laporan Pemasukan
                        </x-nav-link>

                        <x-nav-link :href="route('arrears.index')" :active="request()->routeIs('arrears.*')">
                        Tunggakan
                        </x-nav-link>

                        <x-nav-link :href="route('reports.fee-types.index')" :active="$reportsFeeTypeActive">
                        Laporan Jenis Biaya
                        </x-nav-link>

                        <x-nav-link :href="route('reports.index')" :active="$reportsOnlyActive">
                        Laporan
                        </x-nav-link>
                    </div>
                </div>
                </div>
                <hr class="my-4 border-gray-200">
                {{-- ▼ BARU: Menu Manajemen Ujian --}}
                <x-nav-link :href="route('admin.exams.index')" :active="$adminExamsActive">Manajemen Ujian</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('admin.historical-data.index')" :active="request()->routeIs('admin.historical-data.*')">Data Historis</x-nav-link>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')

            @endif

            {{-- CALON SISWA --}}
            @if($isCalonSiswa)
                <h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Portal Pendaftaran</h3>
                <x-nav-link :href="route('ppdb.portal.dashboard')" :active="request()->routeIs('ppdb.portal.dashboard')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('ppdb.portal.form')" :active="request()->routeIs('ppdb.portal.form')">Biodata & Formulir</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('ppdb.portal.payments')" :active="request()->routeIs('ppdb.portal.payments')">Daftar Pembayaran</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('ppdb.portal.test.show')" :active="request()->routeIs('ppdb.portal.test.*')">Tes Kompetensi</x-nav-link>
                <hr class="my-4 border-gray-200">
            @endif

            {{-- SISWA (Portal Siswa) --}}
            @if($isSiswa)
            <h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">
                Portal Siswa
            </h3>

            <x-nav-link :href="route('portal.home')" :active="request()->routeIs('portal.home')">Beranda</x-nav-link>
            <hr class="my-4 border-gray-200">
            <hr class="my-4 border-gray-200">
            <x-nav-link :href="route('portal.biodata')" :active="request()->routeIs('portal.biodata')">Biodata</x-nav-link>
            <hr class="my-4 border-gray-200">
            <hr class="my-4 border-gray-200">

            {{-- ▼ Menu Keuangan Bertingkat --}}
            <div x-data="{ open: {{ $keuanganSiswaActive ? 'true' : 'false' }} }" class="w-full">
                <button type="button" @click="open = !open"
                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <span>Keuangan</span>
                    <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="pl-8" {!! xcloakIfClosed($keuanganSiswaActive) !!} :class="open ? 'block' : 'hidden'">
                    <div class="mt-1 space-y-1 rounded-lg">
                        <x-nav-link :href="route('portal.finance.bills')" :active="request()->routeIs('portal.finance.bills')">Tagihan</x-nav-link>
                        <x-nav-link :href="route('portal.finance.payments')" :active="request()->routeIs('portal.finance.payments')">Riwayat Pembayaran</x-nav-link>
                        <x-nav-link :href="route('portal.finance.arrears')" :active="request()->routeIs('portal.finance.arrears')">Tunggakan</x-nav-link>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-gray-200">

            <x-nav-link :href="route('portal.attendance')" :active="request()->routeIs('portal.attendance.*')">Absensi</x-nav-link>
            <hr class="my-4 border-gray-200">
            <x-nav-link :href="route('portal.exam.card')" :active="request()->routeIs('portal.exam.card')">Daftar Ujian</x-nav-link>
            <hr class="my-4 border-gray-200">
            @endif

            {{-- BENDAHARA SEKOLAH --}}
            @if($isBendahara)
                <h3 class="px-3 pt-4 pb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Bendahara</h3>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('bendahara.dashboard')" :active="request()->routeIs('bendahara.dashboard')">Dashboard</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('bendahara.fee-types.index')" :active="request()->routeIs('bendahara.fee-types.*')">Jenis Biaya</x-nav-link>
                <hr class="my-4 border-gray-200">
                <x-nav-link :href="route('bendahara.historical-payments.index')" :active="request()->routeIs('bendahara.historical-payments.*')">Impor Historis</x-nav-link>
                <hr class="my-4 border-gray-200">

                {{-- ▼ PPDB --}}
                <div x-data="{ open: {{ $bendaharaPpdbActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9.414a1 1 0 00-.293-.707L14.293 3.293A1 1 0 0013.586 3H5a2 2 0 00-2 2z"/>
                        </svg>
                        <span>PPDB</span>
                        <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($bendaharaPpdbActive) !!} :class="open ? 'block' : 'hidden'">
                        <div class="mt-1 space-y-1 rounded-lg">
                            <x-nav-link :href="route('bendahara.ppdb.index')" :active="request()->routeIs('bendahara.ppdb.index')">Data Pendaftar</x-nav-link>
                            <x-nav-link :href="route('bendahara.ppdb.refunds.index')" :active="request()->routeIs('bendahara.ppdb.refunds.*')">Refund</x-nav-link>
                        </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">
            @endif

            {{-- OPERASIONAL --}}
            @if($isBendahara || $isStafKeuangan)
                <x-nav-link :href="route('payments.search')" :active="request()->routeIs('payments.*')">Pembayaran</x-nav-link>
                <hr class="my-4 border-gray-200">
                @if($isBendahara)
                <x-nav-link :href="route('exemptions.index')" :active="request()->routeIs('exemptions.*')">Pembebasan Biaya</x-nav-link>
                <hr class="my-4 border-gray-200">
                @endif
            @endif
            
            {{-- ▼ Monitoring Keuangan (Umum: Kepsek/Bendahara/Petugas) --}}
            @if(($isKepalaSekolah) && !$isYayasan)
                <div x-data="{ open: {{ $monitoringCommonActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
                    </svg>
                    <span>Monitoring Keuangan</span>
                    <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($monitoringCommonActive) !!} :class="open ? 'block' : 'hidden'">
                    <div class="mt-1 space-y-1 rounded-lg">
                        <x-nav-link :href="route('reports.daily_income')" :active="request()->routeIs('reports.daily_income')">
                            {{ __('Laporan Pemasukan') }}
                        </x-nav-link>

                        <x-nav-link :href="route('arrears.index')" :active="request()->routeIs('arrears.*')">
                        Tunggakan
                        </x-nav-link>

                        <x-nav-link :href="route('reports.fee-types.index')" :active="$reportsFeeTypeActive">
                        Laporan Jenis Biaya
                        </x-nav-link>

                        <x-nav-link :href="route('reports.index')" :active="$reportsOnlyActive">
                        Laporan
                        </x-nav-link>
                        
                    </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')
                @endif
                 @if($isBendahara || $isStafKeuangan)
                <div x-data="{ open: {{ $monitoringCommonActive ? 'true' : 'false' }} }" class="w-full">
                    <button type="button" @click="open = !open"
                            class="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left hover:bg-gray-100 focus:outline-none">
                    <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 13v5m5-9v9m5-13v13"/>
                    </svg>
                    <span>Monitoring Keuangan</span>
                    <svg class="ml-auto h-4 w-4 transition-transform" :class="{'rotate-180': open}"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                    </button>

                    <div class="pl-8" {!! xcloakIfClosed($monitoringCommonActive) !!} :class="open ? 'block' : 'hidden'">
                    <div class="mt-1 space-y-1 rounded-lg">

                        <x-nav-link :href="route('arrears.index')" :active="request()->routeIs('arrears.*')">
                        Tunggakan
                        </x-nav-link>

                        <x-nav-link :href="route('reports.fee-types.index')" :active="$reportsFeeTypeActive">
                        Laporan Jenis Biaya
                        </x-nav-link>

                        <x-nav-link :href="route('reports.index')" :active="$reportsOnlyActive">
                        Laporan
                        </x-nav-link>
                        
                    </div>
                    </div>
                </div>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')
                @endif

             {{-- ▼ BARU: Panel Panitia Ujian --}}
            @if($isPanitiaUjian)
                <x-nav-link :href="route('exam-committee.index')" :active="$committeeActive">Verifikasi Peserta Ujian</x-nav-link>
                <hr class="my-4 border-gray-200">
            @endif
            @if($isKurikulum)
                <h3 class="px-3 pt-4 pb-2 text-l font-semibold uppercase tracking-wider text-gray-500">Kurikulum</h3>
                <x-nav-link :href="route('curriculum.exams.index')" :active="$kurikulumExamsActive">
                    Manajemen Ujian
                </x-nav-link>
                <hr class="my-4 border-gray-200">
                @include('layouts.partials.menu-surat')
            @endif

        </nav>
        
    </div>
</aside>

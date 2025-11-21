<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Akun Siswa
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="pt-0 px-6 pb-6 text-gray-900">
                
                @if(session('success'))
                    <div class="my-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                        {!! session('success') !!}
                    </div>
                @endif
                @if(session('error'))
                    <div class="my-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4">{!! session('error') !!}</div>
                @endif

                {{-- HEADER STICKY --}}
                <div class="sticky top-0 z-10 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 py-4">
                    <form id="mainForm" action="{{ route('admin.student-accounts.generate') }}" method="POST">
                        @csrf
                        <div class="flex flex-wrap items-center gap-2">
                            {{-- Form Filter --}}
                            <div class="flex flex-wrap items-center gap-2">
                                <select name="class_id" id="classFilter" class="rounded-md border-gray-300 shadow-sm text-sm" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Semua Kelas</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="account_status" id="accountStatusFilter" class="rounded-md border-gray-300 shadow-sm text-sm" onchange="document.getElementById('filterForm').submit()">
                                    <option value="">Semua Status Akun</option>
                                    <option value="with_account" @selected(request('account_status') == 'with_account')>Sudah Punya Akun</option>
                                    <option value="without_account" @selected(request('account_status') == 'without_account')>Belum Punya Akun</option>
                                </select>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto md:ml-auto">
                                <button type="submit" class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg">
                                    Generate Akun (Terpilih)
                                </button>
                                <div id="action-bar" class="inline-flex rounded-md shadow-sm" role="group">
                                    <button id="btnResetPassword" type="button" class="px-3 py-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg disabled:bg-gray-400" disabled>
                                        Reset Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Form Filter Tersembunyi (untuk navigasi) --}}
                <form id="filterForm" method="GET" action="{{ route('admin.student-accounts.index') }}" class="hidden">
                    <input type="hidden" name="class_id" id="classFilterValue">
                    <input type="hidden" name="account_status" id="accountStatusFilterValue">
                </form>
                <form id="formResetPassword" method="POST" class="hidden">@csrf</form>

                {{-- Tabel Akun Siswa --}}
                <div class="mt-4 overflow-x-auto border rounded-lg">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-2 px-3"><input type="checkbox" id="checkAll"></th>
                                <th class="py-2 px-4 text-left">Nama Siswa</th>
                                <th class="py-2 px-4 text-left">NIS / Kelas</th>
                                <th class="py-2 px-4 text-left">Email Akun</th>
                                <th class="py-2 px-4 text-left">Password Default</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                @php
                                    $user = $student->user;
                                    $enrollment = $student->enrollments->first();
                                    $defaultPassword = !empty($student->birth_date) ? \Carbon\Carbon::parse($student->birth_date)->format('dmY') : $student->nis;
                                @endphp
                                <tr class="student-row border-b hover:bg-blue-50 cursor-pointer"
                                    data-user-id="{{ $user?->id }}"
                                    data-student-name="{{ $student->full_name }}"
                                    data-reset-url="{{ $user ? route('admin.student-accounts.reset-password', $user) : '' }}">
                                    <td class="py-2 px-3">
                                        @if(!$user)
                                            <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="row-checkbox" form="mainForm">
                                        @endif
                                    </td>
                                    <td class="py-2 px-4">
                                        <div class="font-medium">{{ $student->full_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $student->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                    </td>
                                    <td class="py-2 px-4">
                                        <span class="font-mono">{{ $student->nis }}</span>
                                        <p class="text-xs text-gray-500">{{ $enrollment->studentClass->name ?? 'N/A' }}</p>
                                    </td>
                                    <td class="py-2 px-4">
                                        @if($user)
                                            <span class="font-mono text-sm">{{ $user->email }}</span>
                                        @else
                                            <span class="text-xs text-red-500">Belum Dibuat</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4">
                                        @if($user)
                                            <span class="text-xs text-gray-500 font-mono">{{ $defaultPassword }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada data siswa.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Live Filter ---
            const classFilter = document.getElementById('classFilter');
            const accountStatusFilter = document.getElementById('accountStatusFilter');
            const classFilterValue = document.getElementById('classFilterValue');
            const accountStatusFilterValue = document.getElementById('accountStatusFilterValue');
            const filterForm = document.getElementById('filterForm');

            classFilter.addEventListener('change', () => {
                classFilterValue.value = classFilter.value;
                accountStatusFilterValue.value = accountStatusFilter.value;
                filterForm.submit();
            });
            accountStatusFilter.addEventListener('change', () => {
                classFilterValue.value = classFilter.value;
                accountStatusFilterValue.value = accountStatusFilter.value;
                filterForm.submit();
            });

            // --- Checkbox Logic ---
            const checkAll = document.getElementById('checkAll');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            checkAll.addEventListener('change', (e) => {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
            });

            // --- Action Bar ---
            const btnResetPassword = document.getElementById('btnResetPassword');
            const formResetPassword = document.getElementById('formResetPassword');
            const rows = document.querySelectorAll('.student-row');
            let selectedRow = null;

            const resetButtons = () => {
                if(btnResetPassword) btnResetPassword.disabled = true;
            };

            rows.forEach(row => {
                row.addEventListener('click', (e) => {
                    // Jangan trigger jika klik checkbox
                    if (e.target.matches('input[type="checkbox"]')) return;
                    
                    if (selectedRow) selectedRow.classList.remove('bg-blue-100', 'font-semibold');
                    if (selectedRow === row) {
                        selectedRow = null;
                        resetButtons();
                        return;
                    }
                    selectedRow = row;
                    selectedRow.classList.add('bg-blue-100', 'font-semibold');

                    const userId = selectedRow.dataset.userId;
                    if (userId) {
                        btnResetPassword.disabled = false;
                        formResetPassword.action = selectedRow.dataset.resetUrl;
                    } else {
                        resetButtons();
                    }
                });
            });

            if(btnResetPassword) {
                btnResetPassword.addEventListener('click', () => {
                    if(selectedRow && confirm(`Yakin ingin reset password siswa ${selectedRow.dataset.studentName} ke default?`)) {
                        formResetPassword.submit();
                    }
                });
            }

            resetButtons();
        });
    </script>
    @endpush
</x-app-layout>
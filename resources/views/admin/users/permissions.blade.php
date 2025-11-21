<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            @if(isset($user))
                Hak Akses Tambahan: {{ $user->name }}
            @else
                Atur Hak Akses untuk Role: {{ $role->name }}
            @endif
        </h2>
    </x-slot>
    <div class="p-6">
        <form id="permissionForm" action="{{ isset($user) ? route('admin.users.permissions.update', $user) : route('admin.roles.update', $role) }}" method="post">
            @csrf
            @method('PUT')
            <div class="bg-white p-4 rounded shadow space-y-6">
                @if(isset($user))
                <p class="text-sm text-gray-600">Izin yang diberikan di sini akan menimpa atau menambah izin yang didapat dari role.</p>
                @endif

                @foreach($permissions as $groupName => $perms)
                    @if($groupName === 'surat')
                    <div class="border rounded p-4">
                        <h3 class="font-semibold text-lg capitalize mb-3">Surat Menyurat</h3>
                        <div class="space-y-4">
                            
                            {{-- ▼▼ KODE BARU DIMULAI DI SINI ▼▼ --}}
                            <input type="hidden" name="permissions[]" id="surat_read_hidden">
                            <input type="hidden" name="permissions[]" id="surat_full_hidden">

                            {{-- Opsi Tidak Ada Akses --}}
                            <div>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="surat_access" value="none" class="surat-radio">
                                    <span class="ml-2 font-medium">Tidak Ada Akses</span>
                                </label>
                                <p class="text-sm text-gray-500 ml-6">Mencabut semua hak akses surat menyurat.</p>
                            </div>

                            {{-- Opsi Akses Dasar --}}
                            <div>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="surat_access" value="surat.read" class="surat-radio">
                                    <span class="ml-2 font-medium">Akses Dasar (Petugas)</span>
                                </label>
                                <p class="text-sm text-gray-500 ml-6">Bisa membuat dan melihat surat sesuai divisinya.</p>
                            </div>
                            
                            {{-- Opsi Akses Penuh --}}
                            <div>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="surat_access" value="surat.full" class="surat-radio">
                                    <span class="ml-2 font-medium">Akses Penuh (Administrator Surat)</span>
                                </label>
                                <p class="text-sm text-gray-500 ml-6">Bisa melakukan segalanya, termasuk mengakses semua menu admin.</p>
                            </div>
                            {{-- ▲▲ KODE BARU SELESAI DI SINI ▲▲ --}}
                        </div>
                    </div>
                    @endif
                @endforeach

                <div class="flex items-center gap-4 mt-4">
                    <button type="submit" class="btn btn-primary px-4 py-2">Simpan</button>
                    <a href="{{ isset($user) ? route('admin.employee-accounts.index') : route('admin.roles.index') }}" class="btn px-4 py-2">Batal</a>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika untuk radio button surat
            const form = document.getElementById('permissionForm');
            const radios = document.querySelectorAll('.surat-radio');
            const readHidden = document.getElementById('surat_read_hidden');
            const fullHidden = document.getElementById('surat_full_hidden');
            
            // Tentukan pilihan radio mana yang aktif saat halaman dimuat
            @php
                $accessor = isset($user) ? $user : $role;
                $hasFull = $accessor->hasPermissionTo('surat.full');
                $hasRead = $accessor->hasPermissionTo('surat.read');
            @endphp

            if (@json($hasFull)) {
                document.querySelector('input[name="surat_access"][value="surat.full"]').checked = true;
            } else if (@json($hasRead)) {
                document.querySelector('input[name="surat_access"][value="surat.read"]').checked = true;
            } else {
                document.querySelector('input[name="surat_access"][value="none"]').checked = true;
            }

            // Saat form disubmit, atur nilai hidden input
            form.addEventListener('submit', function() {
                const selectedValue = document.querySelector('input[name="surat_access"]:checked').value;
                
                // Reset hidden inputs
                readHidden.disabled = true;
                fullHidden.disabled = true;

                if (selectedValue === 'surat.full') {
                    // Jika full, aktifkan keduanya agar `surat.read` juga ter-include
                    readHidden.value = 'surat.read';
                    readHidden.disabled = false;
                    fullHidden.value = 'surat.full';
                    fullHidden.disabled = false;
                } else if (selectedValue === 'surat.read') {
                    readHidden.value = 'surat.read';
                    readHidden.disabled = false;
                }
                // Jika 'none', biarkan keduanya disabled
            });
        });
    </script>
    @endpush
</x-app-layout>
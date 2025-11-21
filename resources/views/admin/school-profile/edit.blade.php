<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Sekolah
        </h2>
    </x-slot>

    <div class="space-y-8">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 md:p-8 text-gray-900">
                <form action="{{ route('admin.school-profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Data Utama & Info Sekolah --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg border">
                            <h3 class="font-semibold mb-2">Data Utama (diatur oleh Yayasan)</h3>
                            <p><strong>Nama Sekolah:</strong> {{ $school->name }}</p>
                            <p><strong>Kepala Sekolah:</strong> {{ $school->principal_name ?? '-' }}</p>
                        </div>
                        <div>
                            <label for="npsn" class="block text-sm font-medium text-gray-700">NPSN</label>
                            <input type="text" name="npsn" id="npsn" value="{{ old('npsn', $school->npsn) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $school->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $school->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="address_line_1" class="block text-sm font-medium text-gray-700">Alamat Baris 1</label>
                            <textarea name="address_line_1" id="address_line_1" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('address_line_1', $school->address_line_1) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="address_line_2" class="block text-sm font-medium text-gray-700">Alamat Baris 2 (Kab./Kota)</label>
                            <input type="text" name="address_line_2" id="address_line_2" value="{{ old('address_line_2', $school->address_line_2) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>

                    {{-- Pengaturan Kop Surat Baru --}}
                    <div class="mt-6 pt-6 border-t">
                        @include('admin.school-profile.partials.form-letterhead-structured', ['school' => $school])
                    </div>

                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-medium">Pengaturan Absensi Geofencing</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label for="lat" class="block text-sm font-medium text-gray-700">Latitude</label>
                                <input type="text" name="lat" id="lat" value="{{ old('lat', $school->lat) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <div>
                                <label for="lng" class="block text-sm font-medium text-gray-700">Longitude</label>
                                <input type="text" name="lng" id="lng" value="{{ old('lng', $school->lng) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            <div>
                                <label for="geofence_radius_m" class="block text-sm font-medium text-gray-700">Radius Absensi (meter)</label>
                                <input type="number" name="geofence_radius_m" id="geofence_radius_m" value="{{ old('geofence_radius_m', $school->geofence_radius_m) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            Isi Latitude dan Longitude sekolah Anda. Radius adalah jarak maksimal siswa bisa melakukan absen dari titik tersebut.
                        </p>
                    </div>

                    <div class="flex justify-end mt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Perbarui Profil Sekolah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

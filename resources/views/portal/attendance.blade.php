@extends('portal.layout')

@section('content')
    <h3 class="font-semibold mb-3">Absensi Kehadiran</h3>

    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-3 mb-4 bg-red-100 text-red-800 rounded-lg">{{ session('error') }}</div>
    @endif

    <div x-data="geoAbsen({{ $schoolLat }}, {{ $schoolLng }}, {{ $radiusMeter }})" class="mt-4 space-y-3">
        <p class="text-sm text-gray-600 mb-4">
            Radius aktif: <b>{{ $radiusMeter }} meter</b> dari titik lokasi sekolah.
        </p>

        <div class="text-sm">
            Lokasi Anda: <span x-text="lat && lng ? lat.toFixed(6) + ', ' + lng.toFixed(6) : 'Belum terdeteksi'"></span>
            <span class="ml-2" x-show="distance !== null">| Jarak dari sekolah: <b x-text="Math.round(distance) + ' meter'"></b></span>
        </div>

        <div class="flex items-center gap-4">
            <button @click="ambilLokasi()" x-text="loading ? 'Mencari...' : 'Ambil Lokasi Saat Ini'" :disabled="loading" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100">
                Ambil Lokasi Saat Ini
            </button>
            
            <form method="POST" action="{{ route('portal.attendance.store') }}">
                @csrf
                <input type="hidden" name="lat" x-model="lat">
                <input type="hidden" name="lng" x-model="lng">
                <button type="submit" :disabled="!isWithinRadius" class="px-5 py-2 rounded-md bg-indigo-600 text-white disabled:bg-gray-400 disabled:cursor-not-allowed">
                    <span x-show="isWithinRadius">Absen Sekarang</span>
                    <span x-show="!isWithinRadius">Di Luar Radius</span>
                </button>
            </form>
        </div>
        
        <p class="text-xs text-gray-500" x-text="message"></p>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('geoAbsen', (schoolLat, schoolLng, radiusMeter) => ({
                lat: null,
                lng: null,
                distance: null,
                isWithinRadius: false,
                loading: false,
                message: 'Klik "Ambil Lokasi" untuk mendeteksi posisi Anda.',

                ambilLokasi() {
                    if (!navigator.geolocation) {
                        this.message = 'Geolocation tidak didukung oleh browser ini.';
                        return;
                    }
                    this.loading = true;
                    this.message = 'Sedang meminta izin dan mencari lokasi...';

                    navigator.geolocation.getCurrentPosition((pos) => {
                        this.lat = pos.coords.latitude;
                        this.lng = pos.coords.longitude;
                        this.distance = this.haversine(this.lat, this.lng, schoolLat, schoolLng);
                        this.isWithinRadius = this.distance <= radiusMeter;
                        this.loading = false;
                        this.message = this.isWithinRadius 
                            ? 'Anda berada di dalam radius. Silakan klik "Absen Sekarang".'
                            : 'Anda berada di luar radius. Tombol absen tidak aktif.';
                    }, () => {
                        this.loading = false;
                        this.message = 'Gagal mengambil lokasi. Pastikan Anda sudah memberikan izin akses lokasi.';
                    });
                },
                haversine(lat1, lon1, lat2, lon2) {
                    const R = 6371000; // Radius bumi dalam meter
                    const dLat = (lat2 - lat1) * Math.PI / 180;
                    const dLon = (lon2 - lon1) * Math.PI / 180;
                    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                              Math.sin(dLon / 2) * Math.sin(dLon / 2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    return R * c;
                }
            }));
        });
    </script>
@endsection
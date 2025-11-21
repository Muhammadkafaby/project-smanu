<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Refund PPDB
            </h2>
            
        </div>
    </x-slot>

    <div class="space-y-8">
            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">{!! session('success') !!}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">{!! session('error') !!}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Siswa Butuh Refund</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama Siswa</th>
                                    <th class="py-2 px-4 text-left">Jurusan</th>
                                    <th class="py-2 px-4 text-right">Total Bayar PPDB</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($withdrawnStudents as $student)
                                    <tr>
                                        <td class="py-2 px-4 font-medium">{{ $student->full_name }}</td>
                                        <td class="py-2 px-4">{{ optional(optional($student->ppdbRegistration)->major)->name ?? '-' }}</td>
                                        <td class="py-2 px-4 text-right font-mono">Rp {{ number_format($student->ppdbFee, 0, ',', '.') }}</td>
                                        <td class="py-2 px-4 text-center">
                                            <button @click="openModal({{ $student->id }}, '{{ $student->full_name }}', {{ $student->ppdbFee }})" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-3 rounded-lg text-xs">
                                                Proses Refund
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-gray-500">Tidak ada siswa yang perlu di-refund saat ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Riwayat Refund</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                             <thead class="bg-gray-200">
                                <tr>
                                    <th class="py-2 px-4 text-left">Nama Siswa</th>
                                    <th class="py-2 px-4 text-right">Jumlah Refund</th>
                                    <th class="py-2 px-4 text-left">Tanggal / Petugas</th>
                                    <th class="py-2 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($refundedStudents as $refund)
                                    <tr>
                                        <td class="py-2 px-4 font-medium">{{ $refund->student->full_name ?? 'Siswa Dihapus' }}</td>
                                        <td class="py-2 px-4 text-right font-mono">Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
                                        <td class="py-2 px-4">
                                            <p class="text-sm">{{ \Carbon\Carbon::parse($refund->refund_date)->isoFormat('D MMM Y, HH:mm') }}</p>
                                            <p class="text-xs text-gray-500">oleh {{ $refund->user->name ?? 'N/A' }}</p>
                                        </td>
                                        <td class="py-2 px-4 text-center">
                                            <a href="{{ url('/bendahara/ppdb/refunds/receipt/' . $refund->id) }}" class="text-blue-500 hover:text-blue-700 text-sm font-semibold">Download Ulang</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-gray-500">Belum ada riwayat refund.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showModal" x-cloak class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-4 z-50" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div @click.away="showModal = false" class="bg-white rounded-lg shadow-xl w-full max-w-lg transform transition-all overflow-hidden" x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <div class="px-6 py-4 border-b">
                    <h3 class="text-xl font-semibold text-gray-800">Formulir Pengembalian Dana (Refund)</h3>
                </div>
                
                <form :action="'{{ url('bendahara/ppdb/refunds') }}/' + studentId" method="POST" onsubmit="return confirm('Anda yakin ingin memproses refund ini?')">
                    @csrf
                    <div class="p-6 bg-gray-50">
                        {{-- Info Siswa --}}
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Nama Siswa:</span>
                                <span class="font-bold text-gray-900" x-text="studentName"></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Total Dana PPDB Dibayar:</span>
                                <span class="font-bold text-green-600" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(totalFee)"></span>
                            </div>
                        </div>

                        {{-- Bagian Rincian --}}
                        <div class="mb-4 bg-white rounded-md border p-4">
                            <h4 class="font-semibold text-gray-700 mb-2">Rincian Biaya PPDB yang Sudah Dibayar</h4>
                            <div x-show="loadingDetails" class="text-center text-gray-500 py-4">Memuat rincian...</div>
                            <div x-show="!loadingDetails" class="border-t mt-2 pt-2">
                                <template x-if="paymentDetails.length > 0">
                                    <ul class="space-y-2 text-sm">
                                        <template x-for="detail in paymentDetails" :key="detail.fee_name">
                                            <li class="flex justify-between items-center">
                                                <span class="text-gray-600" x-text="detail.fee_name"></span>
                                                <span class="font-semibold text-gray-800" x-text="detail.amount"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </template>
                                <template x-if="!loadingDetails && paymentDetails.length === 0">
                                    <p class="text-sm text-gray-500 text-center py-4">Tidak ada rincian pembayaran ditemukan.</p>
                                </template>
                            </div>
                        </div>

                        {{-- Form Input Refund --}}
                        <div class="space-y-4">
                            <div>
                                <label for="refund_amount" class="block text-sm font-medium text-gray-700">Jumlah Dana Refund</label>
                                <input type="number" name="refund_amount" id="refund_amount" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Masukkan jumlah dana">
                            </div>
                             <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                                <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Mengundurkan Diri"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 p-4 bg-gray-200">
                        <button type="button" @click="showModal = false" class="bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">Batal</button>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Proses Refund</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            function refundPage() {
                return {
                    showModal: false,
                    studentId: null,
                    studentName: '',
                    totalFee: 0,
                    paymentDetails: [],
                    loadingDetails: false,

                    openModal(id, name, fee) {
                        this.studentId = id;
                        this.studentName = name;
                        this.totalFee = fee;
                        this.showModal = true;
                        this.fetchPaymentDetails(id);
                    },

                    fetchPaymentDetails(studentId) {
                        this.loadingDetails = true;
                        this.paymentDetails = [];
                        
                        fetch(`/bendahara/ppdb/refunds/payment-details/${studentId}`)
                            .then(response => {
                                if (!response.ok) throw new Error('Network response was not ok');
                                return response.json();
                            })
                            .then(data => {
                                this.paymentDetails = data;
                                this.loadingDetails = false;
                            })
                            .catch(error => {
                                console.error('Error fetching payment details:', error);
                                this.loadingDetails = false;
                            });
                    }
                }
            }
        </script>
    @endpush
</x-app-layout>
@push('menu_actions')
<!-- Migrated header actions into sidebar submenu -->
<ul class="space-y-1">
<li><a href="{{ route('bendahara.ppdb.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg text-sm">
                Kembali ke PPDB
            </a></li>
</ul>
@endpush

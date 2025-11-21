<form action="{{ route('payments.store') }}" method="POST" id="payment-form">
    @csrf
    <input type="hidden" name="student_id" value="{{ $student->id }}">

    {{-- Identitas siswa --}}
    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <strong class="text-lg">{{ $student->full_name }}</strong>
            <div class="text-sm text-gray-500">
                NIS: {{ $student->nis }} | 
                Kelas: {{ $student->enrollments->where('academic_year_id', session('selected_academic_year_id'))->first()?->studentClass?->name ?? 'N/A' }}
            </div>
        </div>
    </div>

    {{-- Daftar tagihan --}}
    <div class="overflow-x-auto mb-6">
        <table class="min-w-full bg-white border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 text-left w-12"><input type="checkbox" id="check-all"></th>
                    <th class="py-2 px-4 text-left">Keterangan Tagihan</th>
                    <th class="py-2 px-4 text-right">Sisa Tagihan</th>
                    <th class="py-2 px-4 text-right">Jumlah Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($unpaidBills as $index => $bill)
                    <tr class="border-b bill-row">
                        <td class="py-2 px-4">
                            <input type="checkbox" name="bills[{{ $index }}][id]" value="{{ $bill->id }}" class="bill-checkbox">
                        </td>
                        <td class="py-2 px-4">
                            {{ $bill->feeType->name }}
                            @if($bill->feeType->type == 'bulanan')
                                <span class="text-sm text-gray-500">({{ date('F Y', mktime(0,0,0, $bill->period_month, 1, $bill->period_year)) }})</span>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-right">
                            <span class="remaining-amount" data-amount="{{ $bill->remainingAmount() }}">
                                Rp {{ number_format($bill->remainingAmount(), 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="py-2 px-4 text-right">
                            <input type="text" 
                                   name="bills[{{ $index }}][amount_paid]" 
                                   class="amount-paid-input form-input w-full text-right rounded-md border-gray-300" 
                                   placeholder="0" disabled>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Siswa ini tidak memiliki tagihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Ringkasan pembayaran --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 space-y-4">
            <div>
                <label for="payment_date" class="block text-sm font-medium text-gray-700">Tanggal Pembayaran</label>
                <input type="date" name="payment_date" id="payment_date" 
                       value="{{ old('payment_date', date('Y-m-d')) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            </div>
            <div>
                <label for="payment_method" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="tunai" selected>Tunai</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">Catatan (Opsional)</label>
                <textarea name="notes" id="notes" rows="3" 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="md:col-span-2 bg-gray-50 p-6 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Ringkasan Pembayaran</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-xl font-bold">
                    <span>Total yang Harus Dibayar</span>
                    <span id="total-payment">Rp 0</span>
                </div>
                <div id="cash-payment-section">
                    <div class="flex justify-between items-center mt-4">
                        <label for="cash-received" class="text-lg">Jumlah Uang Tunai</label>
                        <input type="text" name="cash_received" id="cash-received" 
                               class="form-input w-1/2 text-right text-lg rounded-md border-gray-300" 
                               placeholder="0">
                    </div>
                    <hr class="my-3">
                    <div class="flex justify-between items-center text-xl font-bold text-green-600">
                        <span>Kembalian</span>
                        <span id="change">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol --}}
    <div class="mt-8 flex justify-end">
        <a href="{{ route('payments.search') }}" 
           class="bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-lg mr-2">Batal</a>
        <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-lg">
            Proses Pembayaran
        </button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('payment-form');
    const totalPaymentEl = document.getElementById('total-payment');
    const cashReceivedEl = document.getElementById('cash-received');
    const changeEl = document.getElementById('change');
    const checkAll = document.getElementById('check-all');
    const paymentMethodEl = document.getElementById('payment_method');
    const cashPaymentSection = document.getElementById('cash-payment-section');

    const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    const parseRupiah = (string) => parseInt(String(string).replace(/[^0-9]/g, '')) || 0;
    const formatNumber = (number) => new Intl.NumberFormat('id-ID').format(number);

    const calculateTotal = () => {
        let total = 0;
        form.querySelectorAll('.bill-row').forEach(row => {
            if (row.querySelector('.bill-checkbox').checked) {
                total += parseRupiah(row.querySelector('.amount-paid-input').value);
            }
        });
        totalPaymentEl.textContent = formatRupiah(total);
        calculateChange();
    };

    const calculateChange = () => {
        const total = parseRupiah(totalPaymentEl.textContent);
        const cash = parseRupiah(cashReceivedEl.value);
        const change = cash - total;
        changeEl.textContent = formatRupiah(change >= 0 ? change : 0);
    };

    // checkbox per baris
    form.querySelectorAll('.bill-row').forEach(row => {
        const checkbox = row.querySelector('.bill-checkbox');
        const amountInput = row.querySelector('.amount-paid-input');
        const remainingAmount = parseRupiah(row.querySelector('.remaining-amount').textContent);

        checkbox.addEventListener('change', () => {
            if (checkbox.checked) {
                amountInput.disabled = false;
                amountInput.value = formatNumber(remainingAmount);
            } else {
                amountInput.disabled = true;
                amountInput.value = '';
            }
            calculateTotal();
        });

        amountInput.addEventListener('input', () => {
            let value = parseRupiah(amountInput.value);
            if (value > remainingAmount) value = remainingAmount;
            amountInput.value = formatNumber(value);
            calculateTotal();
        });
    });

    cashReceivedEl.addEventListener('input', (e) => {
        e.target.value = formatNumber(parseRupiah(e.target.value));
        calculateChange();
    });

    checkAll.addEventListener('change', () => {
        form.querySelectorAll('.bill-checkbox').forEach(cb => {
            if(cb.checked !== checkAll.checked) cb.click();
        });
    });

    paymentMethodEl.addEventListener('change', () => {
        cashPaymentSection.style.display = (paymentMethodEl.value === 'tunai') ? 'block' : 'none';
        cashReceivedEl.value = '';
        calculateTotal();
    });

    // ✅ Validasi sebelum submit: uang kurang tidak bisa submit
    form.addEventListener('submit', function(e) {
        const total = parseRupiah(totalPaymentEl.textContent);
        const cash = parseRupiah(cashReceivedEl.value);
        if (paymentMethodEl.value === 'tunai' && cash < total) {
            e.preventDefault();
            alert("Jumlah uang tunai kurang dari total yang harus dibayar!");
        }
    });

    calculateTotal();
});
</script>
@endpush

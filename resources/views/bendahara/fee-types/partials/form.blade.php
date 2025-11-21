<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Nama Biaya --}}
    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Biaya</label>
        <input type="text" name="name" id="name" 
               value="{{ old('name', $feeType->name ?? '') }}" 
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                      {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
               {{ isset($hasPayments) && $hasPayments ? 'readonly' : '' }} required>
        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Nominal --}}
    <div class="mb-4">
        <label for="amount" class="block text-sm font-medium text-gray-700">Nominal</label>
        <input type="number" name="amount" id="amount" 
               value="{{ old('amount', $feeType->amount ?? '') }}" 
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                      {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
               {{ isset($hasPayments) && $hasPayments ? 'readonly' : '' }} required>
        @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Tipe --}}
    <div class="mb-4">
        <label for="type" class="block text-sm font-medium text-gray-700">Tipe</label>
        <select name="type" id="type" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                       {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
                {{ isset($hasPayments) && $hasPayments ? 'disabled' : '' }}>
            <option value="bulanan" {{ old('type', $feeType->type ?? '') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
            <option value="lainnya" {{ old('type', $feeType->type ?? '') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>
        @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Target Tingkat Kelas --}}
    <div class="mb-4">
        <label for="target_grade_level" class="block text-sm font-medium text-gray-700">Target Tingkat Kelas</label>
        <select name="target_grade_level" id="target_grade_level" 
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                       {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
                {{ isset($hasPayments) && $hasPayments ? 'disabled' : '' }}>
            <option value="semua" {{ old('target_grade_level', $feeType->target_grade_level ?? '') == 'semua' ? 'selected' : '' }}>Semua Tingkat</option>
            <option value="10" {{ old('target_grade_level', $feeType->target_grade_level ?? '') == '10' ? 'selected' : '' }}>Kelas 10</option>
            <option value="11" {{ old('target_grade_level', $feeType->target_grade_level ?? '') == '11' ? 'selected' : '' }}>Kelas 11</option>
            <option value="12" {{ old('target_grade_level', $feeType->target_grade_level ?? '') == '12' ? 'selected' : '' }}>Kelas 12</option>
        </select>
        @error('target_grade_level') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Tanggal Jatuh Tempo (khusus bulanan) --}}
    <div class="mb-4" id="due_day_field">
        <label for="due_day" class="block text-sm font-medium text-gray-700">Tanggal Jatuh Tempo (Per Bulan)</label>
        <input type="number" name="due_day" id="due_day" 
               value="{{ old('due_day', $feeType->due_day ?? '') }}" 
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                      {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
               {{ isset($hasPayments) && $hasPayments ? 'readonly' : '' }} min="1" max="28">
        @error('due_day') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Tanggal Mulai Ditagih (khusus lainnya) --}}
    <div class="mb-4" id="start_billing_date_field">
        <label for="start_billing_date" class="block text-sm font-medium text-gray-700">Tanggal Mulai Ditagih</label>
        <input type="date" name="start_billing_date" id="start_billing_date" 
               value="{{ old('start_billing_date', $feeType->start_billing_date ?? '') }}" 
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                      {{ isset($hasPayments) && $hasPayments ? 'bg-gray-200 cursor-not-allowed' : '' }}" 
               {{ isset($hasPayments) && $hasPayments ? 'readonly' : '' }}>
        @error('start_billing_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    {{-- Deskripsi (selalu bisa diubah) --}}
    <div class="md:col-span-2 mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" id="description" rows="3" 
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $feeType->description ?? '') }}</textarea>
        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>
</div>

<div class="flex justify-end mt-6">
    <a href="{{ route('bendahara.fee-types.index') }}" 
       class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
        Batal
    </a>
    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Simpan
    </button>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type');
        const dueDayField = document.getElementById('due_day_field');
        const startBillingDateField = document.getElementById('start_billing_date_field');

        function toggleFields() {
            dueDayField.style.display = typeSelect.value === 'bulanan' ? 'block' : 'none';
            startBillingDateField.style.display = typeSelect.value === 'lainnya' ? 'block' : 'none';
        }

        toggleFields();
        typeSelect.addEventListener('change', toggleFields);
    });
</script>
@endpush

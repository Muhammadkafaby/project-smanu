@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h2 class="text-xl font-bold mb-4">Edit Jenis Biaya</h2>

    <form action="{{ route('bendahara.fee-types.update', $feeType->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Tipe Biaya --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Tipe</label>
            <select id="type" name="type" class="w-full border rounded p-2" {{ $hasPayments ? 'disabled' : '' }}>
                <option value="bulanan" {{ $feeType->type == 'bulanan' ? 'selected' : '' }}>Bulanan (SPP)</option>
                <option value="lainnya" {{ $feeType->type == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        {{-- Nama Biaya --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Nama Biaya</label>
            <input type="text" id="name" name="name"
                value="{{ old('name', $feeType->name) }}"
                class="w-full border rounded p-2"
                {{ $hasPayments ? 'readonly' : '' }}>
        </div>

        {{-- Nominal --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Nominal</label>
            <input type="number" name="amount"
                value="{{ old('amount', $feeType->amount) }}"
                class="w-full border rounded p-2"
                {{ $hasPayments ? 'readonly' : '' }}>
        </div>
        <div class="mb-4">
        <label class="inline-flex items-start gap-3">
            <input type="checkbox" name="is_optional" value="1"
                class="mt-1 rounded border-gray-300"
                {{ old('is_optional', $feeType->is_optional) ? 'checked' : '' }}
                {{ $hasPayments ? 'disabled' : '' }}>
            <span>
            <span class="font-semibold text-gray-800">Jadikan biaya ini opsional</span><br>
            <span class="text-sm text-gray-500">Biaya bersifat sukarela; tidak wajib untuk semua siswa.</span>
            </span>
        </label>
        </div>
        {{-- Target Tingkat Kelas --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Target Tingkat Kelas</label>
            <div class="flex flex-wrap gap-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" id="checkAll" name="target_grades[]" value="semua"
                        {{ in_array('semua', $selectedLevels) ? 'checked' : '' }}
                        {{ $hasPayments ? 'disabled' : '' }}>
                    <span class="ml-2">Semua Tingkat</span>
                </label>
                @foreach($gradeLevels as $level)
                    <label class="inline-flex items-center">
                        <input type="checkbox" class="grade-checkbox" name="target_grades[]" value="{{ $level }}"
                            {{ in_array($level, $selectedLevels) ? 'checked' : '' }}
                            {{ $hasPayments ? 'disabled' : '' }}>
                        <span class="ml-2">Tingkat {{ $level }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Script untuk Checkbox --}}
        <script>
            const checkAll = document.getElementById('checkAll');
            const gradeCheckboxes = document.querySelectorAll('.grade-checkbox');

            checkAll.addEventListener('change', function () {
                if (this.checked) {
                    gradeCheckboxes.forEach(cb => {
                        cb.checked = true;
                        cb.disabled = true;
                    });
                } else {
                    gradeCheckboxes.forEach(cb => cb.disabled = false);
                }
            });

            gradeCheckboxes.forEach(cb => {
                cb.addEventListener('change', function () {
                    const allChecked = [...gradeCheckboxes].every(c => c.checked);
                    if (allChecked) {
                        checkAll.checked = true;
                        gradeCheckboxes.forEach(c => c.disabled = true);
                    } else {
                        checkAll.checked = false;
                        gradeCheckboxes.forEach(c => c.disabled = false);
                    }
                });
            });
        </script>

        {{-- Tanggal Jatuh Tempo (Hanya jika tipe = Lainnya) --}}
        <div class="mb-4" id="dueDateWrapper">
            <label class="block text-gray-700 font-semibold mb-1">Tanggal Jatuh Tempo</label>
            <input type="date" name="start_billing_date"
                value="{{ old('start_billing_date', optional($feeType->start_billing_date)->format('Y-m-d')) }}"
                class="w-full border rounded p-2"
                {{ $hasPayments ? 'readonly' : '' }}>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border rounded p-2">{{ old('description', $feeType->description) }}</textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('bendahara.fee-types.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
        </div>
    </form>
</div>

{{-- Script untuk Dynamic Behavior --}}
<script>
    const typeSelect = document.getElementById('type');
    const nameInput = document.getElementById('name');
    const dueDateWrapper = document.getElementById('dueDateWrapper');

    function handleTypeChange() {
        if (typeSelect.value === 'bulanan') {
            nameInput.value = 'SPP';
            nameInput.readOnly = true;
            dueDateWrapper.style.display = 'none';
        } else {
            nameInput.readOnly = false;
            dueDateWrapper.style.display = 'block';
        }
    }

    handleTypeChange();
    typeSelect.addEventListener('change', handleTypeChange);
</script>
@endsection

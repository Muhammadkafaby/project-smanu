<form id="feeTypeForm" method="POST" action="{{ $actionUrl }}" x-data="{ type: '{{ old('type', $feeType->type ?? 'lainnya') }}' }">
    @csrf
    @if($isEdit ?? false) @method('PUT') @endif

    <div class="space-y-6">
        <div>
            <label class="block font-medium text-sm text-gray-700">Tipe</label>
            <select name="type" x-model="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                <option value="lainnya">Lainnya (Ujian, Gedung, dll)</option>
                <option value="bulanan">Bulanan (SPP)</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div x-show="type === 'lainnya'" x-transition>
                <label for="name" class="block font-medium text-sm text-gray-700">Nama Biaya</label>
                <input type="text" name="name" id="name" value="{{ old('name', $feeType->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Contoh: Uang Gedung" {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
            </div>
            <div :class="type === 'lainnya' ? '' : 'md:col-span-2'">
                <label for="amount" class="block font-medium text-sm text-gray-700">Nominal (Rp)</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount', $feeType->amount ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
            </div>
        </div>
        
        <div x-show="type === 'lainnya'" x-transition>
            <label for="start_billing_date" class="block font-medium text-sm text-gray-700">Tanggal Jatuh Tempo</label>
            <input type="date" name="start_billing_date" id="start_billing_date" value="{{ old('start_billing_date', isset($feeType->start_billing_date) ? \Carbon\Carbon::parse($feeType->start_billing_date)->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
        </div>

        <div x-show="type === 'bulanan'" x-transition>
            <label for="due_day" class="block font-medium text-sm text-gray-700">Tanggal Jatuh Tempo Setiap Bulan</label>
            <input type="number" name="due_day" id="due_day" value="{{ old('due_day', $feeType->due_day ?? 10) }}" min="1" max="28" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
        </div>
        {{-- Biaya Opsional --}}
        <div class="md:col-span-2 mb-2">
        <label class="inline-flex items-start gap-3">
            <input type="checkbox" id="is_optional" name="is_optional" value="1"
                class="mt-1 rounded border-gray-300"
                {{ old('is_optional', $feeType->is_optional ?? false) ? 'checked' : '' }}
                {{ isset($hasPayments) && $hasPayments ? 'disabled' : '' }}>
            <span>
            <span class="font-semibold text-gray-800">Biaya Opsional</span>
            <span class="block text-sm text-gray-500">Menandai biaya sebagai sukarela / non-wajib.</span>
            </span>
        </label>
        </div>
        <div class="border-t pt-6">
            <h4 class="text-base font-semibold text-gray-800 mb-2">Target Penerima Tagihan</h4>
            <div>
                <label class="block font-medium text-sm text-gray-700">Target Tingkat Kelas</label>
                <div class="mt-2 flex flex-wrap gap-x-6 gap-y-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" id="checkAll" name="target_grades[]" value="semua" class="rounded border-gray-300" @if(in_array('semua', $selectedLevels ?? [])) checked @endif {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                        <span class="ml-2">Semua Tingkat</span>
                    </label>
                    @foreach($gradeLevels as $level)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="target_grades[]" value="{{ $level }}" class="grade-checkbox rounded border-gray-300" @if(in_array($level, $selectedLevels ?? [])) checked @endif {{ ($isEdit ?? false) && ($hasPayments ?? false) ? 'disabled' : '' }}>
                            <span class="ml-2">Tingkat {{ $level }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div id="form-error" class="text-sm text-red-600 hidden mt-4"></div>
</form>
@php
    $template = $template ?? null;
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nama Biaya</label>
        <input type="text" name="name" id="name" value="{{ old('name', $template?->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
    </div>
    <div>
        <label for="amount" class="block text-sm font-medium text-gray-700">Jumlah (Rp)</label>
        <input type="number" name="amount" id="amount" value="{{ old('amount', $template?->amount) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
    </div>
    <div>
        <label for="type" class="block text-sm font-medium text-gray-700">Tipe Pembayaran</label>
        <select name="type" id="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="bulanan" @selected(old('type', $template?->type) == 'bulanan')>Bulanan</option>
            <option value="lainnya" @selected(old('type', $template?->type) == 'lainnya')>Sekali Bayar / Lainnya</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Target Kelas</label>
        <div class="mt-2 space-x-4">
            <label><input type="radio" name="target_grade_level" value="semua" @checked(old('target_grade_level', $template?->target_grade_level ?? 'semua') == 'semua')> Semua</label>
            <label><input type="radio" name="target_grade_level" value="10" @checked(old('target_grade_level', $template?->target_grade_level) == '10')> Kelas 10</label>
            <label><input type="radio" name="target_grade_level" value="11" @checked(old('target_grade_level', $template?->target_grade_level) == '11')> Kelas 11</label>
            <label><input type="radio" name="target_grade_level" value="12" @checked(old('target_grade_level', $template?->target_grade_level) == '12')> Kelas 12</label>
        </div>
    </div>
    <div class="md:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi (Opsional)</label>
        <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $template?->description) }}</textarea>
    </div>
</div>
<div class="flex justify-end mt-6">
    <a href="{{ route('yayasan.fee-templates.index') }}" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded mr-2">Batal</a>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
</div>
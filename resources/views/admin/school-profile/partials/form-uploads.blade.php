<div>
    <label for="logo" class="block text-sm font-medium text-gray-700">Logo Sekolah</label>
    @if(isset($school) && $school->logo)
        <div class="my-2"><img src="{{ asset('storage/' . $school->logo) }}" alt="Logo" class="h-16 border p-1 rounded"></div>
    @endif
    <input type="file" name="logo" id="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept="image/*">
    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah.</p>
    @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="letterhead_path" class="block text-sm font-medium text-gray-700">Kop Surat (PNG, JPG, JPEG)</label>
    @if(isset($school) && $school->letterhead_path)
        <div class="my-2"><img src="{{ asset('storage/' . $school->letterhead_path) }}" alt="Kop Surat" class="h-16 border p-1 rounded"></div>
    @endif
        <input type="file" name="letterhead_path" id="letterhead_path" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept=".png,.jpg,.jpeg">
    <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah.</p>
    @error('letterhead_path') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
{{-- ✨ Tambahan: Editor HTML Kop Surat --}}
@include('admin.school-profile.partials.form-letterhead-editor', ['school' => $school])
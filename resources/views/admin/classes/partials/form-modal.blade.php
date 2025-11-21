@php
    $isEdit = isset($class);
    $actionUrl = $isEdit ? route('admin.classes.update', $class) : route('admin.classes.store');
@endphp

<form id="classForm" method="POST" action="{{ $actionUrl }}" class="space-y-6">
    @csrf
    @if($isEdit) @method('PUT') @endif

    {{-- Logika dinamis dari controller lama Anda diterapkan di sini --}}
    <div class="space-y-6">
        @if($requiresMajor || $isMajorOptional)
            <div>
                <label for="major_id" class="block text-sm font-medium text-gray-700">Jurusan @if($requiresMajor)<span class="text-red-600">*</span>@else<span class="text-xs">(Opsional)</span>@endif</label>
                <select name="major_id" id="major_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" @if($requiresMajor) required @endif>
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($majors as $major)
                        <option value="{{ $major->id }}" data-is-4years="{{ $major->is_4years ? 'true' : 'false' }}" @selected(old('major_id', $class->major_id ?? '') == $major->id)>{{ $major->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="grade_level" class="block text-sm font-medium text-gray-700">Tingkat</label>
                <select name="grade_level" id="grade_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">-- Pilih Tingkat --</option>
                    @foreach($gradeOptions as $grade)
                        <option value="{{ $grade }}" @selected(old('grade_level', $class->grade_level ?? '') == $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                <input type="text" name="name" id="name" value="{{ old('name', $class->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required placeholder="Contoh: X TKR 1">
            </div>
        </div>
    </div>
    <div id="form-error" class="text-sm text-red-600 hidden mt-4"></div>
</form>

{{-- Script untuk tingkat dinamis --}}
@if($requiresMajor)
<script>
    (function(){
        const majorSelect = document.getElementById('major_id');
        const gradeSelect = document.getElementById('grade_level');
        if(!majorSelect) return;

        const updateGradeOptions = () => {
            const selectedOption = majorSelect.options[majorSelect.selectedIndex];
            if (!selectedOption || !selectedOption.value) return;
            const is4Years = selectedOption.getAttribute('data-is-4years') === 'true';
            const currentGrade = gradeSelect.value;
            gradeSelect.innerHTML = '<option value="">-- Pilih Tingkat --</option>';
            let grades = [10, 11, 12];
            if (is4Years) grades.push(13);
            grades.forEach(grade => {
                const option = document.createElement('option');
                option.value = grade; option.textContent = grade;
                gradeSelect.appendChild(option);
            });
            if (grades.includes(parseInt(currentGrade))) gradeSelect.value = currentGrade;
        };
        majorSelect.addEventListener('change', updateGradeOptions);
        updateGradeOptions();
    })();
</script>
@endif
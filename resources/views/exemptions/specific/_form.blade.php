<form action="{{ $action }}" method="POST"
      x-data="{ 
          feeTypeId: '{{ old('fee_type_id', $exemption->fee_type_id) }}',
          feeTypes: {{ json_encode($feeTypes->keyBy('id')) }},
          isMonthly: false,
          
          init() {
              this.$watch('feeTypeId', id => {
                  this.isMonthly = this.feeTypes[id] && this.feeTypes[id].type === 'bulanan';
              });
              this.isMonthly = this.feeTypes[this.feeTypeId] && this.feeTypes[this.feeTypeId].type === 'bulanan';
          }
      }"
>
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div class="space-y-6">
        {{-- Pencarian Siswa (bisa di-upgrade dengan TomSelect jika perlu) --}}
        <div>
            <label for="student_id" class="block text-sm font-medium text-gray-700">Siswa</label>
            <input type="text" name="student_search" placeholder="Ketik NIS atau Nama Siswa..."
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <input type="hidden" name="student_id" value="{{ old('student_id', $exemption->student_id) }}">
             @if(isset($student))
                <div class="mt-2 text-sm text-green-700">Siswa terpilih: <strong>{{ $student->full_name }} ({{$student->nis}})</strong></div>
            @endif
            @error('student_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        {{-- Jenis Biaya --}}
        <div>
            <label for="fee_type_id" class="block text-sm font-medium text-gray-700">Jenis Biaya yang Dibebaskan</label>
            <select name="fee_type_id" x-model="feeTypeId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                <option value="">-- Pilih Jenis Biaya --</option>
                @foreach($feeTypes as $ft)
                    <option value="{{ $ft->id }}" @selected(old('fee_type_id', $exemption->fee_type_id) == $ft->id)>
                        {{ $ft->name }} ({{ $ft->type === 'bulanan' ? 'SPP' : 'Lainnya' }})
                    </option>
                @endforeach
            </select>
            @error('fee_type_id') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        {{-- Periode (Hanya untuk SPP) --}}
        <div x-show="isMonthly" x-transition class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="start_period" class="block text-sm font-medium text-gray-700">Periode Mulai (Untuk SPP)</label>
                <input type="date" name="start_period" value="{{ old('start_period', $exemption->start_period?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                @error('start_period') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="end_period" class="block text-sm font-medium text-gray-700">Periode Akhir (Untuk SPP)</label>
                <input type="date" name="end_period" value="{{ old('end_period', $exemption->end_period?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                @error('end_period') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Penanggung Jawab --}}
        <div>
            <label for="responsible_person" class="block text-sm font-medium text-gray-700">Penanggung Jawab Pembebasan</label>
            <input type="text" name="responsible_person" value="{{ old('responsible_person', $exemption->responsible_person) }}" placeholder="Cth: Kepala Sekolah, Yayasan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            @error('responsible_person') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        {{-- Catatan --}}
        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700">Catatan/Alasan</label>
            <textarea name="notes" rows="3" placeholder="Cth: Juara 1 Lomba Cerdas Cermat Nasional" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes', $exemption->notes) }}</textarea>
            @error('notes') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('exemptions.index', ['tab' => 'specific']) }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Simpan
            </button>
        </div>
    </div>
</form>
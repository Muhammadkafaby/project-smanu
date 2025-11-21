{{-- resources/views/ppdb/portal/test/test.blade.php --}}
<x-app-layout>
  <div
    x-data="{
      // --- STATE ---
      persistKey: 'ppdb_test_{{ $attempt->id }}',
      time: {{ (int) $timeRemaining }},
      current: 0,
      total: {{ $questions->count() }},
      answers: @json($attempt->answers ?? (object) []),
      flagged: {},
      submitted: false,
      // --- LIFECYCLE ---
      init() {
        // Pulihkan state lokal jika sempat reload
        try {
          const saved = JSON.parse(localStorage.getItem(this.persistKey) || '{}');
          if (saved.answers) this.answers = Object.assign({}, this.answers, saved.answers);
          if (saved.flagged) this.flagged = saved.flagged;
          if (typeof saved.time === 'number' && saved.time > 0 && saved.time < this.time) {
            // pakai waktu dari server sebagai sumber kebenaran; hanya pakai saved jika lebih kecil
            this.time = saved.time;
          }
        } catch(_) {}

        // Timer detik
        this._tick = setInterval(() => {
          if (this.time > 0) {
            this.time--;
            this.store();
          } else {
            clearInterval(this._tick);
            this.submitIfNot();
          }
        }, 1000);

        // Navigasi keyboard
        window.addEventListener('keydown', (e) => {
          if (e.key === 'ArrowRight') { this.next(); }
          if (e.key === 'ArrowLeft')  { this.prev(); }
        });

        // Peringatan jika mau keluar sebelum submit
        window.addEventListener('beforeunload', (e) => {
          if (!this.submitted) { e.preventDefault(); e.returnValue = ''; }
        });
      },
      // --- HELPERS ---
      store() {
        localStorage.setItem(this.persistKey, JSON.stringify({
          answers: this.answers, flagged: this.flagged, time: this.time
        }));
      },
      setAnswer(qid, val) { this.answers[qid] = val; this.store(); },
      isAnswered(qid)     { return !!this.answers[qid]; },
      isFlagged(qid)      { return !!this.flagged[qid]; },
      toggleFlag(qid)     { this.flagged[qid] = !this.flagged[qid]; this.store(); },
      goto(i)             { this.current = i; document.getElementById('q_'+i)?.scrollIntoView({behavior:'smooth', block:'start'}); },
      next()              { if (this.current < this.total-1) { this.goto(this.current+1); } },
      prev()              { if (this.current > 0) { this.goto(this.current-1); } },
      submitIfNot() {
        if (this.submitted) return;
        this.submitted = true;
        this.store();
        this.$refs.testForm.submit();
      },
      formattedTime() {
        const m = Math.floor(this.time/60), s = this.time%60;
        return String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
      },
      answeredCount() { return Object.keys(this.answers).length; }
    }"
    class="relative"
  >
    {{-- Top bar: timer + progress --}}
    <div class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b">
      <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <div class="text-sm text-gray-500">Sisa Waktu</div>
          <div class="font-mono text-lg px-2 py-1 rounded bg-red-600 text-white" x-text="formattedTime()"></div>
        </div>

        <div class="flex-1 max-w-xl mx-6">
          <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
            <span><span x-text="answeredCount()"></span> terjawab</span>
            <span>Soal <span x-text="current+1"></span>/<span x-text="total"></span></span>
          </div>
          <div class="w-full bg-gray-200 rounded h-2 overflow-hidden">
            <div class="h-2 bg-indigo-600"
                 :style="`width:${(answeredCount()/total)*100}%`"></div>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button type="button" @click="prev()"
                  class="px-3 py-2 rounded border bg-white hover:bg-gray-50 text-sm">Sebelumnya</button>
          <button type="button" @click="next()"
                  class="px-3 py-2 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700">Selanjutnya</button>
          <button type="button" @click="if(confirm('Kirim jawaban sekarang?')) submitIfNot()"
                  class="px-3 py-2 rounded bg-green-600 text-white text-sm hover:bg-green-700"
                  :disabled="submitted"
          >
            <span x-show="!submitted">Kirim</span>
            <span x-show="submitted">Mengirim…</span>
          </button>
        </div>
      </div>

      {{-- Navigator nomor soal --}}
      <div class="border-t bg-white">
        <div class="max-w-7xl mx-auto px-4 py-3 grid grid-cols-12 sm:grid-cols-16 md:grid-cols-20 lg:grid-cols-24 gap-2">
          @foreach($questions as $i => $q)
            <button type="button"
                    @click="goto({{ $i }})"
                    class="h-8 w-8 rounded text-xs font-medium border flex items-center justify-center"
                    :class="{
                      'bg-indigo-600 text-white border-indigo-600': current === {{ $i }},
                      'bg-green-600 text-white border-green-600': isAnswered('{{ $q->id }}') && current !== {{ $i }},
                      'ring-2 ring-amber-400': isFlagged('{{ $q->id }}'),
                      'bg-white text-gray-700 hover:bg-gray-50': !isAnswered('{{ $q->id }}') && current !== {{ $i }}
                    }"
                    title="Soal {{ $i+1 }}"
            >
              {{ $i+1 }}
            </button>
          @endforeach
        </div>
      </div>
    </div>

    {{-- FORM SOAL --}}
    <form x-ref="testForm" method="POST" action="{{ route('ppdb.portal.test.submit') }}" class="max-w-5xl mx-auto px-4 py-6">
      @csrf

      @foreach($questions as $idx => $question)
        @php
          $qid = (string) $question->id;
        @endphp

        <section :id="'q_{{ $idx }}'"
                 x-show="current === {{ $idx }}"
                 class="bg-white rounded-lg shadow-sm border p-6 mb-6"
        >
          <div class="flex items-start gap-3 mb-4">
            <div class="shrink-0 h-7 w-7 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">{{ $idx+1 }}</div>
            <div class="text-gray-800 leading-relaxed">{!! nl2br(e($question->question_text)) !!}</div>
          </div>

          <div class="space-y-3">
            @foreach(['a','b','c','d'] as $opt)
              @php
                $optId = "q{$qid}_{$opt}";
                $label = $question->{'option_'.$opt};
              @endphp
              <label for="{{ $optId }}"
                     class="flex items-start gap-3 p-3 rounded border hover:bg-gray-50 cursor-pointer">
                <input
                  id="{{ $optId }}"
                  type="radio"
                  name="answers[{{ $qid }}]"
                  value="{{ $opt }}"
                  class="mt-1"
                  x-model="answers['{{ $qid }}']"
                  @change="setAnswer('{{ $qid }}', '{{ $opt }}')"
                >
                <div class="leading-relaxed">{{ $label }}</div>
              </label>
            @endforeach
          </div>

          <div class="mt-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <button type="button" @click="toggleFlag('{{ $qid }}')"
                      class="px-3 py-1.5 rounded border text-sm"
                      :class="isFlagged('{{ $qid }}') ? 'border-amber-500 text-amber-600 bg-amber-50' : 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50'">
                <span x-show="!isFlagged('{{ $qid }}')">Tandai Soal</span>
                <span x-show="isFlagged('{{ $qid }}')">Hapus Tanda</span>
              </button>
            </div>

            <div class="flex items-center gap-2">
              <button type="button" @click="prev()"
                      class="px-3 py-2 rounded border bg-white hover:bg-gray-50 text-sm">Sebelumnya</button>
              <button type="button" @click="next()"
                      class="px-3 py-2 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700">Selanjutnya</button>
            </div>
          </div>
        </section>
      @endforeach

      {{-- Footer aksi (fallback) --}}
      <div class="flex items-center justify-between max-w-5xl mx-auto mb-10">
        <div class="text-sm text-gray-500">
          Dijawab: <span x-text="answeredCount()"></span>/<span x-text="total"></span>
          <template x-if="answeredCount() < total">
            <span class="ml-2 text-amber-600">Masih ada soal yang belum dijawab.</span>
          </template>
        </div>
        <button type="button"
                @click="if(confirm('Kirim jawaban sekarang?')) submitIfNot()"
                class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700"
                :disabled="submitted">
          <span x-show="!submitted">Kirim Jawaban</span>
          <span x-show="submitted">Mengirim…</span>
        </button>
      </div>
    </form>
  </div>
</x-app-layout>

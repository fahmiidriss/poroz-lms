@extends('layouts.app')
@section('title', 'Ujian — ' . $course->title)
@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl p-7 mb-6 shadow-sm border border-gray-200">
            <div class="flex items-start justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                    <div class="flex gap-5 mt-2 text-sm text-gray-500">
                        <span>📋 {{ $questions->count() }} soal</span>
                        <span>⏱ {{ $exam->duration_minutes }} menit</span>
                        <span>🎯 Min. lulus: {{ $exam->passing_score }}%</span>{{-- resources/views/exam/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Ujian — ' . $course->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-2xl mx-auto">

    {{-- Header Ujian --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <div class="text-xs text-green-600 font-bold uppercase tracking-wider mb-1">
                    Ujian Akhir
                </div>
                <h1 class="text-xl font-extrabold text-gray-900 mb-3">{{ $exam->title }}</h1>
                <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                    <span>📋 {{ $questions->count() }} soal</span>
                    <span>⏱ {{ $exam->duration_minutes }} menit</span>
                    <span>🎯 Min. lulus: {{ $exam->passing_score }}%</span>
                </div>
            </div>
            <div class="text-center">
                <div id="timerDisplay"
                     class="text-2xl font-extrabold text-green-600 bg-green-50 border border-green-200
                            px-5 py-2 rounded-xl font-mono">
                    {{ str_pad($exam->duration_minutes, 2, '0', STR_PAD_LEFT) }}:00
                </div>
                <div class="text-xs text-gray-400 mt-1">Sisa Waktu</div>
            </div>
        </div>
    </div>

    {{-- Form Ujian --}}
    <form method="POST" action="{{ route('exam.submit', $course) }}" id="examForm">
        @csrf

        @foreach($questions as $i => $question)
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-4" id="q{{ $i }}">

            {{-- Nomor Soal --}}
            <div class="text-xs font-bold text-green-600 uppercase tracking-wider mb-2">
                Soal {{ $i + 1 }} dari {{ $questions->count() }}
            </div>

            {{-- Pertanyaan --}}
            <p class="text-base font-semibold text-gray-900 mb-5 leading-relaxed">
                {{ $question->question_text }}
            </p>

            {{-- Pilihan Jawaban --}}
            <div class="space-y-3">
                @foreach($question->options as $oi => $option)
                <label class="flex items-center gap-3 p-4 rounded-xl border-2 border-gray-200
                              cursor-pointer hover:border-green-400 hover:bg-green-50 transition
                              has-[:checked]:border-green-500 has-[:checked]:bg-green-50"
                       onclick="updateAnswerCount()">
                    <input type="radio"
                           name="answers[{{ $question->id }}]"
                           value="{{ $oi }}"
                           class="w-4 h-4 accent-green-600 flex-shrink-0">
                    <span class="text-sm text-gray-700">
                        <strong class="text-green-600">{{ chr(65 + $oi) }}.</strong>
                        {{ $option }}
                    </span>
                </label>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Footer Aksi --}}
        <div class="flex items-center justify-between bg-white rounded-2xl border border-gray-200
                    p-4 sticky bottom-4 shadow-lg">
            <div>
                <span class="text-sm text-gray-500">
                    Terjawab: <strong id="answeredCount" class="text-green-600">0</strong>
                    / {{ $questions->count() }}
                </span>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('learn.index', $course) }}"
                   class="border border-gray-200 text-gray-600 text-sm font-medium px-4 py-2.5
                          rounded-xl hover:border-green-300 transition">
                    ← Kembali
                </a>
                <button type="submit" id="submitBtn"
                        class="bg-green-600 text-white font-bold px-6 py-2.5 rounded-xl
                               hover:bg-green-700 transition">
                    Kumpulkan Ujian →
                </button>
            </div>
        </div>
    </form>

</div>
</div>

@push('scripts')
<script>
// Timer
let seconds = {{ $exam->duration_minutes * 60 }};
const timerEl = document.getElementById('timerDisplay');

const countdown = setInterval(() => {
    seconds--;
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    timerEl.textContent = `${m}:${s}`;

    if (seconds <= 60) {
        timerEl.classList.remove('text-green-600','bg-green-50','border-green-200');
        timerEl.classList.add('text-red-600','bg-red-50','border-red-300');
    }
    if (seconds <= 0) {
        clearInterval(countdown);
        document.getElementById('examForm').submit();
    }
}, 1000);

// Hitung jawaban
function updateAnswerCount() {
    setTimeout(() => {
        const answered = document.querySelectorAll('input[type="radio"]:checked').length;
        document.getElementById('answeredCount').textContent = answered;
    }, 50);
}

// Konfirmasi submit
document.getElementById('examForm').addEventListener('submit', function(e) {
    const answered = document.querySelectorAll('input[type="radio"]:checked').length;
    const total    = {{ $questions->count() }};
    if (answered < total) {
        if (!confirm(`Masih ada ${total - answered} soal belum dijawab. Kumpulkan sekarang?`)) {
            e.preventDefault();
            return;
        }
    }
    clearInterval(countdown);
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = 'Mengirim...';
});
</script>
@endpush
@endsection
                    </div>
                </div>
                <div id="timer" class="text-xl font-bold text-green-600 bg-green-50 border border-green-200 px-4 py-2 rounded-xl font-mono">
                    {{ str_pad($exam->duration_minutes, 2, '0', STR_PAD_LEFT) }}:00
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('exam.submit', $course) }}" id="examForm">
            @csrf
            @foreach($questions as $i => $question)
            <div class="bg-white rounded-2xl p-7 mb-5 shadow-sm border border-gray-200">
                <div class="text-xs font-bold text-green-600 uppercase tracking-wide mb-3">
                    Soal {{ $i + 1 }} dari {{ $questions->count() }}
                </div>
                <p class="text-base font-semibold text-gray-900 mb-5">{{ $question->question_text }}</p>
                <div class="space-y-3">
                    @foreach($question->options as $oi => $option)
                    <label class="flex items-center gap-3 p-4 rounded-xl border-2 border-gray-200 cursor-pointer hover:border-green-400 hover:bg-green-50 has-[:checked]:border-green-500 has-[:checked]:bg-green-50 transition">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $oi }}" class="accent-green-600">
                        <span class="text-sm text-gray-700">{{ chr(65 + $oi) }}. {{ $option }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('learn.index', $course) }}" class="text-sm text-gray-500 hover:text-gray-700">
                    ← Kembali ke Materi
                </a>
                <button type="submit" class="bg-green-600 text-white font-bold px-8 py-3 rounded-xl hover:bg-green-700">
                    Kumpulkan Ujian →
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Timer ujian
let seconds = {{ $exam->duration_minutes * 60 }};
const timerEl = document.getElementById('timer');
const interval = setInterval(() => {
    seconds--;
    const m = String(Math.floor(seconds / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    timerEl.textContent = `${m}:${s}`;
    if (seconds <= 60) timerEl.classList.add('text-red-600', 'border-red-300', 'bg-red-50');
    if (seconds <= 0) {
        clearInterval(interval);
        document.getElementById('examForm').submit();
    }
}, 1000);
</script>
@endpush
@endsection
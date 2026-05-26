{{-- resources/views/learn/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Belajar — ' . $course->title)
@section('hide-footer') @endsection

@section('content')
<div style="padding-top:0">
<div class="flex" style="min-height:calc(100vh - 64px);margin-top:64px">

    {{-- ═══ VIDEO AREA ═══ --}}
    <div class="flex-1 flex flex-col bg-gray-900 min-w-0">

        {{-- Video Player --}}
        <div class="relative bg-black flex items-center justify-center"
             style="aspect-ratio:16/9;max-height:65vh">

            @if(isset($lesson) && $lesson->video_path)
                <video id="mainVideo"
                       class="w-full h-full"
                       controlsList="nodownload"
                       oncontextmenu="return false"
                       controls
                       preload="metadata">
                    <source src="{{ route('video.stream', $lesson) }}" type="video/mp4">
                    Browser kamu tidak mendukung video HTML5.
                </video>
            @else
                <div class="flex flex-col items-center text-white text-center px-8">
                    <div class="text-7xl mb-6">🎬</div>
                    <div class="text-xl font-bold mb-2">
                        {{ isset($lesson) ? $lesson->title : 'Pilih Sesi untuk Mulai' }}
                    </div>
                    <div class="text-sm opacity-60">
                        {{ isset($lesson) && !$lesson->video_path
                            ? 'Video belum tersedia untuk sesi ini'
                            : 'Pilih sesi dari daftar di kanan' }}
                    </div>
                </div>
            @endif

            {{-- Watermark --}}
            <div class="absolute top-4 right-4 opacity-20 text-white text-xs font-bold pointer-events-none select-none">
                Poroz Institut · {{ auth()->user()->email }}
            </div>
        </div>

        {{-- Info Lesson --}}
        <div class="bg-gray-900 p-5 border-t border-gray-700 flex-1 overflow-y-auto">
            <div class="max-w-4xl mx-auto">

                <h2 class="text-xl font-bold text-white mb-2">
                    {{ isset($lesson) ? $lesson->title : 'Selamat Datang di ' . $course->title }}
                </h2>

                @if(isset($lesson) && $lesson->description)
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    {{ $lesson->description }}
                </p>
                @endif

                {{-- Progress Kursus --}}
                @php
                    $done  = $progress->where('is_completed', true)->count();
                    $total = $lessons->count();
                    $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
                @endphp

                <div class="bg-gray-800 rounded-xl p-4 mb-4">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-300 font-medium">Progress Kursus</span>
                        <span class="text-green-400 font-bold">{{ $pct }}%</span>
                    </div>
                    <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full transition-all"
                             style="width:{{ $pct }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        {{ $done }} dari {{ $total }} sesi selesai
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap gap-3">
                    @if(isset($lesson))
                        @php $isDone = $progress->get($lesson->id)?->is_completed ?? false; @endphp

                        @if(!$isDone)
                        <button onclick="markComplete({{ $lesson->id }})"
                                class="bg-green-600 text-white text-sm font-semibold px-4 py-2
                                       rounded-xl hover:bg-green-700 transition"
                                id="markDoneBtn">
                            ✓ Tandai Selesai
                        </button>
                        @else
                        <span class="bg-green-900 text-green-400 text-sm font-semibold px-4 py-2 rounded-xl">
                            ✓ Sudah Selesai
                        </span>
                        @endif

                      @if(isset($lesson) && $lesson->pdf_path)
<div class="flex gap-2 flex-wrap">
    {{-- Buka di browser --}}
    <a href="{{ route('lesson.pdf', $lesson) }}?view=1"
       target="_blank"
       class="border border-gray-600 text-gray-300 text-sm font-semibold
              px-4 py-2 rounded-xl hover:border-green-400 hover:text-green-400
              transition flex items-center gap-2">
        👁 Buka PDF
    </a>
    {{-- Download --}}
</div>
@endif
                    @endif

                    {{-- Tombol Ujian --}}
                    @if($pct >= 80)
                    <a href="{{ route('exam.show', $course) }}"
                       class="bg-amber-500 text-white text-sm font-semibold px-4 py-2
                              rounded-xl hover:bg-amber-600 transition">
                        📋 Ikuti Ujian Akhir
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- ═══ SIDEBAR DAFTAR LESSON ═══ --}}
    <aside class="w-80 bg-white border-l border-gray-200 overflow-y-auto flex-shrink-0
                  hidden lg:flex flex-col">

        {{-- Header Sidebar --}}
        <div class="p-4 border-b border-gray-200 sticky top-0 bg-white z-10">
            <div class="font-bold text-gray-900 text-sm line-clamp-1">{{ $course->title }}</div>
            <div class="text-xs text-gray-500 mt-0.5">
                {{ $progress->where('is_completed', true)->count() }} /
                {{ $lessons->count() }} sesi selesai
            </div>
            <div class="h-1.5 bg-gray-100 rounded-full mt-2 overflow-hidden">
                <div class="h-full bg-green-500 rounded-full"
                     style="width:{{ $lessons->count() > 0 ? round(($progress->where('is_completed',true)->count()/$lessons->count())*100) : 0 }}%">
                </div>
            </div>
        </div>

        {{-- List Lesson --}}
        <div class="flex-1 overflow-y-auto">
            @foreach($lessons as $i => $ls)
            @php
                $isLessonDone    = $progress->get($ls->id)?->is_completed ?? false;
                $isCurrentLesson = isset($lesson) && $lesson->id === $ls->id;
            @endphp
            <a href="{{ route('learn.lesson', [$course, $ls]) }}"
               class="flex items-center gap-3 px-4 py-3.5 border-b border-gray-100
                      transition hover:bg-gray-50
                      {{ $isCurrentLesson ? 'bg-green-50 border-l-4 border-l-green-600' : '' }}">

                {{-- Nomor / Centang --}}
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-xs font-bold flex-shrink-0
                            {{ $isLessonDone
                               ? 'bg-green-500 text-white'
                               : ($isCurrentLesson ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600') }}">
                    {{ $isLessonDone ? '✓' : ($i + 1) }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-gray-900 line-clamp-2 leading-snug
                                {{ $isCurrentLesson ? 'text-green-700' : '' }}">
                        {{ $ls->title }}
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-2">
                        <span>⏱ {{ $ls->duration_minutes }} mnt</span>
                        @if($ls->pdf_path) <span>· 📄</span> @endif
                        @if($ls->is_preview) <span class="text-amber-500">· Gratis</span> @endif
                    </div>
                </div>

                @if($ls->video_path)
                    <span class="text-green-400 text-sm flex-shrink-0">▶</span>
                @else
                    <span class="text-gray-300 text-sm flex-shrink-0">—</span>
                @endif
            </a>
            @endforeach
        </div>

        {{-- Footer Sidebar --}}
        <div class="p-4 border-t border-gray-200">
            <a href="{{ route('courses.show', $course) }}"
               class="block text-center text-xs text-gray-500 hover:text-green-600 transition">
                ← Kembali ke Detail Kursus
            </a>
        </div>
    </aside>

</div>
</div>

@push('scripts')
<script>
// Tandai lesson selesai
function markComplete(lessonId) {
    const btn = document.getElementById('markDoneBtn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
    }

    fetch('/progress/' + lessonId, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ watch_seconds: 0 })
    })
    .then(r => r.json())
    .then(() => {
        setTimeout(() => location.reload(), 500);
    })
    .catch(() => {
        if (btn) {
            btn.disabled = false;
            btn.textContent = '✓ Tandai Selesai';
        }
    });
}

// Disable right click pada video
document.addEventListener('contextmenu', e => {
    if (e.target.tagName === 'VIDEO') e.preventDefault();
});

// Disable keyboard shortcut save video
document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 's') e.preventDefault();
});
</script>
@endpush
@endsection
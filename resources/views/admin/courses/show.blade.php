{{-- resources/views/admin/courses/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Lesson — ' . $course->title)
@section('hide-footer') @endsection

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.courses.index') }}"
           class="text-sm text-gray-500 hover:text-green-600 transition">← Kembali ke Daftar Kursus</a>
        <div class="flex items-start justify-between mt-2 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">📹 Kelola Lesson</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $course->title }}</p>
            </div>
            <a href="{{ route('admin.courses.edit', $course) }}"
               class="border border-gray-200 text-gray-700 font-semibold text-sm px-4 py-2
                      rounded-xl hover:border-green-400 hover:text-green-600 transition">
                ✏️ Edit Info Kursus
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3
                rounded-xl mb-5 text-sm flex items-center justify-between">
        <span>✅ {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        @foreach($errors->all() as $e)
        <p class="text-red-600 text-xs">• {{ $e }}</p>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Kursus --}}
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Info Kursus</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-gray-400 text-xs">Kategori</span>
                        <div class="font-semibold text-gray-800">{{ $course->category }}</div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Instruktur</span>
                        <div class="font-semibold text-gray-800">{{ $course->instructor_name }}</div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Harga</span>
                        <div class="font-bold text-green-600 text-base">
                            Rp {{ number_format($course->price,0,',','.') }}
                        </div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Total Lesson</span>
                        <div class="font-semibold text-gray-800">
                            {{ $course->lessons->count() }} video
                        </div>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs">Status</span>
                        <span class="inline-block text-xs font-semibold px-2 py-1 rounded-full
                                     {{ $course->is_published
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_published ? '✓ Published' : '○ Draft' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistik Lesson --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-3">Statistik</h3>
                @php
                    $totalL    = $course->lessons->count();
                    $hasVideo  = $course->lessons->whereNotNull('video_path')->count();
                    $noVideo   = $totalL - $hasVideo;
                    $previews  = $course->lessons->where('is_preview', true)->count();
                @endphp
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Total Lesson</span>
                        <span class="font-bold text-gray-900">{{ $totalL }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">✅ Ada Video</span>
                        <span class="font-bold text-green-600">{{ $hasVideo }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">❌ Belum Ada Video</span>
                        <span class="font-bold text-red-500">{{ $noVideo }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">👁 Preview Gratis</span>
                        <span class="font-bold text-amber-600">{{ $previews }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Lesson + Form Tambah --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- ═══ DAFTAR LESSON ═══ --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">
                        Daftar Lesson ({{ $course->lessons->count() }})
                    </h2>
                    <span class="text-xs text-gray-400">Klik ✏️ Edit untuk ubah lesson</span>
                </div>

                @if($course->lessons->isEmpty())
                <div class="px-5 py-10 text-center text-gray-400">
                    <div class="text-4xl mb-2">🎬</div>
                    <p class="text-sm">Belum ada lesson. Tambahkan di bawah.</p>
                </div>
                @else
                <div class="divide-y divide-gray-100">
                    @foreach($course->lessons->sortBy('order') as $lesson)

                    {{-- MODE TAMPIL --}}
                    <div class="px-5 py-4" id="lesson-row-{{ $lesson->id }}">
                        {{-- Tampilan Normal --}}
                        <div id="view-{{ $lesson->id }}"
                             class="flex items-start gap-4">

                            {{-- Nomor --}}
                            <div class="w-9 h-9 rounded-full flex items-center justify-center
                                        text-sm font-bold flex-shrink-0
                                        {{ $lesson->is_preview ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-500' }}">
                                {{ $lesson->order }}
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-gray-900 text-sm mb-1">
                                    {{ $lesson->title }}
                                </div>
                                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                                    <span>⏱ {{ $lesson->duration_minutes }} menit</span>
                                    @if($lesson->video_path)
                                        <span class="text-green-600 font-medium">✅ Video ada</span>
                                    @else
                                        <span class="text-red-400 font-medium">❌ Belum ada video</span>
                                    @endif
                                    @if($lesson->pdf_path)
                                        <span class="text-green-500">📄 PDF</span>
                                    @endif
                                    @if($lesson->is_preview)
                                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">
                                            👁 Preview Gratis
                                        </span>
                                    @endif
                                </div>
                                @if($lesson->description)
                                <div class="text-xs text-gray-400 mt-1 line-clamp-1">
                                    {{ $lesson->description }}
                                </div>
                                @endif
                            </div>

                            {{-- Aksi --}}
                            <div class="flex items-center gap-2 flex-shrink-0">
                                {{-- Tombol Edit --}}
                                <button onclick="toggleEditLesson({{ $lesson->id }})"
                                        class="bg-amber-50 text-amber-600 text-xs font-semibold
                                               px-3 py-1.5 rounded-lg hover:bg-amber-100 transition">
                                    ✏️ Edit
                                </button>

                                {{-- Tombol Hapus --}}
                                <form method="POST"
                                      action="{{ route('admin.courses.lessons.destroy', [$course, $lesson]) }}"
                                      onsubmit="return confirm('Hapus lesson \'{{ addslashes($lesson->title) }}\'?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-50 text-red-500 text-xs font-semibold
                                                   px-3 py-1.5 rounded-lg hover:bg-red-100 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Form Edit (hidden by default) --}}
                        <div id="edit-{{ $lesson->id }}" class="hidden mt-4">
                            <div class="bg-green-50 border border-green-200 rounded-xl p-5">
                                <div class="font-bold text-green-800 text-sm mb-4">
                                    ✏️ Edit Lesson: {{ $lesson->title }}
                                </div>

                                <form method="POST"
                                      action="{{ route('admin.courses.lessons.update', [$course, $lesson]) }}"
                                      enctype="multipart/form-data">
                                    @csrf @method('PUT')

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Judul Lesson *
                                            </label>
                                            <input type="text" name="title"
                                                   value="{{ $lesson->title }}" required
                                                   class="w-full border border-gray-200 rounded-xl px-3 py-2
                                                          text-sm focus:outline-none focus:border-green-500 bg-white">
                                        </div>

                                        <div class="md:col-span-2">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Deskripsi
                                            </label>
                                            <textarea name="description" rows="2"
                                                      class="w-full border border-gray-200 rounded-xl px-3 py-2
                                                             text-sm focus:outline-none focus:border-green-500 bg-white">{{ $lesson->description }}</textarea>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Durasi (menit)
                                            </label>
                                            <input type="number" name="duration_minutes"
                                                   value="{{ $lesson->duration_minutes }}" min="1"
                                                   class="w-full border border-gray-200 rounded-xl px-3 py-2
                                                          text-sm focus:outline-none focus:border-green-500 bg-white">
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                                Urutan
                                            </label>
                                            <input type="number" name="order"
                                                   value="{{ $lesson->order }}" min="1"
                                                   class="w-full border border-gray-200 rounded-xl px-3 py-2
                                                          text-sm focus:outline-none focus:border-green-500 bg-white">
                                        </div>
                                    </div>

                                    {{-- Upload Video Baru --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                                            Ganti Video
                                            <span class="text-gray-400 font-normal">
                                                (kosongkan jika tidak ingin mengganti)
                                            </span>
                                        </label>
                                        @if($lesson->video_path)
                                        <div class="text-xs text-green-600 mb-2 font-medium">
                                            ✅ Video sudah ada — upload baru untuk mengganti
                                        </div>
                                        @endif
                                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4
                                                    text-center hover:border-green-400 hover:bg-green-50
                                                    transition cursor-pointer bg-white"
                                             onclick="document.getElementById('editVideo{{ $lesson->id }}').click()">
                                            <p class="text-xs text-gray-500">
                                                🎬 <span class="text-green-600 font-semibold">Klik pilih video baru</span>
                                                — MP4, MOV (Maks 500MB)
                                            </p>
                                            <p class="text-xs text-green-600 font-medium mt-1"
                                               id="editVideoName{{ $lesson->id }}"></p>
                                        </div>
                                        <input type="file" name="video"
                                               id="editVideo{{ $lesson->id }}"
                                               accept="video/mp4,video/quicktime,video/avi"
                                               class="hidden"
                                               onchange="document.getElementById('editVideoName{{ $lesson->id }}').textContent = '✅ ' + this.files[0].name">
                                    </div>

                                    {{-- Upload PDF Baru --}}
                                    <div class="mb-4">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                                            Ganti PDF
                                            <span class="text-gray-400 font-normal">(opsional)</span>
                                        </label>
                                        @if($lesson->pdf_path)
                                        <div class="text-xs text-green-600 mb-1">📄 PDF sudah ada</div>
                                        @endif
                                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-3
                                                    text-center hover:border-green-300 transition cursor-pointer bg-white"
                                             onclick="document.getElementById('editPdf{{ $lesson->id }}').click()">
                                            <p class="text-xs text-gray-400">
                                                📄 <span class="text-green-600">Pilih PDF baru</span>
                                            </p>
                                            <p class="text-xs text-green-600 font-medium mt-1"
                                               id="editPdfName{{ $lesson->id }}"></p>
                                        </div>
                                        <input type="file" name="pdf"
                                               id="editPdf{{ $lesson->id }}"
                                               accept="application/pdf"
                                               class="hidden"
                                               onchange="document.getElementById('editPdfName{{ $lesson->id }}').textContent = '✅ ' + this.files[0].name">
                                    </div>

                                    {{-- Preview Toggle --}}
                                    <div class="mb-4">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_preview" value="1"
                                                   {{ $lesson->is_preview ? 'checked' : '' }}
                                                   class="w-4 h-4 accent-green-600">
                                            <span class="text-sm text-gray-700">
                                                Jadikan <span class="font-semibold text-amber-600">preview gratis</span>
                                            </span>
                                        </label>
                                    </div>

                                    {{-- Tombol --}}
                                    <div class="flex gap-3">
                                        <button type="submit"
                                                class="flex-1 bg-green-600 text-white font-bold py-2.5
                                                       rounded-xl hover:bg-green-700 transition text-sm">
                                            💾 Simpan Perubahan
                                        </button>
                                        <button type="button"
                                                onclick="toggleEditLesson({{ $lesson->id }})"
                                                class="flex-1 border border-gray-200 text-gray-600 font-semibold
                                                       py-2.5 rounded-xl hover:bg-gray-50 transition text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- ═══ FORM TAMBAH LESSON BARU ═══ --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900">+ Tambah Lesson Baru</h2>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Video disimpan secara privat — hanya peserta yang bisa menonton
                    </p>
                </div>
                <div class="p-5">
                    <form action="{{ route('admin.courses.lessons.store', $course) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="addLessonForm">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Judul Lesson <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   placeholder="Contoh: Sesi 1 — Pengenalan & Setup"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                          focus:outline-none focus:border-green-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Deskripsi (opsional)
                            </label>
                            <textarea name="description" rows="2"
                                      placeholder="Apa yang dipelajari di sesi ini..."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                             focus:outline-none focus:border-green-500">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Upload Video <span class="text-red-500">*</span>
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-5 text-center
                                        hover:border-green-400 hover:bg-green-50 transition cursor-pointer"
                                 onclick="document.getElementById('videoInput').click()">
                                <div class="text-3xl mb-1">🎬</div>
                                <p class="text-sm text-gray-500">
                                    <span class="text-green-600 font-semibold">Klik upload video</span>
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">MP4, MOV — Maks 500MB</p>
                                <p class="text-xs text-green-600 font-medium mt-1" id="videoName"></p>
                            </div>
                            <input type="file" name="video" id="videoInput"
                                   accept="video/mp4,video/quicktime,video/avi"
                                   class="hidden" required
                                   onchange="document.getElementById('videoName').textContent = '✅ ' + this.files[0].name">
                            @error('video') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                Materi PDF (opsional)
                            </label>
                            <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center
                                        hover:border-green-300 transition cursor-pointer"
                                 onclick="document.getElementById('pdfInput').click()">
                                <p class="text-sm text-gray-400">
                                    📄 <span class="text-green-600">Pilih PDF</span> — Maks 10MB
                                </p>
                                <p class="text-xs text-green-600 font-medium mt-1" id="pdfName"></p>
                            </div>
                            <input type="file" name="pdf" id="pdfInput"
                                   accept="application/pdf" class="hidden"
                                   onchange="document.getElementById('pdfName').textContent = '✅ ' + this.files[0].name">
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi (menit)</label>
                                <input type="number" name="duration_minutes" min="1"
                                       value="{{ old('duration_minutes', 30) }}"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                              focus:outline-none focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Urutan</label>
                                <input type="number" name="order" min="1"
                                       value="{{ old('order', $course->lessons->count() + 1) }}"
                                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                              focus:outline-none focus:border-green-500">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="is_preview" value="1"
                                       {{ old('is_preview') ? 'checked' : '' }}
                                       class="w-4 h-4 accent-green-600">
                                <span class="text-sm text-gray-700">
                                    Jadikan <span class="font-semibold text-amber-600">preview gratis</span>
                                </span>
                            </label>
                        </div>

                        {{-- Progress Upload --}}
                        <div id="uploadProgress" class="hidden mb-4">
                            <div class="flex justify-between text-xs text-gray-500 mb-1">
                                <span>Mengupload video...</span>
                                <span id="uploadPct">0%</span>
                            </div>
                            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div id="uploadBar" class="h-full bg-green-500 rounded-full" style="width:0%"></div>
                            </div>
                        </div>

                        <button type="submit" id="addLessonBtn"
                                class="w-full bg-green-600 text-white font-bold py-3 rounded-xl
                                       hover:bg-green-700 transition">
                            ⬆️ Upload & Simpan Lesson
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
// Toggle form edit lesson
function toggleEditLesson(id) {
    const viewEl = document.getElementById('view-' + id);
    const editEl = document.getElementById('edit-' + id);
    viewEl.classList.toggle('hidden');
    editEl.classList.toggle('hidden');

    // Scroll ke form edit jika dibuka
    if (!editEl.classList.contains('hidden')) {
        editEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

// Progress bar saat upload
document.getElementById('addLessonForm').addEventListener('submit', function() {
    const btn  = document.getElementById('addLessonBtn');
    const prog = document.getElementById('uploadProgress');
    const bar  = document.getElementById('uploadBar');
    const pct  = document.getElementById('uploadPct');

    btn.disabled    = true;
    btn.textContent = '⏳ Mengupload, mohon tunggu...';
    prog.classList.remove('hidden');

    let w = 0;
    const iv = setInterval(() => {
        w = Math.min(w + Math.random() * 6, 90);
        bar.style.width = w + '%';
        pct.textContent = Math.round(w) + '%';
        if (w >= 90) clearInterval(iv);
    }, 400);
});
</script>
@endpush
@endsection
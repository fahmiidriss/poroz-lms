{{-- resources/views/admin/exams/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Soal Ujian — ' . $exam->course->title)
@section('hide-footer') @endsection

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.exams.index') }}"
           class="text-sm text-gray-500 hover:text-green-600 transition">← Kembali ke Daftar Ujian</a>
        <div class="flex items-start justify-between mt-2 flex-wrap gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">📋 Kelola Soal Ujian</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $exam->course->title }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">
                    {{ $questions->count() }} soal · Passing {{ $exam->passing_score }}% · {{ $exam->duration_minutes }} menit
                </span>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm flex items-center justify-between">
        <span>✅ {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        @foreach($errors->all() as $e)
        <p class="text-red-600 text-sm">• {{ $e }}</p>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Kiri: Daftar Soal --}}
        <div class="lg:col-span-3 space-y-4">

            {{-- Setting Ujian --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900 mb-3 text-sm">⚙️ Pengaturan Ujian</h3>
                <form method="POST" action="{{ route('admin.exams.update', $exam) }}"
                      class="flex flex-wrap gap-3 items-end">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Passing Score (%)</label>
                        <input type="number" name="passing_score" value="{{ $exam->passing_score }}"
                               min="1" max="100"
                               class="w-28 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Durasi (menit)</label>
                        <input type="number" name="duration_minutes" value="{{ $exam->duration_minutes }}"
                               min="5"
                               class="w-28 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500">
                    </div>
                    <button type="submit"
                            class="bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-green-700">
                        💾 Simpan
                    </button>
                </form>
            </div>

            {{-- List Soal --}}
            <div class="bg-white rounded-2xl border border-gray-200">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="font-bold text-gray-900">Bank Soal ({{ $questions->count() }} soal)</h2>
                </div>

                @forelse($questions as $i => $q)
                <div class="px-5 py-5 border-b border-gray-100 last:border-0" id="soal-{{ $q->id }}">

                    {{-- Tampilan Soal --}}
                    <div id="view-{{ $q->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="bg-green-600 text-white text-xs font-bold w-7 h-7
                                                 rounded-full flex items-center justify-center flex-shrink-0">
                                        {{ $i + 1 }}
                                    </span>
                                    <span class="text-sm font-semibold text-gray-900 leading-snug">
                                        {{ $q->question_text }}
                                    </span>
                                </div>
                                <div class="ml-9 space-y-1.5">
                                    @foreach($q->options as $oi => $opt)
                                    <div class="flex items-center gap-2 text-xs px-3 py-1.5 rounded-lg
                                                {{ $oi === $q->correct_option
                                                   ? 'bg-green-100 text-green-800 font-semibold'
                                                   : 'bg-gray-50 text-gray-600' }}">
                                        <span class="font-bold">{{ chr(65+$oi) }}.</span>
                                        {{ $opt }}
                                        @if($oi === $q->correct_option)
                                            <span class="ml-auto text-green-600">✓ Benar</span>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex gap-2 flex-shrink-0">
                                <button onclick="toggleEdit({{ $q->id }})"
                                        class="bg-amber-50 text-amber-600 text-xs font-medium
                                               px-3 py-1.5 rounded-lg hover:bg-amber-100 transition">
                                    ✏️ Edit
                                </button>
                                <form method="POST" action="{{ route('admin.exams.questions.destroy', $q) }}"
                                      onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-50 text-red-600 text-xs font-medium
                                                   px-3 py-1.5 rounded-lg hover:bg-red-100 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Form Edit Soal (hidden by default) --}}
                    <div id="edit-{{ $q->id }}" class="hidden">
                        <form method="POST" action="{{ route('admin.exams.questions.update', $q) }}">
                            @csrf @method('PUT')

                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Pertanyaan *</label>
                                <textarea name="question_text" rows="2" required
                                          class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500">{{ $q->question_text }}</textarea>
                            </div>

                            @foreach($q->options as $oi => $opt)
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">
                                    Pilihan {{ chr(65+$oi) }} {{ $oi<2?'*':'' }}
                                </label>
                                <input type="text" name="options[]" value="{{ $opt }}"
                                       {{ $oi<2?'required':'' }}
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500">
                            </div>
                            @endforeach
                            {{-- Opsi kosong jika kurang dari 4 --}}
                            @for($oi = count($q->options); $oi < 4; $oi++)
                            <div class="mb-2">
                                <label class="block text-xs font-semibold text-gray-600 mb-1">Pilihan {{ chr(65+$oi) }}</label>
                                <input type="text" name="options[]"
                                       class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500">
                            </div>
                            @endfor

                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jawaban Benar *</label>
                                <select name="correct_option" required
                                        class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-green-500 bg-white">
                                    @foreach(['A'=>0,'B'=>1,'C'=>2,'D'=>3] as $l => $v)
                                    <option value="{{ $v }}" {{ $q->correct_option==$v?'selected':'' }}>
                                        {{ $l }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 bg-green-600 text-white text-sm font-semibold py-2 rounded-xl hover:bg-green-700">
                                    💾 Simpan
                                </button>
                                <button type="button" onclick="toggleEdit({{ $q->id }})"
                                        class="flex-1 border border-gray-200 text-gray-600 text-sm font-semibold py-2 rounded-xl hover:bg-gray-50">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
                @empty
                <div class="py-12 text-center text-gray-400">
                    <div class="text-4xl mb-2">📋</div>
                    <p class="text-sm">Belum ada soal. Tambahkan di sebelah kanan.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Kanan: Form Tambah Soal --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 sticky top-24">
                <h3 class="font-bold text-gray-900 mb-4">+ Tambah Soal Baru</h3>

                <form method="POST" action="{{ route('admin.exams.questions.store', $exam) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="question_text" rows="3" required
                                  placeholder="Tulis pertanyaan di sini..."
                                  class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm
                                         focus:outline-none focus:border-green-500">{{ old('question_text') }}</textarea>
                        @error('question_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    @foreach(['A','B','C','D'] as $i => $letter)
                    <div class="mb-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">
                            Pilihan {{ $letter }} {{ $i<2?'<span class="text-red-500">*</span>':'' }}
                        </label>
                        <input type="text" name="options[]"
                               value="{{ old('options.'.$i) }}"
                               {{ $i < 2 ? 'required' : '' }}
                               placeholder="Jawaban pilihan {{ $letter }}..."
                               class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-green-500
                                      {{ $i < 2 ? '' : 'border-dashed' }}">
                    </div>
                    @endforeach

                    <div class="mb-4 mt-3">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">
                            Jawaban Benar <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach(['A'=>0,'B'=>1,'C'=>2,'D'=>3] as $letter => $val)
                            <label class="flex flex-col items-center justify-center p-3 border-2 rounded-xl
                                          cursor-pointer transition text-center
                                          has-[:checked]:border-green-500 has-[:checked]:bg-green-50 border-gray-200">
                                <input type="radio" name="correct_option" value="{{ $val }}"
                                       {{ old('correct_option')==$val?'checked':'' }}
                                       class="hidden">
                                <span class="font-bold text-sm text-gray-700">{{ $letter }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('correct_option') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition">
                        + Tambah Soal
                    </button>
                </form>

                {{-- Info --}}
                <div class="mt-4 p-3 bg-green-50 rounded-xl border border-green-100">
                    <p class="text-xs text-green-700 font-medium">💡 Tips:</p>
                    <ul class="text-xs text-green-600 mt-1 space-y-0.5 list-disc list-inside">
                        <li>Minimal 2 pilihan jawaban</li>
                        <li>Pilihan C dan D opsional</li>
                        <li>Klik huruf A/B/C/D untuk pilih jawaban benar</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>
</div>

@push('scripts')
<script>
function toggleEdit(id) {
    const view = document.getElementById('view-' + id);
    const edit = document.getElementById('edit-' + id);
    view.classList.toggle('hidden');
    edit.classList.toggle('hidden');
}
</script>
@endpush
@endsection
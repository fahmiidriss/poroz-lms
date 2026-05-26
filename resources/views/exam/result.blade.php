{{-- resources/views/exam/result.blade.php --}}
@extends('layouts.app')
@section('title', 'Hasil Ujian')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4">
<div class="max-w-xl mx-auto">

    {{-- Hasil Utama --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center mb-5">

        {{-- Icon Pass / Fail --}}
        <div class="w-24 h-24 rounded-full mx-auto mb-5 flex items-center justify-center text-5xl
                    {{ $attempt->is_passed ? 'bg-green-100' : 'bg-red-100' }}">
            {{ $attempt->is_passed ? '🏆' : '😔' }}
        </div>

        {{-- Score --}}
        <div class="text-6xl font-extrabold mb-2
                    {{ $attempt->is_passed ? 'text-green-600' : 'text-red-500' }}">
            {{ $attempt->score }}%
        </div>

        <h2 class="text-2xl font-extrabold text-gray-900 mb-2">
            {{ $attempt->is_passed ? 'Selamat! Kamu Lulus!' : 'Belum Lulus, Coba Lagi' }}
        </h2>

        <p class="text-gray-500 mb-1">
            {{ $attempt->correct_count }} dari {{ $attempt->total_questions }} jawaban benar
        </p>
        <p class="text-sm text-gray-400 mb-6">
            Batas minimum kelulusan: {{ $attempt->exam->passing_score }}%
        </p>

        {{-- Detail Stats --}}
        <div class="grid grid-cols-3 gap-3 mb-6">
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-xl font-extrabold text-gray-900">{{ $attempt->correct_count }}</div>
                <div class="text-xs text-gray-500">Benar</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-xl font-extrabold text-gray-900">
                    {{ $attempt->total_questions - $attempt->correct_count }}
                </div>
                <div class="text-xs text-gray-500">Salah</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-xl font-extrabold text-gray-900">{{ $attempt->total_questions }}</div>
                <div class="text-xs text-gray-500">Total Soal</div>
            </div>
        </div>

        @if($attempt->is_passed && $certificate)
            {{-- LULUS: Tampilkan info sertifikat --}}
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-5">
                <div class="font-bold text-green-700 mb-1">🎉 Sertifikat Kamu Siap!</div>
                <div class="text-sm text-green-600">
                    Sertifikat diterbitkan otomatis dan bisa diunduh sekarang
                </div>
            </div>
            <div class="flex gap-3 justify-center flex-wrap">
                <a href="{{ route('certificate.show', $certificate) }}"
                   class="bg-green-600 text-white font-bold px-6 py-3 rounded-xl
                          hover:bg-green-700 transition">
                    🏆 Lihat Sertifikat
                </a>
                <a href="{{ route('certificate.download', $certificate) }}"
                   class="border border-gray-200 text-gray-700 font-semibold px-6 py-3
                          rounded-xl hover:border-green-400 hover:text-green-600 transition">
                    📥 Download PDF
                </a>
                <a href="{{ route('dashboard') }}"
                   class="border border-gray-200 text-gray-700 font-semibold px-6 py-3
                          rounded-xl hover:border-gray-300 transition">
                    Dashboard
                </a>
            </div>
        @else
            {{-- TIDAK LULUS --}}
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
                <div class="font-bold text-red-600 mb-1">💪 Jangan Menyerah!</div>
                <div class="text-sm text-red-500">
                    Pelajari ulang materi yang belum dipahami, lalu coba ujian lagi.
                    Kamu bisa melewati ini!
                </div>
            </div>
            <div class="flex gap-3 justify-center flex-wrap">
                <a href="{{ route('exam.show', $attempt->exam->course) }}"
                   class="bg-green-600 text-white font-bold px-6 py-3 rounded-xl
                          hover:bg-green-700 transition">
                    🔄 Coba Lagi
                </a>
                <a href="{{ route('learn.index', $attempt->exam->course) }}"
                   class="border border-gray-200 text-gray-700 font-semibold px-6 py-3
                          rounded-xl hover:border-green-400 hover:text-green-600 transition">
                    📚 Pelajari Ulang
                </a>
            </div>
        @endif
    </div>

    {{-- Kembali ke kursus --}}
    <div class="text-center">
        <a href="{{ route('courses.show', $attempt->exam->course) }}"
           class="text-sm text-gray-500 hover:text-green-600 transition">
            ← Kembali ke Detail Kursus
        </a>
    </div>

</div>
</div>
@endsection
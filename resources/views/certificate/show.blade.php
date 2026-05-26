@extends('layouts.app')
@section('title', 'Sertifikat — ' . $certificate->course->title)

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4" style="padding-top:90px">
<div class="max-w-4xl mx-auto">

    {{-- Header Info --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-6">
        <div class="flex items-start gap-5 flex-wrap">
            <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center
                        text-4xl flex-shrink-0">🏆</div>
            <div class="flex-1 min-w-0">
                <div class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-1">
                    {{ $certificate->course->category }}
                </div>
                <h1 class="text-xl font-extrabold text-gray-900 mb-1">
                    {{ $certificate->course->title }}
                </h1>
                <div class="flex flex-wrap gap-4 text-sm text-gray-500 mt-2">
                    <span>👤 {{ $certificate->user->name }}</span>
                    <span>🎯 Nilai: <strong class="text-green-600">{{ $certificate->score }}%</strong></span>
                    <span>📅 {{ $certificate->issued_at->format('d F Y') }}</span>
                    <span class="font-mono text-xs text-gray-400">{{ $certificate->certificate_number }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($certificate->pdf_path)

        {{-- Tombol Aksi --}}
        <div class="flex flex-wrap gap-3 justify-center mb-5">
            <a href="{{ route('certificate.view', $certificate) }}" target="_blank"
               class="bg-blue-600 text-white font-bold px-6 py-3 rounded-xl
                      hover:bg-blue-700 transition flex items-center gap-2">
                👁 Buka PDF di Tab Baru
            </a>
            <a href="{{ route('certificate.download', $certificate) }}"
               class="bg-white border-2 border-blue-600 text-blue-600 font-bold px-6 py-3
                      rounded-xl hover:bg-blue-50 transition flex items-center gap-2">
                📥 Download PDF
            </a>
            <a href="{{ route('dashboard') }}?tab=certificates"
               class="bg-white border border-gray-200 text-gray-700 font-semibold px-6 py-3
                      rounded-xl hover:bg-gray-50 transition">
                ← Kembali
            </a>
        </div>

        {{-- Preview PDF embed langsung di halaman --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <div class="font-semibold text-gray-800 text-sm">📄 Preview Sertifikat</div>
                <a href="{{ route('certificate.view', $certificate) }}" target="_blank"
                   class="text-xs text-blue-600 hover:underline">
                    Buka fullscreen ↗
                </a>
            </div>
            {{-- Embed PDF langsung --}}
            <iframe src="{{ route('certificate.view', $certificate) }}"
                    class="w-full"
                    style="height: 80vh; border: none;"
                    title="Sertifikat {{ $certificate->certificate_number }}">
                <p class="text-center py-10 text-gray-500">
                    Browser kamu tidak mendukung preview PDF.
                    <a href="{{ route('certificate.view', $certificate) }}"
                       target="_blank" class="text-blue-600 underline">
                        Klik di sini untuk membuka PDF.
                    </a>
                </p>
            </iframe>
        </div>

        {{-- Info Verifikasi --}}
        <div class="mt-4 text-center">
            <p class="text-xs text-gray-400">
                Verifikasi keaslian sertifikat:
                <a href="{{ route('certificate.verify', $certificate->certificate_number) }}"
                   target="_blank" class="text-blue-500 hover:underline">
                    {{ url('/verify/' . $certificate->certificate_number) }}
                </a>
            </p>
        </div>

    @else

        {{-- PDF Belum Tersedia --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">
            <div class="text-6xl mb-4">⏳</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">PDF Sertifikat Belum Tersedia</h3>
            <p class="text-gray-500 mb-2">
                Admin sedang memproses sertifikat kamu.
            </p>
            <p class="text-gray-400 text-sm mb-6">
                Silakan cek kembali dalam beberapa saat.
            </p>
            <a href="{{ route('dashboard') }}?tab=certificates"
               class="bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl
                      hover:bg-blue-700 transition inline-block">
                ← Kembali ke Dashboard
            </a>
        </div>

    @endif

</div>
</div>
@endsection
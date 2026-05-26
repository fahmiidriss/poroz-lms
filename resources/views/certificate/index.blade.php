{{-- resources/views/certificate/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Sertifikat Saya')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
<div class="max-w-5xl mx-auto">

    <h1 class="text-2xl font-extrabold text-gray-900 mb-2">🏆 Sertifikat Saya</h1>
    <p class="text-gray-500 text-sm mb-6">Semua sertifikat yang telah kamu raih</p>

    @if($certificates->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($certificates as $cert)
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition">
            <div class="h-28 flex items-center justify-center text-5xl"
                 style="background:linear-gradient(135deg,#1E3A8A,#2563EB)">🏆</div>
            <div class="p-5">
                <div class="text-xs text-green-600 font-bold uppercase tracking-wider mb-1">
                    {{ $cert->course->category }}
                </div>
                <div class="font-bold text-gray-900 text-sm mb-1 line-clamp-2">
                    {{ $cert->course->title }}
                </div>
                <div class="text-xs text-gray-400 mb-1">
                    {{ $cert->issued_at->format('d M Y') }}
                </div>
                <div class="text-xs text-gray-500 mb-3">
                    Nilai: <span class="text-green-600 font-bold">{{ $cert->score }}%</span>
                </div>
                <div class="text-xs font-mono text-gray-400 mb-4 truncate">
                    {{ $cert->certificate_number }}
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('certificate.show', $cert) }}"
                       class="flex-1 text-center bg-green-600 text-white text-xs font-bold
                              py-2 rounded-xl hover:bg-green-700 transition">
                        👁 Lihat
                    </a>
                    <a href="{{ route('certificate.download', $cert) }}"
                       class="flex-1 text-center border border-gray-200 text-gray-700 text-xs
                              font-bold py-2 rounded-xl hover:border-green-400 hover:text-green-600 transition">
                        📥 PDF
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-200">
        <div class="text-6xl mb-4">🏆</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada sertifikat</h3>
        <p class="text-gray-500 mb-5">Selesaikan kursus dan lulus ujian untuk mendapatkan sertifikat</p>
        <a href="{{ route('courses.index') }}"
           class="bg-green-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-green-700">
            Jelajahi Kursus
        </a>
    </div>
    @endif
</div>
</div>
@endsection
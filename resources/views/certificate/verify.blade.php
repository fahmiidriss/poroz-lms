{{-- resources/views/certificate/verify.blade.php --}}
@extends('layouts.app')
@section('title', 'Verifikasi Sertifikat')

@section('content')
<div class="min-h-screen bg-gray-50 py-16 px-4">
<div class="max-w-xl mx-auto text-center">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-8">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center
                    text-4xl mx-auto mb-5">✅</div>

        <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Sertifikat Terverifikasi</h1>
        <p class="text-gray-500 text-sm mb-6">
            Sertifikat ini asli dan diterbitkan oleh Poroz Institut Indonesia
        </p>

        <div class="bg-gray-50 rounded-xl p-5 text-left space-y-3 mb-6">
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">No. Sertifikat</span>
                <span class="text-sm font-mono font-bold text-gray-900">
                    {{ $certificate->certificate_number }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Nama Peserta</span>
                <span class="text-sm font-bold text-gray-900">{{ $certificate->user->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Program Pelatihan</span>
                <span class="text-sm font-bold text-gray-900 text-right max-w-xs">
                    {{ $certificate->course->title }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Nilai Ujian</span>
                <span class="text-sm font-bold text-green-600">{{ $certificate->score }}%</span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Tanggal Diterbitkan</span>
                <span class="text-sm font-bold text-gray-900">
                    {{ $certificate->issued_at->format('d F Y') }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-sm text-gray-500">Instruktur</span>
                <span class="text-sm font-bold text-gray-900">
                    {{ $certificate->course->instructor_name }}
                </span>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('certificate.show', $certificate) }}"
               class="flex-1 text-center bg-green-600 text-white font-bold py-3 rounded-xl
                      hover:bg-green-700 transition">
                Lihat Sertifikat
            </a>
            <a href="{{ route('home') }}"
               class="flex-1 text-center border border-gray-200 text-gray-700 font-semibold
                      py-3 rounded-xl hover:border-green-400 hover:text-green-600 transition">
                Beranda
            </a>
        </div>
    </div>
</div>
</div>
@endsection
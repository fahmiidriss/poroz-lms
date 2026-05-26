@extends('layouts.app')
@section('title', 'Buat Sertifikat')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.certificates.index') }}" class="text-sm text-gray-500 hover:text-green-600">← Kembali</a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-1">+ Buat Sertifikat</h1>
        <p class="text-gray-500 text-sm">Upload sertifikat PDF untuk peserta</p>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
        ❌ {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        @foreach($errors->all() as $e)
        <p class="text-red-600 text-xs">• {{ $e }}</p>
        @endforeach
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Peserta <span class="text-red-500">*</span>
                </label>
                <select name="user_id" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 bg-white">
                    <option value="">-- Pilih Peserta --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id')==$user->id?'selected':'' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                    @endforeach
                </select>
                @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Kursus <span class="text-red-500">*</span>
                </label>
                <select name="course_id" required
                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500 bg-white">
                    <option value="">-- Pilih Kursus --</option>
                    @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ old('course_id')==$course->id?'selected':'' }}>
                        {{ $course->title }}
                    </option>
                    @endforeach
                </select>
                @error('course_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nilai (%) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="score" value="{{ old('score') }}"
                           min="0" max="100" required
                           placeholder="85"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500">
                    @error('score') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Terbit</label>
                    <input type="date" name="issued_at" value="{{ old('issued_at', now()->format('Y-m-d')) }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-green-500">
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Upload File PDF Sertifikat <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center
                            hover:border-green-400 hover:bg-green-50 transition cursor-pointer"
                     onclick="document.getElementById('pdfFile').click()">
                    <div class="text-4xl mb-2">📄</div>
                    <p class="text-sm text-gray-500">
                        <span class="text-green-600 font-semibold">Klik untuk pilih PDF</span> sertifikat
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Format PDF — Maksimal 10MB</p>
                    <p class="text-xs text-green-600 font-medium mt-2" id="pdfFileName"></p>
                </div>
                <input type="file" name="pdf_file" id="pdfFile"
                       accept="application/pdf" class="hidden" required
                       onchange="document.getElementById('pdfFileName').textContent = '✅ ' + this.files[0].name">
                @error('pdf_file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-5">
                <p class="text-xs text-green-700 font-semibold mb-1">📌 Petunjuk:</p>
                <ul class="text-xs text-green-600 space-y-1 list-disc list-inside">
                    <li>Upload file PDF sertifikat yang sudah dibuat (bisa dari Canva, Word, dll)</li>
                    <li>Peserta akan bisa melihat dan mengunduh PDF ini dari dashboard mereka</li>
                    <li>Satu peserta hanya bisa punya satu sertifikat per kursus</li>
                </ul>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition">
                    💾 Simpan & Upload Sertifikat
                </button>
                <a href="{{ route('admin.certificates.index') }}"
                   class="flex-1 text-center border border-gray-200 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
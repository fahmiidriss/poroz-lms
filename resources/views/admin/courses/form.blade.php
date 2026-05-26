{{-- resources/views/admin/courses/form.blade.php --}}
{{-- Dipakai untuk CREATE dan EDIT --}}
@extends('layouts.app')
@section('title', isset($course) ? 'Edit Kursus' : 'Tambah Kursus')
@section('hide-footer') @endsection

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.courses.index') }}"
           class="text-sm text-gray-500 hover:text-green-600 transition flex items-center gap-1">
            ← Kembali ke Daftar Kursus
        </a>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-2">
            {{ isset($course) ? '✏️ Edit Kursus' : '+ Tambah Kursus Baru' }}
        </h1>
        @if(isset($course))
        <p class="text-gray-500 text-sm mt-1">{{ $course->title }}</p>
        @endif
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        <div class="font-bold text-red-700 text-sm mb-2">⚠️ Terdapat kesalahan:</div>
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
            <li class="text-red-600 text-sm">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
          action="{{ isset($course) ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        @if(isset($course)) @method('PUT') @endif

        {{-- ── INFORMASI DASAR ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 bg-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">1</span>
                Informasi Dasar
            </h2>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Kursus <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title"
                       value="{{ old('title', $course->title ?? '') }}"
                       required maxlength="255"
                       placeholder="Contoh: Python untuk Data Science & Machine Learning"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="4" required
                          placeholder="Deskripsi lengkap kursus yang akan ditampilkan ke peserta..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                 focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">{{ old('description', $course->description ?? '') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category" required
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                   focus:outline-none focus:border-green-500 bg-white">
                        <option value="">-- Pilih Kategori --</option>
                      @foreach(['Desain','Marketing','Pemrograman','Bisnis','Kualifikasi 3','Kualifikasi 4','Kualifikasi 5','Kualifikasi 6','Kualifikasi 7'] as $cat)
                        <option value="{{ $cat }}"
                                {{ old('category', $course->category ?? '') === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                        @endforeach
                    </select>
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Level</label>
                    <select name="level"
                            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                   focus:outline-none focus:border-green-500 bg-white">
                        @foreach(['Semua Level','Pemula','Menengah','Mahir'] as $lvl)
                        <option value="{{ $lvl }}"
                                {{ old('level', $course->level ?? 'Semua Level') === $lvl ? 'selected' : '' }}>
                            {{ $lvl }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nama Instruktur <span class="text-red-500">*</span>
                </label>
                <input type="text" name="instructor_name"
                       value="{{ old('instructor_name', $course->instructor_name ?? '') }}"
                       required placeholder="Nama lengkap instruktur"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:border-green-500">
                @error('instructor_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ── HARGA & INFO ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 bg-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">2</span>
                Harga & Info
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                        <input type="number" name="price"
                               value="{{ old('price', $course->price ?? '') }}"
                               required min="0" placeholder="499000"
                               class="w-full pl-10 pr-4 border border-gray-200 rounded-xl py-2.5 text-sm
                                      focus:outline-none focus:border-green-500">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Harga Coret (Rp) <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                        <input type="number" name="original_price"
                               value="{{ old('original_price', $course->original_price ?? '') }}"
                               min="0" placeholder="799000"
                               class="w-full pl-10 pr-4 border border-gray-200 rounded-xl py-2.5 text-sm
                                      focus:outline-none focus:border-green-500">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Durasi</label>
                    <input type="text" name="duration"
                           value="{{ old('duration', $course->duration ?? '') }}"
                           placeholder="Contoh: 42 jam"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rating</label>
                    <input type="number" name="rating" step="0.1" min="0" max="5"
                           value="{{ old('rating', $course->rating ?? '0') }}"
                           placeholder="4.9"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Badge</label>
                    <input type="text" name="badge"
                           value="{{ old('badge', $course->badge ?? '') }}"
                           placeholder="Best Seller / Hot / New"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:border-green-500">
                </div>
            </div>
        </div>

        {{-- ── THUMBNAIL ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 bg-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">3</span>
                Thumbnail Kursus
            </h2>

            @if(isset($course) && $course->thumbnail)
            <div class="mb-3">
                <div class="text-xs text-gray-500 mb-1">Thumbnail saat ini:</div>
                <img src="{{ Storage::url($course->thumbnail) }}"
                     class="w-32 h-20 object-cover rounded-xl border border-gray-200">
            </div>
            @endif

            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center
                        hover:border-green-400 hover:bg-green-50 transition cursor-pointer"
                 onclick="document.getElementById('thumbnailInput').click()">
                <div class="text-3xl mb-2">🖼️</div>
                <p class="text-sm text-gray-500">
                    <span class="text-green-600 font-semibold">Klik untuk upload</span> gambar thumbnail
                </p>
                <p class="text-xs text-gray-400 mt-1">PNG, JPG — Maks 2MB (Rasio 16:9 disarankan)</p>
                <p class="text-xs text-green-600 font-medium mt-2" id="thumbName"></p>
            </div>
            <input type="file" name="thumbnail" id="thumbnailInput"
                   accept="image/png,image/jpeg,image/jpg" class="hidden"
                   onchange="document.getElementById('thumbName').textContent = '✅ ' + this.files[0].name">
            @error('thumbnail') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- ── STATUS & PUBLISH ── --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6">
            <h2 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-7 h-7 bg-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">4</span>
                Status Publikasi
            </h2>

            <div class="flex items-center gap-4 flex-wrap">
                <label class="flex items-center gap-3 cursor-pointer p-4 border-2 rounded-xl flex-1
                              has-[:checked]:border-green-500 has-[:checked]:bg-green-50 border-gray-200">
                    <input type="radio" name="is_published" value="1"
                           {{ old('is_published', $course->is_published ?? false) ? 'checked' : '' }}
                           class="accent-green-600 w-4 h-4">
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">✓ Published</div>
                        <div class="text-xs text-gray-500">Kursus tampil ke publik</div>
                    </div>
                </label>
                <label class="flex items-center gap-3 cursor-pointer p-4 border-2 rounded-xl flex-1
                              has-[:checked]:border-gray-400 has-[:checked]:bg-gray-50 border-gray-200">
                    <input type="radio" name="is_published" value="0"
                           {{ !old('is_published', $course->is_published ?? true) ? 'checked' : '' }}
                           class="accent-gray-600 w-4 h-4">
                    <div>
                        <div class="font-semibold text-gray-900 text-sm">○ Draft</div>
                        <div class="text-xs text-gray-500">Hanya terlihat oleh admin</div>
                    </div>
                </label>
            </div>
        </div>

        {{-- ── TOMBOL SUBMIT ── --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-green-600 text-white font-bold py-3.5 rounded-xl
                           hover:bg-green-700 transition text-base">
                {{ isset($course) ? '💾 Simpan Perubahan' : '+ Buat Kursus' }}
            </button>
            <a href="{{ route('admin.courses.index') }}"
               class="flex-1 text-center border border-gray-200 text-gray-700 font-semibold
                      py-3.5 rounded-xl hover:border-gray-300 hover:bg-gray-50 transition">
                Batal
            </a>
        </div>

    </form>
</div>
</div>
@endsection